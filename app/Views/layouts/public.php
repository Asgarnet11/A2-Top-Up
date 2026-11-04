<?php
$currentPath = trim(service('request')->getUri()->getPath(), '/');
$user = auth()->loggedIn() ? auth()->user() : null;
$isAdmin = $user && $user->inGroup('owner', 'operator');

$userAgent = service('request')->getUserAgent()->getAgentString();
$isBot = (bool) preg_match('/(bot|crawl|spider|slurp|facebookexternalhit|whatsapp|googlebot|bingbot|lighthouse)/i', $userAgent);

$activePromoPopup = null;
if (! $isBot) {
    try {
        $popupModel = new \App\Models\PopupModel();
        $activePromoPopup = $popupModel->getActivePopupForRoute($currentPath);
    } catch (\Throwable $e) {
        log_message('error', 'Error fetching active promo popup: ' . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= esc($title ?? 'Top Up Game & Produk Digital Cepat, Aman, dan Otomatis') ?> - <?= esc(config('App')->siteName) ?></title>
    <meta name="description" content="<?= esc($metaDescription ?? 'Platform top up game dan voucher digital terpercaya di Indonesia. Proses otomatis 24 jam dengan metode pembayaran lengkap.') ?>">

    <!-- Open Graph & Social SEO Meta (E10) -->
    <meta property="og:title" content="<?= esc($title ?? 'Top Up Game & Produk Digital Cepat, Aman, dan Otomatis') ?> - <?= esc(config('App')->siteName) ?>">
    <meta property="og:description" content="<?= esc($metaDescription ?? 'Platform top up game dan voucher digital terpercaya di Indonesia. Proses otomatis 24 jam nonstop.') ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= current_url() ?>">
    <meta property="og:image" content="<?= base_url('assets/img/icon.svg') ?>">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">

    <!-- Preload Hero Display Font (Rule 9: preload hanya font judul hero) -->
    <link rel="preload" href="/assets/fonts/barlow-condensed-700.woff2" as="font" type="font/woff2" crossorigin>

    <!-- Tailwind CSS 4 -->
    <link rel="stylesheet" href="/assets/css/app.css?v=<?= file_exists(FCPATH . 'assets/css/app.css') ? filemtime(FCPATH . 'assets/css/app.css') : '1.0' ?>">

    <!-- Alpine.js -->
    <script src="/assets/js/alpine.min.js" defer></script>

    <!-- CSRF Token Meta -->
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">

    <!-- Structured Data Organization (E10) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "<?= esc(config('App')->siteName) ?>",
        "url": "<?= base_url() ?>",
        "logo": "<?= base_url('assets/img/icon.svg') ?>",
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+6281234567890",
            "contactType": "customer service",
            "areaServed": "ID",
            "availableLanguage": "Indonesian"
        }
    }
    </script>

    <?= $this->renderSection('head') ?>
</head>
<body class="bg-ink-950 text-text-body font-sans antialiased selection:bg-brand-500 selection:text-white min-h-screen flex flex-col overflow-x-hidden pb-[calc(env(safe-area-inset-bottom,0px)+3.8rem)] md:pb-0">

    <!-- Accessible Skip Link (C4) -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:px-4 focus:py-2.5 focus:bg-brand-500 focus:text-white focus:font-bold focus:shadow-glow-brand focus:rounded-lg focus:outline-none focus:ring-2 focus:ring-white">
        Lompat ke konten utama
    </a>

    <!-- Top Navigation Bar (C1, C2, C3) -->
    <header
        x-data="{ mobileMenuOpen: false, userMenuOpen: false, isScrolled: false }"
        @scroll.window="isScrolled = (window.pageYOffset > 15)"
        class="sticky top-0 z-50 transition-all duration-200"
        :class="isScrolled ? 'bg-ink-950/95 backdrop-blur-md border-b border-brand-500/20 shadow-lg py-1' : 'bg-ink-950/90 backdrop-blur-md border-b border-white/5 py-2'"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="/" class="flex items-center gap-3 group focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 rounded-lg p-1">
                <img src="/assets/img/icon.svg" alt="A2 Topup Icon" class="w-8 h-8 group-hover:scale-105 transition-transform">
                <span class="font-display font-bold tracking-tight text-xl text-text-strong uppercase">
                    A2 <span class="text-brand-500">TOPUP</span>
                </span>
            </a>

            <!-- Desktop Menu with Active Crimson Indicator (C3) -->
            <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-7 text-sm font-medium">
                <a href="/" class="<?= $currentPath === '' ? 'text-brand-400 font-bold border-b-2 border-brand-500 pb-1' : 'text-text-strong/90 hover:text-brand-400 transition-colors pb-1' ?>">
                    Beranda
                </a>
                <a href="/game" class="<?= str_starts_with($currentPath, 'game') ? 'text-brand-400 font-bold border-b-2 border-brand-500 pb-1' : 'text-text-strong/90 hover:text-brand-400 transition-colors pb-1' ?>">
                    Daftar Game
                </a>
                <a href="/order/check" class="<?= str_starts_with($currentPath, 'order/check') ? 'text-brand-400 font-bold border-b-2 border-brand-500 pb-1' : 'text-text-strong/90 hover:text-brand-400 transition-colors pb-1' ?>">
                    Lacak Pesanan
                </a>
                <a href="/cara-order" class="<?= str_starts_with($currentPath, 'cara-order') ? 'text-brand-400 font-bold border-b-2 border-brand-500 pb-1' : 'text-text-strong/90 hover:text-brand-400 transition-colors pb-1' ?>">
                    Cara Order
                </a>
                <a href="/faq" class="<?= str_starts_with($currentPath, 'faq') ? 'text-brand-400 font-bold border-b-2 border-brand-500 pb-1' : 'text-text-strong/90 hover:text-brand-400 transition-colors pb-1' ?>">
                    Bantuan
                </a>
            </nav>

            <!-- Actions & User Account Dropdown (C2) -->
            <div class="flex items-center gap-2.5 sm:gap-3">
                <?php if ($user): ?>
                    <!-- Logged In User Dropdown -->
                    <div class="relative" @click.away="userMenuOpen = false">
                        <button
                            type="button"
                            @click="userMenuOpen = !userMenuOpen"
                            class="flex items-center gap-2 p-1 sm:px-2.5 sm:py-1.5 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                        >
                            <div class="w-7 h-7 rounded-full bg-brand-600 text-white font-bold text-xs flex items-center justify-center">
                                <?= strtoupper(substr($user->username ?? 'U', 0, 1)) ?>
                            </div>
                            <span class="text-xs font-semibold text-text-strong hidden sm:inline-block">
                                <?= esc($user->username ?? 'Akun') ?>
                            </span>
                            <svg class="w-3.5 h-3.5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div
                            x-show="userMenuOpen"
                            x-transition.opacity.duration.150ms
                            class="absolute right-0 mt-2 w-52 bg-ink-900 border border-brand-500/30 rounded-2xl shadow-2xl p-2 z-50 text-xs space-y-1"
                            style="display: none;"
                        >
                            <div class="px-3 py-2 border-b border-white/5">
                                <div class="font-bold text-text-strong truncate"><?= esc($user->username ?? 'Pengguna') ?></div>
                                <div class="text-xs text-text-muted truncate"><?= esc($user->email ?? '') ?></div>
                            </div>
                            <a href="/dashboard" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-text-strong hover:bg-brand-500/10 hover:text-brand-300 transition-colors">
                                <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                <span>Dashboard Saya</span>
                            </a>
                            <a href="/dashboard/transaksi" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-text-strong hover:bg-brand-500/10 hover:text-brand-300 transition-colors">
                                <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <span>Riwayat Pesanan</span>
                            </a>
                            <?php if ($isAdmin): ?>
                                <!-- Panel Admin link in dropdown ONLY (C2) -->
                                <a href="/admin-cp" class="flex items-center justify-between px-3 py-2 rounded-xl text-brand-400 bg-brand-500/10 hover:bg-brand-500/20 font-bold transition-colors">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span>Panel Admin</span>
                                    </span>
                                    <span class="px-1.5 py-0.5 rounded bg-brand-500 text-white text-xs uppercase font-mono">Staff</span>
                                </a>
                            <?php endif; ?>
                            <div class="border-t border-white/5 pt-1">
                                <a href="/logout" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-rose-400 hover:bg-rose-500/10 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    <span>Keluar</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Guest: Masuk & Daftar -->
                    <a href="/login" class="text-xs font-semibold text-text-strong hover:text-brand-400 px-2 sm:px-3 py-2 transition-colors">
                        Masuk
                    </a>
                    <a href="/register" class="hidden sm:inline-block text-xs font-semibold text-text-muted hover:text-text-strong px-2 py-2 transition-colors">
                        Daftar
                    </a>
                <?php endif; ?>

                <!-- Primary CTA Button (B4) -->
                <a href="/game" class="cut-corner bg-brand-500 hover:bg-brand-600 text-white font-sans font-bold tracking-wider text-xs sm:text-sm px-4 sm:px-5 py-2 uppercase shadow-glow-brand transition-all flex items-center gap-1.5 shrink-0">
                    <span>Top Up Sekarang</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>

                <!-- Mobile Hamburger Button (C1) -->
                <button
                    type="button"
                    @click="mobileMenuOpen = true"
                    aria-label="Buka Menu Navigasi"
                    class="md:hidden p-2 rounded-xl text-text-strong bg-white/5 border border-white/10 hover:border-brand-500/50 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer Menu Modal (C1) -->
        <div x-show="mobileMenuOpen" x-transition.opacity class="fixed inset-0 bg-ink-950/80 backdrop-blur-sm z-50 md:hidden" style="display: none;"></div>
        <div
            x-show="mobileMenuOpen"
            @click.away="mobileMenuOpen = false"
            x-transition:enter="transition ease-out duration-250 transform"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="fixed inset-y-0 right-0 w-72 max-w-[85vw] bg-ink-900 border-l border-white/10 p-5 z-50 flex flex-col justify-between md:hidden shadow-2xl"
            style="display: none;"
        >
            <div class="space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-white/10">
                    <div class="flex items-center gap-2.5">
                        <img src="/assets/img/icon.svg" alt="A2 Topup" class="w-7 h-7">
                        <span class="font-sans font-bold text-lg text-text-strong uppercase tracking-tight">
                            A2 <span class="text-brand-500">TOPUP</span>
                        </span>
                    </div>
                    <button type="button" @click="mobileMenuOpen = false" aria-label="Tutup Menu" class="p-1.5 rounded-lg text-text-muted hover:text-text-strong cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Navigation List -->
                <nav class="space-y-1 text-sm font-semibold">
                    <a href="/" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl <?= $currentPath === '' ? 'bg-brand-500 text-white font-bold' : 'text-text-strong hover:bg-white/5' ?>">
                        <span>Beranda</span>
                    </a>
                    <a href="/game" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl <?= str_starts_with($currentPath, 'game') ? 'bg-brand-500 text-white font-bold' : 'text-text-strong hover:bg-white/5' ?>">
                        <span>Daftar Game</span>
                    </a>
                    <a href="/order/check" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl <?= str_starts_with($currentPath, 'order/check') ? 'bg-brand-500 text-white font-bold' : 'text-text-strong hover:bg-white/5' ?>">
                        <span>Lacak Pesanan</span>
                    </a>
                    <a href="/cara-order" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl <?= str_starts_with($currentPath, 'cara-order') ? 'bg-brand-500 text-white font-bold' : 'text-text-strong hover:bg-white/5' ?>">
                        <span>Cara Order</span>
                    </a>
                    <a href="/faq" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl <?= str_starts_with($currentPath, 'faq') ? 'bg-brand-500 text-white font-bold' : 'text-text-strong hover:bg-white/5' ?>">
                        <span>Bantuan (FAQ)</span>
                    </a>
                    <a href="/kontak" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl <?= str_starts_with($currentPath, 'kontak') ? 'bg-brand-500 text-white font-bold' : 'text-text-strong hover:bg-white/5' ?>">
                        <span>Kontak CS 24 Jam</span>
                    </a>
                </nav>
            </div>

            <!-- Drawer Bottom Panel -->
            <div class="pt-4 border-t border-white/10 space-y-2">
                <?php if ($user): ?>
                    <div class="px-2 py-1 text-xs text-text-muted">
                        Masuk sebagai <strong class="text-text-strong"><?= esc($user->username ?? 'Pengguna') ?></strong>
                    </div>
                    <a href="/dashboard" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-white/5 border border-white/10 text-xs font-bold text-text-strong">
                        Buka Dashboard
                    </a>
                    <?php if ($isAdmin): ?>
                        <a href="/admin-cp" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-brand-500/20 border border-brand-500/40 text-xs font-bold text-brand-400">
                            Panel Admin
                        </a>
                    <?php endif; ?>
                    <a href="/logout" class="block text-center text-xs text-rose-400 py-1">
                        Keluar Akun
                    </a>
                <?php else: ?>
                    <a href="/login" class="flex items-center justify-center w-full py-2.5 rounded-xl bg-brand-500 text-white font-sans font-bold uppercase tracking-wider text-xs shadow-glow-brand">
                        Masuk Akun
                    </a>
                    <a href="/register" class="flex items-center justify-center w-full py-2.5 rounded-xl bg-white/5 border border-white/10 text-xs font-semibold text-text-strong">
                        Daftar Baru
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1" id="main-content">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer Redesign with Accordion for Mobile (E6, E7) -->
    <footer class="bg-ink-900 border-t border-white/5 mt-10 sm:mt-16 pt-10 sm:pt-16 pb-12" x-data="{ openCol: null }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-10 mb-10">
                <!-- Brand & Legal Info -->
                <div class="md:col-span-1 space-y-3.5">
                    <div class="flex items-center gap-3">
                        <img src="/assets/img/icon.svg" alt="A2 Topup" class="w-8 h-8">
                        <span class="font-display font-bold text-xl text-text-strong uppercase tracking-tight">
                            A2 <span class="text-brand-400">TOPUP</span>
                        </span>
                    </div>
                    <p class="text-xs text-text-body leading-relaxed">
                        Platform penyedia layanan top up voucher game dan produk digital otomatis nomor satu. Transaksi kilat 24 jam dengan sistem keamanan terpercaya.
                    </p>
                    <div class="pt-2 text-xs font-mono text-text-muted space-y-1">
                        <div>PT A2 Digital Solusindo</div>
                        <div>NIB: 1234567890123 &bull; PSE Kominfo Terdaftar</div>
                        <div class="text-emerald-400 font-bold">Layanan CS: 24 Jam Nonstop</div>
                    </div>
                </div>

                <!-- Column 1: Peta Situs (Accordion on Mobile) -->
                <div class="border-b md:border-b-0 border-white/5 pb-3 md:pb-0">
                    <button
                        type="button"
                        @click="openCol = (openCol === 1 ? null : 1)"
                        class="w-full flex items-center justify-between font-sans font-bold uppercase tracking-wider text-sm text-text-strong mb-2 md:mb-4 focus:outline-none"
                    >
                        <span>Peta Situs</span>
                        <svg class="w-4 h-4 md:hidden text-text-muted transition-transform" :class="openCol === 1 ? 'rotate-180 text-brand-400' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <ul class="space-y-2.5 text-xs text-text-body" :class="openCol === 1 ? 'block' : 'hidden md:block'">
                        <li><a href="/" class="hover:text-brand-400 transition-colors">Beranda</a></li>
                        <li><a href="/game" class="hover:text-brand-400 transition-colors">Semua Game</a></li>
                        <li><a href="/order/check" class="hover:text-brand-400 transition-colors">Lacak Status Pesanan</a></li>
                        <li><a href="/cara-order" class="hover:text-brand-400 transition-colors">Panduan Cara Order</a></li>
                    </ul>
                </div>

                <!-- Column 2: Pusat Bantuan & Kebijakan -->
                <div class="border-b md:border-b-0 border-white/5 pb-3 md:pb-0">
                    <button
                        type="button"
                        @click="openCol = (openCol === 2 ? null : 2)"
                        class="w-full flex items-center justify-between font-sans font-bold uppercase tracking-wider text-sm text-text-strong mb-2 md:mb-4 focus:outline-none"
                    >
                        <span>Bantuan &amp; Legal</span>
                        <svg class="w-4 h-4 md:hidden text-text-muted transition-transform" :class="openCol === 2 ? 'rotate-180 text-brand-400' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <ul class="space-y-2.5 text-xs text-text-body" :class="openCol === 2 ? 'block' : 'hidden md:block'">
                        <li><a href="/faq" class="hover:text-brand-400 transition-colors">Pertanyaan Umum (FAQ)</a></li>
                        <li><a href="/syarat" class="hover:text-brand-400 transition-colors">Syarat dan Ketentuan</a></li>
                        <li><a href="/syarat#refund" class="hover:text-brand-400 transition-colors font-bold text-brand-400">Kebijakan Pengembalian (Refund)</a></li>
                        <li><a href="/privasi" class="hover:text-brand-400 transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="/kontak" class="hover:text-brand-400 transition-colors">Hubungi Layanan CS</a></li>
                    </ul>
                </div>

                <!-- Column 3: Keamanan Pembayaran -->
                <div>
                    <h3 class="font-sans font-bold uppercase tracking-wider text-sm text-text-strong mb-3 md:mb-4">
                        Metode Resmi
                    </h3>
                    <p class="text-xs text-text-muted mb-3 leading-relaxed">
                        Transaksi terenkripsi 256-bit dan diawasi oleh gateway resmi berlisensi Bank Indonesia.
                    </p>
                    <div class="flex flex-wrap gap-2.5 items-center">
                        <span class="h-8 px-2.5 rounded-lg bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="QRIS Standar Nasional">
                            <img src="/assets/img/payments/qris.svg" alt="QRIS" class="h-4.5 w-auto object-contain">
                        </span>
                        <span class="h-8 px-2.5 rounded-lg bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="BCA Virtual Account">
                            <img src="/assets/img/payments/bca.svg" alt="BCA" class="h-4.5 w-auto object-contain">
                        </span>
                        <span class="h-8 px-2.5 rounded-lg bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="Mandiri Virtual Account">
                            <img src="/assets/img/payments/mandiri.svg" alt="Mandiri" class="h-4.5 w-auto object-contain">
                        </span>
                        <span class="h-8 px-2.5 rounded-lg bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="BNI Virtual Account">
                            <img src="/assets/img/payments/bni.svg" alt="BNI" class="h-4.5 w-auto object-contain">
                        </span>
                        <span class="h-8 px-2.5 rounded-lg bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="BRI Virtual Account">
                            <img src="/assets/img/payments/bri.svg" alt="BRI" class="h-4.5 w-auto object-contain">
                        </span>
                        <span class="h-8 px-2.5 rounded-lg bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="Permata Virtual Account">
                            <img src="/assets/img/payments/permata.svg" alt="Permata" class="h-4.5 w-auto object-contain">
                        </span>
                        <span class="h-8 px-2.5 rounded-lg bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="GoPay">
                            <img src="/assets/img/payments/gopay.svg" alt="GoPay" class="h-4.5 w-auto object-contain">
                        </span>
                        <span class="h-8 px-2.5 rounded-lg bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="DANA">
                            <img src="/assets/img/payments/dana.svg" alt="DANA" class="h-4.5 w-auto object-contain">
                        </span>
                        <span class="h-8 px-2.5 rounded-lg bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="OVO">
                            <img src="/assets/img/payments/ovo.svg" alt="OVO" class="h-4.5 w-auto object-contain">
                        </span>
                        <span class="h-8 px-2.5 rounded-lg bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="ShopeePay">
                            <img src="/assets/img/payments/shopeepay.svg" alt="ShopeePay" class="h-4.5 w-auto object-contain">
                        </span>
                        <span class="h-8 px-2.5 rounded-lg bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="Visa / Mastercard">
                            <img src="/assets/img/payments/credit-card.svg" alt="Visa & Mastercard" class="h-4.5 w-auto object-contain">
                        </span>
                        <span class="h-8 px-2.5 rounded-lg bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="PayPal Global">
                            <img src="/assets/img/payments/paypal.svg" alt="PayPal" class="h-4.5 w-auto object-contain">
                        </span>
                    </div>
                </div>
            </div>

            <!-- Disclaimer Legibilitas & Copyright (E6, G1) -->
            <div class="pt-6 border-t border-white/10 space-y-3">
                <p class="text-xs text-text-muted leading-relaxed">
                    <strong>Pemberitahuan Hak Cipta:</strong> A2 Topup bukan bagian dari atau terafiliasi resmi dengan publisher game mana pun. Seluruh hak cipta, judul game, logo merek dagang, dan materi terkait adalah milik masing-masing pemilik hak cipta resmi.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-text-muted gap-3 pt-2">
                    <p>&copy; <?= date('Y') ?> <?= esc(config('App')->siteName) ?>. Seluruh hak cipta dilindungi.</p>
                    <div class="flex items-center gap-5">
                        <a href="/syarat" class="hover:text-text-strong transition-colors">Syarat Layanan</a>
                        <a href="/privasi" class="hover:text-text-strong transition-colors">Privasi</a>
                        <a href="/kontak" class="hover:text-text-strong transition-colors">Kontak CS</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Fixed Bottom Navigation Bar (C1) -->
    <nav aria-label="Navigasi Bawah" class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-ink-950/95 backdrop-blur-lg border-t border-white/10 flex items-center justify-around h-14 pb-[env(safe-area-inset-bottom,0px)] px-2">
        <a href="/" class="flex flex-col items-center justify-center w-14 h-full text-xs font-semibold transition-colors <?= $currentPath === '' ? 'text-brand-400 font-bold' : 'text-text-muted hover:text-text-strong' ?>">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span>Beranda</span>
        </a>
        <a href="/game" class="flex flex-col items-center justify-center w-14 h-full text-xs font-semibold transition-colors <?= str_starts_with($currentPath, 'game') ? 'text-brand-400 font-bold' : 'text-text-muted hover:text-text-strong' ?>">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
            <span>Game</span>
        </a>
        <a href="/order/check" class="flex flex-col items-center justify-center w-14 h-full text-xs font-semibold transition-colors <?= str_starts_with($currentPath, 'order/check') ? 'text-brand-400 font-bold' : 'text-text-muted hover:text-text-strong' ?>">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <span>Lacak</span>
        </a>
        <a href="/faq" class="flex flex-col items-center justify-center w-14 h-full text-xs font-semibold transition-colors <?= str_starts_with($currentPath, 'faq') ? 'text-brand-400 font-bold' : 'text-text-muted hover:text-text-strong' ?>">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Bantuan</span>
        </a>
        <a href="<?= $user ? '/dashboard' : '/login' ?>" class="flex flex-col items-center justify-center w-14 h-full text-xs font-semibold transition-colors <?= (str_starts_with($currentPath, 'dashboard') || str_starts_with($currentPath, 'login')) ? 'text-brand-400 font-bold' : 'text-text-muted hover:text-text-strong' ?>">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span>Akun</span>
        </a>
    </nav>

    <!-- Floating Help Button (A3, F4) -->
    <a
        href="/kontak"
        aria-label="Bantuan Layanan Pelanggan"
        class="fixed bottom-[calc(env(safe-area-inset-bottom,0px)+4.75rem)] md:bottom-6 right-4 sm:right-6 z-40 bg-brand-500 hover:bg-brand-600 text-white p-3 sm:p-3.5 rounded-full shadow-glow-brand transition-transform hover:scale-110 flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-brand-400"
    >
        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
    </a>

    <!-- Back to Top Button (E9) -->
    <button
        type="button"
        x-data="{ showTop: false }"
        @scroll.window="showTop = (window.pageYOffset > 450)"
        x-show="showTop"
        x-transition.opacity.duration.200ms
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        aria-label="Kembali ke atas"
        class="fixed bottom-[calc(env(safe-area-inset-bottom,0px)+8.25rem)] md:bottom-20 right-4 sm:right-6 z-40 bg-ink-900/90 hover:bg-brand-500 border border-white/15 hover:border-brand-500 text-text-muted hover:text-white p-2.5 sm:p-3 rounded-full shadow-lg transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-brand-400"
        style="display: none;"
    >
        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
        </svg>
    </button>

    <!-- Promotional Popup Banner Modal (PRD 4.5) -->
    <?php if ($activePromoPopup): ?>
        <?= view('components/promo_modal', ['popup' => $activePromoPopup]) ?>
    <?php endif; ?>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
