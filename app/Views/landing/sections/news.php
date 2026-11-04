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
            <a href="<?= esc($item['link']) ?>" class="group shrink-0 w-[82%] sm:w-auto snap-start block bg-ink-900 border border-white/10 hover:border-brand-500/50 rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:shadow-card flex flex-col justify-between relative">
                <!-- Red Corner Accent Bracket -->
                <div class="absolute top-2.5 right-2.5 w-3 h-3 border-t-2 border-r-2 border-brand-500 z-20 pointer-events-none group-hover:scale-110 transition-transform"></div>

                <!-- Thumbnail Graphic Banner with Real Game Artwork -->
                <div class="h-40 sm:h-44 relative overflow-hidden bg-ink-950 border-b border-white/5">
                    <?php if (! empty($item['image'])): ?>
                        <img src="<?= esc($item['image']) ?>" alt="<?= esc($item['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-ink-900 via-ink-900/60 to-transparent"></div>
                    <?php else: ?>
                        <div class="w-full h-full bg-gradient-to-br from-brand-950 via-ink-900 to-ink-950 flex items-center justify-center">
                            <span class="font-display font-black text-2xl text-text-muted/20 uppercase tracking-widest"><?= esc($item['tag']) ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Tag Badge Top Left -->
                    <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-brand-500 text-white shadow-glow-brand z-10">
                        <?= esc($item['tag']) ?>
                    </span>

                    <!-- Highlight Pill Bottom Right -->
                    <?php if (! empty($item['highlight'])): ?>
                        <span class="absolute bottom-2.5 right-3 px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase tracking-wider bg-black/75 backdrop-blur-sm border border-brand-500/40 text-brand-300 z-10">
                            <?= esc($item['highlight']) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Info Body -->
                <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3 bg-ink-900/90">
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-1.5 text-[11px] font-mono text-text-muted">
                            <svg class="w-3.5 h-3.5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span><?= esc($item['date']) ?></span>
                        </div>
                        <h3 class="font-display font-bold text-sm sm:text-base text-text-strong uppercase tracking-wide group-hover:text-brand-400 transition-colors line-clamp-2 leading-snug">
                            <?= esc($item['title']) ?>
                        </h3>
                    </div>
                    <div class="pt-2 flex items-center text-xs font-semibold text-brand-400 group-hover:text-brand-300 transition-colors">
                        <span>Baca Rincian</span>
                        <svg class="w-3.5 h-3.5 ml-1.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
