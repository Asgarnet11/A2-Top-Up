<section class="relative min-h-[75vh] sm:min-h-[85vh] flex items-center overflow-hidden bg-ink-950 border-b border-white/5">
    <!-- Red Dynamic Slash Background (Pure CSS & SVG to respect 0 external art copyright) -->
    <div class="absolute inset-0 pointer-events-none select-none overflow-hidden">
        <!-- Angled Crimson Streak from top-center to bottom-left -->
        <div class="absolute -top-24 left-1/3 w-96 h-[130%] bg-gradient-to-b from-brand-600/25 via-brand-700/10 to-transparent rotate-[-28deg] blur-2xl"></div>
        <div class="absolute top-0 right-0 w-[55%] h-full bg-gradient-to-l from-brand-950/40 via-ink-950/80 to-ink-950"></div>
        <div class="absolute bottom-0 inset-x-0 h-32 bg-gradient-to-t from-ink-950 to-transparent"></div>
        <!-- Diagonal Accent Lines -->
        <div class="absolute top-1/4 left-10 w-48 h-0.5 bg-gradient-to-r from-transparent via-brand-500/40 to-transparent rotate-[-20deg]"></div>
        <div class="absolute bottom-1/3 right-1/4 w-72 h-0.5 bg-gradient-to-r from-brand-500/30 to-transparent rotate-[-20deg]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 relative z-10 w-full grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Hero Content -->
        <div class="lg:col-span-8 space-y-6">
            <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-brand-500/10 border border-brand-500/30">
                <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                <span class="font-display font-bold uppercase tracking-widest text-xs text-brand-400">
                    Otomatis 24 Jam Nonstop
                </span>
            </div>

            <div class="space-y-2">
                <h1 class="font-display font-black text-5xl sm:text-7xl lg:text-8xl text-text-strong uppercase tracking-tight leading-[0.9] drop-shadow-lg">
                    TOP UP KILAT. <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-400 via-brand-500 to-brand-600">
                        HARGA JUJUR.
                    </span>
                </h1>
                <p class="font-display font-bold text-lg sm:text-2xl uppercase tracking-wider text-text-strong/90 pt-2">
                    Jaminan Masuk Hitungan Detik atau Uang Kembali
                </p>
            </div>

            <p class="text-sm sm:text-base text-text-body max-w-xl leading-relaxed font-normal">
                Pilih game favoritmu, masukkan ID akun, dan selesaikan pembayaran lewat QRIS, Virtual Account, atau e-wallet. Nikmati kemudahan top up game tanpa registrasi ribet.
            </p>

            <!-- CTA Actions -->
            <div class="flex flex-wrap items-center gap-4 pt-4">
                <a href="#games" class="cut-corner bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-base sm:text-lg px-8 py-3.5 uppercase shadow-glow-brand transition-all flex items-center gap-3 group">
                    <span>Mulai Top Up</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>

                <a href="/cara-order" class="px-6 py-3.5 rounded-xl border border-white/15 hover:border-white/30 text-text-strong bg-white/5 hover:bg-white/10 text-sm font-semibold transition-all flex items-center gap-2">
                    <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Panduan Cara Order</span>
                </a>
            </div>
        </div>

        <!-- Right Side Promo Card (Dynamic Promotional Banner) -->
        <div class="lg:col-span-4 flex justify-center lg:justify-end">
            <div class="relative w-full max-w-sm" x-data="{
                active: 0,
                banners: <?= esc(json_encode(! empty($banners) ? array_values($banners) : [
                    [
                        'badge'      => 'Event Musim Baru',
                        'title'      => 'Mobile Legends Season Pass',
                        'subtitle'   => 'Dapatkan Weekly Diamond Pass termurah dengan pengiriman instan langsung ke akun.',
                        'image'      => null,
                        'target_url' => '/game/mobile-legends',
                    ]
                ]), 'html') ?>,
                init() {
                    if (this.banners.length > 1) {
                        setInterval(() => {
                            this.active = (this.active + 1) % this.banners.length;
                        }, 5000);
                    }
                }
            }">
                <!-- Red Corner Accents -->
                <div class="absolute -top-2 -left-2 w-6 h-6 border-t-2 border-l-2 border-brand-500 z-30 pointer-events-none"></div>
                <div class="absolute -bottom-2 -right-2 w-6 h-6 border-b-2 border-r-2 border-brand-500 z-30 pointer-events-none"></div>

                <template x-for="(b, idx) in banners" :key="idx">
                    <div x-show="active === idx" x-transition.opacity.duration.300ms class="cut-corner bg-ink-900/90 border border-brand-600/50 p-6 sm:p-7 shadow-2xl relative overflow-hidden backdrop-blur-sm min-h-[300px] flex flex-col justify-between">
                        <!-- Background Banner Graphic if set -->
                        <template x-if="b.image">
                            <img :src="b.image" :alt="b.title" class="absolute inset-0 w-full h-full object-cover opacity-35">
                        </template>
                        <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/85 to-transparent"></div>

                        <div class="relative z-10 space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-brand-500 text-white" x-text="b.badge || 'PROMO'"></span>
                                <!-- Pagination dots -->
                                <div class="flex items-center gap-1.5" x-show="banners.length > 1">
                                    <template x-for="(item, dotIdx) in banners" :key="dotIdx">
                                        <button type="button" @click="active = dotIdx" class="w-2 h-2 rounded-full transition-colors cursor-pointer" :class="active === dotIdx ? 'bg-brand-500' : 'bg-white/20'"></button>
                                    </template>
                                </div>
                            </div>

                            <div>
                                <h2 class="font-display font-black text-2xl text-text-strong uppercase tracking-tight" x-text="b.title"></h2>
                                <p class="text-xs text-text-muted mt-1 leading-relaxed" x-text="b.subtitle || ''"></p>
                            </div>
                        </div>

                        <div class="relative z-10 pt-4 border-t border-white/10 flex items-center justify-between">
                            <span class="text-xs font-mono font-semibold text-brand-400">Promo Spesial</span>
                            <a :href="b.target_url || '/game'" class="text-xs font-bold uppercase tracking-wider text-brand-400 hover:text-brand-300 flex items-center gap-1 group">
                                <span>Lihat Promo</span>
                                <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</section>

