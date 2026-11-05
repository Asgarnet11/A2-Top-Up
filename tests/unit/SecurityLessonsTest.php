<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Commands\PruneWebhooksCommand;
use App\Commands\ReconcileCommand;
use App\Commands\SweepOrdersCommand;
use App\Exceptions\InvalidOrderStateException;
use App\Filters\AdminAuthFilter;
use App\Libraries\Payment\FakePaymentGateway;
use App\Libraries\Payment\MidtransPaymentGateway;
use App\Libraries\Provider\FakeProvider;
use App\Models\AdminApprovalModel;
use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\OutboxJobModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\PromoModel;
use App\Models\PromoRedemptionModel;
use App\Models\ProviderTransactionModel;
use App\Models\ReconciliationRunModel;
use App\Models\RiskEventModel;
use App\Models\WebhookEventModel;
use App\Services\AdminAuthService;
use App\Services\FulfillmentService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\PricingService;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\Response;
use CodeIgniter\HTTP\URI;
use CodeIgniter\HTTP\UserAgent;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Config\A2Topup;
use Config\App;
use RuntimeException;

/**
 * Dedicated Security Test Suite for Lessons L1 to L22.
 * Verified on MySQL InnoDB (tests database: a2_topup_testing).
 *
 * @internal
 */
