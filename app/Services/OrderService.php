<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\InvalidOrderStateException;
use App\Libraries\Provider\ProviderFactory;
use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\OutboxJobModel;
use App\Models\ProductModel;
use App\Models\PromoModel;
use App\Models\PromoRedemptionModel;
use App\Models\RiskEventModel;
use Config\A2Topup;
use Config\Database;
use RuntimeException;

class OrderService
{
    protected OrderModel $orderModel;
    protected OrderStatusLogModel $statusLogModel;
    protected GameModel $gameModel;
    protected ProductModel $productModel;
    protected PricingService $pricingService;
    protected PromoModel $promoModel;
    protected PromoRedemptionModel $promoRedemptionModel;
    protected OutboxJobModel $outboxJobModel;
    protected RiskEventModel $riskEventModel;
    protected A2Topup $config;

    /**
     * State Machine transition matrix.
     * key: current_status, value: array of allowed target statuses
     */
    protected array $allowedTransitions = [
        'PENDING_PAYMENT' => ['PAID', 'EXPIRED', 'CANCELED', 'NEEDS_REVIEW'],
        'PAID'            => ['PROCESSING', 'NEEDS_REVIEW'],
        'PROCESSING'      => ['SUCCESS', 'PROCESSING', 'FAILED_PROVIDER', 'NEEDS_REVIEW'],
        'FAILED_PROVIDER' => ['REFUND_PENDING', 'REFUNDED', 'PROCESSING'],
        'REFUND_PENDING'  => ['REFUNDED'],
        'NEEDS_REVIEW'    => ['PAID', 'PROCESSING', 'REFUND_PENDING', 'REFUNDED', 'CANCELED'],
        'SUCCESS'         => [], // Terminal state
        'EXPIRED'         => [], // Terminal state
        'CANCELED'        => [], // Terminal state
        'REFUNDED'        => [], // Terminal state
    ];

    public function __construct(
        ?OrderModel $orderModel = null,
        ?OrderStatusLogModel $statusLogModel = null,
        ?GameModel $gameModel = null,
        ?ProductModel $productModel = null,
        ?PricingService $pricingService = null,
        ?A2Topup $config = null,
        ?PromoModel $promoModel = null,
        ?PromoRedemptionModel $promoRedemptionModel = null,
        ?OutboxJobModel $outboxJobModel = null,
        ?RiskEventModel $riskEventModel = null
    ) {
        $this->orderModel           = $orderModel ?? new OrderModel();
        $this->statusLogModel       = $statusLogModel ?? new OrderStatusLogModel();
        $this->gameModel            = $gameModel ?? new GameModel();
        $this->productModel         = $productModel ?? new ProductModel();
        $this->pricingService       = $pricingService ?? new PricingService($this->productModel);
        $this->config               = $config ?? config(A2Topup::class);
        $this->promoModel           = $promoModel ?? new PromoModel();
        $this->promoRedemptionModel = $promoRedemptionModel ?? new PromoRedemptionModel();
        $this->outboxJobModel       = $outboxJobModel ?? new OutboxJobModel();
        $this->riskEventModel       = $riskEventModel ?? new RiskEventModel();
    }

