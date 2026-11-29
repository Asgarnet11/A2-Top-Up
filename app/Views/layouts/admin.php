<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Panel Admin') ?> - A2 Topup Command Center</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">

    <!-- Tailwind CSS 4 -->
    <link rel="stylesheet" href="/assets/css/app.css?v=<?= file_exists(FCPATH . 'assets/css/app.css') ? filemtime(FCPATH . 'assets/css/app.css') : '1.0' ?>">

    <!-- Alpine.js -->
    <script src="/assets/js/alpine.min.js" defer></script>

    <!-- CSRF Token Meta -->
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">

    <?= $this->renderSection('head') ?>
</head>
<body class="bg-[#090a0f] text-text-body font-sans antialiased selection:bg-brand-500 selection:text-white min-h-screen flex" x-data="{ mobileSidebarOpen: false }">

    <?php
        $adminPath = config('A2Topup')->adminPath ?? 'admin-cp';
        $currentUri = trim(service('uri')->getPath(), '/');
        $user = auth()->user();
        $isOwner = $user && $user->inGroup('owner');
    ?>

    <!-- Professional Dark Admin Sidebar -->
    <aside class="w-64 bg-[#0d0e15] border-r border-white/10 flex flex-col justify-between shrink-0 hidden lg:flex select-none z-30">
        <div>
            <!-- Brand Header -->
            <div class="h-16 flex items-center gap-3 px-6 border-b border-white/10 bg-[#0a0b10]">
                <img src="/assets/img/icon.svg" alt="A2 Topup" class="w-8 h-8">
                <div>
                    <div class="font-sans font-black text-lg text-text-strong tracking-wide uppercase">
                        A2 <span class="text-brand-500">CONTROL</span>
                    </div>
                    <div class="text-xs tracking-widest text-text-muted font-mono uppercase">Topup Operations</div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="p-3 space-y-1 text-xs font-semibold">
                <!-- Dashboard -->
                <a href="/<?= $adminPath ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= ($currentUri === $adminPath || $currentUri === $adminPath . '/') ? 'bg-brand-500/15 text-brand-400 font-bold border border-brand-500/30' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                    <svg class="w-4 h-4 shrink-0 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Ringkasan (Dashboard)</span>
                </a>

                <!-- Transaksi -->
                <a href="/<?= $adminPath ?>/transaksi" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/transaksi') ? 'bg-brand-500/15 text-brand-400 font-bold border border-brand-500/30' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        <span>Transaksi &amp; Order</span>
                    </div>
                    <?php
                        $db = \Config\Database::connect();
                        $pendingBadge = $db->table('orders')->whereIn('status', ['PENDING_PAYMENT', 'PAID', 'PROCESSING'])->countAllResults();
                        $needsReviewBadge = $db->table('orders')->where('status', 'NEEDS_REVIEW')->countAllResults();
                    ?>
                    <?php if ($needsReviewBadge > 0): ?>
                        <span class="px-1.5 py-0.5 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/40 text-xs font-mono font-bold animate-pulse">
                            <?= $needsReviewBadge ?> review
                        </span>
                    <?php elseif ($pendingBadge > 0): ?>
                        <span class="px-1.5 py-0.5 rounded-full bg-white/10 text-text-muted text-xs font-mono font-bold">
                            <?= $pendingBadge ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Persetujuan Dua Orang (L18) -->
                <?php
                    $pendingApprovalBadge = $db->table('admin_approvals')->where('status', 'pending')->countAllResults();
                ?>
                <a href="/<?= $adminPath ?>/persetujuan" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/persetujuan') ? 'bg-brand-500/15 text-brand-400 font-bold border border-brand-500/30' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Persetujuan</span>
                    </div>
                    <?php if ($pendingApprovalBadge > 0): ?>
                        <span class="px-1.5 py-0.5 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/40 text-xs font-mono font-bold">
                            <?= $pendingApprovalBadge ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Catalog Game & Nominal -->
                <a href="/<?= $adminPath ?>/katalog/game" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/katalog') ? 'bg-brand-500/15 text-brand-400 font-bold border border-brand-500/30' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                    <svg class="w-4 h-4 shrink-0 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                    </svg>
                    <span>Game &amp; Nominal</span>
                </a>

                <!-- Banner Promo -->
                <a href="/<?= $adminPath ?>/konten/banner" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/konten/banner') ? 'bg-brand-500/15 text-brand-400 font-bold border border-brand-500/30' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                    <svg class="w-4 h-4 shrink-0 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Banner &amp; Promo</span>
                </a>

                <!-- Pop-up Promo Modal (PRD 4.5) -->
                <a href="/<?= $adminPath ?>/konten/popup" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/konten/popup') ? 'bg-brand-500/15 text-brand-400 font-bold border border-brand-500/30' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                    <svg class="w-4 h-4 shrink-0 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                    <span>Pop-up Promo</span>
                </a>

                <!-- FAQs -->
                <a href="/<?= $adminPath ?>/konten/faq" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/konten/faq') ? 'bg-brand-500/15 text-brand-400 font-bold border border-brand-500/30' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                    <svg class="w-4 h-4 shrink-0 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Tanya Jawab FAQ</span>
                </a>

                <?php if ($isOwner): ?>
                    <div class="pt-4 pb-1">
                        <div class="px-3.5 text-xs font-mono uppercase tracking-widest text-text-muted">Khusus Owner</div>
                    </div>

                    <!-- Laporan Keuangan -->
                    <a href="/<?= $adminPath ?>/laporan" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/laporan') ? 'bg-brand-500/15 text-brand-400 font-bold border border-brand-500/30' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-4 h-4 shrink-0 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span>Laporan Keuangan</span>
                    </a>

                    <!-- Pengaturan Sistem -->
                    <a href="/<?= $adminPath ?>/pengaturan" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/pengaturan') ? 'bg-brand-500/15 text-brand-400 font-bold border border-brand-500/30' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-4 h-4 shrink-0 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Pengaturan Sistem</span>
                    </a>

                    <!-- Audit Log -->
                    <a href="/<?= $adminPath ?>/audit-log" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/audit-log') ? 'bg-brand-500/15 text-brand-400 font-bold border border-brand-500/30' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-4 h-4 shrink-0 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Audit Log</span>
                    </a>
                <?php endif; ?>
            </nav>
        </div>

        <!-- Sidebar Bottom: System Diagnostics -->
        <div class="p-4 border-t border-white/10 space-y-3 bg-[#0a0b10]">
            <div class="px-2.5 py-2 rounded-xl bg-white/[0.03] border border-white/5 space-y-1.5 text-xs font-mono">
                <div class="flex items-center justify-between text-text-muted">
                    <span>PHP Runtime</span>
                    <span class="text-emerald-400 font-bold">8.4.27 FPM</span>
                </div>
                <div class="flex items-center justify-between text-text-muted">
                    <span>Database</span>
                    <span class="text-emerald-400 font-bold">MySQL 8 &bull; Online</span>
                </div>
                <div class="flex items-center justify-between text-text-muted">
                    <span>Cache Hub</span>
                    <span class="text-cyan-400 font-bold">Redis Active</span>
                </div>
            </div>

            <!-- Profile & Quick Logout -->
            <div class="flex items-center justify-between pt-1 px-1">
                <div class="flex items-center gap-2.5 truncate">
                    <div class="w-8 h-8 rounded-full bg-brand-600/30 border border-brand-500/50 flex items-center justify-center font-bold text-brand-300 text-xs shrink-0">
                        <?= strtoupper(substr($user->username ?? 'A', 0, 1)) ?>
                    </div>
                    <div class="truncate">
                        <div class="text-xs font-bold text-text-strong truncate"><?= esc($user->username ?? 'Admin') ?></div>
                        <div class="text-xs text-text-muted font-mono uppercase"><?= $isOwner ? 'Owner' : 'Operator' ?></div>
                    </div>
                </div>
                <a href="/<?= $adminPath ?>/logout" title="Keluar Admin" class="p-1.5 text-text-muted hover:text-rose-400 transition-colors rounded-lg hover:bg-white/5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Header Bar -->
        <header class="h-16 bg-[#0d0e15] border-b border-white/10 px-4 sm:px-6 flex items-center justify-between gap-4 sticky top-0 z-20">
            <!-- Left: Mobile Menu Trigger + Global Search -->
            <div class="flex items-center gap-3 flex-1 max-w-md">
                <button type="button" @click="mobileSidebarOpen = !mobileSidebarOpen" class="lg:hidden p-2 text-text-muted hover:text-white rounded-lg bg-white/5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Search Input -->
                <div class="relative w-full">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-text-muted">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        placeholder="Cari invoice, ID game, kontak (tekan Enter)..."
                        class="w-full bg-[#141520] border border-white/10 rounded-xl pl-9 pr-4 py-2 text-xs text-text-strong placeholder:text-text-muted focus:outline-none focus:border-brand-500 font-sans transition-all"
                        onkeydown="if(event.key==='Enter'){ window.location.href='/<?= $adminPath ?>/transaksi?search='+encodeURIComponent(this.value); }"
                    >
                </div>
            </div>

            <!-- Right Controls: Status & Shortcuts -->
            <div class="flex items-center gap-3">
                <!-- Sandbox Status Pill -->
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/5 border border-white/10 text-xs font-mono">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-text-muted">Gateway:</span>
                    <span class="text-emerald-400 font-bold">Midtrans Sandbox</span>
                </div>

                <!-- Public Store Link -->
                <a href="/" target="_blank" class="px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-text-strong transition-colors flex items-center gap-1.5">
                    <span>Lihat Web</span>
                    <svg class="w-3.5 h-3.5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </header>

        <!-- Main Body Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1600px] mx-auto w-full space-y-6">
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
