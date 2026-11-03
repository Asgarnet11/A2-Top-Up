<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Panel Admin') ?> - A2 Topup Gaming Command Center</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">

    <!-- Fonts -->
    <link rel="preload" href="/assets/fonts/plus-jakarta-sans.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/barlow-condensed-700.woff2" as="font" type="font/woff2" crossorigin>

    <!-- Tailwind CSS 4 -->
    <link rel="stylesheet" href="/assets/css/app.css?v=<?= file_exists(FCPATH . 'assets/css/app.css') ? filemtime(FCPATH . 'assets/css/app.css') : '1.0' ?>">

    <!-- Alpine.js -->
    <script src="/assets/js/alpine.min.js" defer></script>

    <!-- CSRF Token Meta -->
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">

    <?= $this->renderSection('head') ?>
</head>
<body class="bg-[#090a10] text-text-body font-sans antialiased selection:bg-brand-500 selection:text-white min-h-screen flex" x-data="{ mobileSidebarOpen: false }">

    <?php
        $adminPath = config('A2Topup')->adminPath ?? 'admin-cp';
        $currentUri = trim(service('uri')->getPath(), '/');
        $user = auth()->user();
        $isOwner = $user && $user->inGroup('owner');
    ?>

    <!-- Left Gaming Sidebar (Reference Style) -->
    <aside class="w-64 bg-[#0d0e15] border-r border-white/5 flex flex-col justify-between shrink-0 hidden lg:flex select-none z-30">
        <div>
            <!-- Brand Header with Glowing Shield -->
            <div class="h-20 flex items-center gap-3.5 px-6 border-b border-white/5 bg-gradient-to-r from-brand-950/20 to-transparent">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-600 via-brand-500 to-purple-600 p-0.5 shadow-glow-brand flex items-center justify-center">
                    <div class="w-full h-full bg-[#0d0e15] rounded-[10px] flex items-center justify-center">
                        <img src="/assets/img/icon.svg" alt="A2 Topup" class="w-6 h-6 glow-crimson">
                    </div>
                </div>
                <div>
                    <div class="font-display font-black text-lg text-text-strong tracking-wide uppercase flex items-center gap-1.5">
                        <span>A2</span>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-400 to-purple-400">CONTROL</span>
                    </div>
                    <div class="text-[10px] tracking-widest text-text-muted font-mono uppercase">Gaming Ops Center</div>
                </div>
            </div>

            <!-- Quick Action Live Monitor Pill Button (Reference: 'Play' Pill) -->
            <div class="px-5 pt-5 pb-3">
                <a href="/<?= $adminPath ?>" class="w-full flex items-center justify-between px-4 py-2.5 rounded-full bg-gradient-to-r from-brand-600 to-purple-600 text-white font-display font-bold uppercase tracking-wider text-xs shadow-glow-brand hover:brightness-110 transition-all group">
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                        <span>LIVE MONITOR</span>
                    </span>
                    <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </div>
                </a>
            </div>

            <!-- Categorized Navigation Menu with Glow Indicators -->
            <nav class="px-3 py-2 space-y-1 text-xs font-semibold">
                <!-- Dashboard -->
                <a href="/<?= $adminPath ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= ($currentUri === $adminPath || $currentUri === $adminPath . '/') ? 'bg-white/10 text-brand-400 font-bold border-l-2 border-brand-500 shadow-sm' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                    <svg class="w-4 h-4 shrink-0 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Ringkasan (Overview)</span>
                </a>

                <!-- Transaksi -->
                <a href="/<?= $adminPath ?>/transaksi" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/transaksi') ? 'bg-white/10 text-brand-400 font-bold border-l-2 border-brand-500' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        <span>Transaksi &amp; Order</span>
                    </div>
                    <?php
                        $db = \Config\Database::connect();
                        $pendingBadge = $db->table('orders')->whereIn('status', ['PENDING_PAYMENT', 'PAID', 'PROCESSING', 'NEEDS_REVIEW'])->countAllResults();
                    ?>
                    <?php if ($pendingBadge > 0): ?>
                        <span class="px-1.5 py-0.5 rounded-full bg-brand-500/20 text-brand-400 border border-brand-500/40 text-[10px] font-mono font-bold">
                            <?= $pendingBadge ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Catalog Game & Nominal -->
                <a href="/<?= $adminPath ?>/katalog/game" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/katalog') ? 'bg-white/10 text-brand-400 font-bold border-l-2 border-brand-500' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                    <svg class="w-4 h-4 shrink-0 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                    </svg>
                    <span>Katalog Game</span>
                </a>

                <!-- Banner Promo -->
                <a href="/<?= $adminPath ?>/konten/banner" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/konten/banner') ? 'bg-white/10 text-brand-400 font-bold border-l-2 border-brand-500' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                    <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Banner &amp; Promo</span>
                </a>

                <!-- FAQs -->
                <a href="/<?= $adminPath ?>/konten/faq" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/konten/faq') ? 'bg-white/10 text-brand-400 font-bold border-l-2 border-brand-500' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                    <svg class="w-4 h-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Tanya Jawab FAQ</span>
                </a>

                <?php if ($isOwner): ?>
                    <div class="pt-4 pb-1">
                        <div class="px-3.5 text-[10px] font-mono uppercase tracking-widest text-text-muted/60">Khusus Owner</div>
                    </div>

                    <!-- Laporan Keuangan -->
                    <a href="/<?= $adminPath ?>/laporan" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/laporan') ? 'bg-white/10 text-brand-400 font-bold border-l-2 border-brand-500' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-4 h-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span>Laporan Keuangan</span>
                    </a>

                    <!-- Pengaturan Sistem -->
                    <a href="/<?= $adminPath ?>/pengaturan" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/pengaturan') ? 'bg-white/10 text-brand-400 font-bold border-l-2 border-brand-500' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-4 h-4 shrink-0 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Pengaturan Sistem</span>
                    </a>

                    <!-- Audit Log -->
                    <a href="/<?= $adminPath ?>/audit-log" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/audit-log') ? 'bg-white/10 text-brand-400 font-bold border-l-2 border-brand-500' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-4 h-4 shrink-0 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Audit Log</span>
                    </a>
                <?php endif; ?>
            </nav>
        </div>

        <!-- Sidebar Bottom: System Health Status -->
        <div class="p-4 border-t border-white/5 space-y-3 bg-[#0a0b10]">
            <div class="px-2 py-2 rounded-xl bg-white/[0.02] border border-white/5 space-y-1.5 text-[11px] font-mono">
                <div class="flex items-center justify-between text-text-muted">
                    <span>Podman PHP FPM</span>
                    <span class="text-emerald-400 flex items-center gap-1 font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        8.4.27
                    </span>
                </div>
                <div class="flex items-center justify-between text-text-muted">
                    <span>MySQL Database</span>
                    <span class="text-emerald-400 font-bold">Connected</span>
                </div>
                <div class="flex items-center justify-between text-text-muted">
                    <span>Redis Cache</span>
                    <span class="text-cyan-400 font-bold">Active</span>
                </div>
            </div>

            <!-- Profile & Exit Bar -->
            <div class="flex items-center justify-between pt-1 px-1">
                <div class="flex items-center gap-2.5 truncate">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-brand-600 to-purple-600 flex items-center justify-center font-bold text-white text-xs shrink-0">
                        <?= strtoupper(substr($user->username ?? 'A', 0, 1)) ?>
                    </div>
                    <div class="truncate">
                        <div class="text-xs font-bold text-text-strong truncate"><?= esc($user->username ?? 'Admin') ?></div>
                        <div class="text-[10px] text-brand-400 font-mono uppercase"><?= $isOwner ? 'Owner' : 'Operator' ?></div>
                    </div>
                </div>
                <a href="/<?= $adminPath ?>/logout" title="Keluar Admin" class="p-2 text-text-muted hover:text-rose-400 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content Shell -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Header Bar (Reference: Search + Toggle Mode + Notification + Profile) -->
        <header class="h-16 bg-[#0d0e15]/95 backdrop-blur-md border-b border-white/5 px-4 sm:px-6 flex items-center justify-between gap-4 sticky top-0 z-20">
            <!-- Left: Mobile Menu Trigger + Global Search -->
            <div class="flex items-center gap-3 flex-1 max-w-lg">
                <button type="button" @click="mobileSidebarOpen = !mobileSidebarOpen" class="lg:hidden p-2 text-text-muted hover:text-white rounded-lg bg-white/5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Search Input with Search Icon -->
                <div class="relative w-full">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-text-muted">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        placeholder="Cari invoice, User ID game, kontak WhatsApp..."
                        class="w-full bg-[#14151f] border border-white/10 rounded-full pl-10 pr-4 py-2 text-xs text-text-strong placeholder:text-text-muted/60 focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all font-sans"
                        onkeydown="if(event.key==='Enter'){ window.location.href='/<?= $adminPath ?>/transaksi?search='+encodeURIComponent(this.value); }"
                    >
                </div>
            </div>

            <!-- Right Controls: Mode Toggle, Notifications, External Link, Profile -->
            <div class="flex items-center gap-3">
                <!-- Sandbox Simulator Mode Pill (Reference: Dota 2 / LineAge 2 Switcher) -->
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs font-mono">
                    <span class="text-text-muted text-[11px]">Mode:</span>
                    <span class="text-emerald-400 font-bold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Lerd Local / Midtrans Sandbox
                    </span>
                </div>

                <!-- Notification Bell (Reference: Bell with Counter) -->
                <a href="/<?= $adminPath ?>/transaksi?status=NEEDS_REVIEW" class="relative p-2.5 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 text-text-strong transition-colors" title="Notifikasi Transaksi">
                    <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <?php if (! empty($needsReviewCount) && $needsReviewCount > 0): ?>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-rose-500 text-white rounded-full text-[9px] font-mono font-bold flex items-center justify-center animate-pulse">
                            <?= $needsReviewCount ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- External Store Link -->
                <a href="/" target="_blank" class="p-2.5 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 text-text-strong transition-colors" title="Buka Toko Publik">
                    <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </header>

        <!-- Main Body Content Area -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1600px] mx-auto w-full space-y-8">
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
