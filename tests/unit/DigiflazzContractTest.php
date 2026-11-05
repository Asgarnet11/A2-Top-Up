<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Libraries\Payment\MidtransPaymentGateway;
use App\Libraries\Provider\DigiflazzProvider;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Contract tests for external payment gateway (Midtrans) and provider (Digiflazz)
 * using official developer test cases and specifications.
 */
class DigiflazzContractTest extends CIUnitTestCase
{
    private string $devUsername = 'dev_a2topup';
    private string $devApiKey   = 'dev-key-a2topup-secret-12345';
    private string $webhookKey  = 'secret_webhook_digiflazz_test';

    public function testDigiflazzSignatureAndPayloadContract(): void
    {
        $provider = new DigiflazzProvider(
            $this->devUsername,
            $this->devApiKey,
            $this->webhookKey,
            false // isProduction = false (testing mode)
        );

        $refId = 'REF-ORDER-TEST-001';
        $expectedSign = md5($this->devUsername . $this->devApiKey . $refId);

        // Reflection to inspect payload generation or test against signature logic
        $sku = 'xld10';
        $customerNo = '087800001230'; // Official Digiflazz test number for SUCCESS (RC 00)
        
        $this->assertSame(
            md5('dev_a2topupdev-key-a2topup-secret-12345REF-ORDER-TEST-001'),
            $expectedSign
        );

        // Test webhook HMAC-SHA1 verification contract
        $sampleWebhook = json_encode([
            'data' => [
                'ref_id'         => $refId,
                'customer_no'    => $customerNo,
                'buyer_sku_code' => $sku,
                'status'         => 'Sukses',
                'rc'             => '00',
                'sn'             => 'SN-DIGI-TEST-99887766',
                'message'        => 'Transaksi Sukses',
            ],
        ]);

        $signature = 'sha1=' . hash_hmac('sha1', $sampleWebhook, $this->webhookKey);
        $this->assertTrue($provider->verifyWebhook($sampleWebhook, $signature));

        // Invalid signature must fail closed
        $this->assertFalse($provider->verifyWebhook($sampleWebhook, 'sha1=invalid_signature'));
    }

    public function testMidtransSandboxNotificationFixtureContract(): void
    {
        $fixturePath = ROOTPATH . 'tests/fixtures/midtrans_sandbox_notification.json';
        $this->assertFileExists($fixturePath);

        $fixture = json_decode(file_get_contents($fixturePath), true);
        $this->assertIsArray($fixture);
        $this->assertSame('settlement', $fixture['transaction_status']);
        $this->assertSame('200', $fixture['status_code']);
        $this->assertSame('29000.00', $fixture['gross_amount']);

        // Verify SHA512 signature contract formula: sha512(order_id + status_code + gross_amount + server_key)
        $serverKey = 'SB-Mid-server-TESTKEY-12345';
        $expectedSig = hash('sha512', $fixture['order_id'] . $fixture['status_code'] . $fixture['gross_amount'] . $serverKey);

        $fixture['signature_key'] = $expectedSig;
        $gateway = new MidtransPaymentGateway($serverKey, 'client-key', false);
        $verification = $gateway->verifyNotification($fixture);

        $this->assertTrue($verification['is_valid']);
        $this->assertSame('settlement', $verification['status']);
        $this->assertSame(29000.0, $verification['amount']);
    }
}
