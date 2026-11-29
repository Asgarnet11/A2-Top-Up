<?php
/**
 * Popular Games Section with Category Filter, Search, and Mobile Dense Grid (D2)
 *
 * @var array $popularGames
 * @var array $allGames
 */
$popularGames = $popularGames ?? [];
$allGames = $allGames ?? $popularGames;

$gamesData = array_values(array_map(static function($g) {
    $minPrice = ! empty($g['min_price']) ? (float) $g['min_price'] : null;
    $isPromo = ! empty($g['promo_count']) && (int) $g['promo_count'] > 0;
    $name = (string) $g['name'];
    $shortMap = [
        'Mobile Legends: Bang Bang'          => 'Mobile Legends',
        'Honkai: Star Rail'                  => 'Honkai: Star Rail',
        'EA Sports FC Mobile'                => 'FC Mobile',
        'Arena of Valor'                     => 'Arena of Valor',
        'PlayerUnknown\'s Battlegrounds'     => 'PUBG Mobile',
        'Call of Duty: Mobile'               => 'COD Mobile',
        'Steam Wallet Code IDR'              => 'Steam Wallet',
        'Google Play Voucher IDR'            => 'Google Play',
        'PlayStation Network (PSN) Card IDR' => 'PSN Card',
        'Spotify Premium'                    => 'Spotify',
    ];
    $displayName = $g['short_name'] ?? ($shortMap[$name] ?? (str_replace(': Bang Bang', '', $name)));
    return [
        'id'          => (int) $g['id'],
        'name'        => $name,
        'displayName' => $displayName,
        'slug'        => (string) $g['slug'],
        'category'    => (string) ($g['category'] ?? 'game'),
        'publisher'   => (string) ($g['publisher'] ?? 'Official'),
        'image'       => $g['image'] ?? null,
        'is_popular'  => ! empty($g['is_popular']),
        'min_price'   => $minPrice,
        'is_promo'    => $isPromo,
    ];
}, $allGames));

