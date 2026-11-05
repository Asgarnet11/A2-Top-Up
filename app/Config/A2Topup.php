<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;

class A2Topup extends BaseConfig
{
    /**
     * Emergency switch: maintenance mode globally.
     */
    public bool $maintenanceMode = false;

    /**
     * Emergency switch: disable checkout globally.
     */
    public bool $emergencyCheckoutDisabled = false;

    /**
     * Emergency switch: disable automated provider fulfillment globally.
     */
    public bool $emergencyFulfillmentDisabled = false;

    /**
     * Minimum deposit balance alert threshold (IDR).
     */
    public float $lowBalanceThreshold = 500_000.00;

    /**
     * Default order expiration time in hours.
     */
    public int $orderExpirationHours = 24;

    /**
     * Pending order recheck polling window in minutes.
     */
    public int $pendingCheckWindowMinutes = 2;

    /**
     * Admin portal URI path segment (configurable via .env ADMIN_PATH).
     */
    public string $adminPath = 'admin-cp';

    /**
     * Admin session inactivity timeout in seconds (configurable via .env ADMIN_SESSION_EXPIRATION).
     */
    public int $adminSessionExpiration = 1800;

    public function __construct()
    {
        parent::__construct();

        if ($envPath = env('ADMIN_PATH')) {
            $this->adminPath = trim((string) $envPath, '/');
        }
        if ($envExpire = env('ADMIN_SESSION_EXPIRATION')) {
            $this->adminSessionExpiration = (int) $envExpire;
        }
    }
}

