<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\A2Topup;

class AdminAuthFilter implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent to the client.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $adminPath = $config->adminPath ?? 'admin-cp';

        // 1. Must be logged in via Shield
        if (! auth()->loggedIn()) {
            return redirect()->to(base_url($adminPath . '/login'))
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses panel admin.');
        }

        $user = auth()->user();

        // 2. Must belong to owner or operator group
        if (! $user->inGroup('owner', 'operator')) {
            auth()->logout();
            return redirect()->to(base_url($adminPath . '/login'))
                ->with('error', 'Akses ditolak: Akun Anda tidak memiliki hak akses administrator.');
        }

        // 3. Must have completed 2FA TOTP verification
        if (session()->get('admin_2fa_verified') !== true) {
            session()->set('admin_2fa_user_id', $user->id);
            return redirect()->to(base_url($adminPath . '/2fa'));
        }

        // 4. Session timeout check
        $lastActivity = session()->get('admin_last_activity');
        if ($lastActivity && (time() - (int) $lastActivity > $config->adminSessionExpiration)) {
            session()->remove(['admin_2fa_verified', 'admin_last_activity', 'admin_2fa_user_id']);
            auth()->logout();

            return redirect()->to(base_url($adminPath . '/login'))
                ->with('error', 'Sesi admin Anda telah berakhir karena tidak ada aktivitas. Silakan login kembali.');
        }

        // Update last activity timestamp
        session()->set('admin_last_activity', time());

        // 5. Role restriction via filter argument (e.g. 'admin_auth:owner')
        if (! empty($arguments)) {
            $requiredGroup = $arguments[0] ?? null;
            if ($requiredGroup && ! $user->inGroup($requiredGroup)) {
                return redirect()->to(base_url($adminPath))
                    ->with('error', 'Akses ditolak: Fitur ini hanya dapat diakses oleh Administrator Utama (' . ucfirst($requiredGroup) . ').');
            }
        }
    }

    /**
     * Allows After filters to inspect and modify the response
     * object as needed.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action needed after request
    }
}

