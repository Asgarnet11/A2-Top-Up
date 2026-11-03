<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Endpoint Rate Limiting Filter conforming to docs/SECURITY.md Section 4.1.
 * Supports configurable capacity and decay window via route filter arguments.
 *
 * Example route definition:
 *   ['filter' => 'ratelimit:10,60']  // 10 requests per 60 seconds
 */
class RateLimitFilter implements FilterInterface
{
    /**
     * Inspect request against rate limit thresholds.
     *
     * @param list<string>|null $arguments [0 => capacity, 1 => seconds]
     * @return ResponseInterface|null
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $capacity = isset($arguments[0]) ? (int) $arguments[0] : 60;
        $seconds  = isset($arguments[1]) ? (int) $arguments[1] : 60;

        $ip = $request->getIPAddress();
        $uriPath = $request->getUri()->getPath();
        $key = 'rl_' . md5($uriPath . '_' . $ip);

        $throttler = service('throttler');
        $allowed = $throttler->check($key, $capacity, $seconds, 1);

        if (!$allowed) {
            $tokenTime = $throttler->getTokenTime();
            $retryAfter = $tokenTime > 0 ? $tokenTime : $seconds;

            log_message('warning', sprintf(
                '[RateLimitFilter] IP %s throttled on route %s (limit: %d req/%ds, retry_after: %ds)',
                $ip,
                $uriPath,
                $capacity,
                $seconds,
                $retryAfter
            ));

            $response = service('response')
                ->setStatusCode(429)
                ->setHeader('Retry-After', (string) $retryAfter);

            $isJson = false;
            if (method_exists($request, 'isAJAX') && $request->isAJAX()) {
                $isJson = true;
            } elseif (str_contains((string) $request->getHeaderLine('Accept'), 'application/json')) {
                $isJson = true;
            } elseif (str_starts_with($uriPath, 'webhook/')) {
                $isJson = true;
            }

            if ($isJson) {
                return $response->setJSON([
                    'status'      => 'error',
                    'message'     => 'Terlalu banyak permintaan. Silakan tunggu beberapa saat lagi.',
                    'retry_after' => $retryAfter,
                ]);
            }

            return $response->setBody(
                '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>429 Terlalu Banyak Permintaan</title>'
                . '<style>body{background:#0a0d14;color:#f3f4f6;font-family:ui-sans-serif,system-ui,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;}'
                . '.card{background:#111827;border:1px solid #1f2937;padding:2rem;border-radius:0.75rem;max-width:28rem;text-align:center;box-shadow:0 10px 15px -3px rgba(0,0,0,0.5);}'
                . 'h1{color:#ef4444;font-size:1.5rem;margin-bottom:0.75rem;}p{color:#9ca3af;font-size:0.875rem;line-height:1.5;}</style></head>'
                . '<body><div class="card"><h1>429 - Terlalu Banyak Permintaan</h1>'
                . '<p>Sistem mendeteksi lonjakan akses dari perangkat Anda. Silakan tunggu <strong>' . $retryAfter . ' detik</strong> sebelum mencoba kembali.</p>'
                . '</div></body></html>'
            );
        }

        return null;
    }

    /**
     * Post-request processing.
     *
     * @param list<string>|null $arguments
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}

