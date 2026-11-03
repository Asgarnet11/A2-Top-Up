<section id="games" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 lg:py-16 border-t border-white/5">
    <!-- Section Header -->
    <div class="flex items-end justify-between mb-8 pb-4 border-b border-white/5">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                <span class="font-display font-bold uppercase tracking-widest text-xs text-brand-400">
                    Pilihan Utama
                </span>
            </div>
            <h2 class="font-display font-black text-3xl sm:text-4xl text-text-strong uppercase tracking-tight">
                GAME POPULER
            </h2>
        </div>

        <a href="/game" class="font-display font-bold uppercase tracking-wider text-xs sm:text-sm text-brand-400 hover:text-brand-300 flex items-center gap-1.5 group">
            <span>Lihat Semua Game</span>
            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
        </a>
    </div>

    <!-- Skew Cards Carousel / Horizontal Scroll-Snap Container -->
    <div class="flex gap-4 sm:gap-6 overflow-x-auto pb-6 pt-2 scroll-smooth snap-x snap-mandatory focus:outline-none focus:ring-1 focus:ring-brand-400" tabindex="0" aria-label="Daftar Game Populer">
        <?php foreach ($popularGames as $index => $game): ?>
            <div class="snap-start shrink-0">
                <?= view('components/game_card_skew', ['game' => $game, 'index' => $index]) ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

