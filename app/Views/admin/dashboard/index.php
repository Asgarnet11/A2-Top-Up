<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
    $findAsset = static function(string $name): ?string {
        foreach (['png', 'webp', 'jpg', 'jpeg'] as $ext) {
            $path = "assets/img/admin/{$name}.{$ext}";
            if (file_exists(FCPATH . $path)) {
                return $path;
            }
        }
        return null;
    };

    $heroCharacterPath = $findAsset('hero-character');
    $vrCardPath = $findAsset('vr-card');
    $pubgCardPath = $findAsset('pubg-card');
    $crestShieldPath = $findAsset('crest-shield');

    $hasHeroImg = ($heroCharacterPath !== null);
    $hasVrImg = ($vrCardPath !== null);
    $hasPubgImg = ($pubgCardPath !== null);
    $hasCrestImg = ($crestShieldPath !== null);

    // Calculate maximum revenue for SVG chart scaling
    $maxRev = 1;
    foreach ($chartData as $cd) {
        if ($cd['revenue'] > $maxRev) $maxRev = $cd['revenue'];
        if ($cd['orders'] * 20000 > $maxRev) $maxRev = $cd['orders'] * 20000;
    }
    if ($maxRev < 50000) $maxRev = 100000;
?>

<div class="space-y-7" x-data="{ activeTab: 'overview', activeGraphMetric: 'orders', hoveredPoint: null }">

    <!-- 1. UPPER SHOWCASE HERO AREA (Halo Spartan / Gaming Hero Showcase Reference) -->
    <div class="relative rounded-3xl bg-gradient-to-r from-[#11121c] via-[#10111a] to-[#0c0d14] border border-white/10 p-6 sm:p-10 overflow-hidden shadow-2xl">
        <!-- Ambient Neon Glow & Smoke Particles Effect -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-brand-600/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 right-1/4 w-96 h-96 bg-purple-600/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#090a10] via-transparent to-transparent pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center min-h-[260px]">
            <!-- Left Headline & Quick Profile Controls -->
            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-500/10 border border-brand-500/30 text-brand-400 font-mono text-xs uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                    <span>Monitoring Real-Time &bull; Provider Online</span>
                </div>

                <div>
                    <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-text-strong uppercase tracking-tight leading-[0.95]">
                        ONLINE SOON <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 via-brand-400 to-brand-500">
                            BUILD YOUR EMPIRE
                        </span>
                    </h1>
                    <p class="text-xs sm:text-sm text-text-muted mt-2 max-w-lg leading-relaxed">
                        Pusat kendali otomatisasi transaksi voucher game &amp; produk digital. Sistem mendeteksi webhook pembayaran dan meneruskan pesanan ke provider dalam hitungan detik.
                    </p>
                    <div class="pt-1">
                        <a href="/<?= esc($adminPath) ?>/transaksi" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-purple-400 hover:text-purple-300 group">
                            <span>Buka Antrean Transaksi</span>
                            <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Quick Profile & Action Bar (Reference Style) -->
                <div class="flex flex-wrap items-center gap-2.5 pt-2">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-brand-600 to-purple-600 p-0.5 shrink-0 shadow-glow-brand">
                        <div class="w-full h-full bg-[#11121c] rounded-full flex items-center justify-center font-bold text-xs text-white">
                            <?= strtoupper(substr($user->username ?? 'A', 0, 1)) ?>
                        </div>
                    </div>
                    <a href="/<?= esc($adminPath) ?>/transaksi" class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-text-strong transition-colors cursor-pointer flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Semua Transaksi</span>
                    </a>
                    <a href="/fake-payment/simulator" class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-text-strong transition-colors cursor-pointer flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
                        <span>Simulator Payment</span>
                    </a>
                    <a href="/<?= esc($adminPath) ?>/katalog/game" class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-text-strong transition-colors cursor-pointer flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>Kelola Game</span>
                    </a>
                </div>
            </div>

            <!-- Right Hero Character Visual (Spartan/Halo Character or Futuristic Cyber Soldier) -->
            <div class="lg:col-span-5 relative flex items-center justify-center lg:justify-end">
                <?php if ($hasHeroImg): ?>
                    <!-- User Provided Hero Art -->
                    <img src="/<?= $heroCharacterPath ?>" alt="Gaming Hero Character" class="max-h-80 sm:max-h-96 w-auto object-contain animate-float-hero glow-purple select-none pointer-events-none">
                <?php else: ?>
                    <!-- Stunning Holographic Cybernetic Warrior SVG Graphic (Reference Fallback) -->
                    <div class="relative w-full max-w-sm h-72 sm:h-80 flex items-center justify-center">
                        <!-- Hologram Ring & Halo Rim Light -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-brand-600/30 via-purple-600/30 to-cyan-500/20 rounded-full blur-2xl animate-pulse-glow"></div>
                        <svg class="w-full h-full text-brand-500/80 animate-float-hero filter drop-shadow-[0_0_25px_rgba(226,32,60,0.6)]" viewBox="0 0 320 320" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Futuristic Helmet Silhouette -->
                            <path d="M160 30 C110 30 75 70 70 120 C65 170 85 220 120 260 L160 290 L200 260 C235 220 255 170 250 120 C245 70 210 30 160 30 Z" fill="#141522" stroke="#e2203c" stroke-width="2.5"/>
                            <!-- Glowing Visor (Master Chief / Spartan Golden-Orange Visor) -->
                            <path d="M100 115 C120 100 200 100 220 115 C225 140 215 165 160 170 C105 165 95 140 100 115 Z" fill="url(#visorGrad)" stroke="#ffd700" stroke-width="1.5"/>
                            <!-- Armor Plates -->
                            <path d="M80 180 L110 210 L160 225 L210 210 L240 180 L230 240 L160 270 L90 240 Z" fill="#0c0d14" stroke="#a855f7" stroke-width="1.5"/>
                            <path d="M160 70 L160 95" stroke="#00f2fe" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="160" cy="55" r="4" fill="#00f2fe" class="animate-ping"/>
                            <defs>
                                <linearGradient id="visorGrad" x1="100" y1="100" x2="220" y2="170" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#ff7a00"/>
                                    <stop offset="50%" stop-color="#ff0055"/>
                                    <stop offset="100%" stop-color="#a855f7"/>
                                </linearGradient>
                            </defs>
                        </svg>
                        <!-- Badge Note for Custom Asset -->
                        <span class="absolute bottom-2 right-2 text-[10px] font-mono text-text-muted/60 bg-black/60 px-2 py-0.5 rounded border border-white/5">
                            hero-character.png
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 2. TAB SUB-NAVIGATION BAR (Basic information, Statistics, Team, Achievements, Friends) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-white/10 pb-3">
        <div class="flex items-center gap-6 overflow-x-auto no-scrollbar text-xs font-bold uppercase tracking-wider">
            <button
                type="button"
                @click="activeTab = 'overview'"
                class="pb-2 relative transition-colors cursor-pointer whitespace-nowrap"
                :class="activeTab === 'overview' ? 'text-brand-400 font-extrabold' : 'text-text-muted hover:text-text-strong'"
            >
                <span>Ringkasan Operasional</span>
                <span x-show="activeTab === 'overview'" class="absolute bottom-0 inset-x-0 h-0.5 bg-gradient-to-r from-brand-500 to-purple-500 rounded-full shadow-glow-brand"></span>
            </button>
            <button
                type="button"
                @click="activeTab = 'statistics'"
                class="pb-2 relative transition-colors cursor-pointer whitespace-nowrap"
                :class="activeTab === 'statistics' ? 'text-brand-400 font-extrabold' : 'text-text-muted hover:text-text-strong'"
            >
                <span>Statistik Penjualan</span>
                <span x-show="activeTab === 'statistics'" class="absolute bottom-0 inset-x-0 h-0.5 bg-gradient-to-r from-brand-500 to-purple-500 rounded-full shadow-glow-brand"></span>
            </button>
            <button
                type="button"
                @click="activeTab = 'orders'"
                class="pb-2 relative transition-colors cursor-pointer whitespace-nowrap flex items-center gap-1.5"
                :class="activeTab === 'orders' ? 'text-brand-400 font-extrabold' : 'text-text-muted hover:text-text-strong'"
            >
                <span>Antrean Transaksi</span>
                <span class="px-1.5 py-0.2 rounded-full bg-brand-500/20 text-brand-400 text-[10px] font-mono"><?= $pendingCount ?></span>
                <span x-show="activeTab === 'orders'" class="absolute bottom-0 inset-x-0 h-0.5 bg-gradient-to-r from-brand-500 to-purple-500 rounded-full shadow-glow-brand"></span>
            </button>
            <button
                type="button"
                @click="activeTab = 'security'"
                class="pb-2 relative transition-colors cursor-pointer whitespace-nowrap"
                :class="activeTab === 'security' ? 'text-brand-400 font-extrabold' : 'text-text-muted hover:text-text-strong'"
            >
                <span>Audit &amp; Keamanan</span>
                <span x-show="activeTab === 'security'" class="absolute bottom-0 inset-x-0 h-0.5 bg-gradient-to-r from-brand-500 to-purple-500 rounded-full shadow-glow-brand"></span>
            </button>
        </div>

        <!-- Social / Quick Action Icons on Right -->
        <div class="flex items-center gap-3 text-text-muted text-xs">
            <span class="text-[11px] font-mono text-emerald-400 flex items-center gap-1.5 font-bold">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Gateway 200 OK</span>
            </span>
            <span class="text-white/20">|</span>
            <a href="/<?= esc($adminPath) ?>/laporan/export-csv" class="hover:text-brand-400 transition-colors flex items-center gap-1" title="Unduh CSV">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- 3. DUAL HIGHLIGHT FEATURE CARDS (VR Headset Card & PUBG Card Reference) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
        <!-- Card 1: Top Performing Game / VR Gear Showcase -->
        <div class="relative bg-gradient-to-br from-[#12131d] via-[#0f1018] to-[#0a0b12] border border-white/10 hover:border-purple-500/50 rounded-3xl p-6 sm:p-7 overflow-hidden shadow-xl transition-all duration-300 group hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-4 h-4 border-t-2 border-r-2 border-purple-500"></div>
            <!-- Purple Backlight Glow -->
            <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-purple-600/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col justify-between h-full space-y-4">
                <div>
                    <!-- Crown Badge -->
                    <div class="flex items-center gap-1.5 text-amber-400 text-xs font-mono font-bold mb-3">
                        <svg class="w-4 h-4 fill-amber-400" viewBox="0 0 24 24">
                            <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .6-.4 1-1 1H6c-.6 0-1-.4-1-1v-1h14v1z"/>
                        </svg>
                        <span>TOP GAME REVENUE</span>
                    </div>

                    <h3 class="font-display font-black text-2xl sm:text-3xl text-text-strong uppercase tracking-tight leading-none">
                        <?= esc($topGame['name'] ?? 'Mobile Legends') ?>
                    </h3>
                    <p class="text-xs text-text-muted mt-2 max-w-xs leading-relaxed">
                        Total <?= number_format((int) ($topGame['order_count'] ?? 0)) ?> pesanan terproses dengan omzet Rp <?= number_format((float) ($topGame['total_revenue'] ?? 0), 0, ',', '.') ?>.
                    </p>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <a href="/<?= esc($adminPath) ?>/katalog/game" class="px-5 py-2.5 rounded-full bg-purple-600 hover:bg-purple-500 text-white font-display font-bold uppercase tracking-wider text-xs shadow-glow-brand transition-all cursor-pointer">
                        KELOLA KATALOG
                    </a>
                    <span class="text-[11px] font-mono text-purple-400">Moonton Official API</span>
                </div>
            </div>

            <!-- Visual Popout on the Right -->
            <div class="absolute right-3 bottom-3 w-40 sm:w-48 h-36 sm:h-44 flex items-center justify-center pointer-events-none opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all">
                <?php if ($hasVrImg): ?>
                    <img src="/<?= $vrCardPath ?>" alt="VR Headset" class="w-full h-full object-contain">
                <?php elseif (! empty($topGame['image'])): ?>
                    <img src="<?= esc($topGame['image']) ?>" alt="<?= esc($topGame['name'] ?? '') ?>" class="w-32 h-32 rounded-2xl object-cover border border-white/10 glow-purple">
                <?php else: ?>
                    <svg class="w-32 h-32 text-purple-500/40 glow-purple" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                    </svg>
                <?php endif; ?>
            </div>
        </div>

        <!-- Card 2: Gateway Health & Battlefield/PUBG Showcase -->
        <div class="relative bg-gradient-to-br from-[#14121b] via-[#0f0e16] to-[#0a0a10] border border-white/10 hover:border-brand-500/50 rounded-3xl p-6 sm:p-7 overflow-hidden shadow-xl transition-all duration-300 group hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-4 h-4 border-t-2 border-r-2 border-brand-500"></div>
            <!-- Crimson Backlight Glow -->
            <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-brand-600/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col justify-between h-full space-y-4">
                <div>
                    <!-- Crown Badge -->
                    <div class="flex items-center gap-1.5 text-amber-400 text-xs font-mono font-bold mb-3">
                        <svg class="w-4 h-4 fill-amber-400" viewBox="0 0 24 24">
                            <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .6-.4 1-1 1H6c-.6 0-1-.4-1-1v-1h14v1z"/>
                        </svg>
                        <span>GATEWAY &bull; 99.9% UPTIME</span>
                    </div>

                    <h3 class="font-display font-black text-2xl sm:text-3xl text-text-strong uppercase tracking-tight leading-none">
                        MIDTRANS &amp; DIGIFLAZZ
                    </h3>
                    <p class="text-xs text-text-muted mt-2 max-w-xs leading-relaxed">
                        Verifikasi pembayaran QRIS, Virtual Account, dan saldo provider terhubung dengan enkripsi AES-256.
                    </p>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <a href="/fake-payment/simulator" class="px-5 py-2.5 rounded-full bg-brand-600 hover:bg-brand-500 text-white font-display font-bold uppercase tracking-wider text-xs shadow-glow-brand transition-all cursor-pointer">
                        SIMULATOR TEST
                    </a>
                    <span class="text-[11px] font-mono text-brand-400">Auto Fulfillment OK</span>
                </div>
            </div>

            <!-- Visual Popout on the Right (Battleground/Soldier Render) -->
            <div class="absolute right-3 bottom-3 w-40 sm:w-48 h-36 sm:h-44 flex items-center justify-center pointer-events-none opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all">
                <?php if ($hasPubgImg): ?>
                    <img src="/<?= $pubgCardPath ?>" alt="Battlegrounds Character" class="w-full h-full object-contain">
                <?php else: ?>
                    <svg class="w-32 h-32 text-brand-500/40 glow-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 4. OPERATIONAL KPI METRICS BAR ("Statistics" Bar with Crest & Trophies in Reference) -->
    <div class="bg-gradient-to-r from-[#11121d] via-[#10111a] to-[#0d0e15] border border-white/10 rounded-3xl p-5 sm:p-6 shadow-xl space-y-4">
        <!-- Header Row -->
        <div class="flex items-center justify-between border-b border-white/5 pb-3">
            <div class="flex items-center gap-3">
                <span class="font-display font-black text-xl text-text-strong uppercase tracking-wide">
                    STATISTICS
                </span>
                <div class="flex items-center gap-1 text-[11px] font-mono">
                    <span class="w-6 h-6 rounded-full bg-brand-500 text-white font-bold flex items-center justify-center text-[10px]">H</span>
                    <span class="w-6 h-6 rounded-full bg-purple-600 text-white font-bold flex items-center justify-center text-[10px]">M</span>
                    <span class="w-6 h-6 rounded-full bg-cyan-600 text-white font-bold flex items-center justify-center text-[10px]">B</span>
                </div>
            </div>
            <span class="text-xs font-mono text-text-muted">Data Diperbarui Real-Time</span>
        </div>

        <!-- Metric Bar Grid -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 items-center">
            <!-- Crest Badge Item -->
            <div class="col-span-2 md:col-span-1 flex items-center gap-3 pr-4 border-r border-white/5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-amber-600 via-brand-600 to-purple-600 p-0.5 shadow-glow-brand shrink-0">
                    <div class="w-full h-full bg-[#0d0e15] rounded-[14px] flex items-center justify-center">
                        <?php if ($hasCrestImg): ?>
                            <img src="/<?= $crestShieldPath ?>" alt="Crest" class="w-8 h-8 object-contain">
                        <?php else: ?>
                            <svg class="w-6 h-6 text-amber-400" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2L4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3z"/>
                            </svg>
                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <div class="font-display font-black text-sm uppercase text-text-strong leading-tight">A2 SHIELD</div>
                    <div class="text-[10px] font-mono text-brand-400">Security Guard</div>
                </div>
            </div>

            <!-- Omzet Hari Ini -->
            <div class="space-y-0.5">
                <div class="text-[11px] font-mono text-text-muted uppercase">Omzet Hari Ini</div>
                <div class="text-xl sm:text-2xl font-display font-black text-text-strong">
                    Rp <?= number_format($todayOmzet, 0, ',', '.') ?>
                </div>
                <div class="text-[10px] text-emerald-400 font-mono"><?= $todaySuccessCount ?> transaksi sukses</div>
            </div>

            <!-- Laba Kotor Margin -->
            <div class="space-y-0.5">
                <div class="text-[11px] font-mono text-text-muted uppercase">Laba Kotor (Margin)</div>
                <div class="text-xl sm:text-2xl font-display font-black text-emerald-400">
                    Rp <?= number_format($todayMargin, 0, ',', '.') ?>
                </div>
                <div class="text-[10px] text-text-muted font-mono">
                    <?= $todayOmzet > 0 ? number_format(($todayMargin / $todayOmzet) * 100, 1) . '% margin kotor' : '0% margin' ?>
                </div>
            </div>

            <!-- Menunggu / Proses -->
            <div class="space-y-0.5">
                <div class="text-[11px] font-mono text-text-muted uppercase">Antrean Diproses</div>
                <div class="text-xl sm:text-2xl font-display font-black text-amber-400">
                    <?= $pendingCount ?>
                </div>
                <div class="text-[10px] text-amber-400/80 font-mono">Pending pembayaran / antrean</div>
            </div>

            <!-- Trophies & Provider Failure -->
            <div class="flex items-center gap-3">
                <div class="p-2.5 rounded-xl bg-white/5 border border-white/5 text-center flex-1">
                    <div class="flex items-center justify-center text-amber-400 mb-0.5">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94A5.01 5.01 0 0011 15.9V19H7v2h10v-2h-4v-3.1c1.8-.3 3.32-1.4 4.39-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2zM5 8V7h2v3.82C5.84 10.4 5 9.3 5 8zm14 0c0 1.3-.84 2.4-2 2.82V7h2v1z"/></svg>
                    </div>
                    <div class="text-[10px] font-mono text-text-muted uppercase">Target Harian</div>
                    <div class="text-xs font-bold text-text-strong">100% OK</div>
                </div>
                <div class="p-2.5 rounded-xl bg-white/5 border border-white/5 text-center flex-1">
                    <div class="text-xs font-mono font-bold <?= $failedProviderCount > 0 ? 'text-rose-400' : 'text-emerald-400' ?>">
                        <?= $failedProviderCount ?>
                    </div>
                    <div class="text-[10px] font-mono text-text-muted uppercase">Gagal API</div>
                    <div class="text-[10px] text-emerald-400 font-bold">Normal</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. VICTORY STATISTICS CHART (Glowing Interactive Line Graph Reference) -->
    <div class="bg-gradient-to-br from-[#0f1019] to-[#0a0a10] border border-white/10 rounded-3xl p-5 sm:p-7 shadow-2xl relative overflow-hidden space-y-5">
        <!-- Header with Toggle Metrics -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/5 pb-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                    <span class="font-display font-bold uppercase tracking-wider text-xs text-purple-400">
                        Victory Statistics
                    </span>
                </div>
                <h3 class="font-display font-black text-2xl text-text-strong uppercase tracking-tight">
                    GRAFIK TRANSAKSI 14 HARI TERAKHIR
                </h3>
            </div>

            <!-- Metric Toggle Buttons -->
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="activeGraphMetric = 'orders'"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold font-mono transition-all cursor-pointer"
                    :class="activeGraphMetric === 'orders' ? 'bg-purple-600 text-white font-bold shadow-glow-brand' : 'bg-white/5 text-text-muted hover:text-white border border-white/10'"
                >
                    Volume Order
                </button>
                <button
                    type="button"
                    @click="activeGraphMetric = 'revenue'"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold font-mono transition-all cursor-pointer"
                    :class="activeGraphMetric === 'revenue' ? 'bg-brand-600 text-white font-bold shadow-glow-brand' : 'bg-white/5 text-text-muted hover:text-white border border-white/10'"
                >
                    Omzet (Rp)
                </button>
            </div>
        </div>

        <!-- Glowing Interactive SVG Spline Line Graph -->
        <div class="relative w-full h-64 sm:h-72 select-none">
            <!-- Grid Percentage Guidelines (25%, 50%, 75% in Reference) -->
            <div class="absolute inset-0 flex flex-col justify-between pointer-events-none text-[10px] font-mono text-text-muted/40">
                <div class="border-b border-white/5 pb-1 flex justify-between">
                    <span>100% (Puncak)</span>
                    <span class="text-text-muted/30">Maks: Rp <?= number_format($maxRev, 0, ',', '.') ?></span>
                </div>
                <div class="border-b border-white/5 pb-1 flex justify-between">
                    <span>75%</span>
                </div>
                <div class="border-b border-white/5 pb-1 flex justify-between">
                    <span>50%</span>
                </div>
                <div class="border-b border-white/5 pb-1 flex justify-between">
                    <span>25%</span>
                </div>
                <div class="border-b border-white/10 pb-1 flex justify-between text-text-muted/60">
                    <span>0% (Dasar)</span>
                </div>
            </div>

            <!-- SVG Curves and Animated Path Nodes -->
            <svg class="w-full h-full overflow-visible" viewBox="0 0 1000 240" preserveAspectRatio="none">
                <defs>
                    <!-- Purple/Crimson Glow Gradient for Area -->
                    <linearGradient id="areaGradient" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#a855f7" stop-opacity="0.35"/>
                        <stop offset="60%" stop-color="#e2203c" stop-opacity="0.15"/>
                        <stop offset="100%" stop-color="#090a10" stop-opacity="0.0"/>
                    </linearGradient>
                    <!-- Neon Glowing Stroke Gradient -->
                    <linearGradient id="lineGradient" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#a855f7"/>
                        <stop offset="50%" stop-color="#f43f5e"/>
                        <stop offset="100%" stop-color="#00f2fe"/>
                    </linearGradient>
                </defs>

                <?php
                    $points = [];
                    $count = count($chartData);
                    $stepX = 1000 / max(1, $count - 1);

                    foreach ($chartData as $i => $cd) {
                        $x = $i * $stepX;
                        // Normalize y between 30 (top) and 210 (bottom)
                        $val = ($cd['revenue'] > 0) ? $cd['revenue'] : ($cd['orders'] * 15000);
                        $ratio = min(1.0, max(0.05, $val / $maxRev));
                        $y = 210 - ($ratio * 170);
                        $points[] = ['x' => $x, 'y' => $y, 'data' => $cd];
                    }

                    // Build smooth SVG curve path (cubic bezier spline)
                    $d = "M " . $points[0]['x'] . " " . $points[0]['y'];
                    for ($i = 0; $i < count($points) - 1; $i++) {
                        $p0 = $points[$i];
                        $p1 = $points[$i + 1];
                        $cp1x = $p0['x'] + ($p1['x'] - $p0['x']) / 2;
                        $cp1y = $p0['y'];
                        $cp2x = $p1['x'] - ($p1['x'] - $p0['x']) / 2;
                        $cp2y = $p1['y'];
                        $d .= " C $cp1x $cp1y, $cp2x $cp2y, {$p1['x']} {$p1['y']}";
                    }
                    $areaPath = $d . " L 1000 240 L 0 240 Z";
                ?>

                <!-- Filled Glowing Area -->
                <path d="<?= $areaPath ?>" fill="url(#areaGradient)"/>

                <!-- Neon Glowing Spline Line -->
                <path d="<?= $d ?>" fill="none" stroke="url(#lineGradient)" stroke-width="3.5" class="filter drop-shadow-[0_0_12px_rgba(168,85,247,0.7)]"/>

                <!-- Graph Points / Avatars (Reference: Character Avatar Circles on Key Nodes) -->
                <?php foreach ($points as $idx => $pt): ?>
                    <g
                        @mouseenter="hoveredPoint = <?= $idx ?>"
                        @mouseleave="hoveredPoint = null"
                        class="cursor-pointer group"
                    >
                        <!-- Outer pulse ring on hover -->
                        <circle cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="7" fill="#a855f7" fill-opacity="0.25" class="transition-all group-hover:scale-150"/>
                        <!-- Inner glowing dot -->
                        <circle cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="4.5" fill="#ffffff" stroke="#a855f7" stroke-width="2"/>
                    </g>
                <?php endforeach; ?>
            </svg>

            <!-- Dynamic Interactive Tooltip Card -->
            <template x-if="hoveredPoint !== null">
                <div
                    class="absolute z-30 p-2.5 rounded-xl bg-[#141520] border border-purple-500/50 shadow-2xl text-xs space-y-1 pointer-events-none transform -translate-x-1/2 -translate-y-full"
                    :style="'left: ' + ((hoveredPoint / <?= max(1, count($chartData) - 1) ?>) * 94 + 3) + '%; top: 35%;'"
                >
                    <div class="font-mono text-purple-400 font-bold text-[11px]" x-text="'Tanggal: ' + <?= json_encode(array_column($chartData, 'label')) ?>[hoveredPoint]"></div>
                    <div class="text-text-strong font-bold" x-text="'Pesanan: ' + <?= json_encode(array_column($chartData, 'orders')) ?>[hoveredPoint] + ' Transaksi'"></div>
                    <div class="text-emerald-400 font-mono text-[11px]" x-text="'Omzet: Rp ' + Number(<?= json_encode(array_column($chartData, 'revenue')) ?>[hoveredPoint]).toLocaleString('id-ID')"></div>
                </div>
            </template>
        </div>

        <!-- Date Labels along X-Axis -->
        <div class="flex items-center justify-between text-[10px] font-mono text-text-muted/60 pt-1">
            <?php foreach ($chartData as $idx => $cd): ?>
                <?php if ($idx % 2 === 0 || $idx === count($chartData) - 1): ?>
                    <span><?= esc($cd['label']) ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 6. LIVE TRANSACTIONS TABLE (Recent Orders in High-Tech Gaming Table) -->
    <div class="bg-[#0e0f17] border border-white/10 rounded-3xl p-5 sm:p-7 shadow-xl space-y-4">
        <div class="flex items-center justify-between border-b border-white/5 pb-3">
            <div>
                <h3 class="font-display font-black text-xl text-text-strong uppercase tracking-wide">
                    TRANSAKSI TERBARU
                </h3>
                <p class="text-xs text-text-muted mt-0.5">Monitoring pemesanan dan mutasi status order real-time.</p>
            </div>
            <a href="/<?= esc($adminPath) ?>/transaksi" class="text-xs font-bold uppercase tracking-wider text-brand-400 hover:text-brand-300 flex items-center gap-1 group">
                <span>Buka Semua Transaksi</span>
                <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs whitespace-nowrap">
                <thead>
                    <tr class="border-b border-white/10 text-text-muted font-mono uppercase text-[10px]">
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Game &amp; Produk</th>
                        <th class="py-3 px-4">Kontak (Masked)</th>
                        <th class="py-3 px-4">Nominal</th>
                        <th class="py-3 px-4">Metode</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if (empty($recentOrders)): ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-text-muted font-mono">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="py-3 px-4 font-mono font-bold text-text-strong">
                                    <?= esc($order['invoice_no']) ?>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-text-strong"><?= esc($order['game_name'] ?? 'Game') ?></div>
                                    <div class="text-[11px] text-text-muted font-mono"><?= esc($order['product_name'] ?? 'Produk') ?></div>
                                </td>
                                <td class="py-3 px-4 font-mono text-text-muted">
                                    <?= esc($order['masked_contact'] ?? '-') ?>
                                </td>
                                <td class="py-3 px-4 font-mono font-bold text-text-strong">
                                    Rp <?= number_format((float) ($order['total'] ?? 0), 0, ',', '.') ?>
                                </td>
                                <td class="py-3 px-4 font-mono uppercase text-brand-400">
                                    <?= esc($order['payment_method'] ?? '-') ?>
                                </td>
                                <td class="py-3 px-4">
                                    <?php
                                        $st = $order['status'] ?? 'PENDING_PAYMENT';
                                        if ($st === 'SUCCESS') {
                                            $badgeClass = 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30';
                                        } elseif ($st === 'NEEDS_REVIEW') {
                                            $badgeClass = 'bg-amber-500/20 text-amber-300 border-amber-500/50 animate-pulse';
                                        } elseif ($st === 'FAILED_PROVIDER' || $st === 'EXPIRED') {
                                            $badgeClass = 'bg-rose-500/10 text-rose-400 border-rose-500/30';
                                        } else {
                                            $badgeClass = 'bg-cyan-500/10 text-cyan-400 border-cyan-500/30';
                                        }
                                    ?>
                                    <span class="px-2 py-0.5 rounded-full border text-[10px] font-mono font-bold <?= $badgeClass ?>">
                                        <?= esc($st) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <a href="/<?= esc($adminPath) ?>/transaksi/<?= esc($order['invoice_no']) ?>" class="px-3 py-1 rounded-lg bg-white/5 hover:bg-brand-500 hover:text-white border border-white/10 text-[11px] font-semibold text-text-strong transition-all">
                                        Detail &rarr;
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