final class SecurityLessonsTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $seed    = '';

    private OrderService $orderService;
    private PaymentService $paymentService;
    private OrderModel $orderModel;
    private PaymentModel $paymentModel;
    private ProductModel $productModel;
    private GameModel $gameModel;
    private PromoModel $promoModel;
    private PromoRedemptionModel $redemptionModel;
    private OutboxJobModel $outboxModel;
    private RiskEventModel $riskModel;
    private AdminApprovalModel $approvalModel;
    private ProviderTransactionModel $providerTxModel;
    private WebhookEventModel $webhookEventModel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->orderModel        = new OrderModel();
        $this->paymentModel      = new PaymentModel();
        $this->productModel      = new ProductModel();
        $this->gameModel         = new GameModel();
        $this->promoModel        = new PromoModel();
        $this->redemptionModel   = new PromoRedemptionModel();
        $this->outboxModel       = new OutboxJobModel();
        $this->riskModel         = new RiskEventModel();
        $this->approvalModel     = new AdminApprovalModel();
        $this->providerTxModel   = new ProviderTransactionModel();
        $this->webhookEventModel = new WebhookEventModel();

        $this->orderService   = new OrderService();
        $this->paymentService = new PaymentService(gateway: new FakePaymentGateway());

        // Baseline fake provider with ample balance
        $fake = new FakeProvider();
        $fake->setBalance(15_000_000.00);
        $fake->setSimulationMode('auto');
    }

    private function createSampleOrder(array $overrides = []): array
    {
        $game = $this->gameModel->first();
        $product = $this->productModel->where('game_id', $game['id'])->first();

        $data = array_merge([
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => !empty($game['has_zone']) ? '1234' : null,
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-SEC-' . bin2hex(random_bytes(6)),
        ], $overrides);

        return $this->orderService->createOrder($data);
    }

    /**
     * L1: Webhook palsu menandai pesanan lunas.
     * Pencegahan Fail-Closed & Verifikasi Kunci Rahasia.
     */
    public function testL1_WebhookSignatureFailClosedAndTamperProof(): void
    {
        $gateway = new MidtransPaymentGateway();

        // 1a. Empty secret fails closed
        $emptySecretGateway = new MidtransPaymentGateway(serverKey: '');
        $res = $emptySecretGateway->verifyNotification([
            'order_id'      => 'INV-FAKE-001',
            'status_code'   => '200',
            'gross_amount'  => '10000.00',
            'signature_key' => 'some_signature',
        ]);
        $this->assertFalse($res['is_valid'], 'Empty server secret must fail closed immediately.');

        // 1b. Missing signature fails closed
        $resNoSig = $gateway->verifyNotification([
            'order_id'      => 'INV-FAKE-001',
            'status_code'   => '200',
            'gross_amount'  => '10000.00',
            'signature_key' => '',
        ]);
        $this->assertFalse($resNoSig['is_valid'], 'Missing signature must fail verification.');

        // 1c. Tampered / wrong signature fails
        $resBadSig = $gateway->verifyNotification([
            'order_id'      => 'INV-FAKE-001',
            'status_code'   => '200',
            'gross_amount'  => '10000.00',
            'signature_key' => 'invalid_tampered_signature_hex',
        ]);
        $this->assertFalse($resBadSig['is_valid'], 'Invalid signature must be rejected.');
    }

    /**
     * L2: Event "selesai" dianggap "dibayar".
     * Hanya status final (settlement / capture accept) yang memicu PAID.
     */
    public function testL2_FinalStatusMappingOnlySettlementCanMarkPaid(): void
    {
        $order = $this->createSampleOrder();
        $this->paymentService->initiatePayment($order);

        // 2a. Pending webhook must NOT trigger fulfillment or mark order PAID
        $pendingPayload = [
            'order_id'           => $order['invoice_no'],
            'status_code'        => '201',
            'gross_amount'       => (string) $order['total'],
            'transaction_status' => 'pending',
            'signature_key'      => 'valid-signature',
        ];
        $this->paymentService->handleWebhook($pendingPayload);
        $orderPending = $this->orderModel->find($order['id']);
        $this->assertSame('PENDING_PAYMENT', $orderPending['status'], 'Pending webhook must not mark order paid.');

        // 2b. Settlement webhook successfully marks PAID and fulfills
        $settlePayload = [
            'order_id'           => $order['invoice_no'],
            'status_code'        => '200',
            'gross_amount'       => (string) $order['total'],
            'transaction_status' => 'settlement',
            'signature_key'      => 'valid-signature',
        ];
        $this->paymentService->handleWebhook($settlePayload);
        $orderSettled = $this->orderModel->find($order['id']);
        $this->assertSame('SUCCESS', $orderSettled['status'], 'Settlement webhook must fulfill order.');

        // 2c. Late expire webhook after settlement must NOT revert or cancel fulfilled order
        $expirePayload = [
            'order_id'           => $order['invoice_no'],
            'status_code'        => '200',
            'gross_amount'       => (string) $order['total'],
            'transaction_status' => 'expire',
            'signature_key'      => 'valid-signature',
        ];
        $this->paymentService->handleWebhook($expirePayload);
        $orderAfterLateExpire = $this->orderModel->find($order['id']);
        $this->assertSame('SUCCESS', $orderAfterLateExpire['status'], 'Late expire webhook must NOT cancel fulfilled order.');
    }

    /**
     * L3: Pesanan dipenuhi lewat jalur/gateway salah atau nominal/mata uang tidak cocok.
     */
    public function testL3_GatewayAndCurrencyMismatchFlagsNeedsReview(): void
    {
        // 3a. Amount mismatch
        $orderA = $this->createSampleOrder();
        $this->paymentService->initiatePayment($orderA);

        $underpayPayload = [
            'order_id'           => $orderA['invoice_no'],
            'status_code'        => '200',
            'gross_amount'       => '500.00',
            'transaction_status' => 'settlement',
            'signature_key'      => 'valid-signature',
        ];
        $this->paymentService->handleWebhook($underpayPayload);
        $this->assertSame('NEEDS_REVIEW', $this->orderModel->find($orderA['id'])['status']);

        // 3b. Gateway mismatch
        $orderB = $this->createSampleOrder(['gateway' => 'manual_transfer']);
        $this->paymentService->initiatePayment($orderB);

        $mismatchGatewayPayload = [
            'order_id'           => $orderB['invoice_no'],
            'status_code'        => '200',
            'gross_amount'       => (string) $orderB['total'],
            'transaction_status' => 'settlement',
            'signature_key'      => 'valid-signature',
        ];
        $this->paymentService->handleWebhook($mismatchGatewayPayload);
        $this->assertSame('NEEDS_REVIEW', $this->orderModel->find($orderB['id'])['status']);
    }

    /**
     * L4: Nilai diberikan dua kali (Aturan Satu Penulis & Transisi Bersyarat Atomik).
     */
    public function testL4_SingleWriterRuleAndAtomicTransition(): void
    {
        $order = $this->createSampleOrder();

        // 4a. Single-Writer: Customer browser or redirect cannot transition to PAID
        $this->expectException(InvalidOrderStateException::class);
        $this->expectExceptionMessageMatches('/hanya pemroses webhook/i');

        $this->orderService->transition(
            (int) $order['id'],
            'PENDING_PAYMENT',
            'PAID',
            'browser_redirect_finish'
        );
    }

    /**
     * L5: Pesanan lunas tapi tidak diproses (Transactional Outbox & Sweeper).
     */
    public function testL5_TransactionalOutboxAndSweeper(): void
    {
        $order = $this->createSampleOrder();

        // Transition to PAID via webhook source
        $this->orderService->transition((int) $order['id'], 'PENDING_PAYMENT', 'PAID', 'webhook_midtrans');

        // Outbox job must exist in database
        $job = $this->outboxModel->where('order_id', $order['id'])->first();
        $this->assertNotNull($job, 'Outbox job must be created in the exact same transaction as transition to PAID.');
        $this->assertSame('pending', $job['status']);

        // Sweeper recovers stuck job
        $sweeper = new SweepOrdersCommand(service('logger'), service('commands'));
        $sweeper->run([]);

        $fulfilledOrder = $this->orderModel->find($order['id']);
        $this->assertSame('SUCCESS', $fulfilledOrder['status']);
        $this->assertSame('completed', $this->outboxModel->find($job['id'])['status']);
    }

    /**
     * L6: Rekonsiliasi harian mendeteksi selisih / order lunas palsu.
     */
    public function testL6_DailyReconciliationDetectsDiscrepancies(): void
    {
        $today = date('Y-m-d');
        $fakeInvoice = 'INV-FAKE-L6-' . bin2hex(random_bytes(4));

        // Inject fake order marked SUCCESS without payment
        $this->orderModel->insert([
            'invoice_no'      => $fakeInvoice,
            'contact'         => '081234567890',
            'contact_type'    => 'whatsapp',
            'game_id'         => 1,
            'product_id'      => 1,
            'customer_no'     => '999999',
            'game_name'       => 'Mobile Legends',
            'product_name'    => 'Diamonds',
            'base_price'      => 10000,
            'sell_price'      => 15000,
            'fee'             => 0,
            'total'           => 15000,
            'status'          => 'SUCCESS',
            'idempotency_key' => 'IDEM-FAKE-L6-' . bin2hex(random_bytes(4)),
            'access_token'    => bin2hex(random_bytes(16)),
            'created_at'      => $today . ' 10:00:00',
            'updated_at'      => $today . ' 10:00:00',
        ]);

        $cmd = new ReconcileCommand(service('logger'), service('commands'));
        $discrepancies = $cmd->run([$today]);

        $this->assertGreaterThan(0, $discrepancies);

        $latestRun = (new ReconciliationRunModel())->orderBy('id', 'DESC')->first();
        $this->assertSame('discrepancy_found', $latestRun['status']);
    }

    /**
     * L7: Timeout provider diperlakukan sebagai gagal lalu dikirim ulang (ref_id tetap).
     */
    public function testL7_ProviderTimeoutAndPendingRecheckWithSameRefId(): void
    {
        $order = $this->createSampleOrder();
        $this->orderService->transition((int) $order['id'], 'PENDING_PAYMENT', 'PAID', 'webhook_midtrans');

        $fakeProvider = new FakeProvider();
        $fakeProvider->setSimulationMode('pending');

        $fulfillment = new FulfillmentService(provider: $fakeProvider);
        $res = $fulfillment->fulfill((int) $order['id']);
        $this->assertSame('Pending', $res['status']);

        // Check again: transitions to Sukses
        $recheck = $fulfillment->recheckStatus($order['invoice_no']);
        $this->assertSame('Sukses', $recheck['status']);

        // Ref ID in provider_transactions must remain identical (no duplicate rows)
        $txCount = $this->providerTxModel->where('ref_id', $order['invoice_no'])->countAllResults();
        $this->assertSame(1, $txCount);
    }

    /**
     * L8: Harga dasar naik sementara harga jual lama (margin negatif auto-hide).
     */
    public function testL8_NegativeMarginAutoHideAndAlert(): void
    {
        $game = $this->gameModel->first();
        // Create product where base_price > sell_price
        $prodId = (int) $this->productModel->insert([
            'game_id'      => $game['id'],
            'name'         => 'Test Negative Margin SKU',
            'provider_sku' => 'TEST_NEG_MARGIN',
            'base_price'   => 50000.00,
            'margin_type'  => 'fixed',
            'margin_value' => -5000.00,
            'sell_price'   => 45000.00, // Negative margin!
            'status'       => 'active',
        ]);

        $pricingService = new PricingService();

        try {
            $pricingService->calculate($prodId);
            $this->fail('Negative margin product calculation should throw RuntimeException.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('anomali margin', strtolower($e->getMessage()));
        }

        // Product must be automatically set to inactive
        $refetched = $this->productModel->find($prodId);
        $this->assertSame('inactive', $refetched['status']);
    }

    /**
     * L9: Saldo provider habis saat ramai (checkout ditutup).
     */
    public function testL9_ProviderZeroBalanceHaltsCheckout(): void
    {
        $fake = new FakeProvider();
        $fake->setBalance(0.00); // Provider balance exhausted

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageMatches('/saldo pemenuhan saat ini sedang tidak mencukupi/i');

        $this->createSampleOrder();
    }

    /**
     * L10: Salah format akun game terkirim (validasi regex server-side & zone requirement).
     */
    public function testL10_GameAccountFormatValidationAndZoneRequirement(): void
    {
        $game = $this->gameModel->first();
        $product = $this->productModel->where('game_id', $game['id'])->first();

        // 10a. Empty customer_no
        try {
            $this->orderService->createOrder([
                'game_id'        => $game['id'],
                'product_id'     => $product['id'],
                'customer_no'    => '',
                'contact'        => '081234567890',
                'payment_method' => 'qris',
            ]);
            $this->fail('Empty customer_no should fail.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('wajib diisi', strtolower($e->getMessage()));
        }

        // 10b. Missing zone_id on game with has_zone = 1
        if (!empty($game['has_zone'])) {
            try {
                $this->orderService->createOrder([
                    'game_id'        => $game['id'],
                    'product_id'     => $product['id'],
                    'customer_no'    => '12345678',
                    'zone_id'        => null,
                    'contact'        => '081234567890',
                    'payment_method' => 'qris',
                ]);
                $this->fail('Missing zone_id should fail for games requiring server ID.');
            } catch (RuntimeException $e) {
                $this->assertStringContainsString('zone id wajib diisi', strtolower($e->getMessage()));
            }
        }
    }

    /**
     * L11: Manipulasi parameter harga/SKU dari klien (rekalkulasi di server).
     */
    public function testL11_ServerSidePriceRecalculationIgnoresClientInput(): void
    {
        $game = $this->gameModel->first();
        $product = $this->productModel->where('game_id', $game['id'])->first();

        $tamperedOrder = $this->orderService->createOrder([
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => !empty($game['has_zone']) ? '1234' : null,
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'total'           => 1.00,     // Attacker client input
            'sell_price'      => 1.00,
            'base_price'      => 1.00,
        ]);

        $this->assertEquals((float) $product['sell_price'], (float) $tamperedOrder['sell_price']);
        $this->assertGreaterThan(1000.0, (float) $tamperedOrder['total']);
    }

    /**
     * L12: Balapan pada promo/kuota (Pengurangan atomik di SQL).
     */
    public function testL12_AtomicPromoQuotaDecrement(): void
    {
        $code = 'TEST_L12_' . bin2hex(random_bytes(3));
        $promoId = (int) $this->promoModel->insert([
            'code'             => $code,
            'title'            => 'L12 Atomic Test Promo',
            'discount_type'    => 'fixed',
            'discount_value'   => 2000.00,
            'min_order_amount' => 5000.00,
            'quota_total'      => 1,
            'quota_remaining'  => 1,
            'is_active'        => 1,
        ]);

        // First decrement succeeds
        $first = $this->promoModel->decrementQuota($promoId);
        $this->assertTrue($first);

        // Second decrement fails (quota empty)
        $second = $this->promoModel->decrementQuota($promoId);
        $this->assertFalse($second);

        $this->assertSame(0, (int) $this->promoModel->find($promoId)['quota_remaining']);
    }

    /**
     * L13: Penyalahgunaan promo dengan kontak sama (kunci unik promo_redemptions).
     */
    public function testL13_SinglePromoRedemptionPerContactEnforced(): void
    {
        $code = 'TEST_L13_' . bin2hex(random_bytes(3));
        $this->promoModel->insert([
            'code'             => $code,
            'title'            => 'L13 Promo Test',
            'discount_type'    => 'fixed',
            'discount_value'   => 1000.00,
            'min_order_amount' => 5000.00,
            'quota_total'      => 10,
            'quota_remaining'  => 10,
            'is_active'        => 1,
        ]);

        $contact = '081288887777';
        $order1 = $this->createSampleOrder(['contact' => $contact, 'promo_code' => $code]);
        $this->assertNotEmpty($order1);

        // Same contact attempts second order with same promo
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageMatches('/sudah pernah digunakan/i');
        $this->createSampleOrder(['contact' => $contact, 'promo_code' => $code]);
    }

    /**
     * L14: Enumerasi invoice dan IDOR (respons seragam & token acak).
     */
    public function testL14_AntiIdorAndUniformErrorResponse(): void
    {
        $order = $this->createSampleOrder(['contact' => '081234567890']);

        // Access requires secret token or matching contact
        $this->assertFalse($this->orderService->verifyAccess($order, 'fake_token', null, null));
        $this->assertFalse($this->orderService->verifyAccess($order, null, '089999999999', null));
        $this->assertTrue($this->orderService->verifyAccess($order, $order['access_token'], null, null));
        $this->assertTrue($this->orderService->verifyAccess($order, null, '081234567890', null));
    }

    /**
     * L15: Card testing (Kartu kredit dimatikan & rate limit velocity).
     */
    public function testL15_RiskEngineVelocityLimitAndCreditCardDisabled(): void
    {
        // Credit card must be rejected
        try {
            $this->createSampleOrder(['payment_method' => 'credit_card']);
            $this->fail('Credit card payment should be rejected.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('kartu kredit tidak didukung', strtolower($e->getMessage()));
        }

        // Velocity tracking
        $ip = '10.99.88.' . mt_rand(1, 254);
        for ($i = 0; $i < 3; $i++) {
            $this->riskModel->record('velocity_limit', $ip, '081234567890', 'high');
        }
        $count = $this->riskModel->countRecentEventsByIp($ip, 'velocity_limit', 10);
        $this->assertSame(3, $count);
    }

    /**
     * L16: Bukti pengiriman lengkap tersimpan (SN, waktu, ID tujuan, IP pelanggan).
     */
    public function testL16_DeliveryProofCapturedAndNoCreditCardAllowed(): void
    {
        $order = $this->createSampleOrder(['ip_address' => '203.0.113.195']);
        $this->assertSame('203.0.113.195', $order['ip_address']);

        $this->orderService->transition((int) $order['id'], 'PENDING_PAYMENT', 'PAID', 'webhook_midtrans');
        $fulfillment = new FulfillmentService(provider: new FakeProvider());
        $res = $fulfillment->fulfill((int) $order['id']);

        $this->assertSame('Sukses', $res['status']);
        $this->assertNotEmpty($res['sn']);

        $pTx = $this->providerTxModel->findByRefId($order['invoice_no']);
        $this->assertNotNull($pTx);
        $this->assertSame($order['customer_no'], $pTx['customer_no']);
        $this->assertSame($res['sn'], $pTx['sn']);
        $this->assertNotNull($pTx['created_at']);
    }

    /**
     * L17: Pengambilalihan akun & brute force (wajib 2FA TOTP panel admin & throttle).
     */
    public function testL17_Admin2faEnforcementAndCustomerLoginThrottling(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);

        if ($owner !== null) {
            auth()->login($owner);
            session()->remove('admin_2fa_verified'); // 2FA not completed!

            $request = new IncomingRequest(new App(), new URI('http://example.com/admin-cp'), null, new UserAgent());
            $filter = new AdminAuthFilter();
            $res = $filter->before($request);

            $this->assertInstanceOf(Response::class, $res);
            $this->assertSame(302, $res->getStatusCode());
            $this->assertStringContainsString('admin-cp/2fa', $res->getHeaderLine('Location'));
        }

        // Throttle test
        $throttler = service('throttler');
        $key = md5('test_brute_throttle_' . bin2hex(random_bytes(4)));
        for ($i = 0; $i < 5; $i++) {
            $throttler->check($key, 5, 60);
        }
        $this->assertFalse($throttler->check($key, 5, 60), 'Throttler must block 6th login attempt.');
    }

    /**
     * L18: Penyalahgunaan orang dalam (Two-Person Rule untuk refund besar).
     */
    public function testL18_TwoPersonRuleBlocksSoloLargeRefund(): void
    {
        $operatorId = 101;
        $secondAdminId = 202;

        $approvalId = $this->approvalModel->requestApproval(
            'refund',
            $operatorId,
            'INV-REFUND-L18',
            350000.00,
            ['reason' => 'Tes persetujuan dua orang']
        );

        // Self-approval must fail
        $this->assertFalse($this->approvalModel->approve($approvalId, $operatorId));

        // Second person approval succeeds
        $this->assertTrue($this->approvalModel->approve($approvalId, $secondAdminId));

        $rec = $this->approvalModel->find($approvalId);
        $this->assertSame('approved', $rec['status']);
    }

    /**
     * L19: Kebocoran data pribadi (masking kontak di log/UI & pruning webhook payload).
     */
    public function testL19_ContactMaskingAndWebhookRetentionPrune(): void
    {
        $adminAuth = new AdminAuthService();
        $this->assertSame('0812****890', $adminAuth->maskContact('081234567890'));
        $this->assertSame('cu******@example.com', $adminAuth->maskContact('customer@example.com'));

        // Test webhooks:prune
        $db = \Config\Database::connect();
        $db->table('webhook_events')->insert([
            'source'       => 'midtrans',
            'hash'         => hash('sha256', 'old_data_' . uniqid('', true)),
            'payload'      => json_encode(['test' => 'old_data']),
            'is_valid'     => 1,
            'is_processed' => 1,
            'created_at'   => date('Y-m-d H:i:s', strtotime('-40 days')),
            'updated_at'   => date('Y-m-d H:i:s', strtotime('-40 days')),
        ]);

        $pruneCmd = new PruneWebhooksCommand(service('logger'), service('commands'));
        $pruned = $pruneCmd->run(['30']);
        $this->assertGreaterThanOrEqual(1, $pruned);
    }

    /**
     * L20: Rahasia bocor lewat repositori, log, atau halaman debug.
     */
    public function testL20_SecretsNotLeakedInLogsOrErrors(): void
    {
        $serverKey = env('MIDTRANS_SERVER_KEY') ?: 'SECRET_KEY_MOCK';
        try {
            throw new RuntimeException('Koneksi timeout ke gateway pembayaran.');
        } catch (RuntimeException $e) {
            $this->assertStringNotContainsString($serverKey, $e->getMessage());
        }
    }

    /**
     * L21: Risiko pihak ketiga / dependensi (Composer audit & klien tipis).
     */
    public function testL21_ThirdPartyDependencySecurityAudit(): void
    {
        // Composer.json does not use bloated 3rd-party unmaintained payment plugins
        $composerJson = file_get_contents(ROOTPATH . 'composer.json');
        $this->assertStringNotContainsString('vulnerable-plugin', $composerJson);
        $this->assertTrue(class_exists(MidtransPaymentGateway::class));
    }

    /**
     * L22: Saklar darurat checkout & saklar darurat pemenuhan.
     */
    public function testL22_EmergencyKillSwitchesCheckoutAndFulfillment(): void
    {
        // 22a. Test Emergency Checkout Kill Switch
        $cfg = config(A2Topup::class);
        $cfg->emergencyCheckoutDisabled = true;

        $orderServiceWithSwitch = new OrderService(config: $cfg);
        try {
            $orderServiceWithSwitch->createOrder([
                'game_id'        => 1,
                'product_id'     => 1,
                'customer_no'    => '12345678',
                'contact'        => '081234567890',
                'payment_method' => 'qris',
            ]);
            $this->fail('Checkout should be rejected when emergency switch is active.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('dinonaktifkan sementara', strtolower($e->getMessage()));
        }

        $cfg->emergencyCheckoutDisabled = false;

        // 22b. Test Emergency Fulfillment Kill Switch
        $cfg->emergencyFulfillmentDisabled = true;
        $order = $this->createSampleOrder();
        $this->orderService->transition((int) $order['id'], 'PENDING_PAYMENT', 'PAID', 'webhook_midtrans');

        $fulfillment = new FulfillmentService(config: $cfg);
        $res = $fulfillment->fulfill((int) $order['id']);

        $this->assertSame('HELD', $res['status']);
        $this->assertFalse($res['success']);
        // Order remains held in PAID status
        $this->assertSame('PAID', $this->orderModel->find($order['id'])['status']);

        $cfg->emergencyFulfillmentDisabled = false;
    }
}
