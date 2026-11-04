<?php
/**
 * Hero Section with Quick Top Up Widget & Brand Trust Bar
 *
 * @var array $banners
 * @var array $allGames
 */
$allGames = $allGames ?? [];
$firstGame = $allGames[0] ?? [
    'id'       => 1,
    'name'     => 'Mobile Legends: Bang Bang',
    'slug'     => 'mobile-legends',
    'has_zone' => 1,
    'image'    => null,
];
$gamesJson = json_encode(array_values(array_map(static function($g) {
    return [
        'id'       => (int) $g['id'],
        'name'     => (string) $g['name'],
        'slug'     => (string) $g['slug'],
        'image'    => $g['image'] ?? null,
        'has_zone' => ! empty($g['has_zone']),
    ];
}, $allGames)), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>

<section class="relative py-10 sm:py-16 lg:py-20 flex items-center overflow-hidden bg-ink-950 border-b border-white/5" x-data="heroQuickTopup()">
    <!-- Layered Atmospheric Gaming Background (Cyber Grid, Electric Red Energy & Slashes) -->
    <div class="absolute inset-0 pointer-events-none select-none overflow-hidden" aria-hidden="true">
        <!-- 1. Subtle Cyber Grid Texture Pattern -->
        <div class="absolute inset-0 bg-cyber-grid opacity-35"></div>

        <!-- 2. Electric Red Lightning Ambient Layer (banner-1.webp) -->
        <div class="absolute -top-12 -right-12 w-full lg:w-[68%] h-[125%] pointer-events-none overflow-hidden select-none">
            <img src="/assets/img/banners/banner-1.webp" alt="" class="w-full h-full object-cover object-center lg:object-right mix-blend-screen opacity-25 animate-lightning-pulse">
            <!-- Smooth dissolution vignettes into dark ink-950 -->
            <div class="absolute inset-0 bg-gradient-to-r from-ink-950 via-ink-950/80 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-transparent to-ink-950/90"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-ink-950 via-transparent to-ink-950"></div>
        </div>

        <!-- 3. Dynamic Deep Crimson Spotlights -->
        <div class="absolute top-1/4 -left-20 w-[450px] h-[450px] rounded-full bg-gradient-to-tr from-brand-600/25 via-brand-500/15 to-transparent blur-3xl animate-ambient-pulse"></div>
        <div class="absolute top-1/3 right-10 w-[500px] h-[500px] rounded-full bg-gradient-to-bl from-brand-700/25 via-brand-600/15 to-transparent blur-3xl"></div>

        <!-- 4. Angular Cyber Laser Slashes -->
        <div class="absolute top-1/4 left-10 w-72 h-[1px] bg-gradient-to-r from-transparent via-brand-500 to-transparent rotate-[-22deg] opacity-60 shadow-[0_0_8px_#e2203c]"></div>
        <div class="absolute bottom-1/3 right-1/4 w-96 h-[1.5px] bg-gradient-to-r from-brand-500/80 via-brand-400 to-transparent rotate-[-22deg] opacity-50 shadow-[0_0_8px_#e2203c]"></div>
        <div class="absolute top-2/3 left-1/4 w-48 h-[1px] bg-gradient-to-r from-transparent via-brand-500/40 to-transparent rotate-[-15deg] opacity-40"></div>

        <!-- 5. Animated Cyber Scanning Beam -->
        <div class="animate-scanline"></div>

        <!-- 6. Edge Gradient Fade to Section Boundary -->
        <div class="absolute bottom-0 inset-x-0 h-24 bg-gradient-to-t from-ink-950 to-transparent"></div>
        <div class="absolute top-0 inset-x-0 h-12 bg-gradient-to-b from-ink-950 to-transparent"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <!-- Left Hero Content -->
        <div class="lg:col-span-7 space-y-5 sm:space-y-6">
            <!-- 24H Nonstop Badge with Real-time Radar Ping -->
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-500/10 border border-brand-500/30">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500 shadow-[0_0_8px_#e2203c]"></span>
                </span>
                <span class="font-display font-bold uppercase tracking-widest text-[11px] sm:text-xs text-brand-400">
                    Otomatis 24 Jam Nonstop
                </span>
            </div>

            <!-- Headline with Animated Text Shimmer -->
            <div class="space-y-2">
                <h1 class="font-display font-black text-4xl sm:text-6xl lg:text-7xl text-text-strong uppercase tracking-tight leading-[0.92] drop-shadow-lg">
                    TOP UP KILAT. <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-400 via-rose-300 to-brand-500 animate-text-shimmer drop-shadow-[0_0_24px_rgba(226,32,60,0.45)]">
                        HARGA JUJUR.
                    </span>
                </h1>
                <!-- Realistic, verifiable value claim (B5) -->
                <p class="font-display font-bold text-sm sm:text-lg uppercase tracking-wider text-text-strong/90 pt-1 flex flex-wrap items-center gap-1.5">
                    <span>Diproses Otomatis 24 Jam &bull; Status Transaksi Real-Time</span>
                    <a href="/syarat" class="text-[11px] font-sans font-normal text-brand-400 hover:text-brand-300 underline tracking-normal lowercase">(syarat jaminan)</a>
                </p>
            </div>

            <!-- Mobile: Quick Top Up Widget Placed Immediately Under Headline (B2) -->
            <div class="block lg:hidden pt-2">
                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-brand-600/30 to-brand-500/15 rounded-2xl blur-xl opacity-75 animate-ambient-pulse -z-10 pointer-events-none"></div>
                    <div class="cut-corner bg-ink-900/95 border border-brand-500/40 p-5 shadow-2xl relative overflow-hidden backdrop-blur-md space-y-4">
                        <!-- Red Corner Brackets -->
                        <div class="absolute top-0 left-0 w-3 h-3 border-t-2 border-l-2 border-brand-500 corner-glow"></div>
                        <div class="absolute top-0 right-0 w-3 h-3 border-t-2 border-r-2 border-brand-500 corner-glow"></div>
                        <div class="absolute bottom-0 left-0 w-3 h-3 border-b-2 border-l-2 border-brand-500 corner-glow"></div>
                        <div class="absolute bottom-0 right-0 w-3 h-3 border-b-2 border-r-2 border-brand-500 corner-glow"></div>

                        <div class="flex items-center justify-between border-b border-white/10 pb-2.5">
                            <span class="font-display font-black uppercase tracking-wider text-xs text-text-strong flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <span>Top Up Kilat 1-Klik</span>
                            </span>
                            <span class="text-[10px] font-mono text-brand-400">Instan &bull; Otomatis</span>
                        </div>

                        <!-- Step 1: Select Game -->
                        <div class="relative">
                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">1. Pilih Game</label>
                            <button type="button" @click="mobileDropdownOpen = !mobileDropdownOpen" class="w-full flex items-center justify-between px-3 py-2 bg-ink-950 border border-white/15 rounded-xl text-left text-xs text-text-strong hover:border-brand-500/50 transition-colors cursor-pointer">
                                <div class="flex items-center gap-2 truncate">
                                    <template x-if="selectedGame && selectedGame.image">
                                        <img :src="selectedGame.image" :alt="selectedGameName" class="w-6 h-6 rounded-lg object-cover border border-white/10 shrink-0">
                                    </template>
                                    <span class="font-bold truncate" x-text="selectedGameName"></span>
                                </div>
                                <svg class="w-4 h-4 text-text-muted shrink-0 transition-transform" :class="mobileDropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <!-- Dropdown with Live Search (B3) -->
                            <div x-show="mobileDropdownOpen" @click.away="mobileDropdownOpen = false" x-transition.opacity.duration.150ms class="absolute z-50 left-0 right-0 mt-1 bg-ink-950 border border-brand-500/40 rounded-xl shadow-2xl p-2 max-h-56 overflow-y-auto space-y-1">
                                <input type="text" x-model="searchQuery" placeholder="Cari nama game..." class="w-full px-2.5 py-1.5 bg-ink-900 border border-white/10 rounded-lg text-xs text-text-strong placeholder:text-text-muted/60 focus:outline-none focus:border-brand-500 mb-1">
                                <template x-for="g in filteredGames" :key="g.id">
                                    <button type="button" @click="selectGame(g)" class="w-full flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-left text-xs hover:bg-brand-500/10 hover:text-brand-300 transition-colors cursor-pointer" :class="selectedGameId === g.id ? 'bg-brand-500/20 text-brand-400 font-bold' : 'text-text-strong'">
                                        <template x-if="g.image">
                                            <img :src="g.image" :alt="g.name" class="w-5 h-5 rounded-md object-cover border border-white/10 shrink-0">
                                        </template>
                                        <span class="truncate" x-text="g.name"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Step 2: Input User ID (and Zone ID if applicable) -->
                        <div>
                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">2. Masukkan Data Akun</label>
                            <div class="grid gap-2" :class="hasZone ? 'grid-cols-7' : 'grid-cols-1'">
                                <div :class="hasZone ? 'col-span-4' : 'col-span-1'">
                                    <input type="text" x-model="userId" placeholder="User ID Game" class="w-full px-3 py-2 bg-ink-950 border border-white/15 rounded-xl text-xs text-text-strong placeholder:text-text-muted/50 focus:outline-none focus:border-brand-500 font-mono">
                                </div>
                                <div x-show="hasZone" class="col-span-3">
                                    <input type="text" x-model="zoneId" placeholder="Server/Zone" class="w-full px-3 py-2 bg-ink-950 border border-white/15 rounded-xl text-xs text-text-strong placeholder:text-text-muted/50 focus:outline-none focus:border-brand-500 font-mono">
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Button Go -->
                        <button type="button" @click="goToCheckout()" class="cut-corner btn-shine bg-brand-500 hover:bg-brand-600 text-white font-display font-bold uppercase tracking-wider text-xs py-3 w-full shadow-glow-brand hover:shadow-[0_0_24px_rgba(226,32,60,0.5)] transition-all flex items-center justify-center gap-2 cursor-pointer active:scale-[0.98]">
                            <span>Lanjut Pilih Nominal</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Paragraph -->
            <p class="text-xs sm:text-base text-text-body max-w-xl leading-relaxed font-normal">
                Pilih game favoritmu, masukkan ID akun, dan selesaikan pembayaran lewat QRIS instan, Virtual Account, atau e-wallet. Top up praktis dan langsung terkirim tanpa antre.
            </p>

            <!-- Standardized CTA Buttons (B4) with Button Shine & Micro-interactions -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                <a href="#games" class="cut-corner btn-shine bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-sm sm:text-base px-8 py-3.5 uppercase shadow-glow-brand hover:shadow-[0_0_36px_rgba(226,32,60,0.6)] transition-all flex items-center justify-center gap-3 group text-center min-h-[48px] hover:scale-[1.02] active:scale-[0.98]">
                    <span>Top Up Sekarang</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>

                <a href="/cara-order" class="px-6 py-3.5 rounded-xl border border-white/15 hover:border-brand-500/50 text-text-strong bg-white/5 hover:bg-brand-500/10 text-xs sm:text-sm font-semibold transition-all flex items-center justify-center gap-2 min-h-[48px] hover:scale-[1.02] active:scale-[0.98]">
                    <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Cara Order</span>
                </a>
            </div>

            <!-- Trust Bar: 3 Points + Official Payment Badges (B6) -->
            <div class="pt-5 sm:pt-6 border-t border-white/10 space-y-3">
                <!-- 3 Key Value Points -->
                <div class="grid grid-cols-3 gap-2 text-[10px] sm:text-xs font-mono text-text-muted">
                    <div class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Otomatis 24 Jam</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Tanpa Perlu Daftar</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Harga Bersih &amp; Jujur</span>
                    </div>
                </div>

                <!-- Official Payment Method Logo Badges (B6) -->
                <div class="flex flex-wrap items-center gap-2 pt-1 text-[10px] font-mono font-bold text-text-muted/80">
                    <span class="text-text-muted text-[11px] font-sans font-normal mr-1">Metode Resmi:</span>
                    <span class="h-7 px-2 rounded-md bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="QRIS Standar Nasional">
                        <img src="/assets/img/payments/qris.svg" alt="QRIS" class="h-3.5 w-auto object-contain">
                    </span>
                    <span class="h-7 px-2 rounded-md bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="BCA Virtual Account">
                        <img src="/assets/img/payments/bca.svg" alt="BCA" class="h-3.5 w-auto object-contain">
                    </span>
                    <span class="h-7 px-2 rounded-md bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="Mandiri Virtual Account">
                        <img src="/assets/img/payments/mandiri.svg" alt="Mandiri" class="h-3.5 w-auto object-contain">
                    </span>
                    <span class="h-7 px-2 rounded-md bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="BNI Virtual Account">
                        <img src="/assets/img/payments/bni.svg" alt="BNI" class="h-3.5 w-auto object-contain">
                    </span>
                    <span class="h-7 px-2 rounded-md bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="BRI Virtual Account">
                        <img src="/assets/img/payments/bri.svg" alt="BRI" class="h-3.5 w-auto object-contain">
                    </span>
                    <span class="h-7 px-2 rounded-md bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="Permata Virtual Account">
                        <img src="/assets/img/payments/permata.svg" alt="Permata" class="h-4 w-auto object-contain">
                    </span>
                    <span class="h-7 px-2 rounded-md bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="GoPay">
                        <img src="/assets/img/payments/gopay.svg" alt="GoPay" class="h-4 w-auto object-contain">
                    </span>
                    <span class="h-7 px-2 rounded-md bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="DANA">
                        <img src="/assets/img/payments/dana.svg" alt="DANA" class="h-4 w-auto object-contain">
                    </span>
                    <span class="h-7 px-2 rounded-md bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="OVO">
                        <img src="/assets/img/payments/ovo.svg" alt="OVO" class="h-4 w-auto object-contain">
                    </span>
                    <span class="h-7 px-2 rounded-md bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="ShopeePay">
                        <img src="/assets/img/payments/shopeepay.svg" alt="ShopeePay" class="h-4 w-auto object-contain">
                    </span>
                    <span class="h-7 px-2 rounded-md bg-white flex items-center justify-center border border-white/20 shadow-sm hover:shadow transition-all" title="Visa / Mastercard">
                        <img src="/assets/img/payments/credit-card.svg" alt="Visa & Mastercard" class="h-3.5 w-auto object-contain">
                    </span>
                </div>
            </div>
        </div>

        <!-- Right Side Desktop: Quick Top Up Widget & Game Art Preview (B1, B2) -->
        <div class="hidden lg:col-span-5 lg:flex lg:flex-col justify-center">
            <div class="relative w-full max-w-md group">
                <!-- Ambient Breathing Neon Red Halo -->
                <div class="absolute -inset-2 bg-gradient-to-r from-brand-600/30 via-brand-500/20 to-brand-700/30 rounded-3xl blur-2xl opacity-60 group-hover:opacity-85 transition-opacity animate-ambient-pulse pointer-events-none"></div>

                <!-- Red Corner Accents with Corner Glow -->
                <div class="absolute -top-2.5 -left-2.5 w-6 h-6 border-t-2 border-l-2 border-brand-500 z-30 pointer-events-none corner-glow"></div>
                <div class="absolute -bottom-2.5 -right-2.5 w-6 h-6 border-b-2 border-r-2 border-brand-500 z-30 pointer-events-none corner-glow"></div>

                <!-- Card Container -->
                <div class="cut-corner bg-ink-900/95 border border-brand-500/40 p-6 sm:p-7 shadow-2xl relative overflow-hidden backdrop-blur-md space-y-5">
                    <!-- Subtle Game Art Background (B1) -->
                    <template x-if="selectedGame && selectedGame.image">
                        <img :src="selectedGame.image" :alt="selectedGameName" class="absolute inset-0 w-full h-full object-cover opacity-15 pointer-events-none">
                    </template>
                    <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/90 to-ink-950/40 pointer-events-none"></div>

                    <!-- Card Header -->
                    <div class="relative z-10 flex items-center justify-between border-b border-white/10 pb-3">
                        <div>
                            <span class="font-display font-black text-sm uppercase tracking-wider text-text-strong flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <span>WIDGET TOP UP CEPAT</span>
                            </span>
                            <p class="text-[11px] text-text-muted mt-0.5">Isi ID akun dan langsung pilih paket nominal.</p>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-brand-500/20 text-brand-400 border border-brand-500/30 uppercase">
                            INSTAN 24 JAM
                        </span>
                    </div>

                    <!-- Step 1: Select Game with Dropdown & Autocomplete Search (B2, B3) -->
                    <div class="relative z-20">
                        <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">
                            1. Pilih Game Favorit
                        </label>
                        <button type="button" @click="desktopDropdownOpen = !desktopDropdownOpen" class="w-full flex items-center justify-between px-3.5 py-2.5 bg-ink-950 border border-white/15 rounded-xl text-left text-xs text-text-strong hover:border-brand-500/50 transition-colors cursor-pointer">
                            <div class="flex items-center gap-2.5 truncate">
                                <template x-if="selectedGame && selectedGame.image">
                                    <img :src="selectedGame.image" :alt="selectedGameName" class="w-7 h-7 rounded-lg object-cover border border-white/10 shrink-0">
                                </template>
                                <div>
                                    <div class="font-bold text-text-strong text-xs truncate" x-text="selectedGameName"></div>
                                    <div class="text-[10px] font-mono text-text-muted uppercase">Pilihan Aktif</div>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-text-muted shrink-0 transition-transform" :class="desktopDropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Dropdown list with autocomplete search -->
                        <div x-show="desktopDropdownOpen" @click.away="desktopDropdownOpen = false" x-transition.opacity.duration.150ms class="absolute z-50 left-0 right-0 mt-1 bg-ink-950 border border-brand-500/40 rounded-xl shadow-2xl p-2.5 max-h-64 overflow-y-auto space-y-1">
                            <div class="relative mb-2">
                                <input type="text" x-model="searchQuery" placeholder="Ketik nama game..." class="w-full px-3 py-1.5 pl-8 bg-ink-900 border border-white/15 rounded-lg text-xs text-text-strong placeholder:text-text-muted/60 focus:outline-none focus:border-brand-500">
                                <svg class="w-3.5 h-3.5 text-text-muted absolute left-2.5 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <template x-for="g in filteredGames" :key="g.id">
                                <button type="button" @click="selectGame(g)" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-left text-xs hover:bg-brand-500/10 hover:text-brand-300 transition-colors cursor-pointer" :class="selectedGameId === g.id ? 'bg-brand-500/20 text-brand-400 font-bold' : 'text-text-strong'">
                                    <div class="flex items-center gap-2.5 truncate">
                                        <template x-if="g.image">
                                            <img :src="g.image" :alt="g.name" class="w-6 h-6 rounded-md object-cover border border-white/10 shrink-0">
                                        </template>
                                        <span class="truncate" x-text="g.name"></span>
                                    </div>
                                    <span x-show="selectedGameId === g.id" class="text-brand-400 text-xs font-bold">&check;</span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Step 2: Input User ID & Server Zone -->
                    <div class="relative z-10 space-y-1.5">
                        <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider">
                            2. Masukkan ID Akun
                        </label>
                        <div class="grid gap-2" :class="hasZone ? 'grid-cols-7' : 'grid-cols-1'">
                            <div :class="hasZone ? 'col-span-4' : 'col-span-1'">
                                <input type="text" x-model="userId" placeholder="Nomor ID Akun" class="w-full px-3.5 py-2.5 bg-ink-950 border border-white/15 rounded-xl text-xs text-text-strong placeholder:text-text-muted/50 focus:outline-none focus:border-brand-500 font-mono">
                            </div>
                            <div x-show="hasZone" class="col-span-3">
                                <input type="text" x-model="zoneId" placeholder="Server / Zone" class="w-full px-3.5 py-2.5 bg-ink-950 border border-white/15 rounded-xl text-xs text-text-strong placeholder:text-text-muted/50 focus:outline-none focus:border-brand-500 font-mono">
                            </div>
                        </div>
                        <p class="text-[10px] text-text-muted">ID akun dapat dilihat langsung di menu profil dalam aplikasi game Anda.</p>
                    </div>

                    <!-- Step 3: Submit Action -->
                    <div class="relative z-10 pt-2">
                        <button type="button" @click="goToCheckout()" class="cut-corner btn-shine bg-brand-500 hover:bg-brand-600 text-white font-display font-bold uppercase tracking-wider text-sm py-3.5 w-full shadow-glow-brand hover:shadow-[0_0_36px_rgba(226,32,60,0.6)] transition-all flex items-center justify-center gap-2.5 group cursor-pointer hover:scale-[1.01] active:scale-[0.99]">
                            <span>Lanjut Pilih Nominal</span>
                            <svg class="w-4 h-4 group-hover:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Footer note inside widget -->
                    <div class="relative z-10 pt-3 border-t border-white/5 flex items-center justify-between text-[11px] text-text-muted font-mono">
                        <span>Pilihan nominal &amp; diskon tersedia di langkah berikutnya</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script {csp-script-nonce}>
function initHeroQuickTopup() {
    if (window.Alpine) {
        Alpine.data('heroQuickTopup', () => ({
            selectedGameId: <?= (int) ($firstGame['id'] ?? 1) ?>,
            selectedGameSlug: <?= json_encode((string) ($firstGame['slug'] ?? 'mobile-legends')) ?>,
            selectedGameName: <?= json_encode((string) ($firstGame['name'] ?? 'Mobile Legends')) ?>,
            hasZone: <?= ! empty($firstGame['has_zone']) ? 'true' : 'false' ?>,
            userId: '',
            zoneId: '',
            searchQuery: '',
            mobileDropdownOpen: false,
            desktopDropdownOpen: false,
            games: <?= $gamesJson ?>,
            selectGame(g) {
                this.selectedGameId = g.id;
                this.selectedGameSlug = g.slug;
                this.selectedGameName = g.name;
                this.hasZone = g.has_zone;
                this.mobileDropdownOpen = false;
                this.desktopDropdownOpen = false;
                this.searchQuery = '';
            },
            get filteredGames() {
                if (! this.searchQuery || ! this.searchQuery.trim()) return this.games;
                const q = this.searchQuery.toLowerCase().trim();
                return this.games.filter(g => g.name.toLowerCase().includes(q));
            },
            get selectedGame() {
                return this.games.find(g => g.id == this.selectedGameId) || this.games[0] || null;
            },
            goToCheckout() {
                if (! this.selectedGameSlug) return;
                let url = '/game/' + encodeURIComponent(this.selectedGameSlug);
                let params = [];
                if (this.userId && this.userId.trim()) params.push('user_id=' + encodeURIComponent(this.userId.trim()));
                if (this.hasZone && this.zoneId && this.zoneId.trim()) params.push('zone_id=' + encodeURIComponent(this.zoneId.trim()));
                if (params.length) url += '?' + params.join('&');
                window.location.href = url;
            }
        }));
    } else {
        document.addEventListener('alpine:init', initHeroQuickTopup);
    }
}
initHeroQuickTopup();
</script>
