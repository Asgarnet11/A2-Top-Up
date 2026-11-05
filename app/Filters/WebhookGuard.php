<?php

declare(strict_types=1);

namespace App\Filters;

use App\Models\RiskEventModel;
use App\Models\WebhookEventModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class WebhookGuard implements FilterInterface
{
    /**
     * Inspect incoming webhook traffic.
     * Enforces fail-closed signing secret requirements, IP allowlisting, and signature checks.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $method = strtoupper($request->getMethod());
        if ($method === 'GET') {
            // Allow informational status check
            return null;
        }

        $path = trim($request->getUri()->getPath(), '/');
        $ip = (string) $request->getIPAddress();
        $riskModel = new RiskEventModel();

        // 1. IP Allowlist verification (if configured in .env)
        $allowlistRaw = (string) env('WEBHOOK_IP_ALLOWLIST', '');
        if ($allowlistRaw !== '') {
            $allowedIps = array_map('trim', explode(',', $allowlistRaw));
            // Check if client IP is allowed (also allow localhost / 127.0.0.1 for development)
            if (!in_array($ip, $allowedIps, true) && !in_array($ip, ['127.0.0.1', '::1'], true)) {
                $riskModel->record(
                    'webhook_ip_rejected',
                    $ip,
                    null,
                    'high',
                    ['path' => $path, 'allowed' => $allowedIps],
                    'rejected'
                );

                return response()
                    ->setStatusCode(403)
                    ->setJSON([
                        'status'  => 'error',
                        'message' => 'Akses ditolak: Alamat IP tidak terdaftar dalam allowlist webhook.',
                    ]);
            }
        }

        // 2. Fail-Closed Secret Configuration Checks
        $isProduction = (bool) (env('CI_ENVIRONMENT') === 'production');

        if (str_contains($path, 'midtrans')) {
            $gatewayDriver = (string) env('PAYMENT_GATEWAY_DRIVER', 'fake');
            $serverKey = trim((string) env('MIDTRANS_SERVER_KEY', ''));

            // In production, or when midtrans driver is active, server key MUST NOT be empty
            if ($gatewayDriver === 'midtrans' || $isProduction) {
                if ($serverKey === '') {
                    $riskModel->record(
                        'webhook_secret_missing',
                        $ip,
                        null,
                        'critical',
                        ['gateway' => 'midtrans'],
                        'fail_closed_blocked'
                    );

                    return response()
                        ->setStatusCode(500)
                        ->setJSON([
                            'status'  => 'error',
                            'message' => 'Fail-closed: MIDTRANS_SERVER_KEY tidak terkonfigurasi. Webhook dinonaktifkan demi keamanan.',
                        ]);
                }
            }

            // Check signature presence in request body
            $rawBody = (string) $request->getBody();
            $payload = [];
            if ($rawBody !== '' && json_validate($rawBody)) {
                $payload = json_decode($rawBody, true) ?? [];
            } else {
                $payload = $request->getPost();
            }

            $sigKey = (string) ($payload['signature_key'] ?? '');
            if ($sigKey === '' && !empty($payload)) {
                $riskModel->record(
                    'webhook_missing_signature',
                    $ip,
                    null,
                    'critical',
                    ['payload' => $payload],
                    'rejected'
                );

                return response()
                    ->setStatusCode(400)
                    ->setJSON([
                        'status'  => 'error',
                        'message' => 'Signature key tidak ditemukan dalam payload webhook.',
                    ]);
            }
        }

        if (str_contains($path, 'digiflazz')) {
            $providerDriver = (string) env('PROVIDER_DRIVER', 'fake');
            $secret = trim((string) env('DIGIFLAZZ_WEBHOOK_SECRET', ''));

            if ($providerDriver === 'digiflazz' || $isProduction) {
                if ($secret === '') {
                    $riskModel->record(
                        'webhook_secret_missing',
                        $ip,
                        null,
                        'critical',
                        ['provider' => 'digiflazz'],
                        'fail_closed_blocked'
                    );

                    return response()
                        ->setStatusCode(500)
                        ->setJSON([
                            'status'  => 'error',
                            'message' => 'Fail-closed: DIGIFLAZZ_WEBHOOK_SECRET tidak terkonfigurasi. Webhook dinonaktifkan demi keamanan.',
                        ]);
                }
            }

            $sigHeader = (string) ($request->getHeaderLine('X-Hub-Signature') ?: $request->getHeaderLine('X-Digiflazz-Delivery'));
            if ($sigHeader === '') {
                $riskModel->record(
                    'webhook_missing_signature',
                    $ip,
                    null,
                    'critical',
                    ['source' => 'digiflazz'],
                    'rejected'
                );

                return response()
                    ->setStatusCode(400)
                    ->setJSON([
                        'status'  => 'error',
                        'message' => 'Header tanda tangan webhook Digiflazz (X-Hub-Signature) tidak ditemukan.',
                    ]);
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No-op
    }
}

