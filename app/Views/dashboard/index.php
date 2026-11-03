<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="space-y-8">
    <!-- Top Welcome Greeting & Quick Stats -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="font-display font-black text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                Halo, <span class="text-brand-400"><?= esc(auth()->user()->username ?? 'Gamers') ?></span>
            </h1>
            <p class="text-xs sm:text-sm text-text-muted mt-0.5">
                Selamat datang kembali di A2 Topup Game. Pantau pesanan dan top up game favoritmu.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="/dashboard/favorit" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl glass hover:border-brand-500/50 text-xs font-semibold text-text-strong transition-colors">
                <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                </svg>
                <span>Kelola ID Game (<?= (int)$savedAccountsCount ?>)</span>
            </a>
            <a href="/game" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-xs font-bold uppercase tracking-wider shadow-glow-brand transition-all">
                <span>Beli Sekarang</span>
            </a>
        </div>
    </div>

    <!-- Quick Stat Counters -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass p-5 rounded-2xl space-y-1">
            <span class="text-xs uppercase tracking-wider text-text-muted">Total Transaksi</span>
            <div class="font-display font-black text-2xl text-text-strong"><?= number_format($totalOrders) ?></div>
            <div class="text-[11px] text-text-muted/60">Sepanjang waktu</div>
        </div>

        <div class="glass p-5 rounded-2xl space-y-1">
            <span class="text-xs uppercase tracking-wider text-text-muted">Transaksi Sukses</span>
            <div class="font-display font-black text-2xl text-emerald-400"><?= number_format($totalSuccess) ?></div>
            <div class="text-[11px] text-emerald-400/60">Terkonfirmasi otomatis</div>
        </div>

        <div class="glass p-5 rounded-2xl space-y-1">
            <span class="text-xs uppercase tracking-wider text-text-muted">Total Belanja</span>
            <div class="font-display font-black text-2xl text-brand-400">Rp <?= number_format($totalSpend, 0, ',', '.') ?></div>
            <div class="text-[11px] text-text-muted/60">Akumulasi pengisian</div>
        </div>

        <div class="glass p-5 rounded-2xl space-y-1">
            <span class="text-xs uppercase tracking-wider text-text-muted">Akun Game Tersimpan</span>
            <div class="font-display font-black text-2xl text-text-strong"><?= number_format($savedAccountsCount) ?></div>
            <div class="text-[11px] text-text-muted/60">ID siap checkout</div>
        </div>
    </div>

    <!-- Main Grid (70% Hero Banner / 30% Recent Purchases) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Carousel Banner (8 Cols) -->
        <div class="lg:col-span-8 space-y-4">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-ink-900 to-ink-950 border border-white/10 p-6 sm:p-10 shadow-2xl min-h-[340px] flex flex-col justify-between">
                <div class="absolute -right-16 -top-16 w-80 h-80 bg-brand-600/20 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 space-y-4 max-w-xl">
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-brand-500 text-white shadow-glow-brand">
                            Populer Hari Ini
                        </span>
                        <span class="text-xs text-text-muted font-medium">
                            Diskon Kilat Hingga 15%
                        </span>
                    </div>

                    <h2 class="font-display font-black text-2xl sm:text-4xl text-white uppercase tracking-tight leading-tight">
                        Top Up Game Instan <br>Tanpa Antre 24 Jam
                    </h2>

                    <p class="text-xs sm:text-sm text-text-muted leading-relaxed">
                        Nikmati top up termurah untuk Mobile Legends, Free Fire, PUBG Mobile, Genshin Impact, dan voucher digital lainnya. Masuk otomatis dalam hitungan detik.
                    </p>
                </div>

                <div class="relative z-10 pt-6 flex flex-wrap items-center justify-between gap-4">
                    <a href="/game" class="cut-corner bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-sm px-6 py-3 uppercase shadow-glow-brand transition-all flex items-center gap-2">
                        <span>Jelajahi Semua Game</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>

                    <div class="flex items-center gap-2">
                        <a href="/game/mobile-legends" class="px-3 py-1.5 rounded-xl glass hover:border-brand-500/40 text-xs font-semibold text-text-muted hover:text-white transition-colors">
                            Mobile Legends
                        </a>
                        <a href="/game/free-fire" class="px-3 py-1.5 rounded-xl glass hover:border-brand-500/40 text-xs font-semibold text-text-muted hover:text-white transition-colors">
                            Free Fire
                        </a>
                        <a href="/game/pubg-mobile" class="px-3 py-1.5 rounded-xl glass hover:border-brand-500/40 text-xs font-semibold text-text-muted hover:text-white transition-colors">
                            PUBG Mobile
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Recent Purchases Panel (4 Cols) -->
        <div class="lg:col-span-4 glass rounded-3xl p-6 space-y-5 border border-white/10 shadow-card">
            <div class="flex items-center justify-between border-b border-white/5 pb-4">
                <h3 class="font-display font-bold text-base uppercase tracking-wider text-text-strong flex items-center gap-2">
                    <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Terakhir Dibeli</span>
                </h3>
                <a href="/dashboard/transaksi" class="text-xs text-brand-400 hover:text-brand-300 font-semibold transition-colors">
                    Lihat Semua
                </a>
            </div>

            <div class="space-y-3">
                <?php if (!empty($recentOrders)): ?>
                    <?php foreach ($recentOrders as $order): ?>
                        <div class="p-3.5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/5 transition-all flex items-center justify-between gap-3">
                            <div class="min-w-0 space-y-0.5">
                                <div class="font-semibold text-sm text-text-strong truncate">
                                    <?= esc($order['game_name']) ?>
                                </div>
                                <div class="text-xs text-brand-400 font-medium truncate">
                                    <?= esc($order['product_name']) ?>
                                </div>
                                <div class="text-[10px] text-text-muted font-mono">
                                    <?= esc($order['invoice_no']) ?>
                                </div>
                            </div>

                            <div class="text-right flex-shrink-0 space-y-1">
                                <?= view('components/status_pill', ['status' => $order['status']]) ?>
                                <div class="text-xs font-bold text-text-strong">
                                    Rp <?= number_format((float)$order['total'], 0, ',', '.') ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-8 space-y-2">
                        <div class="w-10 h-10 rounded-full bg-white/5 mx-auto flex items-center justify-center text-text-muted">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <p class="text-xs text-text-muted">Belum ada pembelian.</p>
                        <a href="/game" class="inline-block text-xs font-bold text-brand-400 hover:underline">Mulai Top Up</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- "Mungkin Anda Suka" Section (4 Poster Cards) -->
    <div class="space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-display font-black text-xl sm:text-2xl text-text-strong uppercase tracking-wide">
                    Mungkin Anda Suka
                </h3>
                <p class="text-xs text-text-muted">Pilihan game terlaris minggu ini dengan promo eksklusif.</p>
            </div>
            <a href="/game" class="text-xs font-bold text-brand-400 hover:text-brand-300 uppercase tracking-wider transition-colors flex items-center gap-1">
                <span>Katalog Lengkap</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6">
            <?php foreach ($popularGames as $game): ?>
                <?= view('components/game_card_poster', ['game' => $game]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
