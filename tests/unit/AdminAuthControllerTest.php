<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controllers\Admin\AuthController;
use App\Libraries\TotpService;
use App\Models\AuditLogModel;
use App\Services\AdminAuthService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

class AdminAuthControllerTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;
    protected $migrateOnce = false;
    protected $refresh = false;
    protected $seed = '';

    protected TotpService $totpService;
    protected AdminAuthService $adminAuthService;
    protected AuditLogModel $auditLogModel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->totpService = new TotpService();
        $this->adminAuthService = new AdminAuthService();
        $this->auditLogModel = new AuditLogModel();
    }

    public function testAdminLoginRejectsInvalidCredentials(): void
    {
        auth()->logout();
        session()->destroy();

        $controller = new AuthController();
        service('request')->setMethod('POST');
        service('request')->setGlobal('request', [
            'email'    => 'owner@a2topup.com',
            'password' => 'WrongPassword!',
        ]);
        service('request')->setGlobal('post', [
            'email'    => 'owner@a2topup.com',
            'password' => 'WrongPassword!',
        ]);
        $controller->initController(service('request'), service('response'), service('logger'));

        $response = $controller->login();

        $this->assertFalse(auth()->loggedIn());
        $this->assertNull(session()->get('admin_2fa_user_id'));

        // Check audit log of failure
        $log = $this->auditLogModel->where('action', 'admin.login_failed')
            ->orderBy('id', 'DESC')
            ->first();
        $this->assertNotNull($log);
    }

    public function testAdminLoginRejectsNonAdminGroupUser(): void
    {
        auth()->logout();
        session()->destroy();

        $controller = new AuthController();
        service('request')->setMethod('POST');
        service('request')->setGlobal('request', [
            'email'    => 'customer@example.com',
            'password' => 'CustomerPassword123!',
        ]);
        service('request')->setGlobal('post', [
            'email'    => 'customer@example.com',
            'password' => 'CustomerPassword123!',
        ]);
        $controller->initController(service('request'), service('response'), service('logger'));

        $response = $controller->login();

        $this->assertFalse(auth()->loggedIn());
        $this->assertNull(session()->get('admin_2fa_user_id'));

        // Check audit log of unauthorized attempt
        $log = $this->auditLogModel->where('action', 'admin.unauthorized_attempt')
            ->orderBy('id', 'DESC')
            ->first();
        $this->assertNotNull($log);
    }

    public function testAdminLoginAcceptsAdminAndRedirectsTo2fa(): void
    {
        auth()->logout();
        session()->destroy();

        $controller = new AuthController();
        service('request')->setMethod('POST');
        service('request')->setGlobal('request', [
            'email'    => 'owner@a2topup.com',
            'password' => 'OwnerPassword123!',
        ]);
        service('request')->setGlobal('post', [
            'email'    => 'owner@a2topup.com',
            'password' => 'OwnerPassword123!',
        ]);
        $controller->initController(service('request'), service('response'), service('logger'));

        $response = $controller->login();

        $this->assertSame(302, $response->getStatusCode());
        $this->assertStringContainsString('admin-cp/2fa', $response->getHeaderLine('Location'));
        $this->assertSame(1, (int) session()->get('admin_2fa_user_id'));
        $this->assertFalse(auth()->loggedIn()); // Not fully logged in yet until 2FA completes!
    }

    public function testAdmin2faRejectsInvalidCode(): void
    {
        auth()->logout();
        session()->destroy();
        session()->set('admin_2fa_user_id', 1);

        $controller = new AuthController();
        service('request')->setMethod('POST');
        service('request')->setGlobal('request', [
            'totp_code' => '000000',
        ]);
        service('request')->setGlobal('post', [
            'totp_code' => '000000',
        ]);
        $controller->initController(service('request'), service('response'), service('logger'));

        $response = $controller->twoFactor();

        $this->assertFalse(auth()->loggedIn());
        $this->assertNotTrue(session()->get('admin_2fa_verified'));

        // Check audit log
        $log = $this->auditLogModel->where('action', 'admin.2fa_failed')
            ->orderBy('id', 'DESC')
            ->first();
        $this->assertNotNull($log);
    }

    public function testAdmin2faAcceptsValidCodeAndLogsIn(): void
    {
        auth()->logout();
        session()->destroy();
        session()->set('admin_2fa_user_id', 1);

        // Owner's TOTP secret is JBSWY3DPEHPK3PXP
        $secret = $this->adminAuthService->getTotpSecret(1) ?? 'JBSWY3DPEHPK3PXP';
        $validCode = $this->totpService->getOtp($secret);

        $controller = new AuthController();
        service('request')->setMethod('POST');
        service('request')->setGlobal('request', [
            'totp_code' => $validCode,
        ]);
        service('request')->setGlobal('post', [
            'totp_code' => $validCode,
        ]);
        $controller->initController(service('request'), service('response'), service('logger'));

        $response = $controller->twoFactor();

        $this->assertSame(302, $response->getStatusCode());
        $this->assertSame(base_url('admin-cp'), $response->getHeaderLine('Location'));
        $this->assertTrue(auth()->loggedIn());
        $this->assertSame(1, (int) auth()->id());
        $this->assertTrue(session()->get('admin_2fa_verified'));

        // Check audit log
        $log = $this->auditLogModel->where('action', 'admin.login')
            ->orderBy('id', 'DESC')
            ->first();
        $this->assertNotNull($log);
    }

    public function testAdminLogout(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);
        auth()->login($owner);
        session()->set('admin_2fa_verified', true);

        $controller = new AuthController();
        $controller->initController(service('request'), service('response'), service('logger'));

        $response = $controller->logout();

        $this->assertSame(302, $response->getStatusCode());
        $this->assertStringContainsString('admin-cp/login', $response->getHeaderLine('Location'));
        $this->assertFalse(auth()->loggedIn());
        $this->assertNull(session()->get('admin_2fa_verified'));

        // Check audit log
        $log = $this->auditLogModel->where('action', 'admin.logout')
            ->orderBy('id', 'DESC')
            ->first();
        $this->assertNotNull($log);
    }

    public function testAdminTwoFactorDoesNotThrowLogicExceptionWhenAlreadyLoggedIn(): void
    {
        /** @var \CodeIgniter\Shield\Models\UserModel $userModel */
        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $owner = $userModel->findByCredentials(['email' => 'owner@a2topup.com']);

        // Simulate user already having active user info in session
        auth()->login($owner);
        $this->assertTrue(auth()->loggedIn());

        $secret = 'JBSWY3DPEHPK3PXP';
        $this->adminAuthService->setTotpSecret((int) $owner->id, $secret);

        session()->set('admin_2fa_user_id', $owner->id);
        $validCode = $this->totpService->getOtp($secret);

        $controller = new AuthController();
        service('request')->setMethod('POST');
        service('request')->setGlobal('request', ['totp_code' => $validCode]);
        service('request')->setGlobal('post', ['totp_code' => $validCode]);
        $controller->initController(service('request'), service('response'), service('logger'));

        // This must NOT throw LogicException: The user has User Info in Session
        $response = $controller->twoFactor();

        $this->assertSame(302, $response->getStatusCode());
        $this->assertTrue(auth()->loggedIn());
        $this->assertSame((int) $owner->id, (int) auth()->id());
        $this->assertTrue(session()->get('admin_2fa_verified'));
    }
}

