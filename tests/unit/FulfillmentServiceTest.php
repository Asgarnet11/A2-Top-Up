<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Libraries\Provider\FakeProvider;
use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\ProviderTransactionModel;
use App\Services\FulfillmentService;
use App\Services\OrderService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class FulfillmentServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $seed    = '';

    private OrderService $orderService;
    private OrderModel $orderModel;
    private ProviderTransactionModel $providerTxModel;
    private array $game;
    private array $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->orderService    = new OrderService();
        $this->orderModel      = new OrderModel();
        $this->providerTxModel = new ProviderTransactionModel();

        $this->game = (new GameModel())->first();
        $this->product = (new ProductModel())->where('game_id', $this->game['id'])->first();
    }

    public function testProviderScenarioSuccess(): void
    {
        $order = $this->orderService->createOrder([
            'game_id'         => $this->game['id'],
            'product_id'      => $this->product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => $this->game['has_zone'] ? '1234' : null,
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-FULFILL-SUCC-' . bin2hex(random_bytes(6)),
        ]);

        // Move to PAID first
        $this->orderService->transition((int) $order['id'], 'PAID', 'test');

        $fakeProvider = (new FakeProvider())->setSimulationMode('success');
        $service = new FulfillmentService(provider: $fakeProvider);

        $result = $service->fulfill((int) $order['id']);

        $this->assertTrue($result['success']);
        $this->assertSame('Sukses', $result['status']);
        $this->assertNotEmpty($result['sn']);

        $updatedOrder = $this->orderModel->find($order['id']);
        $this->assertSame('SUCCESS', $updatedOrder['status']);
        $this->assertNotEmpty($updatedOrder['completed_at']);

        // Check provider transaction
        $tx = $this->providerTxModel->findByRefId($order['invoice_no']);
        $this->assertNotNull($tx);
        $this->assertSame('Sukses', $tx['status']);
    }

    public function testProviderScenarioPendingThenSuccess(): void
    {
        $order = $this->orderService->createOrder([
            'game_id'         => $this->game['id'],
            'product_id'      => $this->product['id'],
            'customer_no'     => '88888888', // triggers pending in FakeProvider
            'zone_id'         => $this->game['has_zone'] ? '1234' : null,
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-FULFILL-PEND-' . bin2hex(random_bytes(6)),
        ]);

        // Move to PAID
        $this->orderService->transition((int) $order['id'], 'PAID', 'test');

        $fakeProvider = (new FakeProvider())->setSimulationMode('pending');
        $service = new FulfillmentService(provider: $fakeProvider);

        // 1. Initial fulfill returns Pending
        $result = $service->fulfill((int) $order['id']);
        $this->assertSame('Pending', $result['status']);

        $pendingOrder = $this->orderModel->find($order['id']);
        $this->assertSame('PROCESSING', $pendingOrder['status']);

        // 2. Scheduled recheckStatus finds that status resolved to Sukses
        $recheckResult = $service->recheckStatus($order['invoice_no']);
        $this->assertSame('Sukses', $recheckResult['status']);

        $resolvedOrder = $this->orderModel->find($order['id']);
        $this->assertSame('SUCCESS', $resolvedOrder['status']);
    }

    public function testProviderScenarioFailureTransitionsToFailedProviderAndRefundPending(): void
    {
        $order = $this->orderService->createOrder([
            'game_id'         => $this->game['id'],
            'product_id'      => $this->product['id'],
            'customer_no'     => '99999999', // triggers fail in FakeProvider
            'zone_id'         => $this->game['has_zone'] ? '1234' : null,
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-FULFILL-FAIL-' . bin2hex(random_bytes(6)),
        ]);

        // Move to PAID
        $this->orderService->transition((int) $order['id'], 'PAID', 'test');

        $fakeProvider = (new FakeProvider())->setSimulationMode('fail');
        $service = new FulfillmentService(provider: $fakeProvider);

        $result = $service->fulfill((int) $order['id']);
        $this->assertFalse($result['success']);
        $this->assertSame('Gagal', $result['status']);

        // Order should be marked REFUND_PENDING automatically for customer protection
        $failedOrder = $this->orderModel->find($order['id']);
        $this->assertSame('REFUND_PENDING', $failedOrder['status']);
    }

    public function testEmergencyFulfillmentSwitchHoldsOrderInPaidState(): void
    {
        $order = $this->orderService->createOrder([
            'game_id'         => $this->game['id'],
            'product_id'      => $this->product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => '1234',
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-FULFILL-EMERGENCY-' . bin2hex(random_bytes(4)),
        ]);

        $this->orderService->transition((int) $order['id'], 'PAID', 'test');

        $config = new \Config\A2Topup();
        $config->emergencyFulfillmentDisabled = true;

        $service = new FulfillmentService(config: $config);
        $result = $service->fulfill((int) $order['id']);

        $this->assertFalse($result['success']);
        $this->assertSame('HELD', $result['status']);

        // Order remains in PAID state without calling provider
        $heldOrder = $this->orderModel->find($order['id']);
        $this->assertSame('PAID', $heldOrder['status']);
    }
}
