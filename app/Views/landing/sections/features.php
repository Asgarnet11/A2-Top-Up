<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 border-t border-white/5">
    <div class="mb-6">
        <div class="flex items-center gap-2 mb-1">
            <span class="w-2 h-2 rounded-full bg-brand-500"></span>
            <span class="font-display font-bold uppercase tracking-widest text-xs text-brand-400">
                Keunggulan Layanan
            </span>
        </div>
        <h2 class="font-display font-black text-2xl sm:text-3xl text-text-strong uppercase tracking-tight">
            KENAPA MEMILIH A2 TOPUP
        </h2>
    </div>

    <!-- Compact 4-col desktop, 2x2 grid mobile (D1) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
        <?php foreach ($features as $feature): ?>
            <div class="group relative bg-ink-900 border border-white/10 hover:border-brand-500/50 p-4 sm:p-5 rounded-2xl transition-all duration-200 hover:-translate-y-1 hover:shadow-card flex flex-col justify-between">
                <!-- Red Corner Accents -->
                <div class="absolute top-0 right-0 w-2.5 h-2.5 border-t-2 border-r-2 border-brand-500 pointer-events-none"></div>

                <div class="space-y-3">
                    <!-- Icon -->
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-ink-800 border border-white/10 flex items-center justify-center text-brand-400 group-hover:scale-105 group-hover:border-brand-500/50 transition-all">
                        <?php if ($feature['icon'] === 'bolt'): ?>
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        <?php elseif ($feature['icon'] === 'tag'): ?>
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        <?php elseif ($feature['icon'] === 'wallet'): ?>
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        <?php else: ?>
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        <?php endif; ?>
                    </div>

                    <!-- Title & Copy -->
                    <div>
                        <h3 class="font-display font-black text-sm sm:text-base uppercase tracking-wider text-text-strong group-hover:text-brand-400 transition-colors">
                            <?= esc($feature['title']) ?>
                        </h3>
                        <p class="text-[11px] sm:text-xs text-text-muted mt-1 leading-relaxed">
                            <?= esc($feature['description']) ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
