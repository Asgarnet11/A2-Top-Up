<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display font-black text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                Daftar Game &amp; Voucher
            </h1>
            <p class="text-xs sm:text-sm text-text-muted">
                Pilih game favoritmu untuk memulai pengisian saldo secara instan.
            </p>
        </div>

        <!-- Category Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <?php
            $cats = [
                'all'     => 'Semua',
                'game'    => 'Mobile',
                'pc'      => 'PC',
                'console' => 'Konsol',
                'voucher' => 'Voucher',
            ];
            ?>
            <?php foreach ($cats as $key => $label): ?>
                <a
                    href="/dashboard/games?category=<?= $key ?><?= !empty($currentQuery) ? '&q=' . urlencode($currentQuery) : '' ?>"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition-all <?= $currentCategory === $key ? 'bg-brand-500 text-white shadow-glow-brand' : 'glass text-text-muted hover:text-white' ?>"
                >
                    <?= esc($label) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Search Box -->
    <div class="max-w-md">
        <form action="/dashboard/games" method="GET" class="relative">
            <input type="hidden" name="category" value="<?= esc($currentCategory) ?>">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-text-muted">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input
                type="search"
                name="q"
                value="<?= esc($currentQuery) ?>"
                placeholder="Cari nama game atau publisher..."
                class="w-full bg-ink-950 border border-white/10 rounded-2xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all"
            >
        </form>
    </div>

    <!-- Game Grid -->
    <?php if (!empty($games)): ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php foreach ($games as $game): ?>
                <?= view('components/game_card_poster', ['game' => $game]) ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="glass p-12 rounded-3xl text-center space-y-3">
            <div class="w-12 h-12 rounded-full bg-white/5 mx-auto flex items-center justify-center text-text-muted">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-base font-bold text-white">Tidak ada game ditemukan</h3>
            <p class="text-xs text-text-muted">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
            <a href="/dashboard/games" class="inline-block text-xs font-bold text-brand-400 hover:underline">Reset Pencarian</a>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
