<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\InvalidOrderStateException;
use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\ProductModel;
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
        ?A2Topup $config = null
    ) {
        $this->orderModel     = $orderModel ?? new OrderModel();
        $this->statusLogModel = $statusLogModel ?? new OrderStatusLogModel();
        $this->gameModel      = $gameModel ?? new GameModel();
        $this->productModel   = $productModel ?? new ProductModel();
        $this->pricingService = $pricingService ?? new PricingService($this->productModel);
        $this->config         = $config ?? config(A2Topup::class);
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

        // Validate customer_no format against game target_field_rule regex if defined
        if (!empty($game['target_field_rule'])) {
            $pattern = '/' . trim($game['target_field_rule'], '/') . '/';
            if (@preg_match($pattern, $customerNo) === 0) {
                throw new RuntimeException('Format User ID game tidak valid (' . ($game['target_field_name'] ?? 'User ID') . ').');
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

        // 5. Calculate prices strictly on server
        $priceData = $this->pricingService->calculate(
            $data['product_id'],
            $data['payment_method'] ?? null
        );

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
            'status'          => 'PENDING_PAYMENT',
            'idempotency_key' => $idempotencyKey,
            'access_token'    => $accessToken,
            'notes'           => $data['notes'] ?? null,
        ];

        $db = Database::connect();
        $db->transStart();

        $this->orderModel->insert($orderData);
        $orderId = (int) $this->orderModel->getInsertID();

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
            ]),
            'ip_address'      => $data['ip_address'] ?? null,
            'created_at'      => date('Y-m-d H:i:s'),
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new RuntimeException('Gagal membuat transaksi di basis data.');
        }

        $orderData['id'] = $orderId;
        return $orderData;
    }

    /**
     * Transition order status through the state machine.
     * Enforces row locking (FOR UPDATE) inside a database transaction.
     *
     * @param int|string $orderId
     * @param string $newStatus Target status
     * @param string $source Transition source ('checkout', 'webhook_midtrans', 'job_fulfillment', 'admin', 'cron')
     * @param array|null $payload Optional diagnostic details to log
     * @param string|null $ipAddress Client or source IP
     * @return array Updated order record
     * @throws InvalidOrderStateException|RuntimeException
     */
    public function transition($orderId, string $newStatus, string $source, ?array $payload = null, ?string $ipAddress = null): array
    {
        $db = Database::connect();
        $db->transStart();

        // Row lock using FOR UPDATE to prevent race conditions from concurrent webhooks/requests
        $order = $db->table('orders')
            ->where('id', (int) $orderId)
            ->set('id', (int) $orderId) // keep builder state
            ->getWhere([], 1, 0)
            ->getRowArray();

        // Re-fetch with raw query FOR UPDATE if supported
        $query = $db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [(int) $orderId]);
        $order = $query->getRowArray();

        if ($order === null) {
            $db->transRollback();
            throw new RuntimeException('Pesanan tidak ditemukan.');
        }

        $currentStatus = (string) $order['status'];

        // If status is identical and not a repeatable status, return early
        if ($currentStatus === $newStatus && $newStatus !== 'PROCESSING') {
            $db->transComplete();
            return $order;
        }

        // Verify state machine rules
        $allowed = $this->allowedTransitions[$currentStatus] ?? [];
        if (!in_array($newStatus, $allowed, true)) {
            $db->transRollback();
            throw new InvalidOrderStateException(
                sprintf('Transisi status tidak sah: [%s] -> [%s] untuk invoice [%s].', $currentStatus, $newStatus, $order['invoice_no'])
            );
        }

        // Prepare updates
        $updates = [
            'status'     => $newStatus,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($newStatus === 'PAID' && empty($order['paid_at'])) {
            $updates['paid_at'] = date('Y-m-d H:i:s');
        }

        if (in_array($newStatus, ['SUCCESS', 'REFUNDED'], true) && empty($order['completed_at'])) {
            $updates['completed_at'] = date('Y-m-d H:i:s');
        }

        $db->table('orders')->where('id', (int) $orderId)->update($updates);

        // Record status log
        $this->statusLogModel->insert([
            'order_id'        => (int) $orderId,
            'previous_status' => $currentStatus,
            'new_status'      => $newStatus,
            'source'          => $source,
            'payload'         => $payload !== null ? json_encode($payload) : null,
            'ip_address'      => $ipAddress,
            'created_at'      => date('Y-m-d H:i:s'),
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new RuntimeException('Gagal memperbarui transisi status order.');
        }

        return array_merge($order, $updates);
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

        // 3. Contact match (normalize phone: remove +, spaces, dashes, convert leading 08 to 628)
        if ($contact !== null) {
            $normalizedGiven = preg_replace('/[^0-9]/', '', $contact) ?? '';
            $normalizedOrder = preg_replace('/[^0-9]/', '', (string) $order['contact']) ?? '';

            if ($normalizedGiven !== '' && $normalizedOrder !== '') {
                // If both are emails
                if (filter_var($contact, FILTER_VALIDATE_EMAIL) && strcasecmp($contact, (string) $order['contact']) === 0) {
                    return true;
                }
                // If phone numbers match suffix
                if (substr($normalizedGiven, -8) === substr($normalizedOrder, -8)) {
                    return true;
                }
            }
        }

        return false;
    }
}
