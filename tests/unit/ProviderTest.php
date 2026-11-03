<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Libraries\Provider\FakeProvider;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ProviderTest extends CIUnitTestCase
{
    private FakeProvider $provider;

    protected function setUp(): void
    {
        parent::setUp();
        $this->provider = new FakeProvider();
    }

    public function testCheckBalance(): void
    {
        $result = $this->provider->checkBalance();
        $this->assertTrue($result['success']);
        $this->assertGreaterThan(0, $result['balance']);
    }

    public function testOrderSuccessScenario(): void
    {
        $refId = 'INV-ORD-SUCC-01';
        $result = $this->provider->order('ML_86', '12345678', $refId, '1234');

        $this->assertTrue($result['success']);
        $this->assertSame('Sukses', $result['status']);
        $this->assertSame('00', $result['rc']);
        $this->assertNotNull($result['sn']);
        $this->assertSame($refId, $result['ref_id']);
    }

    public function testOrderFailureScenario(): void
    {
        $refId = 'INV-FAIL-02';
        $result = $this->provider->order('ML_86', '99999999', $refId, '1234');

        $this->assertFalse($result['success']);
        $this->assertSame('Gagal', $result['status']);
        $this->assertSame('41', $result['rc']);
        $this->assertNull($result['sn']);
    }

    public function testOrderPendingThenSuccessScenario(): void
    {
        $refId = 'INV-PEND-03';

        // 1. First order execution -> returns Pending
        $initial = $this->provider->order('ML_86', '88888888', $refId, '1234');
        $this->assertTrue($initial['success']);
        $this->assertSame('Pending', $initial['status']);
        $this->assertSame('03', $initial['rc']);
        $this->assertNull($initial['sn']);

        // 2. Scheduled recheck with SAME ref_id -> returns Sukses with serial number
        $recheck = $this->provider->checkStatus($refId);
        $this->assertTrue($recheck['success']);
        $this->assertSame('Sukses', $recheck['status']);
        $this->assertSame('00', $recheck['rc']);
        $this->assertNotNull($recheck['sn']);
    }

    public function testWebhookSignatureVerification(): void
    {
        $this->assertTrue($this->provider->verifyWebhook('{"data":"test"}', 'valid-hash'));
        $this->assertFalse($this->provider->verifyWebhook('{"data":"test"}', 'invalid-signature'));
    }
}