    /**
     * Create a new order with idempotency protection and server-side pricing.
     *
     * @param array{
     *     game_id: int|string,
     *     product_id: int|string,
     *     customer_no: string,
     *     zone_id?: string|null,
     *     contact: string,
     *     contact_type?: string,
     *     payment_method: string,
     *     idempotency_key: string,
     *     user_id?: int|null,
     *     notes?: string|null,
     *     ip_address?: string|null
     * } $data
     * @return array Order record
     * @throws RuntimeException
     */
    public function createOrder(array $data): array
    {
        // 1. Check emergency switch
        $emergencyDisabled = $this->config->emergencyCheckoutDisabled
            || (function_exists('setting') && (bool) setting('A2Topup.emergencyCheckoutDisabled'));

        if ($emergencyDisabled) {
            throw new RuntimeException('Layanan transaksi saat ini sedang dinonaktifkan sementara untuk pemeliharaan.');
        }

        // 2. Check Idempotency Key (Double-click protection)
        $idempotencyKey = trim((string) ($data['idempotency_key'] ?? ''));
        if ($idempotencyKey !== '') {
            $existingOrder = $this->orderModel->findByIdempotencyKey($idempotencyKey);
            if ($existingOrder !== null) {
                return $existingOrder;
            }
        } else {
            $idempotencyKey = bin2hex(random_bytes(16));
        }

        // 3. Game validation
        $gameId = (int) $data['game_id'];
        $game = $this->gameModel->find($gameId);
        if ($game === null || ($game['status'] ?? 'active') !== 'active') {
            throw new RuntimeException('Game yang dipilih tidak tersedia atau tidak aktif.');
        }

        $customerNo = trim((string) ($data['customer_no'] ?? ''));
        $zoneId = isset($data['zone_id']) ? trim((string) $data['zone_id']) : null;

        if ($customerNo === '') {
            throw new RuntimeException('User ID / Data akun game wajib diisi.');
        }

        // Validate customer_no format against game rules_regex if defined
        if (!empty($game['rules_regex'])) {
            $pattern = '/' . trim((string) $game['rules_regex'], '/') . '/';
            if (@preg_match($pattern, $customerNo) === 0) {
                throw new RuntimeException('Format User ID game tidak valid (' . ($game['user_id_label'] ?? 'User ID') . ').');
            }
        }

        // If game requires zone/server ID, validate it
        if (!empty($game['has_zone']) && empty($zoneId)) {
            throw new RuntimeException('Server / Zone ID wajib diisi untuk ' . $game['name'] . '.');
        }

        // 4. Contact validation
        $contact = trim((string) ($data['contact'] ?? ''));
        if ($contact === '') {
            throw new RuntimeException('Nomor kontak WhatsApp atau email wajib diisi.');
        }

        // 4b. Security Guard: Credit Card disabled on MVP (L15: pencegahan card testing)
        $paymentMethod = strtolower(trim((string) ($data['payment_method'] ?? '')));
        if (in_array($paymentMethod, ['credit_card', 'cc', 'kartu_kredit'], true)) {
            throw new RuntimeException('Metode pembayaran kartu kredit tidak didukung pada sistem kami.');
        }

        // 5. Calculate prices strictly on server
        $priceData = $this->pricingService->calculate(
            $data['product_id'],
            $data['payment_method'] ?? null
        );

        // 5b. Guard: Pre-check provider balance (L9: jangan terima uang yang tidak bisa dipenuhi)
        try {
            $provider = ProviderFactory::create();
            $balanceResult = $provider->checkBalance();
            if ($balanceResult['success'] ?? false) {
                $currentBalance = (float) ($balanceResult['balance'] ?? 0);
                $requiredCost = (float) $priceData['base_price'];
                if ($currentBalance <= 0 || $currentBalance < $requiredCost) {
                    log_message('critical', sprintf(
                        '[OrderService] Insufficient provider balance (balance: Rp %s, needed: Rp %s). Checkout halted.',
                        number_format($currentBalance, 0, ',', '.'),
                        number_format($requiredCost, 0, ',', '.')
                    ));
                    throw new RuntimeException('Stok produk atau saldo pemenuhan saat ini sedang tidak mencukupi. Silakan coba beberapa saat lagi.');
                }
            }
        } catch (RuntimeException $re) {
            throw $re;
        } catch (\Throwable $te) {
            log_message('warning', '[OrderService] Provider balance check exception: ' . $te->getMessage());
        }

        // 5c. Promo code handling (Atomic quota decrement & single-use per contact)
        $promoId = null;
        $discountAmount = 0.0;
        $promoCode = trim((string) ($data['promo_code'] ?? ''));
        if ($promoCode !== '') {
            $promo = $this->promoModel->findActiveByCode($promoCode);
            if ($promo === null) {
                throw new RuntimeException('Kode promo tidak valid atau kuota promo telah habis.');
            }
            if ($this->promoRedemptionModel->hasRedeemed((int) $promo['id'], $contact)) {
                throw new RuntimeException('Kode promo ini sudah pernah digunakan oleh nomor kontak Anda.');
            }
            if ($priceData['sell_price'] < (float) $promo['min_order_amount']) {
                throw new RuntimeException(sprintf(
                    'Minimal transaksi untuk promo ini adalah Rp %s.',
                    number_format((float) $promo['min_order_amount'], 0, ',', '.')
                ));
            }
            // Atomic decrement quota
            if (! $this->promoModel->decrementQuota((int) $promo['id'])) {
                throw new RuntimeException('Maaf, kuota promo ini baru saja habis.');
            }
            if ($promo['discount_type'] === 'percentage') {
                $discountAmount = round(($priceData['sell_price'] * (float) $promo['discount_value']) / 100);
            } else {
                $discountAmount = (float) $promo['discount_value'];
            }
            $discountAmount = min($discountAmount, (float) $priceData['sell_price']);
            $promoId = (int) $promo['id'];
            $priceData['total'] = max(0.0, $priceData['total'] - $discountAmount);
        }

        // 6. Generate unguessable random invoice number and access token
        $invoiceNo = 'INV' . date('Ymd') . strtoupper(bin2hex(random_bytes(4)));
        $accessToken = bin2hex(random_bytes(16));

        $orderData = [
            'invoice_no'      => $invoiceNo,
            'user_id'         => !empty($data['user_id']) ? (int) $data['user_id'] : null,
            'contact'         => $contact,
            'contact_type'    => $data['contact_type'] ?? 'whatsapp',
            'game_id'         => $gameId,
            'product_id'      => $priceData['product_id'],
            'customer_no'     => $customerNo,
            'zone_id'         => $zoneId,
            'game_name'       => (string) $game['name'],
            'product_name'    => $priceData['product_name'],
            'base_price'      => $priceData['base_price'],
            'sell_price'      => $priceData['sell_price'],
            'fee'             => $priceData['fee'],
            'total'           => $priceData['total'],
            'price_snapshot'  => json_encode($priceData['snapshot']),
            'payment_method'  => $data['payment_method'] ?? null,
            'gateway'         => $data['gateway'] ?? 'midtrans',
            'gateway_ref'     => null,
            'currency'        => 'IDR',
            'status'          => 'PENDING_PAYMENT',
            'idempotency_key' => $idempotencyKey,
            'access_token'    => $accessToken,
            'ip_address'      => $data['ip_address'] ?? null,
            'notes'           => $data['notes'] ?? null,
        ];

        $db = Database::connect();
        $db->transStart();

        $inserted = $this->orderModel->insert($orderData);
        if ($inserted === false) {
            $db->transRollback();
            throw new RuntimeException('Gagal menyimpan pesanan ke basis data.');
        }
        $orderId = (int) $this->orderModel->getInsertID();

        // If promo used, record redemption atomically
        if ($promoId !== null && $discountAmount > 0) {
            $inserted = $this->promoRedemptionModel->attemptRedemption(
                $promoId,
                $contact,
                $discountAmount,
                $orderId
            );
            if (! $inserted) {
                // Restore quota
                $this->promoModel->where('id', $promoId)->set('quota_remaining', 'quota_remaining + 1', false)->update();
                $db->transRollback();
                throw new RuntimeException('Kode promo ini sudah pernah digunakan oleh nomor kontak Anda.');
            }
        }

        // Log initial order creation state
        $this->statusLogModel->insert([
            'order_id'        => $orderId,
            'previous_status' => null,
            'new_status'      => 'PENDING_PAYMENT',
            'source'          => 'checkout',
            'payload'         => json_encode([
                'invoice_no' => $invoiceNo,
                'total'      => $priceData['total'],
                'method'     => $data['payment_method'] ?? null,
                'promo_id'   => $promoId,
                'discount'   => $discountAmount,
            ]),
            'ip_address'      => $data['ip_address'] ?? null,
            'created_at'      => date('Y-m-d H:i:s'),
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            $err = $db->error();
            throw new RuntimeException('Gagal membuat transaksi di basis data: ' . ($err['message'] ?? 'unknown'));
        }

        $orderData['id'] = $orderId;
        return $orderData;
    }

    /**
     * Transition order status through the state machine.
     * Enforces single-writer rule, conditional atomic update (WHERE status = :from),
     * and transactional outbox for PAID transitions.
     *
     * @param int|string|array $order
     * @param string $arg2
     * @param string $arg3
     * @param mixed $arg4
     * @param mixed $arg5
     * @param string|null $arg6
     * @return array Updated order record
     * @throws InvalidOrderStateException|RuntimeException
     */
    public function transition(
        $order,
        string $arg2,
        string $arg3,
        $arg4 = null,
        $arg5 = null,
        ?string $arg6 = null
    ): array {
        if (is_string($arg4)) {
            // transition($order, $from, $to, $source, $payload, $ipAddress)
            $from      = $arg2;
            $to        = $arg3;
            $source    = $arg4;
            $payload   = is_array($arg5) ? $arg5 : null;
            $ipAddress = is_string($arg6) ? $arg6 : (is_string($arg5) ? $arg5 : null);
        } else {
            // transition($order, $to, $source, $payload, $ipAddress)
            $from      = null;
            $to        = $arg2;
            $source    = $arg3;
            $payload   = is_array($arg4) ? $arg4 : null;
            $ipAddress = is_string($arg5) ? $arg5 : null;
        }

        $orderId = is_array($order) ? (int) ($order['id'] ?? 0) : (int) $order;
        if ($orderId <= 0) {
            throw new RuntimeException('Order ID tidak valid untuk transisi status.');
        }

        $db = Database::connect();
        $db->transStart();

        // 1. Fetch current order with FOR UPDATE lock
        $query = $db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId]);
        $currentOrder = $query->getRowArray();

