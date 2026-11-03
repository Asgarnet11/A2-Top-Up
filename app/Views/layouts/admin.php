<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Panel Admin') ?> - A2 Topup Game</title>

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
<body class="bg-surface-dark text-text-body font-sans antialiased selection:bg-brand-500 selection:text-white min-h-screen">

    <?php
        $adminPath = config('A2Topup')->adminPath ?? 'admin-cp';
        $currentUri = trim(service('uri')->getPath(), '/');
        $user = auth()->user();
        $isOwner = $user && $user->inGroup('owner');
    ?>

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-surface-card border-r border-white/5 flex flex-col justify-between shrink-0 hidden lg:flex">
            <div>
                <!-- Brand Header -->
                <div class="h-16 flex items-center gap-3 px-6 border-b border-white/5">
                    <img src="/assets/img/icon.svg" alt="A2 Topup" class="w-8 h-8">
                    <div>
                        <div class="font-display font-bold text-base text-text-strong tracking-wide uppercase">
                            A2 <span class="text-brand-500">ADMIN</span>
                        </div>
                        <div class="text-[10px] tracking-widest text-text-muted font-mono uppercase">Control Center</div>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="p-4 space-y-1 text-sm font-medium">
                    <!-- Dashboard -->
                    <a href="/<?= $adminPath ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= ($currentUri === $adminPath || $currentUri === $adminPath . '/') ? 'bg-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Transactions -->
                    <a href="/<?= $adminPath ?>/transaksi" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/transaksi') ? 'bg-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        <span>Transaksi</span>
                    </a>

                    <!-- Catalog -->
                    <a href="/<?= $adminPath ?>/katalog/game" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/katalog') ? 'bg-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/>
                        </svg>
                        <span>Game & Nominal</span>
                    </a>

                    <!-- Banners -->
                    <a href="/<?= $adminPath ?>/konten/banner" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/konten/banner') ? 'bg-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Banner Promo</span>
                    </a>

                    <!-- FAQs -->
                    <a href="/<?= $adminPath ?>/konten/faq" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/konten/faq') ? 'bg-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Tanya Jawab FAQ</span>
                    </a>

                    <?php if ($isOwner): ?>
                        <div class="pt-4 pb-1">
                            <div class="px-3 text-[11px] font-mono uppercase tracking-wider text-text-muted/60">Khusus Owner</div>
                        </div>

                        <!-- Reports -->
                        <a href="/<?= $adminPath ?>/laporan" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/laporan') ? 'bg-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span>Laporan Keuangan</span>
                        </a>

                        <!-- Settings -->
                        <a href="/<?= $adminPath ?>/pengaturan" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/pengaturan') ? 'bg-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Pengaturan Sistem</span>
                        </a>

                        <!-- Audit Log -->
                        <a href="/<?= $adminPath ?>/audit-log" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= str_starts_with($currentUri, $adminPath . '/audit-log') ? 'bg-brand-500 text-white font-semibold shadow-glow-brand' : 'text-text-muted hover:text-text-strong hover:bg-white/5' ?>">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Audit Log</span>
                        </a>
                    <?php endif; ?>
                </nav>
            </div>

            <!-- User Footer & Logout -->
            <div class="p-4 border-t border-white/5">
                <div class="p-3 bg-surface-base rounded-2xl flex items-center justify-between">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-brand-600 to-cyan-400 text-white flex items-center justify-center font-display font-bold text-sm shrink-0">
                            <?= esc(strtoupper(substr($user->username ?? 'AD', 0, 2))) ?>
                        </div>
                        <div class="truncate">
                            <div class="text-sm font-semibold text-text-strong truncate"><?= esc($user->username ?? 'Admin') ?></div>
                            <div class="text-[11px] font-mono <?= $isOwner ? 'text-amber-400 font-bold' : 'text-cyan-400' ?>">
                                <?= $isOwner ? 'OWNER' : 'OPERATOR' ?>
                            </div>
                        </div>
                    </div>

                    <a href="/<?= $adminPath ?>/logout" title="Logout" class="p-2 text-text-muted hover:text-rose-400 transition-colors rounded-lg hover:bg-white/5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Navbar -->
            <header class="h-16 bg-surface-card border-b border-white/5 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-4">
                    <div class="lg:hidden flex items-center gap-2">
                        <img src="/assets/img/icon.svg" alt="A2 Topup" class="w-7 h-7">
                        <span class="font-display font-bold text-base text-text-strong uppercase">A2 ADMIN</span>
                    </div>
                    <div class="hidden sm:block text-xs font-mono text-text-muted">
                        Session Timeout: <span class="text-brand-400 font-medium">30m</span> (RFC 6238 TOTP Active)
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="/" target="_blank" class="inline-flex items-center gap-2 text-xs font-medium text-text-muted hover:text-text-strong bg-surface-base border border-white/10 px-3 py-1.5 rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span>Lihat Web</span>
                    </a>

                    <a href="/<?= $adminPath ?>/logout" class="inline-flex items-center gap-1.5 text-xs font-medium text-rose-400 hover:text-white hover:bg-rose-500/20 px-3 py-1.5 rounded-lg transition-colors border border-rose-500/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="hidden sm:inline">Keluar</span>
                    </a>
                </div>
            </header>

            <!-- Page Body -->
            <main class="p-4 sm:p-8 flex-1">
                <!-- Flash Alerts -->
                <?php if (session()->getFlashdata('message')): ?>
                    <div class="mb-6 p-4 rounded-2xl bg-brand-500/10 border border-brand-500/30 text-brand-400 text-sm flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div><?= esc(session()->getFlashdata('message')) ?></div>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('warning')): ?>
                    <div class="mb-6 p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-300 text-sm flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <div><?= esc(session()->getFlashdata('warning')) ?></div>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div><?= esc(session()->getFlashdata('error')) ?></div>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <?= $this->renderSection('scripts') ?>
</body>
</html>

