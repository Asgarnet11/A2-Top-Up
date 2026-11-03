<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Filters\RateLimitFilter;
use App\Libraries\Payment\FakePaymentGateway;
use App\Libraries\Payment\MidtransPaymentGateway;
use App\Libraries\Provider\DigiflazzProvider;
use App\Libraries\Provider\FakeProvider;
use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\ProductModel;
use App\Models\WebhookEventModel;
use App\Services\CatalogService;
use App\Services\FulfillmentService;
use App\Services\OrderService;
use App\Services\PaymentService;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\URI;
use CodeIgniter\HTTP\UserAgent;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * Security Hardening Automated Test Suite conforming to docs/SECURITY.md
 * and Fase 6 requirements (PROMPT.md).
 *
 * @internal
 */
final class SecurityHardeningTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $seed    = '';

    private OrderService $orderService;
    private OrderModel $orderModel;
    private GameModel $gameModel;
    private ProductModel $productModel;
    private PaymentService $paymentService;
    private FulfillmentService $fulfillmentService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->orderService       = new OrderService();
        $this->orderModel         = new OrderModel();
        $this->gameModel          = new GameModel();
        $this->productModel       = new ProductModel();
        $this->paymentService     = new PaymentService(gateway: new FakePaymentGateway());
        $this->fulfillmentService = new FulfillmentService(provider: new FakeProvider());
    }

    /**
     * 1. Price Manipulation Test (DevTools tampering).
     * Submitting tampered client prices in order creation must be completely ignored.
     * The server calculates exact price and fees from the database.
     */
    public function testPriceManipulationIsIgnored(): void
    {
        $game = $this->gameModel->first();
        $product = $this->productModel->where('game_id', $game['id'])->first();

        $tamperedInput = [
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '987654321',
            'zone_id'         => $game['has_zone'] ? '5678' : null,
            'contact'         => '081299998888',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-TAMPER-' . bin2hex(random_bytes(6)),
            // Malicious price injection from browser DevTools:
            'price'           => 100,
            'sell_price'      => 100,
            'total'           => 100,
            'amount'          => 100,
            'fee'             => 0,
        ];

        $order = $this->orderService->createOrder($tamperedInput);

        // Price MUST NOT be Rp 100! It must match DB product sell_price
        $this->assertNotEquals(100.00, (float) $order['sell_price']);
        $this->assertNotEquals(100.00, (float) $order['total']);
        $this->assertEquals((float) $product['sell_price'], (float) $order['sell_price']);
        $this->assertGreaterThan(1000, (float) $order['total']);
    }

    /**
     * 2. Fake Webhook Test.
     * Webhooks with forged or invalid signatures must be rejected (HTTP 400).
     */
    public function testFakeWebhookSignaturesRejected(): void
    {
        $game = $this->gameModel->first();
        $product = $this->productModel->where('game_id', $game['id'])->first();
        $order = $this->orderService->createOrder([
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => '1234',
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-FAKE-WH-' . bin2hex(random_bytes(6)),
        ]);

        // A. Forged Midtrans Webhook (Fake signature)
        $midtransGateway = new MidtransPaymentGateway(serverKey: 'SECRET_KEY_PROD_123');
        $midtransPaymentService = new PaymentService(gateway: $midtransGateway);

        $fakeMidtransPayload = [
            'order_id'           => $order['invoice_no'],
            'status_code'        => '200',
            'gross_amount'       => (string) $order['total'],
            'transaction_status' => 'settlement',
            'signature_key'      => 'ATTACKER_FORGED_SIGNATURE_INVALID_KEY',
        ];

        $result = $midtransPaymentService->handleWebhook($fakeMidtransPayload, json_encode($fakeMidtransPayload), '1.2.3.4');
        $this->assertEquals(400, $result['status']);
        $this->assertEquals('error', $result['body']['status']);

        // B. Forged Digiflazz Webhook
        $digiflazzProvider = new DigiflazzProvider();
        $fakeDigiPayload = json_encode([
            'data' => [
                'ref_id'         => $order['invoice_no'],
                'status'         => 'Sukses',
                'buyer_sku_code' => $product['provider_sku'],
                'customer_no'    => '12345678',
                'message'        => 'Topup berhasil',
                'rc'             => '00',
                'sn'             => 'FORGED-SN-999',
            ],
        ]);

        $isValid = $digiflazzProvider->verifyWebhook($fakeDigiPayload, 'sha1=FORGED_SIGNATURE_HMAC');
        $this->assertFalse($isValid);
    }

    /**
     * 3. Webhook Replay & Duplicate Event Test.
     * An identical webhook payload must be acknowledged with HTTP 200 but NOT fulfilled twice.
     */
    public function testWebhookReplayDoesNotDuplicateFulfillment(): void
    {
        $game = $this->gameModel->first();
        $product = $this->productModel->where('game_id', $game['id'])->first();
        $order = $this->orderService->createOrder([
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => '1234',
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-REPLAY-' . bin2hex(random_bytes(6)),
        ]);

        $this->paymentService->initiatePayment($order);

        $payload = [
            'order_id'           => $order['invoice_no'],
            'status_code'        => '200',
            'gross_amount'       => (string) $order['total'],
            'transaction_status' => 'settlement',
            'signature_key'      => 'fake_signature_valid',
        ];
        $rawJson = json_encode($payload);

        // First delivery: processes successfully
        $firstResult = $this->paymentService->handleWebhook($payload, $rawJson, '127.0.0.1');
        $this->assertEquals(200, $firstResult['status']);

        // Order is transitioned to PAID or successfully fulfilled
        $updatedOrder = $this->orderModel->find($order['id']);
        $this->assertContains($updatedOrder['status'], ['PAID', 'SUCCESS']);

        // Check provider transactions count after first webhook
        $providerTxModel = new \App\Models\ProviderTransactionModel();
        $initialTxCount = $providerTxModel->where('order_id', $order['id'])->countAllResults();

        // Second delivery (Replay attack / duplicate delivery)
        $secondResult = $this->paymentService->handleWebhook($payload, $rawJson, '127.0.0.1');
        $this->assertEquals(200, $secondResult['status']);
        $this->assertStringContainsString('Duplicate', $secondResult['body']['message']);

        // Provider transactions MUST NOT increase after replay!
        $afterReplayTxCount = $providerTxModel->where('order_id', $order['id'])->countAllResults();
        $this->assertEquals($initialTxCount, $afterReplayTxCount, 'Replay webhook must not trigger duplicate fulfillment transactions.');

        // Check webhook event record count for this hash
        $eventHash = hash('sha256', $rawJson);
        $eventModel = new WebhookEventModel();
        $events = $eventModel->where('hash', $eventHash)->findAll();
        $this->assertCount(1, $events);
        $this->assertEquals(1, (int) $events[0]['is_processed']);
    }

    /**
     * 4. Double Order / Race Condition Test (Idempotency Key).
     * Multiple rapid clicks with the same idempotency key return the identical order.
     */
    public function testDoubleOrderRaceConditionIdempotencyKey(): void
    {
        $game = $this->gameModel->first();
        $product = $this->productModel->where('game_id', $game['id'])->first();
        $sharedKey = 'IDEM-DOUBLE-CLICK-' . bin2hex(random_bytes(8));

        $orderInput = [
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => '1234',
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => $sharedKey,
        ];

        // Click 1
        $order1 = $this->orderService->createOrder($orderInput);

        // Click 2 (Simulated race condition with identical key)
        $order2 = $this->orderService->createOrder($orderInput);

        $this->assertEquals($order1['id'], $order2['id']);
        $this->assertEquals($order1['invoice_no'], $order2['invoice_no']);

        // Verify only 1 order exists in database for this key
        $count = $this->orderModel->where('idempotency_key', $sharedKey)->countAllResults();
        $this->assertEquals(1, $count);
    }

    /**
     * 5. IDOR (Insecure Direct Object Reference) Protection Test.
     * Customers and guests cannot access orders they do not own.
     */
    public function testIdorOrderAccessProtection(): void
    {
        $game = $this->gameModel->first();
        $product = $this->productModel->where('game_id', $game['id'])->first();

        // Order owned by User 101
        $userOrder = $this->orderService->createOrder([
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => '1234',
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'user_id'         => 101,
            'idempotency_key' => 'IDEM-IDOR-USER-' . bin2hex(random_bytes(6)),
        ]);

        // A. Another logged-in user (User 202) attempts to access User 101's order
        $canUser202Access = $this->orderService->verifyAccess($userOrder, userId: 202);
        $this->assertFalse($canUser202Access, 'User 202 must NOT access User 101 order.');

        // Owner (User 101) CAN access
        $canUser101Access = $this->orderService->verifyAccess($userOrder, userId: 101);
        $this->assertTrue($canUser101Access);

        // B. Guest order access requires valid access_token OR matching contact
        $guestOrder = $this->orderService->createOrder([
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '87654321',
            'zone_id'         => '1234',
            'contact'         => '081987654321',
            'payment_method'  => 'qris',
            'user_id'         => null,
            'idempotency_key' => 'IDEM-IDOR-GUEST-' . bin2hex(random_bytes(6)),
        ]);

        // Bad token
        $badTokenAccess = $this->orderService->verifyAccess($guestOrder, token: 'INVALID_TOKEN_123');
        $this->assertFalse($badTokenAccess);

        // Bad contact
        $badContactAccess = $this->orderService->verifyAccess($guestOrder, contact: '081111111111');
        $this->assertFalse($badContactAccess);

        // Correct token
        $goodTokenAccess = $this->orderService->verifyAccess($guestOrder, token: $guestOrder['access_token']);
        $this->assertTrue($goodTokenAccess);

        // Correct contact
        $goodContactAccess = $this->orderService->verifyAccess($guestOrder, contact: '081987654321');
        $this->assertTrue($goodContactAccess);
    }

    /**
     * 6. SQL Injection and XSS Resilience Test.
     * Verify inputs containing malicious SQL statements and script tags are safely handled.
     */
    public function testSqlInjectionAndXssResilience(): void
    {
        $catalogService = new CatalogService();

        // A. SQL Injection attempts in search catalog
        $sqliPayloads = [
            "' OR 1=1 --",
            "'; DROP TABLE orders; --",
            "admin'--",
            "1 UNION SELECT 1,2,3,4,5,6,7,8,9,10 --",
        ];

        foreach ($sqliPayloads as $payload) {
            $results = $catalogService->getCatalog(search: $payload);
            $this->assertIsArray($results);
            // Must not throw DB exception and database table still exists
            $this->assertGreaterThanOrEqual(0, $this->orderModel->countAllResults());
        }

        // B. XSS payload handling
        $xssCustomerNo = '<script>alert("XSS")</script>';
        $escaped = esc($xssCustomerNo);
        $this->assertStringNotContainsString('<script>', $escaped);
        $this->assertStringContainsString('&lt;script&gt;', $escaped);
    }

    /**
     * 7. Rate Limiter Enforcement Test.
     * Verify RateLimitFilter returns 429 Too Many Requests after threshold.
     */
    public function testRateLimitFilterBlocksExcessiveRequests(): void
    {
        $filter = new RateLimitFilter();

        $appConfig = config('App');
        $uri = new URI('https://a2-topup.test/order');
        $userAgent = new UserAgent();

        $request = new IncomingRequest(
            $appConfig,
            $uri,
            null,
            $userAgent
        );

        // Simulate 3 requests allowed with capacity: 3, seconds: 60
        $arguments = ['3', '60'];

        $res1 = $filter->before($request, $arguments);
        $this->assertNull($res1, 'Request 1 should be allowed.');

        $res2 = $filter->before($request, $arguments);
        $this->assertNull($res2, 'Request 2 should be allowed.');

        $res3 = $filter->before($request, $arguments);
        $this->assertNull($res3, 'Request 3 should be allowed.');

        // 4th request exceeds capacity of 3
        $res4 = $filter->before($request, $arguments);
        $this->assertNotNull($res4, 'Request 4 should be throttled.');
        $this->assertEquals(429, $res4->getStatusCode());
        $this->assertTrue($res4->hasHeader('Retry-After'));
    }
}
