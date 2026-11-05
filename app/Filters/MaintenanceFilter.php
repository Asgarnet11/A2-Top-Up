<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\A2Topup;

class MaintenanceFilter implements FilterInterface
{
    /**
     * Inspect maintenance emergency switch and intercept public traffic.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $isMaintenance = (bool) (setting('A2Topup.maintenanceMode') ?? $config->maintenanceMode);

        if (! $isMaintenance) {
            return null;
        }

        $path = trim($request->getUri()->getPath(), '/');
        $adminPath = $config->adminPath ?? 'admin-cp';

        // Whitelisted paths during maintenance (Admin CP, Webhook gateways, static assets)
        if (
            str_starts_with($path, $adminPath) ||
            str_starts_with($path, 'webhook') ||
            str_starts_with($path, 'assets') ||
            str_starts_with($path, 'uploads') ||
            str_starts_with($path, 'favicon')
        ) {
            return null;
        }

        // Return HTTP 503 Service Unavailable with Retry-After: 300
        return response()
            ->setStatusCode(503)
            ->setHeader('Retry-After', '300')
            ->setBody(view('errors/maintenance', [
                'title' => '503 - Sistem Sedang Dalam Pemeliharaan',
            ]));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No-op
    }
}

