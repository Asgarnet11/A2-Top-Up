<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Libraries\Payment\FakePaymentGateway;
use App\Libraries\Provider\FakeProvider;
use App\Models\AdminApprovalModel;
use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\WebhookEventModel;
use App\Services\FulfillmentService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\PricingService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use RuntimeException;

/**
 * Regression tests for the 12 bugs uncovered during deep system audit.
 *
 * @internal
 */
final class BugAuditRegressionTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $seed    = '';

    public function testOrderVerifyAccessSupportsEmailWithoutDigitsAndBlocksPhoneBypass(): void
    {
        $orderService = new OrderService();

        $emailOrder = [
            'id'           => 999,
            'user_id'      => null,
            'access_token' => 'secret-token-123',
            'contact'      => 'budi@gmail.com',
        ];

        $this->assertTrue($orderService->verifyAccess($emailOrder, null, 'budi@gmail.com', null));
        $this->assertTrue($orderService->verifyAccess($emailOrder, null, 'BUDI@GMAIL.COM', null));
        $this->assertFalse($orderService->verifyAccess($emailOrder, null, 'other@gmail.com', null));

        $digitEmailOrder = [
            'id'           => 1000,
            'user_id'      => null,
            'access_token' => 'secret-token-456',
            'contact'      => 'user12345678@gmail.com',
        ];
        // Phone number sharing trailing 8 digits must NOT bypass email verification
        $this->assertFalse($orderService->verifyAccess($digitEmailOrder, null, '081212345678', null));

        $phoneOrder = [
            'id'           => 1001,
            'user_id'      => null,
            'access_token' => 'secret-token-789',
            'contact'      => '081234567890',
        ];
        $this->assertTrue($orderService->verifyAccess($phoneOrder, null, '+62 812-3456-7890', null));
        $this->assertFalse($orderService->verifyAccess($phoneOrder, null, '1234', null));
    }

    public function testPricingServiceCalculatesPaymentMethodFeeConsistently(): void
    {
        $productModel = $this->createMock(ProductModel::class);
        $productModel->method('find')->willReturn([
            'id'           => 10,
            'name'         => 'Test Item',
            'base_price'   => '90000.00',
            'margin_type'  => 'fixed',
            'margin_value' => '10000.00',
            'sell_price'   => '100000.00',
            'status'       => 'active',
        ]);

        $pricing = new PricingService($productModel);

        $qris = $pricing->calculate(10, 'qris');
        $this->assertSame(700.0, $qris['fee']);
        $this->assertSame(100700.0, $qris['total']);

        $dana = $pricing->calculate(10, 'dana');
        $this->assertSame(1500.0, $dana['fee']);
        $this->assertSame(101500.0, $dana['total']);

        $bca = $pricing->calculate(10, 'bca_va');
        $this->assertSame(2500.0, $bca['fee']);
        $this->assertSame(102500.0, $bca['total']);
    }

    public function testOrderServiceEnforcesGameRulesRegexOnServer(): void
    {
        $gameModel = new GameModel();
        $game = $gameModel->where('rules_regex !=', '')->first();
        if (! $game) {
            $this->markTestSkipped('No game with rules_regex found.');
        }

        $productModel = new ProductModel();
        $product = $productModel->where('game_id', $game['id'])->where('status', 'active')->first();
        if (! $product) {
            $this->markTestSkipped('No active product found.');
        }

        $orderService = new OrderService();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Format User ID game tidak valid');

        $orderService->createOrder([
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => 'INVALID@@@USER',
            'zone_id'         => ! empty($game['has_zone']) ? '1234' : null,
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-REGEX-' . bin2hex(random_bytes(4)),
        ]);
    }

    public function testDuplicateUnprocessedWebhookHashDoesNotCrash(): void
    {
        $paymentService = new PaymentService(gateway: new FakePaymentGateway());
        $webhookModel   = new WebhookEventModel();

        $payload = [
            'order_id'           => 'INV-NONEXISTENT-' . bin2hex(random_bytes(4)),
            'status_code'        => '200',
            'gross_amount'       => '20000',
            'transaction_status' => 'settlement',
            'signature_key'      => 'valid-signature',
        ];
        $rawJson = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $hash    = hash('sha256', $rawJson);

        // Pre-insert an unprocessed event with the same hash
        $webhookModel->insert([
            'source'       => 'midtrans',
            'event_type'   => 'settlement',
            'payload'      => $rawJson,
            'signature'    => 'valid-signature',
            'is_valid'     => 1,
            'is_processed' => 0,
            'hash'         => $hash,
            'ip_address'   => '127.0.0.1',
        ]);

        // Must not throw DatabaseException: Duplicate entry
        $res = $paymentService->handleWebhook($payload, $rawJson, '127.0.0.1');
        $this->assertSame(404, $res['status']);
    }

    public function testFulfillmentCallbackTransitionsPaidOrderViaProcessingToSuccess(): void
    {
        $gameModel    = new GameModel();
        $productModel = new ProductModel();
        $orderModel   = new OrderModel();
        $orderService = new OrderService();

        $game    = $gameModel->where('status', 'active')->first();
        $product = $productModel->where('game_id', $game['id'])->where('status', 'active')->first();

        $order = $orderService->createOrder([
            'game_id'         => $game['id'],
            'product_id'      => $product['id'],
            'customer_no'     => '12345678',
            'zone_id'         => ! empty($game['has_zone']) ? '1234' : null,
            'contact'         => '081234567890',
            'payment_method'  => 'qris',
            'idempotency_key' => 'IDEM-CB-' . bin2hex(random_bytes(4)),
        ]);

        // Move to PAID (before job transitions to PROCESSING)
        $orderService->transition((int) $order['id'], 'PAID', 'webhook_midtrans');

        $fulfillment = new FulfillmentService(provider: new FakeProvider());
        $res = $fulfillment->handleWebhookCallback([
            'ref_id'  => $order['invoice_no'],
            'status'  => 'Sukses',
            'sn'      => 'SN-TEST-999',
            'message' => 'Sukses',
        ]);

        $this->assertTrue($res['success']);
        $updated = $orderModel->find((int) $order['id']);
        $this->assertSame('SUCCESS', $updated['status']);
    }

    public function testAdminApprovalEnforcesTwoPersonRule(): void
    {
        $approvalModel = new AdminApprovalModel();
        $id = $approvalModel->requestApproval('refund', 1, 'INV-APPROVAL-TEST', 350000.00, ['reason' => 'Test']);

        // Requester cannot approve their own request
        $this->assertFalse($approvalModel->approve($id, 1));

        // Second admin can approve
        $this->assertTrue($approvalModel->approve($id, 2));
        $row = $approvalModel->find($id);
        $this->assertSame('approved', $row['status']);
    }

    public function testDynamicRobotsTxtAndSitemapUseConfiguredBaseUrl(): void
    {
        $sitemap = new \App\Controllers\Sitemap();
        $sitemap->initController(
            service('request'),
            service('response'),
            service('logger')
        );

        $robotsResp = $sitemap->robots();
        $this->assertSame(200, $robotsResp->getStatusCode());
        $body = $robotsResp->getBody();
        $this->assertStringContainsString('Disallow: /admin-cp/', $body);
        $this->assertStringContainsString('Disallow: /order/', $body);
        $this->assertStringContainsString('Sitemap: ' . base_url('sitemap.xml'), $body);

        $xmlResp = $sitemap->index();
        $this->assertSame(200, $xmlResp->getStatusCode());
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $xmlResp->getBody());
    }
}
