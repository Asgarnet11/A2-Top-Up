<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Top Up Game & Produk Digital Cepat, Aman, dan Otomatis') ?> - <?= esc(config('App')->siteName) ?></title>
    <meta name="description" content="<?= esc($metaDescription ?? 'Platform top up game dan voucher digital terpercaya di Indonesia. Proses otomatis 24 jam dengan metode pembayaran lengkap.') ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">

    <!-- Preload Hero Display Font -->
    <link rel="preload" href="/assets/fonts/barlow-condensed-700.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/plus-jakarta-sans.woff2" as="font" type="font/woff2" crossorigin>

    <!-- Tailwind CSS 4 -->
    <link rel="stylesheet" href="/assets/css/app.css?v=<?= file_exists(FCPATH . 'assets/css/app.css') ? filemtime(FCPATH . 'assets/css/app.css') : '1.0' ?>">

    <!-- Alpine.js -->
    <script src="/assets/js/alpine.min.js" defer></script>

    <!-- CSRF Token Meta -->
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">

    <?= $this->renderSection('head') ?>
</head>
<body class="bg-ink-950 text-text-body font-sans antialiased selection:bg-brand-500 selection:text-white min-h-screen flex flex-col">

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-50 bg-ink-950/90 backdrop-blur-md border-b border-white/5 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="/" class="flex items-center gap-3 group focus:outline-none focus:ring-2 focus:ring-brand-400 rounded-lg p-1">
                <img src="/assets/img/icon.svg" alt="A2 Topup Icon" class="w-8 h-8 group-hover:scale-105 transition-transform">
                <span class="font-display font-bold tracking-tight text-xl text-text-strong uppercase">
                    A2 <span class="text-brand-500">TOPUP</span>
                </span>
            </a>

            <!-- Desktop Menu -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="/" class="text-text-strong hover:text-brand-400 transition-colors">Beranda</a>
                <a href="/game" class="text-text-muted hover:text-text-strong transition-colors">Daftar Game</a>
                <a href="/order/check" class="text-text-muted hover:text-text-strong transition-colors">Lacak Pesanan</a>
                <a href="/cara-order" class="text-text-muted hover:text-text-strong transition-colors">Cara Order</a>
                <a href="/faq" class="text-text-muted hover:text-text-strong transition-colors">Bantuan</a>
            </nav>

            <!-- Actions -->
            <div class="flex items-center gap-3">
                <?php if (auth()->loggedIn()): ?>
                    <a href="/dashboard" class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 text-xs font-semibold text-text-strong bg-white/5 hover:bg-white/10 border border-white/10 rounded-full transition-colors">
                        <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span><?= esc(auth()->user()->username ?? 'Akun Saya') ?></span>
                    </a>
                <?php else: ?>
                    <a href="/login" class="text-xs font-semibold text-text-strong hover:text-brand-400 px-3 py-2 transition-colors">
                        Masuk
                    </a>
                <?php endif; ?>

                <a href="/game" class="cut-corner bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-sm px-5 py-2 uppercase shadow-glow-brand transition-all flex items-center gap-2">
                    <span>Top Up Sekarang</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="bg-ink-900 border-t border-white/5 mt-12 sm:mt-16 pt-12 sm:pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <div class="md:col-span-1 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="/assets/img/icon.svg" alt="A2 Topup" class="w-7 h-7">
                        <span class="font-display font-bold text-lg text-text-strong uppercase tracking-tight">
                            A2 <span class="text-brand-400">TOPUP</span>
                        </span>
                    </div>
                    <p class="text-xs text-text-muted leading-relaxed">
                        Platform penyedia layanan top up voucher game dan produk digital otomatis nomor satu. Transaksi kilat 24 jam dengan sistem keamanan transaksi terpercaya.
                    </p>
                    <p class="text-[11px] text-text-muted">
                        A2 Topup bukan bagian dari atau terafiliasi resmi dengan publisher game mana pun. Seluruh hak cipta dan merek dagang adalah milik pemilik masing-masing.
                    </p>
                </div>

                <div>
                    <h3 class="font-display font-bold uppercase tracking-wider text-sm text-text-strong mb-4">Peta Situs</h3>
                    <ul class="space-y-2 text-xs">
                        <li><a href="/" class="hover:text-brand-400 transition-colors">Beranda</a></li>
                        <li><a href="/game" class="hover:text-brand-400 transition-colors">Semua Game</a></li>
                        <li><a href="/order/check" class="hover:text-brand-400 transition-colors">Cek Status Pesanan</a></li>
                        <li><a href="/cara-order" class="hover:text-brand-400 transition-colors">Panduan Cara Order</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-display font-bold uppercase tracking-wider text-sm text-text-strong mb-4">Pusat Bantuan</h3>
                    <ul class="space-y-2 text-xs">
                        <li><a href="/faq" class="hover:text-brand-400 transition-colors">Pertanyaan Umum (FAQ)</a></li>
                        <li><a href="/syarat" class="hover:text-brand-400 transition-colors">Syarat dan Ketentuan</a></li>
                        <li><a href="/privasi" class="hover:text-brand-400 transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="/kontak" class="hover:text-brand-400 transition-colors">Hubungi Layanan Pelanggan</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-display font-bold uppercase tracking-wider text-sm text-text-strong mb-4">Keamanan Pembayaran</h3>
                    <p class="text-xs text-text-muted mb-3 leading-relaxed">
                        Seluruh transaksi diproses melalui gateway berlisensi Bank Indonesia dengan standar enkripsi tinggi.
                    </p>
                    <div class="flex flex-wrap gap-2 text-[11px] text-text-muted">
                        <span class="px-2.5 py-1 bg-ink-800 rounded border border-white/5">QRIS</span>
                        <span class="px-2.5 py-1 bg-ink-800 rounded border border-white/5">BCA VA</span>
                        <span class="px-2.5 py-1 bg-ink-800 rounded border border-white/5">Mandiri VA</span>
                        <span class="px-2.5 py-1 bg-ink-800 rounded border border-white/5">BNI VA</span>
                        <span class="px-2.5 py-1 bg-ink-800 rounded border border-white/5">GoPay</span>
                        <span class="px-2.5 py-1 bg-ink-800 rounded border border-white/5">DANA</span>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between text-xs text-text-muted gap-4">
                <p>&copy; <?= date('Y') ?> <?= esc(config('App')->siteName) ?>. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-6">
                    <a href="/syarat" class="hover:text-text-strong transition-colors">Syarat Layanan</a>
                    <a href="/privasi" class="hover:text-text-strong transition-colors">Privasi</a>
                    <a href="/kontak" class="hover:text-text-strong transition-colors">Kontak CS</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Help Button (Customer Support) with Safe Area (A3) -->
    <a href="/kontak" aria-label="Bantuan Layanan Pelanggan" class="fixed bottom-[calc(env(safe-area-inset-bottom,0px)+1.25rem)] right-4 sm:bottom-6 sm:right-6 z-40 bg-brand-500 hover:bg-brand-600 text-white p-3 sm:p-3.5 rounded-full shadow-glow-brand transition-transform hover:scale-110 flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-brand-400">
        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
        </svg>
    </a>

    <?= $this->renderSection('scripts') ?>
</body>
</html>

