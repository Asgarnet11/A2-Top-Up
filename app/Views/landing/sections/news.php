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

        <span class="text-xs font-semibold uppercase tracking-wider text-text-muted">
            Update Berkala
        </span>
    </div>

    <!-- News Grid (4 cards like reference) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($news as $item): ?>
            <a href="<?= esc($item['link']) ?>" class="group block bg-ink-900 border border-white/5 hover:border-brand-500/50 rounded-2xl overflow-hidden transition-all duration-200 hover:-translate-y-1 hover:shadow-card">
                <!-- Thumbnail Graphic Banner -->
                <div class="h-40 bg-gradient-to-br from-brand-950 via-ink-900 to-ink-950 relative overflow-hidden flex items-center justify-center p-4 border-b border-white/5">
                    <div class="absolute -right-8 -top-8 w-32 h-32 bg-brand-600/20 rounded-full blur-xl"></div>
                    <span class="font-display font-black text-2xl text-text-muted/20 uppercase tracking-widest text-center select-none">
                        <?= esc($item['tag']) ?>
                    </span>
                    <span class="absolute top-3 left-3 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-brand-500 text-white shadow">
                        <?= esc($item['tag']) ?>
                    </span>
                </div>

                <!-- Info -->
                <div class="p-5 space-y-3">
                    <span class="text-[11px] font-medium text-text-muted">
                        <?= esc($item['date']) ?>
                    </span>
                    <h3 class="font-display font-bold text-base text-text-strong uppercase tracking-wide group-hover:text-brand-400 transition-colors line-clamp-2 leading-snug">
                        <?= esc($item['title']) ?>
                    </h3>
                    <div class="pt-2 flex items-center text-xs font-semibold text-brand-400 group-hover:text-brand-300">
                        <span>Baca Rincian</span>
                        <span class="group-hover:translate-x-1 transition-transform ml-1">&rarr;</span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

