<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;

class A2Topup extends BaseConfig
{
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
}

