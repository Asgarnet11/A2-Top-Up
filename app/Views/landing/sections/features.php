<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($features as $feature): ?>
            <div class="group relative bg-ink-900 border border-white/5 hover:border-brand-500/50 p-6 sm:p-7 transition-all duration-200 hover:-translate-y-1 hover:shadow-card">
                <!-- Red Corner Bracket Accents (reference style) -->
                <div class="absolute top-0 left-0 w-3 h-3 border-t-2 border-l-2 border-brand-500"></div>
                <div class="absolute top-0 right-0 w-3 h-3 border-t-2 border-r-2 border-brand-500"></div>

                <div class="space-y-4">
                    <!-- Icon in Dark Circle -->
                    <div class="w-12 h-12 rounded-xl bg-ink-800 border border-white/10 flex items-center justify-center text-brand-400 group-hover:scale-110 group-hover:border-brand-500/50 transition-all">
                        <?php if ($feature['icon'] === 'bolt'): ?>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        <?php elseif ($feature['icon'] === 'tag'): ?>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        <?php elseif ($feature['icon'] === 'wallet'): ?>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                        <?php else: ?>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        <?php endif; ?>
                    </div>

                    <!-- Title & Description -->
                    <div class="space-y-2">
                        <h3 class="font-display font-black text-lg sm:text-xl uppercase tracking-wider text-text-strong group-hover:text-brand-400 transition-colors">
                            <?= esc($feature['title']) ?>
                        </h3>
                        <p class="text-xs text-text-muted leading-relaxed line-clamp-2">
                            <?= esc($feature['description']) ?>
                        </p>
                    </div>

                    <!-- Action Link -->
                    <div class="pt-2">
                        <a href="<?= esc($feature['link']) ?>" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-400 group-hover:text-brand-300">
                            <span>Selengkapnya</span>
                            <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

