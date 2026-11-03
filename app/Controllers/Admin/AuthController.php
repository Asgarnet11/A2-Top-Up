<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\TotpService;
use App\Services\AdminAuthService;
use App\Services\AuditLogService;
use Config\A2Topup;

class AuthController extends BaseController
{
    protected string $adminPath;
    protected AdminAuthService $adminAuthService;
    protected AuditLogService $auditLogService;
    protected TotpService $totpService;

    public function __construct()
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $this->adminPath = $config->adminPath ?? 'admin-cp';
        $this->adminAuthService = new AdminAuthService();
        $this->auditLogService = new AuditLogService();
        $this->totpService = new TotpService();
    }

    /**
     * Show admin login form or process primary credentials.
     */
    public function login()
    {
        // If already logged in and 2FA verified, jump to admin dashboard
        if (auth()->loggedIn() && session()->get('admin_2fa_verified') === true) {
            return redirect()->to(base_url($this->adminPath));
        }

        if ($this->request->is('post')) {
            $rules = [
                'email'    => 'required|valid_email',
                'password' => 'required',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('error', 'Format email atau password tidak valid.');
            }

            $credentials = [
                'email'    => $this->request->getPost('email'),
                'password' => $this->request->getPost('password'),
            ];

            $result = auth()->check($credentials);

            if (! $result->isOK()) {
                $this->auditLogService->log(
                    'admin.login_failed',
                    'auth',
                    null,
                    ['email' => $credentials['email'], 'reason' => 'invalid_credentials']
                );

                return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
            }

            $user = $result->extraInfo();

            if (! $user->inGroup('owner', 'operator')) {
                $this->auditLogService->log(
                    'admin.unauthorized_attempt',
                    'auth',
                    (string) $user->id,
                    ['email' => $credentials['email'], 'reason' => 'non_admin_group']
                );

                return redirect()->back()->withInput()->with('error', 'Akses ditolak: Akun Anda tidak memiliki hak akses administrator.');
            }

            // If another session was active or unverified, clear Shield session cleanly first
            if (auth()->loggedIn()) {
                auth()->logout();
            }

            // Regenerate session to prevent session fixation
            session()->regenerate();
            session()->set('admin_2fa_user_id', $user->id);
            session()->remove('admin_2fa_verified');

            return redirect()->to(base_url($this->adminPath . '/2fa'));
        }

        return view('admin/auth/login', [
            'adminPath' => $this->adminPath,
        ]);
    }

    /**
     * 2FA TOTP verification and onboarding setup.
     */
    public function twoFactor()
    {
        $userId = session()->get('admin_2fa_user_id');

        if (! $userId) {
            return redirect()->to(base_url($this->adminPath . '/login'));
        }

        $userModel = model('CodeIgniter\Shield\Models\UserModel');
        $user = $userModel->findById($userId);

        if (! $user) {
            session()->remove('admin_2fa_user_id');
            return redirect()->to(base_url($this->adminPath . '/login'));
        }

        $existingSecret = $this->adminAuthService->getTotpSecret((int) $userId);

        if ($this->request->is('post')) {
            $totpCode = trim((string) $this->request->getPost('totp_code'));

            if (empty($totpCode) || strlen($totpCode) !== 6) {
                return redirect()->back()->with('error', 'Masukkan 6 digit kode dari aplikasi authenticator Anda.');
            }

            $secretToVerify = $existingSecret;
            $isSetup = false;

            if (empty($secretToVerify)) {
                $secretToVerify = session()->get('admin_2fa_pending_secret');
                $isSetup = true;
            }

            if (empty($secretToVerify) || ! $this->totpService->verify($secretToVerify, $totpCode)) {
                $this->auditLogService->log(
                    'admin.2fa_failed',
                    'auth',
                    (string) $userId,
                    ['code_length' => strlen($totpCode)]
                );

                return redirect()->back()->with('error', 'Kode 2FA tidak valid atau sudah kedaluwarsa. Pastikan jam di perangkat Anda akurat.');
            }

            // If this was first-time setup, save secret permanently
            if ($isSetup) {
                $this->adminAuthService->setTotpSecret((int) $userId, $secretToVerify);
                session()->remove('admin_2fa_pending_secret');
            }

            // Complete Shield login (handling pre-existing session state safely)
            $sessionField = setting('Auth.sessionConfig')['field'] ?? 'user';
            if (auth()->loggedIn()) {
                if ((int) auth()->id() !== (int) $userId) {
                    session()->remove($sessionField);
                    auth()->loginById($userId);
                }
            } else {
                session()->remove($sessionField);
                auth()->loginById($userId);
            }

            session()->regenerate();
            session()->set('admin_2fa_verified', true);
            session()->set('admin_last_activity', time());
            session()->remove('admin_2fa_user_id');

            $this->auditLogService->log(
                'admin.login',
                'auth',
                (string) $userId,
                null,
                ['ip' => $this->request->getIPAddress()]
            );

            return redirect()->to(base_url($this->adminPath))
                ->with('message', 'Login berhasil. Selamat datang di Panel Admin A2 Topup Game.');
        }

        // GET request: show TOTP verification form
        $pendingSecret = null;
        $otpAuthUri = null;
        $formattedSecret = null;

        if (empty($existingSecret)) {
            $pendingSecret = session()->get('admin_2fa_pending_secret');
            if (empty($pendingSecret)) {
                $pendingSecret = $this->totpService->generateSecret(16);
                session()->set('admin_2fa_pending_secret', $pendingSecret);
            }

            $email = $user->email ?? 'admin@a2topup.com';
            $otpAuthUri = $this->totpService->getOtpAuthUri('A2 Topup Game', $email, $pendingSecret);
            $formattedSecret = $this->totpService->formatSecret($pendingSecret);
        }

        return view('admin/auth/two_factor', [
            'adminPath'       => $this->adminPath,
            'isFirstTime'     => empty($existingSecret),
            'formattedSecret' => $formattedSecret,
            'otpAuthUri'      => $otpAuthUri,
            'user'            => $user,
        ]);
    }

    /**
     * Admin logout action.
     */
    public function logout()
    {
        if (auth()->loggedIn()) {
            $this->auditLogService->log('admin.logout', 'auth', (string) auth()->id());
        }

        session()->remove(['admin_2fa_verified', 'admin_last_activity', 'admin_2fa_user_id', 'admin_2fa_pending_secret']);
        auth()->logout();

        return redirect()->to(base_url($this->adminPath . '/login'))
            ->with('message', 'Anda telah berhasil logout.');
    }
}

