<section
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 lg:py-16 border-t border-white/5"
    x-data="{
        modalOpen: false,
        selectedItem: null,
        previousFocus: null,
        openModal(item, triggerEl) {
            this.previousFocus = triggerEl || document.activeElement;
            this.selectedItem = item;
            this.modalOpen = true;
            document.body.classList.add('overflow-hidden');
            this.$nextTick(() => {
                this.$refs.closeNewsBtn?.focus();
            });
        },
        closeModal() {
            this.modalOpen = false;
            document.body.classList.remove('overflow-hidden');
            if (this.previousFocus && typeof this.previousFocus.focus === 'function') {
                this.previousFocus.focus();
            }
        },
        handleTrap(e) {
            if (!this.modalOpen || e.key !== 'Tab') return;
            const focusables = Array.from(this.$refs.newsDialog.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex=\'-1\'])'))
                .filter(el => !el.hasAttribute('disabled') && el.offsetParent !== null);
            if (!focusables.length) return;
            const first = focusables[0];
            const last = focusables[focusables.length - 1];

            if (e.shiftKey) {
                if (document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                }
            } else {
                if (document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        }
    }"
>
    <!-- Header -->
    <div class="flex items-end justify-between mb-8 pb-4 border-b border-white/5">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                <span class="font-sans font-bold uppercase tracking-widest text-xs text-brand-400">
                    Kabar Terbaru
                </span>
            </div>
            <h2 class="font-display font-black text-3xl sm:text-4xl text-text-strong uppercase tracking-tight">
                PROMO &amp; BERITA
            </h2>
        </div>

        <!-- Replace 'Update Berkala' with 'Semua Promo' link (D3) -->
        <a href="/game" class="font-sans font-bold uppercase tracking-wider text-xs sm:text-sm text-brand-400 hover:text-brand-300 flex items-center gap-1.5 group">
            <span>Semua Promo</span>
            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>

    <!-- News Grid / Mobile Horizontal Scroll-Snap Carousel (D3) -->
    <div class="flex sm:grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 overflow-x-auto sm:overflow-visible pb-4 sm:pb-0 snap-x snap-mandatory no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
        <?php foreach ($news as $item): ?>
            <button
                type="button"
                @click="openModal(<?= esc(json_encode($item, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 'attr') ?>, $el)"
                class="group text-left shrink-0 w-[82%] sm:w-auto snap-start block bg-ink-900 border border-white/10 hover:border-brand-500/50 rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:shadow-card flex flex-col justify-between relative cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
            >
                <!-- Red Corner Accent Bracket -->
                <div class="absolute top-2.5 right-2.5 w-3 h-3 border-t-2 border-r-2 border-brand-500 z-20 pointer-events-none group-hover:scale-110 transition-transform"></div>

                <!-- Thumbnail Graphic Banner with Real Game Artwork -->
                <div class="h-40 sm:h-44 relative overflow-hidden bg-ink-950 border-b border-white/5 w-full">
                    <?php if (! empty($item['image'])): ?>
                        <img src="<?= esc($item['image']) ?>" alt="<?= esc($item['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-ink-900 via-ink-900/60 to-transparent"></div>
                    <?php else: ?>
                        <div class="w-full h-full bg-gradient-to-br from-brand-950 via-ink-900 to-ink-950 flex items-center justify-center">
                            <span class="font-display font-black text-2xl text-text-muted/20 uppercase tracking-widest"><?= esc($item['tag']) ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Tag Badge Top Left -->
                    <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded text-xs font-bold uppercase tracking-wider bg-brand-500 text-white shadow-glow-brand z-10">
                        <?= esc($item['tag']) ?>
                    </span>

                    <!-- Highlight Pill Bottom Right -->
                    <?php if (! empty($item['highlight'])): ?>
                        <span class="absolute bottom-2.5 right-3 px-2 py-0.5 rounded text-xs font-mono font-bold uppercase tracking-wider bg-black/75 backdrop-blur-sm border border-brand-500/40 text-brand-300 z-10">
                            <?= esc($item['highlight']) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Info Body -->
                <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3 bg-ink-900/90 w-full">
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-1.5 text-xs font-mono text-text-muted">
                            <svg class="w-3.5 h-3.5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span><?= esc($item['date']) ?></span>
                        </div>
                        <h3 class="font-sans font-bold text-sm sm:text-base text-text-strong tracking-normal group-hover:text-brand-400 transition-colors leading-snug">
                            <?= esc($item['title']) ?>
                        </h3>
                    </div>
                    <div class="pt-2 flex items-center text-xs font-semibold text-brand-400 group-hover:text-brand-300 transition-colors">
                        <span>Baca Rincian S&amp;K</span>
                        <svg class="w-3.5 h-3.5 ml-1.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </div>
                </div>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Promo & Berita Detail Modal (Opsi 2: Rincian S&K Pop-up) -->
    <div
        x-cloak
        x-show="modalOpen"
        @keydown.escape.window="if (modalOpen) closeModal()"
        @keydown.tab="handleTrap($event)"
        role="dialog"
        aria-modal="true"
        aria-labelledby="promo-news-title"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink-950/80 backdrop-blur-sm"
        style="display: none;"
    >
        <!-- Overlay Backdrop Click Handler -->
        <div
            class="fixed inset-0"
            @click="closeModal()"
            aria-hidden="true"
        ></div>

        <!-- Modal Box -->
        <div
            x-ref="newsDialog"
            x-show="modalOpen"
            x-transition:enter="motion-safe:transition motion-safe:ease-out motion-safe:duration-200"
            x-transition:enter-start="opacity-0 motion-safe:scale-95"
            x-transition:enter-end="opacity-100 motion-safe:scale-100"
            x-transition:leave="motion-safe:transition motion-safe:ease-in motion-safe:duration-150"
            x-transition:leave-start="opacity-100 motion-safe:scale-100"
            x-transition:leave-end="opacity-0 motion-safe:scale-95"
            class="relative w-[92vw] max-w-xl max-h-[90vh] bg-ink-950 border border-brand-500/30 rounded-2xl shadow-glow-brand flex flex-col overflow-hidden z-10"
        >
            <!-- Modal Header with Close Button -->
            <div class="p-5 sm:p-6 pb-4 border-b border-white/10 flex items-start justify-between gap-4">
                <div class="space-y-2 min-w-0 pr-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span
                            class="px-2.5 py-0.5 rounded text-xs font-bold uppercase tracking-wider bg-brand-500 text-white shadow-glow-brand"
                            x-text="selectedItem?.tag || 'PROMO'"
                        ></span>
                        <template x-if="selectedItem?.highlight">
                            <span
                                class="px-2 py-0.5 rounded text-xs font-mono font-bold uppercase tracking-wider bg-white/5 border border-brand-500/40 text-brand-300"
                                x-text="selectedItem.highlight"
                            ></span>
                        </template>
                        <span class="text-xs font-mono text-text-muted" x-text="selectedItem?.date"></span>
                    </div>
                    <h3
                        id="promo-news-title"
                        class="font-display font-bold text-xl sm:text-2xl text-text-strong uppercase tracking-tight leading-snug"
                        x-text="selectedItem?.title"
                    ></h3>
                </div>

                <!-- Close Button (Round, min 44x44px target) -->
                <button
                    type="button"
                    x-ref="closeNewsBtn"
                    @click="closeModal()"
                    aria-label="Tutup Rincian Promo"
                    class="w-11 h-11 min-w-[44px] min-h-[44px] flex items-center justify-center rounded-full bg-white/5 hover:bg-brand-500 text-text-muted hover:text-white border border-white/10 hover:border-brand-500 transition-colors focus:outline-none focus:ring-2 focus:ring-brand-400 cursor-pointer shrink-0"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Content (Scrollable) -->
            <div class="p-5 sm:p-6 overflow-y-auto space-y-5 text-left">
                <!-- Periode Promo -->
                <template x-if="selectedItem?.period">
                    <div class="p-3 bg-white/5 border border-white/10 rounded-xl flex items-center justify-between gap-3 text-xs">
                        <span class="font-semibold text-text-muted uppercase tracking-wider">Periode Aktif:</span>
                        <span class="font-bold text-text-strong" x-text="selectedItem.period"></span>
                    </div>
                </template>

                <!-- Ringkasan Informasi -->
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-text-muted mb-2">
                        Deskripsi Promo &amp; Informasi
                    </h4>
                    <p
                        class="text-sm text-text-body font-sans leading-relaxed max-w-[65ch]"
                        x-text="selectedItem?.summary"
                    ></p>
                </div>

                <!-- Syarat & Ketentuan -->
                <template x-if="selectedItem?.terms && selectedItem.terms.length > 0">
                    <div class="space-y-2.5 pt-2 border-t border-white/5">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-text-muted">
                            Syarat &amp; Ketentuan:
                        </h4>
                        <ul class="space-y-2 text-xs text-text-muted leading-relaxed">
                            <template x-for="(term, idx) in selectedItem.terms" :key="idx">
                                <li class="flex items-start gap-2.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-500 mt-1.5 shrink-0"></span>
                                    <span class="text-text-body" x-text="term"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>
            </div>

            <!-- Modal Footer with Action CTA and Close Button -->
            <div class="p-4 sm:p-5 bg-ink-900 border-t border-white/10 flex flex-col sm:flex-row items-center justify-end gap-3">
                <button
                    type="button"
                    @click="closeModal()"
                    class="w-full sm:w-auto px-4 py-2.5 rounded-lg border border-white/15 text-xs font-semibold text-text-strong hover:bg-white/5 transition-colors cursor-pointer text-center"
                >
                    Tutup
                </button>
                <template x-if="selectedItem?.link">
                    <a
                        :href="selectedItem.link"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-brand-500 hover:bg-brand-600 text-white font-sans text-xs sm:text-sm font-bold rounded-lg shadow-glow-brand transition-colors focus:outline-none focus:ring-2 focus:ring-brand-400 text-center uppercase tracking-wider"
                    >
                        <span x-text="selectedItem?.cta_text || 'Beli Sekarang'"></span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </template>
            </div>
        </div>
    </div>
</section>
