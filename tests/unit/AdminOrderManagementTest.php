<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\AuditLogModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Services\AdminAuthService;
use App\Services\OrderService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Config\Database;

class AdminOrderManagementTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $migrateOnce = false;
    protected $refresh = false;
    protected $seed = '';

    protected AdminAuthService $adminAuthService;
    protected OrderModel $orderModel;
    protected OrderStatusLogModel $statusLogModel;
    protected AuditLogModel $auditLogModel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adminAuthService = new AdminAuthService();
        $this->orderModel = new OrderModel();
        $this->statusLogModel = new OrderStatusLogModel();
        $this->auditLogModel = new AuditLogModel();
    }

    public function testCustomerContactMasking(): void
    {
        // Indonesian phone numbers
        $this->assertSame('0812****789', $this->adminAuthService->maskContact('08123456789'));
        $this->assertSame('0857****123', $this->adminAuthService->maskContact('08579999123'));

        // Emails
        $maskedEmail = $this->adminAuthService->maskContact('customer@example.com');
        $this->assertStringStartsWith('cu', $maskedEmail);
        $this->assertStringEndsWith('@example.com', $maskedEmail);
        $this->assertStringContainsString('***', $maskedEmail);

        // Empty
        $this->assertSame('-', $this->adminAuthService->maskContact(null));
        $this->assertSame('-', $this->adminAuthService->maskContact(''));
    }

    public function testContactPrivacyPerRoleInDetail(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        $operator = $userModel->findByCredentials(['email' => 'operator@a2topup.com']);

        $rawContact = '081298765432';

        // When Owner checks contact: Full access
        auth()->logout();
        session()->destroy();
        auth()->login($owner);
        $this->assertTrue(auth()->user()->inGroup('owner'));
        $ownerDisplay = auth()->user()->inGroup('owner')
            ? $rawContact
            : $this->adminAuthService->maskContact($rawContact);
        $this->assertSame('081298765432', $ownerDisplay);

        // When Operator checks contact: Masked
        auth()->logout();
        session()->destroy();
        auth()->login($operator);
        $this->assertFalse(auth()->user()->inGroup('owner'));
        $operatorDisplay = auth()->user()->inGroup('owner')
            ? $rawContact
            : $this->adminAuthService->maskContact($rawContact);
        $this->assertSame('0812****432', $operatorDisplay);
    }

    public function testAdminRecheckProviderStatus(): void
    {
        $invoice = 'INV-TEST-RECHECK-' . time();

        $orderId = (int) $this->orderModel->insert([
            'invoice_no'       => $invoice,
            'access_token'     => bin2hex(random_bytes(16)),
            'idempotency_key'  => bin2hex(random_bytes(16)),
            'user_id'          => 1,
            'game_id'          => 1,
            'product_id'       => 1,
            'game_name'        => 'Mobile Legends: Bang Bang',
            'product_name'     => '86 Diamonds',
            'customer_no'      => '12345678',
            'zone_id'          => '1234',
            'contact'          => '08123456789',
            'contact_type'     => 'whatsapp',
            'payment_method'   => 'qris',
            'base_price'       => 10000,
            'sell_price'       => 12000,
            'fee'              => 0,
            'total'            => 12000,
            'status'           => 'PROCESSING',
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        auth()->logout();
        session()->destroy();
        auth()->login($owner);

        $controller = new \App\Controllers\Admin\OrderController();
        $controller->initController(service('request'), service('response'), service('logger'));

        $response = $controller->recheck($invoice);
        $this->assertNotNull($response);

        // Verify status log was written
        $logs = $this->statusLogModel->where('order_id', $orderId)->findAll();
        $this->assertNotEmpty($logs);

        // Verify audit log entry was written
        $audit = $this->auditLogModel->where('action', 'order.recheck_status')
            ->where('entity_id', (string) $orderId)
            ->first();
        $this->assertNotNull($audit);
    }

    public function testAdminManualRetryUsesSameRefId(): void
    {
        $invoice = 'INV-TEST-RETRY-' . time();

        $orderId = (int) $this->orderModel->insert([
            'invoice_no'       => $invoice,
            'access_token'     => bin2hex(random_bytes(16)),
            'idempotency_key'  => bin2hex(random_bytes(16)),
            'user_id'          => 1,
            'game_id'          => 1,
            'product_id'       => 1,
            'game_name'        => 'Mobile Legends: Bang Bang',
            'product_name'     => '86 Diamonds',
            'customer_no'      => '12345678',
            'zone_id'          => '1234',
            'contact'          => '08123456789',
            'contact_type'     => 'whatsapp',
            'payment_method'   => 'qris',
            'base_price'       => 10000,
            'sell_price'       => 12000,
            'fee'              => 0,
            'total'            => 12000,
            'status'           => 'FAILED_PROVIDER',
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        auth()->logout();
        session()->destroy();
        auth()->login($owner);

        $controller = new \App\Controllers\Admin\OrderController();
        $controller->initController(service('request'), service('response'), service('logger'));

        $response = $controller->retry($invoice);
        $this->assertNotNull($response);

        // Verify provider transaction record has the SAME ref_id
        $db = Database::connect();
        $pt = $db->table('provider_transactions')->where('order_id', $orderId)->get()->getRowArray();
        $this->assertNotNull($pt);
        $this->assertSame($invoice, $pt['ref_id']);

        // Verify audit log
        $audit = $this->auditLogModel->where('action', 'order.retry_fulfillment')
            ->where('entity_id', (string) $orderId)
            ->first();
        $this->assertNotNull($audit);
    }

    public function testAdminManualRefundRequiresPasswordConfirmation(): void
    {
        $invoice = 'INV-TEST-REFUND-' . time();

        $orderId = (int) $this->orderModel->insert([
            'invoice_no'       => $invoice,
            'access_token'     => bin2hex(random_bytes(16)),
            'idempotency_key'  => bin2hex(random_bytes(16)),
            'user_id'          => 1,
            'game_id'          => 1,
            'product_id'       => 1,
            'game_name'        => 'Mobile Legends: Bang Bang',
            'product_name'     => '86 Diamonds',
            'customer_no'      => '12345678',
            'zone_id'          => '1234',
            'contact'          => '08123456789',
            'contact_type'     => 'whatsapp',
            'payment_method'   => 'qris',
            'base_price'       => 10000,
            'sell_price'       => 12000,
            'fee'              => 0,
            'total'            => 12000,
            'status'           => 'FAILED_PROVIDER',
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        auth()->logout();
        session()->destroy();
        auth()->login($owner);

        // 1. Test with WRONG password
        service('request')->setGlobal('post', [
            'confirm_password' => 'WrongPassword!',
            'refund_reason'    => 'Pengembalian dana',
        ]);

        $controller = new \App\Controllers\Admin\OrderController();
        $controller->initController(service('request'), service('response'), service('logger'));

        $controller->refund($invoice);

        // Status must remain FAILED_PROVIDER!
        $orderAfterFailed = $this->orderModel->find($orderId);
        $this->assertSame('FAILED_PROVIDER', $orderAfterFailed['status']);

        // Audit log of rejection must exist
        $auditReject = $this->auditLogModel->where('action', 'order.refund_rejected_bad_password')
            ->where('entity_id', $invoice)
            ->first();
        $this->assertNotNull($auditReject);

        // 2. Test with CORRECT password
        service('request')->setGlobal('post', [
            'confirm_password' => 'OwnerPassword123!',
            'refund_reason'    => 'Provider out of stock, approved refund',
        ]);

        $controllerSuccess = new \App\Controllers\Admin\OrderController();
        $controllerSuccess->initController(service('request'), service('response'), service('logger'));
        $controllerSuccess->refund($invoice);

        // Status must now be REFUNDED!
        $orderAfterSuccess = $this->orderModel->find($orderId);
        $this->assertSame('REFUNDED', $orderAfterSuccess['status']);

        // Audit log of successful refund must exist
        $auditSuccess = $this->auditLogModel->where('action', 'order.manual_refund')
            ->where('entity_id', (string) $orderId)
            ->first();
        $this->assertNotNull($auditSuccess);
    }

    public function testOrderDetailShowRendersSuccessfully(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        auth()->logout();
        session()->destroy();
        auth()->login($owner);

        $invoice = 'INV' . date('YmdHis') . strtoupper(bin2hex(random_bytes(2)));
        $orderId = (int) $this->orderModel->insert([
            'invoice_no'       => $invoice,
            'user_id'          => null,
            'idempotency_key'  => bin2hex(random_bytes(16)),
            'access_token'     => bin2hex(random_bytes(16)),
            'game_id'          => 1,
            'product_id'       => 1,
            'game_name'        => 'Mobile Legends: Bang Bang',
            'product_name'     => '86 Diamonds',
            'customer_no'      => '12345678',
            'zone_id'          => '1234',
            'contact'          => '08123456789',
            'contact_type'     => 'whatsapp',
            'payment_method'   => 'qris',
            'base_price'       => 19500,
            'sell_price'       => 22000,
            'fee'              => 0,
            'total'            => 22000,
            'status'           => 'PENDING_PAYMENT',
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        // Seed logs, payments, and provider transactions to verify rendering
        $this->statusLogModel->insert([
            'order_id'        => $orderId,
            'previous_status' => 'PENDING_PAYMENT',
            'new_status'      => 'PAID',
            'source'          => 'gateway_webhook',
            'payload'         => json_encode(['note' => 'Pembayaran via QRIS berhasil diverifikasi']),
            'ip_address'      => '127.0.0.1',
            'created_at'      => date('Y-m-d H:i:s'),
        ]);

        $paymentModel = new \App\Models\PaymentModel();
        $paymentModel->insert([
            'order_id'    => $orderId,
            'gateway'     => 'tripay',
            'gateway_ref' => 'TRX-' . bin2hex(random_bytes(4)),
            'method'      => 'QRIS',
            'amount'      => 22000,
            'status'      => 'PAID',
            'payload'     => json_encode(['status' => 'PAID']),
        ]);

        $providerTrxModel = new \App\Models\ProviderTransactionModel();
        $providerTrxModel->insert([
            'order_id'         => $orderId,
            'provider'         => 'digiflazz',
            'ref_id'           => $invoice,
            'buyer_sku_code'   => 'MLBB86',
            'customer_no'      => '12345678',
            'status'           => 'SUCCESS',
            'rc'               => '00',
            'sn'               => 'SN1234567890',
            'message'          => 'Topup berhasil',
            'response_payload' => json_encode(['rc' => '00', 'status' => 'Sukses']),
        ]);

        $controller = new \App\Controllers\Admin\OrderController();
        $controller->initController(service('request'), service('response'), service('logger'));

        $output = $controller->show($invoice);
        $this->assertIsString($output);
        $this->assertStringContainsString($invoice, $output);
        $this->assertStringContainsString('Mobile Legends', $output);
        $this->assertStringContainsString('Informasi Pesanan', $output);
        $this->assertStringContainsString('digiflazz', strtolower($output));
        $this->assertStringContainsString('tripay', strtolower($output));
        $this->assertStringContainsString('SN1234567890', $output);
        $this->assertStringContainsString('Pembayaran via QRIS berhasil diverifikasi', $output);
    }
}
