<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Exceptions\InvalidOrderStateException;
use App\Models\GameModel;
use App\Models\OrderStatusLogModel;
use App\Models\ProductModel;
use App\Services\OrderService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class OrderStateMachineTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $seed    = '';

    private OrderService $orderService;
    private OrderStatusLogModel $statusLogModel;
    private array $testOrder;

    protected function setUp(): void
    {
        parent::setUp();
        $this->orderService   = new OrderService();
        $this->statusLogModel = new OrderStatusLogModel();

        $game = (new GameModel())->first();
        $product = (new ProductModel())->where('game_id', $game['id'])->first();

        $this->testOrder = $this->orderService->createOrder([
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => $game['has_zone'] ? '1234' : null,
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-STATEMACHINE-' . bin2hex(random_bytes(6)),
        ]);
    }

    public function testValidStateTransitionsAndLogs(): void
    {
        $orderId = (int) $this->testOrder['id'];
        $this->assertSame('PENDING_PAYMENT', $this->testOrder['status']);

        // 1. PENDING_PAYMENT -> PAID
        $paidOrder = $this->orderService->transition($orderId, 'PAID', 'test');
        $this->assertSame('PAID', $paidOrder['status']);

        // 2. PAID -> PROCESSING
        $processingOrder = $this->orderService->transition($orderId, 'PROCESSING', 'test');
        $this->assertSame('PROCESSING', $processingOrder['status']);

        // 3. PROCESSING -> SUCCESS
        $successOrder = $this->orderService->transition($orderId, 'SUCCESS', 'test', ['sn' => 'SN-12345']);
        $this->assertSame('SUCCESS', $successOrder['status']);

        // Verify logs created for each step
        $logs = $this->statusLogModel->getLogsForOrder($orderId);
        $this->assertGreaterThanOrEqual(4, count($logs)); // checkout + PAID + PROCESSING + SUCCESS
    }

    public function testIllegalDirectTransitionFromPendingToSuccessThrowsException(): void
    {
        $orderId = (int) $this->testOrder['id'];

        $this->expectException(InvalidOrderStateException::class);
        $this->expectExceptionMessage('Transisi status tidak sah: [PENDING_PAYMENT] -> [SUCCESS]');

        $this->orderService->transition($orderId, 'SUCCESS', 'test_attack');
    }

    public function testIllegalTransitionFromPaidToRefundedThrowsException(): void
    {
        $orderId = (int) $this->testOrder['id'];

        // Move to PAID first
        $this->orderService->transition($orderId, 'PAID', 'test');

        $this->expectException(InvalidOrderStateException::class);
        $this->expectExceptionMessage('Transisi status tidak sah: [PAID] -> [REFUNDED]');

        $this->orderService->transition($orderId, 'REFUNDED', 'test_attack');
    }

    public function testTerminalStateSuccessCannotTransitionFurther(): void
    {
        $orderId = (int) $this->testOrder['id'];

        $this->orderService->transition($orderId, 'PAID', 'test');
        $this->orderService->transition($orderId, 'PROCESSING', 'test');
        $this->orderService->transition($orderId, 'SUCCESS', 'test');

        $this->expectException(InvalidOrderStateException::class);
        $this->expectExceptionMessage('Transisi status tidak sah: [SUCCESS] -> [PROCESSING]');

        $this->orderService->transition($orderId, 'PROCESSING', 'test_attack');
    }
}
