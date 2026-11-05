<?php

declare(strict_types=1);

/**
 * 500 Production Exception View (CodeIgniter HTML Error)
 * Sets HTTP status 500 and renders the public layout error_500 view.
 */

if (! headers_sent()) {
    http_response_code(500);
}

try {
    echo view('errors/error_500', [
        'title' => '500 - Terjadi Kendala Sistem',
    ]);
} catch (\Throwable $e) {
    // Ultra-safe fallback if framework services cannot render
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>500 - Kendala Sistem</title><link rel="stylesheet" href="/assets/css/app.css"></head><body class="bg-ink-950 text-white flex items-center justify-center min-h-screen p-4 text-center"><div class="space-y-4"><h1 class="text-3xl font-black">500 - Terjadi Kendala Sistem</h1><p class="text-sm text-text-muted">Sistem kami sedang mengalami kendala. Mohon coba beberapa saat lagi.</p><a href="/" class="cut-corner px-6 py-3 bg-brand-500 text-white font-bold text-xs uppercase inline-block">Kembali ke Beranda</a></div></body></html>';
}
