<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<?php
$popularGames = $popularGames ?? [];
if (empty($popularGames)) {
    try {
        $gameModel = new \App\Models\GameModel();
        $popularGames = $gameModel->where('is_popular', 1)->where('status', 'active')->limit(4)->findAll();
        if (empty($popularGames)) {
            $popularGames = $gameModel->where('status', 'active')->limit(4)->findAll();
        }
    } catch (\Throwable $e) {
        $popularGames = [];
    }
}
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <div class="relative bg-ink-900 border border-white/10 rounded-3xl p-6 sm:p-12 text-center shadow-2xl overflow-hidden space-y-6">
        <!-- Corner Accents -->
        <div class="absolute top-0 right-0 w-4 h-4 border-t-2 border-r-2 border-brand-500 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-4 h-4 border-b-2 border-l-2 border-brand-500 pointer-events-none"></div>

        <!-- Original 404 Line-Art Illustration -->
        <div class="max-w-[260px] sm:max-w-[300px] mx-auto py-2">
            <?= view('components/illustrations/error_404') ?>
        </div>

        <!-- Heading & Description -->
        <div class="space-y-2 max-w-lg mx-auto">
            <h1 class="font-display font-black text-2xl sm:text-4xl text-text-strong uppercase tracking-tight">
                Halaman Tidak Ditemukan
            </h1>
            <p class="font-sans text-xs sm:text-sm text-text-muted leading-relaxed">
                Tautan yang Anda tuju mungkin sudah tidak aktif, berubah alamat, atau sedang dalam perbaikan. Cari game favorit Anda atau kembali ke beranda.
            </p>
        </div>

        <!-- Search Game Input -->
        <div class="max-w-md mx-auto pt-2">
            <form action="/game" method="GET" class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-text-muted">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
                <input
                    type="search"
                    name="q"
                    placeholder="Cari nama game..."
                    class="w-full bg-ink-950 border border-white/15 rounded-xl pl-10 pr-24 py-3 text-xs sm:text-sm text-text-strong placeholder:text-text-muted focus:outline-none focus:border-brand-500 transition-colors"
                >
                <button
                    type="submit"
                    class="absolute inset-y-1.5 right-1.5 px-3.5 bg-brand-500 hover:bg-brand-600 text-white font-sans font-bold text-xs uppercase tracking-wider rounded-lg transition-colors cursor-pointer"
                >
                    Cari
                </button>
            </form>
        </div>

        <!-- Back to Home CTA -->
        <div class="pt-2">
            <a
                href="/"
                class="cut-corner inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-brand-500 hover:bg-brand-600 text-white font-sans font-bold text-xs sm:text-sm uppercase tracking-wider shadow-glow-brand transition-all cursor-pointer"
            >
                <span>Kembali ke Beranda</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>

    <!-- Popular Games Section -->
    <?php if (!empty($popularGames)): ?>
        <div class="mt-12 sm:mt-16 space-y-6">
            <div class="flex items-center justify-between pb-3 border-b border-white/10">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                        <span class="font-sans font-bold uppercase tracking-wider text-xs text-brand-400">
                            Rekomendasi Populer
                        </span>
                    </div>
                    <h2 class="font-display font-black text-xl sm:text-2xl text-text-strong uppercase tracking-tight">
                        Game Pilihan Pengguna Lain
                    </h2>
                </div>
                <a href="/game" class="text-xs font-bold text-brand-400 hover:text-brand-300 uppercase tracking-wider font-sans">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <?php foreach ($popularGames as $pGame): ?>
                    <?= view('components/game_card_poster', ['game' => $pGame]) ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

