<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\SecureHeaders as BaseSecureHeaders;

class SecureHeaders extends BaseSecureHeaders
{
    /**
     * Common Security Headers conforming to docs/SECURITY.md
     *
     * @var array<string, string>
     */
    protected $headers = [
        'Strict-Transport-Security'         => 'max-age=31536000; includeSubDomains; preload',
        'X-Frame-Options'                   => 'SAMEORIGIN',
        'X-Content-Type-Options'            => 'nosniff',
        'X-Download-Options'                => 'noopen',
        'X-Permitted-Cross-Domain-Policies' => 'none',
        'Referrer-Policy'                   => 'strict-origin-when-cross-origin',
        'Permissions-Policy'                => 'camera=(), microphone=(), geolocation=(), payment=(self "https://app.midtrans.com" "https://app.sandbox.midtrans.com")',
    ];
}

