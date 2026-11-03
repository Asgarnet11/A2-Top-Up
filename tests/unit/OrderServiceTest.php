<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Services\OrderService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class OrderServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $seed    = '';

    private OrderService $orderService;
    private OrderModel $orderModel;
    private GameModel $gameModel;
    private ProductModel $productModel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->orderService = new OrderService();
        $this->orderModel   = new OrderModel();
        $this->gameModel    = new GameModel();
        $this->productModel = new ProductModel();
    }

    public function testDoubleClickIdempotencyKeyPreventsDuplicateOrders(): void
    {
        $game = $this->gameModel->first();
        $product = $this->productModel->where('game_id', $game['id'])->first();

        $idempotencyKey = 'IDEM-TEST-' . bin2hex(random_bytes(8));

        $orderData = [
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => $game['has_zone'] ? '1234' : null,
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => $idempotencyKey,
        ];

        // 1st submission
        $firstOrder = $this->orderService->createOrder($orderData);
        $this->assertNotEmpty($firstOrder['id']);
        $this->assertNotEmpty($firstOrder['invoice_no']);
        $this->assertSame('PENDING_PAYMENT', $firstOrder['status']);

        // 2nd submission (Double click with identical idempotency_key)
        $secondOrder = $this->orderService->createOrder($orderData);

        // Must return the exact same existing order record without creating a second one
        $this->assertSame((int) $firstOrder['id'], (int) $secondOrder['id']);
        $this->assertSame((string) $firstOrder['invoice_no'], (string) $secondOrder['invoice_no']);
        $this->assertSame((string) $firstOrder['idempotency_key'], (string) $secondOrder['idempotency_key']);

        // Check DB count for this idempotency key
        $count = $this->orderModel->where('idempotency_key', $idempotencyKey)->countAllResults();
        $this->assertSame(1, $count);
    }

    public function testVerifyAccessProtectsAgainstOrderEnumeration(): void
    {
        $order = [
            'id'           => 99,
            'invoice_no'   => 'INV20261103ABCDEF',
            'user_id'      => 5,
            'contact'      => '081299998888',
            'access_token' => 'secret-access-token-12345',
        ];

        // Valid owner user ID
        $this->assertTrue($this->orderService->verifyAccess($order, null, null, 5));

        // Unauthorized user ID
        $this->assertFalse($this->orderService->verifyAccess($order, null, null, 999));

        // Valid secret token
        $this->assertTrue($this->orderService->verifyAccess($order, 'secret-access-token-12345', null, null));

        // Invalid token
        $this->assertFalse($this->orderService->verifyAccess($order, 'wrong-token', null, null));

        // Valid contact
        $this->assertTrue($this->orderService->verifyAccess($order, null, '081299998888', null));

        // Invalid contact
        $this->assertFalse($this->orderService->verifyAccess($order, null, '085511112222', null));
    }

    public function testEmergencyCheckoutSwitchBlocksOrderCreation(): void
    {
        $config = new \Config\A2Topup();
        $config->emergencyCheckoutDisabled = true;

        $service = new OrderService(config: $config);

        $game = $this->gameModel->first();
        $product = $this->productModel->where('game_id', $game['id'])->first();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Layanan transaksi saat ini sedang dinonaktifkan');

        $service->createOrder([
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => '1234',
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-EMERGENCY-' . bin2hex(random_bytes(4)),
        ]);
    }
}
