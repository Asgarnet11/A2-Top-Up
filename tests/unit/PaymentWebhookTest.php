<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Libraries\Payment\FakePaymentGateway;
use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Services\OrderService;
use App\Services\PaymentService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class PaymentWebhookTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $seed    = '';

    private PaymentService $paymentService;
    private OrderService $orderService;
    private OrderModel $orderModel;
    private array $testOrder;

    protected function setUp(): void
    {
        parent::setUp();
        $this->orderService   = new OrderService();
        $this->orderModel     = new OrderModel();
        $this->paymentService = new PaymentService(gateway: new FakePaymentGateway());

        $game = (new GameModel())->first();
        $product = (new ProductModel())->where('game_id', $game['id'])->first();

        $this->testOrder = $this->orderService->createOrder([
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => $game['has_zone'] ? '1234' : null,
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-WEBHOOK-' . bin2hex(random_bytes(6)),
        ]);

        $this->paymentService->initiatePayment($this->testOrder);
    }

    public function testWebhookWithInvalidSignatureIsRejected(): void
    {
        $payload = [
            'order_id'           => $this->testOrder['invoice_no'],
            'status_code'        => '200',
            'gross_amount'       => (string) $this->testOrder['total'],
            'transaction_status' => 'settlement',
            'signature_key'      => 'invalid-signature', // explicitly triggers invalid signature in fake
        ];

        $response = $this->paymentService->handleWebhook($payload, json_encode($payload), '127.0.0.1');

        $this->assertSame(400, $response['status']);
        $this->assertSame('error', $response['body']['status']);

        // Verify order status unchanged (still PENDING_PAYMENT)
        $order = $this->orderModel->find($this->testOrder['id']);
        $this->assertSame('PENDING_PAYMENT', $order['status']);
    }

    public function testAmountMismatchFlagsOrderAsNeedsReviewAndDoesNotFulfill(): void
    {
        $payload = [
            'order_id'           => $this->testOrder['invoice_no'],
            'status_code'        => '200',
            'gross_amount'       => '500.00', // Severe underpayment (expected total is much higher)
            'transaction_status' => 'settlement',
            'signature_key'      => 'valid-signature',
        ];

        $response = $this->paymentService->handleWebhook($payload, json_encode($payload), '127.0.0.1');

        $this->assertSame(200, $response['status']);
        $this->assertStringContainsString('flagged for review', (string) $response['body']['message']);

        // Verify order transitioned to NEEDS_REVIEW
        $order = $this->orderModel->find($this->testOrder['id']);
        $this->assertSame('NEEDS_REVIEW', $order['status']);
    }

    public function testValidWebhookDispatchedAndDuplicateWebhookIsIdempotent(): void
    {
        $payload = [
            'order_id'           => $this->testOrder['invoice_no'],
            'status_code'        => '200',
            'gross_amount'       => (string) $this->testOrder['total'],
            'transaction_status' => 'settlement',
            'signature_key'      => 'valid-signature',
        ];
        $rawJson = json_encode($payload);

        // 1st webhook call: processes order to PAID
        $firstRes = $this->paymentService->handleWebhook($payload, $rawJson, '127.0.0.1');
        $this->assertSame(200, $firstRes['status']);

        $orderAfterFirst = $this->orderModel->find($this->testOrder['id']);
        // Order is at least PAID (or PROCESSING/SUCCESS if fulfillment executed)
        $this->assertContains($orderAfterFirst['status'], ['PAID', 'PROCESSING', 'SUCCESS']);

        // 2nd webhook call with IDENTICAL payload: should be handled idempotently
        $secondRes = $this->paymentService->handleWebhook($payload, $rawJson, '127.0.0.1');
        $this->assertSame(200, $secondRes['status']);
        $this->assertStringContainsString('Duplicate webhook event ignored', (string) ($secondRes['body']['message'] ?? ''));
    }

    public function testWebhookHandlesFormUrlencodedPayloadWithoutJsonError(): void
    {
        $payload = [
            'order_id'           => $this->testOrder['invoice_no'],
            'status_code'        => '200',
            'gross_amount'       => (string) $this->testOrder['total'],
            'transaction_status' => 'settlement',
            'signature_key'      => 'valid-signature',
        ];

        // Simulate form urlencoded rawBody (not valid JSON, e.g. from browser HTML form post)
        $rawFormUrlencoded = http_build_query($payload);

        // When passed non-JSON string, handleWebhook must convert to valid JSON rather than throwing SQL error #3140
        $res = $this->paymentService->handleWebhook($payload, $rawFormUrlencoded, '127.0.0.1');
        $this->assertSame(200, $res['status']);
    }

    public function testPaymentSimulatorControllerRendersAndProcesses(): void
    {
        $controller = new \App\Controllers\PaymentSimulator();
        $controller->initController(service('request'), service('response'), service('logger'));

        // Test GET show
        $html = $controller->show($this->testOrder['invoice_no']);
        $this->assertIsString($html);
        $this->assertStringContainsString($this->testOrder['invoice_no'], $html);
        $this->assertStringContainsString('Simulasi Pembayaran', $html);

        // Test POST process (pay)
        $resp = $controller->process($this->testOrder['invoice_no']);
        $this->assertInstanceOf(\CodeIgniter\HTTP\ResponseInterface::class, $resp);

        $order = $this->orderModel->find($this->testOrder['id']);
        $this->assertContains($order['status'], ['PAID', 'PROCESSING', 'SUCCESS']);
    }
}
