<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\AdminAuthService;
use App\Services\AuditLogService;
use Config\A2Topup;

class SettingController extends BaseController
{
    protected string $adminPath;
    protected AdminAuthService $adminAuthService;
    protected AuditLogService $auditLogService;

    public function __construct()
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $this->adminPath = $config->adminPath ?? 'admin-cp';
        $this->adminAuthService = new AdminAuthService();
        $this->auditLogService = new AuditLogService();
    }

    /**
     * Show site settings & emergency controls.
     */
    public function index()
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');

        $maintenanceMode = setting('A2Topup.maintenanceMode') ?? $config->maintenanceMode;
        $checkoutDisabled = setting('A2Topup.emergencyCheckoutDisabled') ?? $config->emergencyCheckoutDisabled;
        $fulfillmentDisabled = setting('A2Topup.emergencyFulfillmentDisabled') ?? $config->emergencyFulfillmentDisabled;
        $lowBalanceThreshold = setting('A2Topup.lowBalanceThreshold') ?? $config->lowBalanceThreshold;

        return view('admin/settings/index', [
            'adminPath'           => $this->adminPath,
            'maintenanceMode'     => (bool) $maintenanceMode,
            'checkoutDisabled'    => (bool) $checkoutDisabled,
            'fulfillmentDisabled' => (bool) $fulfillmentDisabled,
            'lowBalanceThreshold' => (float) $lowBalanceThreshold,
        ]);
    }

    /**
     * Update settings & emergency switches.
     * Sensitive action: Requires password confirmation!
     */
    public function update()
    {
        $password = (string) $this->request->getPost('confirm_password');

        if (! $this->adminAuthService->verifyPassword((int) auth()->id(), $password)) {
            $this->auditLogService->log(
                'settings.update_rejected_bad_password',
                'settings',
                null,
                ['attempted_by' => auth()->id()]
            );

            return redirect()->back()->withInput()->with('error', 'Konfirmasi password salah! Perubahan pengaturan dibatalkan demi keamanan.');
        }

        $maintenanceMode = (bool) $this->request->getPost('maintenance_mode');
        $checkoutDisabled = (bool) $this->request->getPost('emergency_checkout_disabled');
        $fulfillmentDisabled = (bool) $this->request->getPost('emergency_fulfillment_disabled');
        $lowBalanceThreshold = (float) $this->request->getPost('low_balance_threshold');

        $oldValues = [
            'maintenanceMode'              => setting('A2Topup.maintenanceMode'),
            'emergencyCheckoutDisabled'    => setting('A2Topup.emergencyCheckoutDisabled'),
            'emergencyFulfillmentDisabled' => setting('A2Topup.emergencyFulfillmentDisabled'),
            'lowBalanceThreshold'          => setting('A2Topup.lowBalanceThreshold'),
        ];

        setting('A2Topup.maintenanceMode', $maintenanceMode);
        setting('A2Topup.emergencyCheckoutDisabled', $checkoutDisabled);
        setting('A2Topup.emergencyFulfillmentDisabled', $fulfillmentDisabled);
        setting('A2Topup.lowBalanceThreshold', $lowBalanceThreshold);

        $newValues = [
            'maintenanceMode'              => $maintenanceMode,
            'emergencyCheckoutDisabled'    => $checkoutDisabled,
            'emergencyFulfillmentDisabled' => $fulfillmentDisabled,
            'lowBalanceThreshold'          => $lowBalanceThreshold,
        ];

        $this->auditLogService->log(
            'settings.update',
            'settings',
            'system',
            $oldValues,
            $newValues
        );

        return redirect()->to(base_url($this->adminPath . '/pengaturan'))
            ->with('message', 'Pengaturan sistem dan saklar darurat berhasil diperbarui.');
    }
}

