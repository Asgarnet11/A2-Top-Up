<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Filters\AdminAuthFilter;
use App\Libraries\TotpService;
use CodeIgniter\Config\Factories;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\Response;
use CodeIgniter\HTTP\URI;
use CodeIgniter\HTTP\UserAgent;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Config\A2Topup;
use Config\App;

class AdminAuthAndTotpTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $migrateOnce = false;
    protected $refresh = false;
    protected $seed = '';

    protected TotpService $totpService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->totpService = new TotpService();
    }

    public function testTotpGenerationAndVerification(): void
    {
        $secret = 'JBSWY3DPEHPK3PXP'; // Standard Base32 key
        $currentTime = 1700000000;

        $otp = $this->totpService->getOtp($secret, $currentTime);
        $this->assertSame(6, strlen($otp));
        $this->assertTrue(ctype_digit($otp));

        // Exact time verification
        $this->assertTrue($this->totpService->verify($secret, $otp, 1, $currentTime));

        // Time drift within tolerance (+20 seconds, same or adjacent time step)
        $this->assertTrue($this->totpService->verify($secret, $otp, 1, $currentTime + 20));

        // Time drift beyond tolerance (e.g. +90 seconds)
        $this->assertFalse($this->totpService->verify($secret, $otp, 1, $currentTime + 90));

        // Invalid code rejection
        $this->assertFalse($this->totpService->verify($secret, '000000', 1, $currentTime));
        $this->assertFalse($this->totpService->verify($secret, 'abc', 1, $currentTime));
    }

    public function testTotpUriAndSecretFormatting(): void
    {
        $secret = 'JBSWY3DPEHPK3PXP';
        $uri = $this->totpService->getOtpAuthUri('A2 Topup Game', 'admin@a2topup.com', $secret);

        $this->assertStringContainsString('otpauth://totp/', $uri);
        $this->assertStringContainsString('secret=JBSWY3DPEHPK3PXP', $uri);
        $this->assertStringContainsString('issuer=A2%20Topup%20Game', $uri);

        $formatted = $this->totpService->formatSecret($secret);
        $this->assertSame('JBSW Y3DP EHPK 3PXP', $formatted);
    }

    public function testAdminAuthFilterRedirectsGuestToLogin(): void
    {
        auth()->logout();
        session()->destroy();

        $request = new IncomingRequest(new App(), new URI('http://example.com/admin-cp'), null, new UserAgent());
        $filter = new AdminAuthFilter();

        $response = $filter->before($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertSame(302, $response->getStatusCode());
        $this->assertStringContainsString('admin-cp/login', $response->getHeaderLine('Location'));
    }

    public function testAdminAuthFilterBlocksNormalCustomer(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $customer = $userModel->findByCredentials(['email' => 'customer@example.com']);

        $this->assertNotNull($customer);
        auth()->login($customer);

        $request = new IncomingRequest(new App(), new URI('http://example.com/admin-cp'), null, new UserAgent());
        $filter = new AdminAuthFilter();

        $response = $filter->before($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertSame(302, $response->getStatusCode());
        $this->assertStringContainsString('admin-cp/login', $response->getHeaderLine('Location'));
        $this->assertFalse(auth()->loggedIn()); // Customer was logged out
    }

    public function testAdminAuthFilterRequires2fa(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);

        $this->assertNotNull($owner);
        auth()->login($owner);
        session()->remove('admin_2fa_verified');

        $request = new IncomingRequest(new App(), new URI('http://example.com/admin-cp'), null, new UserAgent());
        $filter = new AdminAuthFilter();

        $response = $filter->before($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertSame(302, $response->getStatusCode());
        $this->assertStringContainsString('admin-cp/2fa', $response->getHeaderLine('Location'));
    }

    public function testAdminAuthFilterTimesOutExpiredSession(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);

        auth()->login($owner);
        session()->set('admin_2fa_verified', true);
        // Simulate inactive for 2000 seconds (timeout is 1800)
        session()->set('admin_last_activity', time() - 2000);

        $request = new IncomingRequest(new App(), new URI('http://example.com/admin-cp'), null, new UserAgent());
        $filter = new AdminAuthFilter();

        $response = $filter->before($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertSame(302, $response->getStatusCode());
        $this->assertStringContainsString('admin-cp/login', $response->getHeaderLine('Location'));
        $this->assertFalse(auth()->loggedIn());
    }

    public function testAdminAuthFilterAllowsActiveVerifiedAdmin(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);

        auth()->login($owner);
        session()->set('admin_2fa_verified', true);
        session()->set('admin_last_activity', time());

        $request = new IncomingRequest(new App(), new URI('http://example.com/admin-cp'), null, new UserAgent());
        $filter = new AdminAuthFilter();

        $response = $filter->before($request);

        $this->assertNull($response); // Request passes smoothly!
    }

    public function testAdminAuthFilterRestrictsOwnerOnlyRoutesFromOperator(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $operator = $userModel->findByCredentials(['email' => 'operator@a2topup.com']);

        auth()->login($operator);
        session()->set('admin_2fa_verified', true);
        session()->set('admin_last_activity', time());

        $request = new IncomingRequest(new App(), new URI('http://example.com/admin-cp/laporan'), null, new UserAgent());
        $filter = new AdminAuthFilter();

        // Operator accessing owner-only route (argument 'owner')
        $response = $filter->before($request, ['owner']);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertSame(302, $response->getStatusCode());
        $this->assertSame(base_url('admin-cp'), $response->getHeaderLine('Location'));
    }
}
