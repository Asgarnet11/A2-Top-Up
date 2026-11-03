<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <!-- Header -->
    <div class="space-y-4 mb-10">
        <div class="flex items-center gap-2">
            <a href="/" class="text-xs text-text-muted hover:text-brand-400 transition-colors">Beranda</a>
            <span class="text-xs text-text-muted">/</span>
            <span class="text-xs text-text-strong font-semibold">Daftar Game</span>
        </div>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-6 border-b border-white/5">
            <div>
                <h1 class="font-display font-black text-3xl sm:text-5xl text-text-strong uppercase tracking-tight">
                    JELAJAHI SEMUA GAME
                </h1>
                <p class="text-xs sm:text-sm text-text-muted mt-1">
                    Pilih game favoritmu dan nikmati promo diskon spesial hari ini.
                </p>
            </div>

            <!-- Search Form -->
            <form action="/game" method="GET" class="w-full md:w-80 relative">
                <?php if ($selectedCategory !== 'all'): ?>
                    <input type="hidden" name="category" value="<?= esc($selectedCategory) ?>">
                <?php endif; ?>
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-text-muted">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
                <input
                    type="search"
                    name="q"
                    value="<?= esc($search) ?>"
                    placeholder="Cari nama game..."
                    class="w-full bg-ink-900 border border-white/10 rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent transition-all"
                >
            </form>
        </div>

        <!-- Category Filter Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 no-scrollbar pt-2">
            <?php foreach ($categories as $cat): ?>
                <?php
                    $isActive = $selectedCategory === $cat['id'];
                    $href = '/game' . ($cat['id'] === 'all' ? '' : '?category=' . urlencode($cat['id'])) . ($search ? ($cat['id'] === 'all' ? '?q=' . urlencode($search) : '&q=' . urlencode($search)) : '');
                ?>
                <a
                    href="<?= esc($href) ?>"
                    class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider shrink-0 transition-all <?= $isActive ? 'bg-brand-500 text-white shadow-glow-brand' : 'bg-ink-900 border border-white/10 text-text-muted hover:text-text-strong hover:bg-white/5' ?>"
                >
                    <?= esc($cat['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Games Grid -->
    <?php if (empty($games)): ?>
        <div class="bg-ink-900 border border-white/5 rounded-3xl p-12 text-center max-w-md mx-auto my-12 space-y-4">
            <div class="w-12 h-12 rounded-full bg-brand-500/10 border border-brand-500/20 text-brand-400 mx-auto flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <h2 class="font-display font-bold text-lg uppercase text-text-strong">Game Tidak Ditemukan</h2>
            <p class="text-xs text-text-muted">
                Tidak ada hasil untuk kata kunci "<?= esc($search) ?>". Coba gunakan nama game lain atau pilih kategori lain.
            </p>
            <div class="pt-2">
                <a href="/game" class="text-xs font-semibold text-brand-400 hover:text-brand-300">
                    &larr; Reset Filter &amp; Pencarian
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php foreach ($games as $game): ?>
                <?= view('components/game_card_poster', ['game' => $game]) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

