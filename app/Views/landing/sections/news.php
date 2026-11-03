<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 lg:py-16 border-t border-white/5">
    <!-- Header -->
    <div class="flex items-end justify-between mb-8 pb-4 border-b border-white/5">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                <span class="font-display font-bold uppercase tracking-widest text-xs text-brand-400">
                    Kabar Terbaru
                </span>
            </div>
            <h2 class="font-display font-black text-3xl sm:text-4xl text-text-strong uppercase tracking-tight">
                PROMO &amp; BERITA
            </h2>
        </div>

        <!-- Replace "Update Berkala" with "Semua Promo" link (D3) -->
        <a href="/game" class="font-display font-bold uppercase tracking-wider text-xs sm:text-sm text-brand-400 hover:text-brand-300 flex items-center gap-1.5 group">
            <span>Semua Promo</span>
            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>

    <!-- News Grid / Mobile Horizontal Scroll-Snap Carousel (D3) -->
    <div class="flex sm:grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 overflow-x-auto sm:overflow-visible pb-4 sm:pb-0 snap-x snap-mandatory no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
        <?php foreach ($news as $item): ?>
            <a href="<?= esc($item['link']) ?>" class="group shrink-0 w-[82%] sm:w-auto snap-start block bg-ink-900 border border-white/10 hover:border-brand-500/50 rounded-2xl overflow-hidden transition-all duration-200 hover:-translate-y-1 hover:shadow-card flex flex-col justify-between">
                <!-- Thumbnail Graphic Banner -->
                <div class="h-36 sm:h-40 bg-gradient-to-br from-brand-950 via-ink-900 to-ink-950 relative overflow-hidden flex items-center justify-center p-4 border-b border-white/5">
                    <div class="absolute -right-8 -top-8 w-32 h-32 bg-brand-600/20 rounded-full blur-xl"></div>
                    <span class="font-display font-black text-2xl text-text-muted/20 uppercase tracking-widest text-center select-none">
                        <?= esc($item['tag']) ?>
                    </span>
                    <span class="absolute top-3 left-3 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-brand-500 text-white shadow">
                        <?= esc($item['tag']) ?>
                    </span>
                </div>

                <!-- Info -->
                <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3">
                    <div class="space-y-1.5">
                        <span class="text-[11px] font-mono text-text-muted">
                            <?= esc($item['date']) ?>
                        </span>
                        <h3 class="font-display font-bold text-sm sm:text-base text-text-strong uppercase tracking-wide group-hover:text-brand-400 transition-colors line-clamp-2 leading-snug">
                            <?= esc($item['title']) ?>
                        </h3>
                    </div>
                    <div class="pt-2 flex items-center text-xs font-semibold text-brand-400 group-hover:text-brand-300">
                        <span>Baca Rincian</span>
                        <span class="group-hover:translate-x-1 transition-transform ml-1">&rarr;</span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
