<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controllers\Admin\CatalogController;
use App\Controllers\Admin\ReportController;
use App\Controllers\Admin\SettingController;
use App\Models\AuditLogModel;
use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Services\AuditLogService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

class AdminCatalogMarginGuardAndAuditTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $migrateOnce = false;
    protected $refresh = false;
    protected $seed = '';

    protected GameModel $gameModel;
    protected ProductModel $productModel;
    protected AuditLogModel $auditLogModel;
    protected AuditLogService $auditLogService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->gameModel = new GameModel();
        $this->productModel = new ProductModel();
        $this->auditLogModel = new AuditLogModel();
        $this->auditLogService = new AuditLogService();
    }

    public function testGameCreationAndEditingWithAuditLogs(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        auth()->logout();
        session()->destroy();
        auth()->login($owner);

        $slug = 'game-test-' . bin2hex(random_bytes(4));

        $dataCreate = [
            'name'             => 'Test Game RPG',
            'slug'             => $slug,
            'category'         => 'RPG',
            'developer'        => 'Test Dev',
            'publisher'        => 'Test Pub',
            'user_id_label'    => 'Player ID',
            'has_zone_id'      => '1',
            'zone_label'       => 'Server ID',
            'validation_regex' => '^[0-9]{6,10}$',
            'instructions'     => 'Masukkan Player ID dan Server ID',
            'status'           => 'active',
            'is_popular'       => '1',
            'sort_order'       => '99',
            'icon'             => 'https://example.com/icon.png',
            'poster'           => 'https://example.com/poster.png',
        ];

        // 1. Create Game
        service('request')->setGlobal('request', $dataCreate);
        service('request')->setGlobal('post', $dataCreate);

        $controller = new CatalogController();
        $controller->initController(service('request'), service('response'), service('logger'));

        $controller->storeGame();

        $game = $this->gameModel->where('slug', $slug)->first();
        $this->assertNotNull($game);
        $this->assertSame('Test Game RPG', $game['name']);

        // Verify audit log for creation
        $auditCreate = $this->auditLogModel->where('action', 'game.create')
            ->where('entity_id', (string) $game['id'])
            ->first();
        $this->assertNotNull($auditCreate);

        // 2. Update Game
        $dataUpdate = [
            'name'             => 'Test Game RPG Updated',
            'slug'             => $slug,
            'category'         => 'MMORPG',
            'developer'        => 'Test Dev',
            'publisher'        => 'Test Pub',
            'user_id_label'    => 'Player ID',
            'has_zone_id'      => '1',
            'zone_label'       => 'Server ID',
            'validation_regex' => '^[0-9]{6,10}$',
            'instructions'     => 'Masukkan Player ID dan Server ID',
            'status'           => 'active',
            'is_popular'       => '1',
            'sort_order'       => '99',
            'icon'             => 'https://example.com/icon.png',
            'poster'           => 'https://example.com/poster.png',
        ];

        service('request')->setGlobal('request', $dataUpdate);
        service('request')->setGlobal('post', $dataUpdate);

        $controller->initController(service('request'), service('response'), service('logger'));
        $controller->updateGame((int) $game['id']);

        $gameUpdated = $this->gameModel->find($game['id']);
        $this->assertSame('Test Game RPG Updated', $gameUpdated['name']);
        $this->assertSame('MMORPG', $gameUpdated['category']);

        // Verify audit log for update
        $auditUpdate = $this->auditLogModel->where('action', 'game.update')
            ->where('entity_id', (string) $game['id'])
            ->first();
        $this->assertNotNull($auditUpdate);
    }

    public function testProductCreationNormalPositiveMargin(): void
    {
        $game = $this->gameModel->first();
        $this->assertNotNull($game);

        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        auth()->logout();
        session()->destroy();
        auth()->login($owner);

        $sku = 'TEST_' . bin2hex(random_bytes(4));

        // Base price 50,000 with 10% margin -> Sell price 55,000
        $data = [
            'name'         => '100 Gems Test',
            'provider_sku' => $sku,
            'base_price'   => '50000',
            'margin_type'  => 'percentage',
            'margin_value' => '10',
            'status'       => 'active',
            'is_promo'     => '0',
        ];

        service('request')->setGlobal('request', $data);
        service('request')->setGlobal('post', $data);

        $controller = new CatalogController();
        $controller->initController(service('request'), service('response'), service('logger'));

        $controller->storeProduct((int) $game['id']);

        $product = $this->productModel->where('provider_sku', $sku)->first();
        $this->assertNotNull($product);
        $this->assertEquals(50000.00, (float) $product['base_price']);
        $this->assertEquals(55000.00, (float) $product['sell_price']);
        $this->assertSame('active', $product['status']);
    }

    public function testMarginGuardAutoHidesNegativeMarginProduct(): void
    {
        $game = $this->gameModel->first();
        $this->assertNotNull($game);

        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        auth()->logout();
        session()->destroy();
        auth()->login($owner);

        $sku = 'NEG_' . bin2hex(random_bytes(4));

        // Attempting to set negative margin: base price 100,000 with -20,000 margin -> sell price 80,000 (anomali)
        $data = [
            'name'         => 'Dangerous Negative Margin Item',
            'provider_sku' => $sku,
            'base_price'   => '100000',
            'margin_type'  => 'fixed',
            'margin_value' => '-20000',
            'status'       => 'active', // Requested as active
            'is_promo'     => '0',
        ];

        service('request')->setGlobal('request', $data);
        service('request')->setGlobal('post', $data);

        $controller = new CatalogController();
        $controller->initController(service('request'), service('response'), service('logger'));

        $controller->storeProduct((int) $game['id']);

        $product = $this->productModel->where('provider_sku', $sku)->first();
        $this->assertNotNull($product);

        // MARGIN GUARD VERIFICATION:
        // Status must be automatically overridden to 'inactive' to prevent losing money!
        $this->assertSame('inactive', $product['status']);

        // Security alert log must be created
        $alertLog = $this->auditLogModel->where('action', 'alert.negative_margin')->orderBy('id', 'DESC')->first();
        $this->assertNotNull($alertLog);
        $this->assertStringContainsString('forced_inactive', $alertLog['new_values']);
    }

    public function testFinancialReportAndCsvExport(): void
    {
        $orderModel = new OrderModel();
        $invoice = 'INV-REPORT-' . time();

        $orderModel->insert([
            'invoice_no'       => $invoice,
            'access_token'     => bin2hex(random_bytes(16)),
            'idempotency_key'  => bin2hex(random_bytes(16)),
            'user_id'          => 1,
            'game_id'          => 1,
            'product_id'       => 1,
            'game_name'        => 'Mobile Legends: Bang Bang',
            'product_name'     => '86 Diamonds',
            'customer_no'      => '12345678',
            'contact'          => '08123456789',
            'contact_type'     => 'whatsapp',
            'payment_method'   => 'qris',
            'base_price'       => 15000,
            'sell_price'       => 18000,
            'fee'              => 0,
            'total'            => 18000,
            'status'           => 'SUCCESS',
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        auth()->logout();
        session()->destroy();
        auth()->login($owner);

        $reportController = new ReportController();
        $reportController->initController(service('request'), service('response'), service('logger'));

        // Test CSV export response
        $response = $reportController->exportCsv();
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('text/csv; charset=UTF-8', $response->getHeaderLine('Content-Type'));
        $this->assertStringContainsString('laporan-omzet-', $response->getHeaderLine('Content-Disposition'));

        $csvBody = $response->getBody();
        $this->assertStringContainsString('Tanggal,Invoice,Game', $csvBody);
        $this->assertStringContainsString($invoice, $csvBody);
        $this->assertStringContainsString('15000.00', $csvBody);
        $this->assertStringContainsString('18000.00', $csvBody);
        $this->assertStringContainsString('3000.00', $csvBody); // Margin
    }

    public function testSystemSettingsEmergencySwitchesWithPassword(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        auth()->logout();
        session()->destroy();
        auth()->login($owner);

        $controller = new SettingController();

        // 1. Test with WRONG password
        service('request')->setGlobal('post', [
            'emergency_checkout_disabled'    => '1',
            'emergency_fulfillment_disabled' => '1',
            'low_balance_threshold'          => 750000,
            'confirm_password'               => 'WrongPassword!',
        ]);
        $controller->initController(service('request'), service('response'), service('logger'));
        $controller->update();

        // Rejection audit log
        $rejectLog = $this->auditLogModel->where('action', 'settings.update_rejected_bad_password')->first();
        $this->assertNotNull($rejectLog);

        // 2. Test with CORRECT password
        service('request')->setGlobal('post', [
            'emergency_checkout_disabled'    => '1',
            'emergency_fulfillment_disabled' => '1',
            'low_balance_threshold'          => 750000,
            'confirm_password'               => 'OwnerPassword123!',
        ]);
        $controller->initController(service('request'), service('response'), service('logger'));
        $controller->update();

        // Setting must be successfully persisted in settings table
        $this->assertTrue((bool) setting('A2Topup.emergencyCheckoutDisabled'));
        $this->assertTrue((bool) setting('A2Topup.emergencyFulfillmentDisabled'));
        $this->assertEquals(750000.00, (float) setting('A2Topup.lowBalanceThreshold'));

        // Success audit log
        $successLog = $this->auditLogModel->where('action', 'settings.update')->first();
        $this->assertNotNull($successLog);

        // Reset settings
        setting('A2Topup.emergencyCheckoutDisabled', false);
        setting('A2Topup.emergencyFulfillmentDisabled', false);
    }

    public function testAuditLogServiceDetailsAndSearch(): void
    {
        $logId = $this->auditLogService->log(
            'test.action.custom',
            'product',
            '999',
            ['price' => 10000],
            ['price' => 12000],
            1
        );

        $this->assertGreaterThan(0, $logId);

        $saved = $this->auditLogModel->find($logId);
        $this->assertSame('test.action.custom', $saved['action']);
        $this->assertSame('product', $saved['entity_type']);
        $this->assertSame('999', $saved['entity_id']);
        $this->assertStringContainsString('10000', $saved['old_values']);
        $this->assertStringContainsString('12000', $saved['new_values']);

        // Test search and filter
        $logs = $this->auditLogService->getLogs(10, 0, 'test.action.custom', 'test.action.custom');
        $this->assertNotEmpty($logs);
        $this->assertSame('test.action.custom', $logs[0]['action']);

        $count = $this->auditLogService->countLogs('test.action.custom', 'test.action.custom');
        $this->assertGreaterThanOrEqual(1, $count);
    }

    public function testGamesListViewRendersWithoutError(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        auth()->logout();
        session()->destroy();
        auth()->login($owner);

        $controller = new CatalogController();
        $controller->initController(service('request'), service('response'), service('logger'));

        $output = $controller->games();
        $this->assertIsString($output);
        $this->assertStringContainsString('Katalog', $output);
        $this->assertStringContainsString('Game', $output);
    }

    public function testCreateAndEditGameFormRender(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        auth()->logout();
        session()->destroy();
        auth()->login($owner);

        $controller = new CatalogController();
        $controller->initController(service('request'), service('response'), service('logger'));

        $createOutput = $controller->createGame();
        $this->assertIsString($createOutput);
        $this->assertStringContainsString('Tambah', $createOutput);

        $firstGame = $this->gameModel->first();
        $this->assertNotNull($firstGame);

        $editOutput = $controller->editGame((int) $firstGame['id']);
        $this->assertIsString($editOutput);
        $this->assertStringContainsString('Edit Game', $editOutput);
    }
}
