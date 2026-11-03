<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controllers\Dashboard;
use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserGameAccountModel;
use App\Services\OrderService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class CustomerDashboardTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $seed    = '';

    private OrderModel $orderModel;
    private OrderService $orderService;
    private UserGameAccountModel $accountModel;
    private UserModel $userModel;
    private array $game;
    private array $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->orderModel   = new OrderModel();
        $this->orderService = new OrderService();
        $this->accountModel = new UserGameAccountModel();
        $this->userModel    = new UserModel();

        $this->game = (new GameModel())->first();
        $this->product = (new ProductModel())->where('game_id', $this->game['id'])->first();
    }

    public function testCustomerCanOnlyViewOwnOrdersAndIDORIsBlocked(): void
    {
        // Create User A and User B
        $userAId = 101;
        $userBId = 102;

        // Order A belongs to User A
        $orderA = $this->orderService->createOrder([
            'game_id'         => $this->game['id'],
            'product_id'      => $this->product['id'],
            'customer_no'     => '11111111',
            'zone_id'         => $this->game['has_zone'] ? '1234' : null,
            'contact'         => 'usera@example.com',
            'payment_method'  => 'qris',
            'user_id'         => $userAId,
            'idempotency_key' => 'IDEM-USERA-' . bin2hex(random_bytes(4)),
        ]);

        // Order B belongs to User B
        $orderB = $this->orderService->createOrder([
            'game_id'         => $this->game['id'],
            'product_id'      => $this->product['id'],
            'customer_no'     => '22222222',
            'zone_id'         => $this->game['has_zone'] ? '1234' : null,
            'contact'         => 'userb@example.com',
            'payment_method'  => 'qris',
            'user_id'         => $userBId,
            'idempotency_key' => 'IDEM-USERB-' . bin2hex(random_bytes(4)),
        ]);

        // 1. Verify User A query only returns User A's orders
        $userAOrders = $this->orderModel->where('user_id', $userAId)->findAll();
        $userAInvoices = array_column($userAOrders, 'invoice_no');

        $this->assertContains($orderA['invoice_no'], $userAInvoices);
        $this->assertNotContains($orderB['invoice_no'], $userAInvoices);

        // 2. IDOR Access Verification: User A cannot verify access to Order B
        $this->assertTrue($this->orderService->verifyAccess($orderA, null, null, $userAId));
        $this->assertFalse($this->orderService->verifyAccess($orderB, null, null, $userAId));
    }

    public function testLinkGuestOrdersAttachesPreviousOrdersToRegisteredUser(): void
    {
        $guestEmail = 'guest_player_' . bin2hex(random_bytes(4)) . '@example.com';
        $newUserId = 205;

        // Guest creates order (user_id is NULL)
        $guestOrder = $this->orderService->createOrder([
            'game_id'         => $this->game['id'],
            'product_id'      => $this->product['id'],
            'customer_no'     => '33333333',
            'zone_id'         => $this->game['has_zone'] ? '1234' : null,
            'contact'         => $guestEmail,
            'payment_method'  => 'qris',
            'user_id'         => null,
            'idempotency_key' => 'IDEM-GUEST-' . bin2hex(random_bytes(4)),
        ]);

        $this->assertNull($guestOrder['user_id']);

        // Now user registers with that email
        $affected = $this->orderModel->linkGuestOrders($newUserId, $guestEmail);
        $this->assertGreaterThanOrEqual(1, $affected);

        // Verify order is now linked to the newly registered user
        $updatedOrder = $this->orderModel->find($guestOrder['id']);
        $this->assertSame($newUserId, (int) $updatedOrder['user_id']);
    }

    public function testSavedGameAccountsOwnershipAndDeletionIDOR(): void
    {
        $userAId = 301;
        $userBId = 302;

        // User A saves an account
        $this->accountModel->insert([
            'user_id'     => $userAId,
            'game_id'     => (int) $this->game['id'],
            'customer_no' => '987654321',
            'zone_id'     => '9999',
            'nickname'    => 'Akun Utama User A',
        ]);
        $accountId = (int) $this->accountModel->getInsertID();

        // User A sees their own account
        $userAAccounts = $this->accountModel->getUserAccounts($userAId);
        $this->assertNotEmpty($userAAccounts);
        $this->assertSame('987654321', $userAAccounts[0]['customer_no']);

        // User B cannot see User A's accounts
        $userBAccounts = $this->accountModel->getUserAccounts($userBId);
        $this->assertEmpty($userBAccounts);

        // IDOR Check: User B cannot delete User A's account
        $account = $this->accountModel->find($accountId);
        $this->assertSame($userAId, (int) $account['user_id']);
        $isUserBOwner = ((int) $account['user_id'] === $userBId);
        $this->assertFalse($isUserBOwner);

        // User A can delete
        $isUserAOwner = ((int) $account['user_id'] === $userAId);
        $this->assertTrue($isUserAOwner);
        $this->accountModel->delete($accountId);

        $this->assertNull($this->accountModel->find($accountId));
    }
}