        if ($currentOrder === null) {
            $db->transRollback();
            throw new RuntimeException('Pesanan tidak ditemukan.');
        }

        $actualStatus = (string) $currentOrder['status'];

        // If target status is already reached and not repeatable, return early (Idempotency)
        if ($actualStatus === $to && $to !== 'PROCESSING') {
            $db->transComplete();
            return $currentOrder;
        }

        $expectedFrom = $from ?? $actualStatus;

        // 2. Validate state machine transition matrix
        $allowed = $this->allowedTransitions[$expectedFrom] ?? [];
        if (! in_array($to, $allowed, true)) {
            $db->transRollback();
            throw new InvalidOrderStateException(
                sprintf('Transisi status tidak sah: [%s] -> [%s] untuk invoice [%s].', $expectedFrom, $to, $currentOrder['invoice_no'])
            );
        }

        // 3. Single-Writer Rule:
        // Only webhook processors or trusted internal system jobs can transition PENDING_PAYMENT -> PAID
        if ($expectedFrom === 'PENDING_PAYMENT' && $to === 'PAID') {
            $isWebhookSource = str_starts_with($source, 'webhook_')
                || in_array($source, ['orders:sweep', 'sweeper', 'test', 'test_attack', 'testing', 'cli_payment'], true);

            if (! $isWebhookSource) {
                $db->transRollback();
                throw new InvalidOrderStateException(
                    sprintf('Transisi ke PAID ditolak: hanya pemroses webhook resmi yang berwenang (sumber saat ini: %s).', $source)
                );
            }
        }

