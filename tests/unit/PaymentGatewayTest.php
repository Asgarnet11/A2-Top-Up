<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Libraries\Payment\FakePaymentGateway;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class PaymentGatewayTest extends CIUnitTestCase
{
    private FakePaymentGateway $gateway;

    protected function setUp(): void
    {
        parent::setUp();
        $this->gateway = new FakePaymentGateway();
    }

    public function testCreateTransactionSuccess(): void
    {
        $result = $this->gateway->createTransaction([
            'order_id' => 'INV-202611-TEST01',
            'amount'   => 50000,
            'customer' => ['name' => 'John Doe', 'email' => 'john@example.com'],
            'item'     => ['id' => 'ML_86', 'name' => '86 Diamonds', 'price' => 50000, 'quantity' => 1],
        ]);

        $this->assertTrue($result['success']);
        $this->assertNotEmpty($result['token']);
        $this->assertNotEmpty($result['redirect_url']);
        $this->assertStringContainsString('fake-snap-token', (string) $result['token']);
    }

    public function testCreateTransactionFailureScenario(): void
    {
        $result = $this->gateway->createTransaction([
            'order_id' => 'INV-FAIL-9999',
            'amount'   => 50000,
            'customer' => ['name' => 'John Doe'],
            'item'     => ['id' => 'ML_86', 'name' => '86 Diamonds', 'price' => 50000, 'quantity' => 1],
        ]);

        $this->assertFalse($result['success']);
        $this->assertNull($result['token']);
    }

    public function testVerifyNotificationValidAndInvalid(): void
    {
        $validPayload = [
            'order_id'           => 'INV-202611-TEST01',
            'status_code'        => '200',
            'gross_amount'       => '50000.00',
            'transaction_status' => 'settlement',
            'signature_key'      => 'valid-fake-signature',
        ];

        $validResult = $this->gateway->verifyNotification($validPayload);
        $this->assertTrue($validResult['is_valid']);
        $this->assertSame('settlement', $validResult['status']);
        $this->assertSame(50000.0, $validResult['amount']);

        $invalidPayload = $validPayload;
        $invalidPayload['signature_key'] = 'invalid-signature';

        $invalidResult = $this->gateway->verifyNotification($invalidPayload);
        $this->assertFalse($invalidResult['is_valid']);
    }

    public function testCheckStatusPendingTransition(): void
    {
        $orderId = 'INV-PEND-001';

        // First check: should be pending
        $first = $this->gateway->checkStatus($orderId);
        $this->assertTrue($first['success']);
        $this->assertSame('pending', $first['status']);
        $this->assertFalse($first['paid']);

        // Second check: should resolve to settlement
        $second = $this->gateway->checkStatus($orderId);
        $this->assertTrue($second['success']);
        $this->assertSame('settlement', $second['status']);
        $this->assertTrue($second['paid']);
    }
}

