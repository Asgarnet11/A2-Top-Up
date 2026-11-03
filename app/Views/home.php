<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Hero Section Preview -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-ink-900 via-ink-900 to-ink-950 border border-white/5 p-8 sm:p-12 mb-12">
        <div class="max-w-2xl relative z-10 space-y-5">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-brand-500/10 text-brand-400 border border-brand-500/20">
                <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                <span>Proses Otomatis 24 Jam Nonstop</span>
            </span>

            <h1 class="font-display font-bold text-4xl sm:text-6xl text-text-strong uppercase tracking-tight leading-none">
                Top Up Kilat <br><span class="text-brand-500">Harga Jujur & Bergaransi</span>
            </h1>

            <p class="text-sm sm:text-base text-text-muted leading-relaxed">
                Pilih game favoritmu, masukkan ID akun, dan bayar dengan metode pembayaran terlengkap. Diamond dan voucher langsung masuk dalam hitungan detik.
            </p>

            <div class="flex flex-wrap items-center gap-4 pt-2">
                <a href="#games" class="cut-corner bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-base px-6 py-3 uppercase shadow-glow-brand transition-all flex items-center gap-2">
                    <span>Mulai Top Up</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </a>
                <a href="/cara-order" class="px-6 py-3 rounded-xl border border-white/10 hover:border-white/20 text-text-strong hover:bg-white/5 text-sm font-semibold transition-all">
                    Panduan Cara Order
                </a>
            </div>
        </div>

        <!-- Background Red Streak Graphic -->
        <div class="absolute -right-16 -top-16 w-96 h-96 bg-brand-600/10 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    <!-- Seeded Games Grid -->
    <div id="games" class="space-y-6">
        <div class="flex items-center justify-between border-b border-white/5 pb-4">
            <div>
                <h2 class="font-display font-bold text-2xl uppercase tracking-wider text-text-strong">Game Terpopuler</h2>
                <p class="text-xs text-text-muted">Pilihan game terlaris dengan konfirmasi transaksi tercepat</p>
            </div>
            <a href="/game" class="text-xs font-semibold text-brand-400 hover:text-brand-500 flex items-center gap-1">
                <span>Lihat Semua Game</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 sm:gap-6">
            <?php foreach ($games as $game): ?>
                <a href="/game/<?= esc($game['slug']) ?>" class="group block bg-ink-900 border border-white/5 hover:border-brand-500/50 rounded-2xl p-4 transition-all hover:-translate-y-1 hover:shadow-card">
                    <div class="aspect-[3/4] bg-ink-800 rounded-xl mb-3 overflow-hidden relative flex flex-col justify-end p-3 border border-white/5">
                        <?php if (! empty($game['image'])): ?>
                            <img src="<?= esc($game['image']) ?>" alt="<?= esc($game['name']) ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/40 to-transparent z-10"></div>
                        <?php else: ?>
                            <!-- Game Poster Graphic Placeholder -->
                            <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/40 to-transparent z-10"></div>
                            <div class="absolute inset-0 bg-gradient-to-br from-brand-900/30 to-ink-900 flex items-center justify-center">
                                <span class="font-display font-bold text-xl text-text-muted/30 uppercase tracking-widest text-center px-2">
                                    <?= esc($game['publisher'] ?? 'Game') ?>
                                </span>
                            </div>
                        <?php endif; ?>

                        <?php if ($game['is_popular']): ?>
                            <span class="absolute top-2.5 right-2.5 z-20 px-2 py-0.5 rounded-full text-[10px] font-bold bg-brand-500 text-white uppercase tracking-wider shadow">
                                Populer
                            </span>
                        <?php endif; ?>

                        <div class="relative z-20">
                            <span class="text-[10px] uppercase font-semibold text-brand-400 tracking-wider">
                                <?= esc($game['publisher'] ?? 'Official') ?>
                            </span>
                            <h3 class="font-display font-bold text-base text-text-strong uppercase tracking-wide group-hover:text-brand-400 transition-colors line-clamp-1">
                                <?= esc($game['name']) ?>
                            </h3>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs text-text-muted">
                        <span>Top Up Cepat</span>
                        <span class="text-brand-400 font-semibold group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