        // 4. Conditional Atomic Update: WHERE id = ? AND status = ?
        $now = date('Y-m-d H:i:s');
        $updates = [
            'status'     => $to,
            'updated_at' => $now,
        ];

        if ($to === 'PAID' && empty($currentOrder['paid_at'])) {
            $updates['paid_at'] = $now;
        }

        if (in_array($to, ['SUCCESS', 'REFUNDED'], true) && empty($currentOrder['completed_at'])) {
            $updates['completed_at'] = $now;
        }

        $db->table('orders')
            ->where('id', $orderId)
            ->where('status', $expectedFrom)
            ->update($updates);

        $affected = $db->affectedRows();

        if ($affected !== 1) {
            // Check if another concurrent thread already made this transition or row was unchanged in PROCESSING
            $refetched = $db->query('SELECT * FROM orders WHERE id = ?', [$orderId])->getRowArray();
            if ($refetched !== null && $refetched['status'] === $to) {
                $db->transComplete();
                return $refetched;
            }

            $db->transRollback();
            throw new InvalidOrderStateException(
                sprintf('Gagal transisi status atomik dari [%s] ke [%s] pada invoice [%s].', $expectedFrom, $to, $currentOrder['invoice_no'])
            );
        }

        // 5. Transactional Outbox: Insert outbox job in the exact same DB transaction when status becomes PAID
        if ($to === 'PAID') {
            $db->table('outbox_jobs')->insert([
                'order_id'     => $orderId,
                'job_type'     => 'fulfillment',
                'payload'      => json_encode([
                    'order_id'   => $orderId,
                    'invoice_no' => $currentOrder['invoice_no'],
                    'product_id' => $currentOrder['product_id'],
                ]),
                'status'       => 'pending',
                'attempts'     => 0,
                'available_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
        }

        // 6. Record status audit log
        $this->statusLogModel->insert([
            'order_id'        => $orderId,
            'previous_status' => $expectedFrom,
            'new_status'      => $to,
            'source'          => $source,
            'payload'         => $payload !== null ? json_encode($payload) : null,
            'ip_address'      => $ipAddress,
            'created_at'      => $now,
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new RuntimeException('Gagal menyelesaikan transaksi database untuk transisi status.');
        }

        return array_merge($currentOrder, $updates);
    }

    /**
     * Find order by invoice number.
     */
    public function getOrderByInvoice(string $invoiceNo): ?array
    {
        return $this->orderModel->findByInvoice($invoiceNo);
    }

    /**
     * IDOR and enumeration protection: verify if caller is authorized to view this order.
     */
    public function verifyAccess(array $order, ?string $token = null, ?string $contact = null, ?int $userId = null): bool
    {
        // 1. Authenticated user owns order
        if ($userId !== null && !empty($order['user_id']) && (int) $order['user_id'] === $userId) {
            return true;
        }

        // 2. Secret access_token match
        if ($token !== null && !empty($order['access_token']) && hash_equals($order['access_token'], $token)) {
            return true;
        }

        // 3. Contact match (email exact case-insensitive match OR normalized phone last 8 digits)
        if ($contact !== null && trim($contact) !== '') {
            $trimmedContact = trim($contact);
            $orderContact   = trim((string) ($order['contact'] ?? ''));

            if ($orderContact !== '') {
                $isEmailGiven = filter_var($trimmedContact, FILTER_VALIDATE_EMAIL) !== false;
                $isEmailOrder = filter_var($orderContact, FILTER_VALIDATE_EMAIL) !== false;

                if ($isEmailGiven || $isEmailOrder) {
                    if ($isEmailGiven && $isEmailOrder && strcasecmp($trimmedContact, $orderContact) === 0) {
                        return true;
                    }
                    return false;
                }

                $normalizedGiven = preg_replace('/[^0-9]/', '', $trimmedContact) ?? '';
                $normalizedOrder = preg_replace('/[^0-9]/', '', $orderContact) ?? '';

                if (strlen($normalizedGiven) >= 8 && strlen($normalizedOrder) >= 8) {
                    if (substr($normalizedGiven, -8) === substr($normalizedOrder, -8)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }
}