$gamesJson = json_encode($gamesData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>

<section id="games" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 lg:py-16 border-t border-white/5" x-data="gamesDiscovery()">
    <!-- Section Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 pb-4 border-b border-white/5 gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                <span class="font-sans font-bold uppercase tracking-widest text-xs text-brand-400">
                    Pilihan Utama
                </span>
            </div>
            <h2 class="font-display font-black text-3xl sm:text-4xl text-text-strong uppercase tracking-tight">
                KATALOG GAME &amp; VOUCHER
            </h2>
        </div>

        <!-- View All link -->
        <a href="/game" class="font-sans font-bold uppercase tracking-wider text-xs sm:text-sm text-brand-400 hover:text-brand-300 flex items-center gap-1.5 group self-start md:self-auto">
            <span>Buka Semua Katalog</span>
            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>

    <!-- Category Chips & Live Search Bar (D2) -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 mb-6">
        <!-- Category Filter Chips -->
        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-1 sm:pb-0 -mx-4 px-4 sm:mx-0 sm:px-0">
            <button
                type="button"
                @click="selectedCategory = 'all'"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                :class="selectedCategory === 'all' ? 'bg-brand-500 text-white font-bold shadow-glow-brand' : 'bg-white/5 text-text-muted hover:text-text-strong hover:bg-white/10 border border-white/10'"
            >
                Semua Game
            </button>
            <button
                type="button"
                @click="selectedCategory = 'game'"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                :class="selectedCategory === 'game' ? 'bg-brand-500 text-white font-bold shadow-glow-brand' : 'bg-white/5 text-text-muted hover:text-text-strong hover:bg-white/10 border border-white/10'"
            >
                Mobile
            </button>
            <button
                type="button"
                @click="selectedCategory = 'pc'"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                :class="selectedCategory === 'pc' ? 'bg-brand-500 text-white font-bold shadow-glow-brand' : 'bg-white/5 text-text-muted hover:text-text-strong hover:bg-white/10 border border-white/10'"
            >
                PC &amp; Steam
            </button>
            <button
                type="button"
                @click="selectedCategory = 'voucher'"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                :class="selectedCategory === 'voucher' ? 'bg-brand-500 text-white font-bold shadow-glow-brand' : 'bg-white/5 text-text-muted hover:text-text-strong hover:bg-white/10 border border-white/10'"
            >
                Voucher
            </button>
            <button
                type="button"
                @click="selectedCategory = 'console'"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                :class="selectedCategory === 'console' ? 'bg-brand-500 text-white font-bold shadow-glow-brand' : 'bg-white/5 text-text-muted hover:text-text-strong hover:bg-white/10 border border-white/10'"
            >
                Konsol
            </button>
        </div>

        <!-- Inline Live Search Input -->
        <div class="relative w-full sm:w-64 shrink-0">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-text-muted">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
            <input
                type="text"
                x-model="searchQuery"
                placeholder="Cari nama game..."
                class="w-full bg-ink-950 border border-white/15 rounded-xl pl-9 pr-3 py-1.5 text-xs text-text-strong placeholder:text-text-muted focus:outline-none focus:border-brand-500 font-sans focus:ring-1 focus:ring-brand-500 transition-colors"
            >
            <button
                type="button"
                x-show="searchQuery"
                @click="searchQuery = ''"
                aria-label="Hapus kata kunci pencarian"
                class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-text-muted hover:text-text-strong cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Desktop Carousel Controls Header -->
    <div class="hidden sm:flex items-center justify-between mb-3">
        <span class="text-xs font-mono text-text-muted">
            Menampilkan <strong class="text-text-strong" x-text="filteredGames.length"></strong> game
        </span>
        <div class="flex items-center gap-2">
            <button
                type="button"
                @click="scrollCarousel(-1)"
                aria-label="Geser ke kiri"
                class="w-8 h-8 rounded-lg bg-ink-900 border border-white/10 hover:border-brand-500/50 flex items-center justify-center text-text-muted hover:text-white transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button
                type="button"
                @click="scrollCarousel(1)"
                aria-label="Geser ke kanan"
                class="w-8 h-8 rounded-lg bg-ink-900 border border-white/10 hover:border-brand-500/50 flex items-center justify-center text-text-muted hover:text-white transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Desktop Horizontal Skew Carousel -->
    <div
        id="desktop-game-carousel"
        role="region"
        class="hidden sm:flex gap-5 overflow-x-auto pb-4 pt-2 scroll-smooth snap-x snap-mandatory focus:outline-none no-scrollbar"
        tabindex="0"
        aria-label="Daftar Game Pilihan"
    >
        <template x-for="(g, idx) in filteredGames" :key="g.id">
            <div class="snap-start shrink-0">
                <a :href="'/game/' + encodeURIComponent(g.slug)" class="group block relative shrink-0 w-48 sm:w-52 h-68 sm:h-72 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 rounded-lg">
                    <div class="skew-card w-full h-full bg-ink-900 border-x-2 border-brand-600/40 group-hover:border-brand-500 overflow-hidden relative transition-all duration-200 group-hover:-translate-y-1.5 group-hover:shadow-glow-brand">
                        <template x-if="g.image">
                            <img :src="g.image" :alt="g.name" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                        </template>
                        <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/75 to-transparent"></div>

                        <!-- Red Corner Accent Brackets -->
                        <div class="absolute top-2 right-4 w-3 h-3 border-t-2 border-r-2 border-brand-500 z-10 pointer-events-none"></div>
                        <div class="absolute bottom-2 left-4 w-3 h-3 border-b-2 border-l-2 border-brand-500 z-10 pointer-events-none"></div>

                        <!-- Status Badge Top Left -->
                        <div class="absolute top-3 left-4 z-20">
                            <span
                                class="inline-block text-xs uppercase font-mono tracking-wider px-2 py-0.5 rounded border shadow-sm"
                                :class="g.is_promo ? 'bg-amber-500 text-black font-extrabold border-amber-400' : 'bg-emerald-500/90 text-white border-emerald-400'"
                                x-text="g.is_promo ? 'Promo' : 'Instan'"
                            ></span>
                        </div>

                        <!-- Content at Bottom (Padded safely away from 14% skew cut) -->
                        <div class="absolute bottom-3.5 left-4 right-8 sm:left-4.5 sm:right-9 z-20 text-left">
                            <span class="inline-block text-xs uppercase font-mono font-bold tracking-wider text-brand-400 bg-black/70 px-2 py-0.5 rounded border border-brand-500/30 mb-1" x-text="g.category"></span>
                            <h3 class="font-sans font-black text-base sm:text-lg text-text-strong uppercase tracking-tight leading-snug group-hover:text-brand-400 transition-colors" :title="g.name" x-text="g.displayName"></h3>
                            <div class="flex items-center justify-between text-xs mt-1 pt-1 border-t border-white/10 font-mono">
                                <span class="text-text-muted text-xs uppercase truncate mr-2" x-text="g.publisher"></span>
                                <template x-if="g.min_price">
                                    <span class="font-bold text-brand-400 shrink-0 tabular-nums" x-text="'Rp ' + Number(g.min_price).toLocaleString('id-ID')"></span>
                                </template>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </template>
    </div>

    <!-- Mobile Dense 3-Column Grid (D2: Pengalaman Penemuan Padat untuk Mobile) -->
    <div class="block sm:hidden">
        <div class="grid grid-cols-3 gap-2.5">
            <template x-for="g in filteredGames" :key="g.id">
                <a :href="'/game/' + encodeURIComponent(g.slug)" class="group block relative bg-ink-900 border border-white/10 rounded-xl overflow-hidden p-2 text-center focus:outline-none focus:ring-1 focus:ring-brand-400">
                    <div class="aspect-square w-full rounded-lg overflow-hidden bg-ink-950 mb-1.5 relative border border-white/5">
                        <template x-if="g.image">
                            <img :src="g.image" :alt="g.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform" loading="lazy">
                        </template>
                        <template x-if="!g.image">
                            <div class="w-full h-full flex items-center justify-center font-sans font-bold text-xs text-text-muted">
                                GAME
                            </div>
                        </template>
                        <span
                            class="absolute top-1 right-1 px-1 py-0.2 rounded text-xs font-mono uppercase font-bold"
                            :class="g.is_promo ? 'bg-amber-500 text-black' : 'bg-emerald-500 text-white'"
                            x-text="g.is_promo ? 'PROMO' : 'INSTAN'"
                        ></span>
                    </div>
                    <div class="font-sans font-bold text-xs text-text-strong uppercase truncate leading-tight group-hover:text-brand-400" x-text="g.displayName"></div>
                    <div class="text-xs font-mono font-bold text-brand-400 mt-0.5 truncate tabular-nums" x-text="g.min_price ? 'Rp ' + Number(g.min_price).toLocaleString('id-ID') : 'Lihat Harga'"></div>
                </a>
            </template>
        </div>
    </div>

    <!-- Empty Search State -->
    <div x-show="filteredGames.length === 0" style="display: none;" class="py-12 text-center space-y-2">
        <div class="w-12 h-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center mx-auto text-text-muted">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <p class="font-sans font-bold text-base text-text-strong uppercase tracking-wide">
            Game Tidak Ditemukan
        </p>
        <p class="text-xs text-text-muted max-w-sm mx-auto">
            Tidak ada game atau voucher yang cocok dengan kata kunci pencarian Anda. Coba kata kunci lain atau hubungi CS kami untuk *request* game baru.
        </p>
    </div>
</section>

<script {csp-script-nonce}>
function initGamesDiscovery() {
    if (window.Alpine) {
        Alpine.data('gamesDiscovery', () => ({
            selectedCategory: 'all',
            searchQuery: '',
            games: <?= $gamesJson ?>,
            get filteredGames() {
                return this.games.filter(g => {
                    const matchCategory = (this.selectedCategory === 'all') || (g.category === this.selectedCategory);
                    const q = this.searchQuery.toLowerCase().trim();
                    const matchSearch = (!q) || (g.name.toLowerCase().includes(q)) || (g.publisher.toLowerCase().includes(q));
                    return matchCategory && matchSearch;
                });
            },
            scrollCarousel(direction) {
                const el = document.getElementById('desktop-game-carousel');
                if (el) {
                    el.scrollBy({ left: direction * 280, behavior: 'smooth' });
                }
            }
        }));
    } else {
        document.addEventListener('alpine:init', initGamesDiscovery);
    }
}
initGamesDiscovery();
</script>
