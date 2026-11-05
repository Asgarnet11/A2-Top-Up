<?php

declare(strict_types=1);

/**
 * 404 Exception View (CodeIgniter HTML Error)
 * Sets HTTP status 404 and renders the public layout error_404 view.
 */

if (! headers_sent()) {
    http_response_code(404);
}

try {
    echo view('errors/error_404', [
        'title' => '404 - Halaman Tidak Ditemukan',
    ]);
} catch (\Throwable $e) {
    // Ultra-safe fallback if framework services cannot render
    http_response_code(404);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>404 - Tidak Ditemukan</title><link rel="stylesheet" href="/assets/css/app.css"></head><body class="bg-ink-950 text-white flex items-center justify-center min-h-screen p-4 text-center"><div class="space-y-4"><h1 class="text-3xl font-black">404 - Halaman Tidak Ditemukan</h1><p class="text-sm text-text-muted">Halaman yang Anda tuju tidak ditemukan.</p><a href="/" class="cut-corner px-6 py-3 bg-brand-500 text-white font-bold text-xs uppercase inline-block">Kembali ke Beranda</a></div></body></html>';
}
