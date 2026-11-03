<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard Pengguna') ?> - <?= esc(config('App')->siteName) ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">

    <!-- Fonts -->
    <link rel="preload" href="/assets/fonts/plus-jakarta-sans.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/barlow-condensed-700.woff2" as="font" type="font/woff2" crossorigin>

    <!-- Tailwind CSS 4 -->
    <link rel="stylesheet" href="/assets/css/app.css?v=<?= file_exists(FCPATH . 'assets/css/app.css') ? filemtime(FCPATH . 'assets/css/app.css') : '1.0' ?>">

    <!-- CSRF Token Meta -->
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">

    <?= $this->renderSection('head') ?>
</head>
<body class="bg-dashboard text-text-body font-sans antialiased selection:bg-brand-500 selection:text-white min-h-screen pb-20 md:pb-6">

    <div class="max-w-[1600px] mx-auto p-3 sm:p-5 flex gap-5 min-h-screen">

        <!-- Desktop Floating Glass Sidebar -->
        <aside class="hidden md:flex flex-col w-60 glass rounded-3xl p-5 shrink-0 sticky top-5 h-[calc(100vh-2.5rem)] justify-between">
            <div class="space-y-8">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3 px-2">
                    <img src="/assets/img/icon.svg" alt="A2 Topup" class="w-8 h-8">
                    <span class="font-display font-bold text-lg text-text-strong uppercase tracking-tight">
                        A2 <span class="text-brand-500">TOPUP</span>
                    </span>
                </a>

                <!-- Navigation Links -->
                <nav class="space-y-1.5 text-sm font-medium">
                    <?php
                        $uri = service('uri')->getPath();
                    ?>
                    <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= $uri === 'dashboard' ? 'bg-gradient-to-r from-brand-600 to-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="/dashboard/games" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= str_starts_with($uri, 'dashboard/games') ? 'bg-gradient-to-r from-brand-600 to-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Daftar Game</span>
                    </a>

                    <a href="/game" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all text-text-muted hover:text-text-strong hover:bg-white/5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <span>Jelajahi Toko</span>
                    </a>

                    <a href="/dashboard/transaksi" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= str_starts_with($uri, 'dashboard/transaksi') ? 'bg-gradient-to-r from-brand-600 to-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                        <span>Riwayat Pembelian</span>
                    </a>

                    <a href="/dashboard/pembayaran" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= str_starts_with($uri, 'dashboard/pembayaran') ? 'bg-gradient-to-r from-brand-600 to-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        <span>Pembayaran</span>
                    </a>

                    <a href="/dashboard/notifikasi" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= str_starts_with($uri, 'dashboard/notifikasi') ? 'bg-gradient-to-r from-brand-600 to-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span>Notifikasi</span>
                    </a>
                    <a href="/dashboard/favorit" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all <?= str_starts_with($uri, 'dashboard/favorit') ? 'bg-gradient-to-r from-brand-600 to-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                        <span>ID Game Favorit</span>
                    </a>
                </nav>
            </div>

            <!-- Bottom Exit / Logout -->
            <div class="pt-4 border-t border-white/5">
                <a href="/logout" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-text-muted hover:text-danger hover:bg-danger/10 transition-colors text-sm font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Keluar Akun</span>
                </a>
            </div>
        </aside>

        <!-- Main Content Area with Topbar -->
        <div class="flex-1 flex flex-col gap-5 min-w-0">

            <!-- Topbar Panel -->
            <header class="glass rounded-2xl sm:rounded-3xl h-16 px-4 sm:px-6 flex items-center justify-between gap-4">
                <!-- Search Bar -->
                <div class="flex-1 max-w-md">
                    <form action="/game" method="GET" class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-text-muted">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                        <input
                            type="search"
                            name="q"
                            placeholder="Cari game atau voucher..."
                            class="w-full bg-white/5 border border-white/10 rounded-full pl-10 pr-4 py-2 text-xs sm:text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent transition-all"
                        >
                    </form>
                </div>

                <!-- Right Profile / Actions -->
                <div class="flex items-center gap-3">
                    <!-- Notification Bell -->
                    <a href="/dashboard/notifikasi" class="w-10 h-10 rounded-full glass hover:border-brand-500/50 flex items-center justify-center text-text-strong transition-colors relative" aria-label="Notifikasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-brand-500 rounded-full"></span>
                    </a>

                    <!-- Profile Pill -->
                    <div class="flex items-center gap-3 pl-2 sm:pl-3 border-l border-white/10">
                        <div class="w-10 h-10 rounded-full bg-brand-700 border border-brand-500/50 flex items-center justify-center font-bold text-white text-sm">
                            <?= strtoupper(substr(auth()->user()->username ?? 'U', 0, 1)) ?>
                        </div>
                        <div class="hidden sm:block text-left">
                            <div class="text-xs font-semibold text-text-strong leading-tight">
                                <?= esc(auth()->user()->username ?? 'Pengguna') ?>
                            </div>
                            <div class="text-[11px] text-text-muted leading-tight">
                                <?= esc(auth()->user()->email ?? '') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content Slot -->
            <main class="flex-1">
                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation (5 icons) -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-50 glass border-t border-white/10 px-4 py-2 flex justify-around items-center">
        <a href="/dashboard" class="flex flex-col items-center gap-1 text-[11px] <?= service('uri')->getPath() === 'dashboard' ? 'text-brand-400 font-bold' : 'text-text-muted' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span>Beranda</span>
        </a>

        <a href="/game" class="flex flex-col items-center gap-1 text-[11px] text-text-muted">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>Game</span>
        </a>

        <a href="/dashboard/transaksi" class="flex flex-col items-center gap-1 text-[11px] text-text-muted">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <span>Riwayat</span>
        </a>

        <a href="/dashboard/notifikasi" class="flex flex-col items-center gap-1 text-[11px] text-text-muted">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <span>Notifikasi</span>
        </a>

        <a href="/logout" class="flex flex-col items-center gap-1 text-[11px] text-text-muted">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            <span>Keluar</span>
        </a>
    </nav>

    <?= $this->renderSection('scripts') ?>
</body>
</html>

