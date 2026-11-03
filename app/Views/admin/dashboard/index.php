<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
    // Calculate maximum value for SVG chart scaling
    $maxOrders = 1;
    $maxRev = 1;
    foreach ($chartData as $cd) {
        if ($cd['orders'] > $maxOrders) $maxOrders = $cd['orders'];
        if ($cd['revenue'] > $maxRev) $maxRev = $cd['revenue'];
    }
    if ($maxOrders < 5) $maxOrders = 10;
    if ($maxRev < 100000) $maxRev = 250000;

    // Total top games revenue for percentage bar
    $totalGamesRev = array_sum(array_column($topGames, 'total_revenue'));
    if ($totalGamesRev <= 0) $totalGamesRev = 1;
?>

<div class="space-y-6" x-data="{ activeGraphMetric: 'orders', hoveredPoint: null }">

    <!-- 1. OPERATIONAL COMMAND HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-2 border-b border-white/10">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-brand-500/10 border border-brand-500/20 text-brand-400 font-mono text-[11px] font-semibold uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-500 animate-pulse"></span>
                    <span>Pusat Kontrol Operasional</span>
                </span>
                <span class="text-text-muted text-xs">&bull;</span>
                <span class="text-text-muted text-xs font-mono"><?= date('d M Y, H:i') ?> WIB</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-display font-black text-text-strong uppercase tracking-tight">
                Ringkasan Operasional
            </h1>
            <p class="text-xs text-text-muted mt-0.5">
                Monitoring real-time transaksi, gateway pembayaran, provider fulfillment, dan stabilitas margin.
            </p>
        </div>

        <!-- Quick Action Shortcuts -->
        <div class="flex flex-wrap items-center gap-2">
            <a href="/<?= esc($adminPath) ?>/transaksi" class="px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-text-strong transition-colors flex items-center gap-2">
                <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>Antrean Transaksi</span>
                <?php if ($pendingCount > 0): ?>
                    <span class="px-1.5 py-0.2 rounded-full bg-brand-500/20 text-brand-400 font-mono text-[10px] font-bold"><?= $pendingCount ?></span>
                <?php endif; ?>
            </a>

            <a href="/fake-payment/simulator" class="px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-text-strong transition-colors flex items-center gap-1.5">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
                <span>Simulator Sandbox</span>
            </a>

            <a href="/<?= esc($adminPath) ?>/laporan/export-csv" class="px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-text-strong transition-colors flex items-center gap-1.5">
                <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- 2. SYSTEM ALERTS / OPERATIONAL ATTENTION STRIP -->
    <?php if ($emergencyCheckout): ?>
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-3">
                <span class="p-2 rounded-xl bg-rose-500/20 text-rose-400 font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
                <div>
                    <div class="font-bold text-text-strong">Mode Darurat Aktif: Checkout Publik Ditutup</div>
                    <div class="text-rose-200/80 mt-0.5">Pengunjung tidak dapat membuat pesanan baru hingga mode darurat dinonaktifkan di pengaturan sistem.</div>
                </div>
            </div>
            <a href="/<?= esc($adminPath) ?>/pengaturan" class="px-3.5 py-1.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-semibold text-xs transition-colors shrink-0 text-center">
                Buka Pengaturan
            </a>
        </div>
    <?php endif; ?>

    <?php if ($needsReviewCount > 0): ?>
        <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-300 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-3">
                <span class="p-2 rounded-xl bg-amber-500/20 text-amber-400 font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <div>
                    <div class="font-bold text-text-strong">Ada <?= $needsReviewCount ?> Transaksi Memerlukan Peninjauan Manual</div>
                    <div class="text-amber-200/80 mt-0.5">Pembayaran sudah terverifikasi tetapi fulfillment ke provider mengalami kendala atau membutuhkan verifikasi admin.</div>
                </div>
            </div>
            <a href="/<?= esc($adminPath) ?>/transaksi?status=NEEDS_REVIEW" class="px-3.5 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-black font-bold text-xs transition-colors shrink-0 text-center">
                Tinjau Sekarang &rarr;
            </a>
        </div>
    <?php endif; ?>

    <?php if (! empty($negativeMarginProducts)): ?>
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-3">
                <span class="p-2 rounded-xl bg-rose-500/20 text-rose-400 font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                </span>
                <div>
                    <div class="font-bold text-text-strong">Peringatan: <?= count($negativeMarginProducts) ?> Produk Terdeteksi Margin Negatif</div>
                    <div class="text-rose-200/80 mt-0.5">Harga jual lebih rendah dari harga modal provider. Sistem otomatis menyembunyikan produk ini di etalase publik.</div>
                </div>
            </div>
            <a href="/<?= esc($adminPath) ?>/katalog/game" class="px-3.5 py-1.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-semibold text-xs transition-colors shrink-0 text-center">
                Perbaiki Harga
            </a>
        </div>
    <?php endif; ?>

    <!-- Quiet System Status Strip (When all checks normal) -->
    <?php if (! $emergencyCheckout && $needsReviewCount === 0 && empty($negativeMarginProducts)): ?>
        <div class="px-4 py-2.5 rounded-xl bg-[#0d0e15] border border-white/10 flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-text-muted">Midtrans Gateway:</span>
                    <span class="text-emerald-400 font-semibold">200 OK (Sandbox)</span>
                </div>
                <span class="text-white/10 hidden sm:inline">&bull;</span>
                <div class="hidden sm:flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span class="text-text-muted">Provider Fulfillment:</span>
                    <span class="text-text-strong font-semibold">Digiflazz Active</span>
                </div>
                <span class="text-white/10 hidden md:inline">&bull;</span>
                <div class="hidden md:flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                    <span class="text-text-muted">Margin Guard:</span>
                    <span class="text-cyan-400 font-semibold">Proteksi Aktif</span>
                </div>
            </div>
            <span class="text-[11px] text-text-muted/60">Semua servis beroperasi optimal</span>
        </div>
    <?php endif; ?>

    <!-- 3. FOUR CORE FINANCIAL & OPERATIONAL KPIS (Clean Typography, Flat Surfaces) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Omzet Hari Ini -->
        <div class="p-5 rounded-2xl bg-[#0d0e15] border border-white/10 space-y-2 hover:border-white/20 transition-colors">
            <div class="flex items-center justify-between text-xs font-mono text-text-muted uppercase">
                <span>Omzet Hari Ini</span>
                <span class="text-[10px] text-emerald-400 font-bold bg-emerald-500/10 px-2 py-0.5 rounded">Sukses</span>
            </div>
            <div class="text-2xl sm:text-3xl font-display font-black text-text-strong tracking-tight tabular-nums">
                Rp <?= number_format($todayOmzet, 0, ',', '.') ?>
            </div>
            <div class="text-xs text-text-muted font-mono flex items-center justify-between pt-1 border-t border-white/5">
                <span>Total transaksi:</span>
                <span class="text-text-strong font-bold"><?= $todaySuccessCount ?> pesanan</span>
            </div>
        </div>

        <!-- Estimasi Laba Kotor -->
        <div class="p-5 rounded-2xl bg-[#0d0e15] border border-white/10 space-y-2 hover:border-white/20 transition-colors">
            <div class="flex items-center justify-between text-xs font-mono text-text-muted uppercase">
                <span>Laba Kotor (Gross)</span>
                <span class="text-[10px] text-brand-400 font-bold bg-brand-500/10 px-2 py-0.5 rounded">Margin</span>
            </div>
            <div class="text-2xl sm:text-3xl font-display font-black text-emerald-400 tracking-tight tabular-nums">
                Rp <?= number_format($todayMargin, 0, ',', '.') ?>
            </div>
            <div class="text-xs text-text-muted font-mono flex items-center justify-between pt-1 border-t border-white/5">
                <span>Persentase margin:</span>
                <span class="text-emerald-400 font-bold">
                    <?= $todayOmzet > 0 ? number_format(($todayMargin / $todayOmzet) * 100, 1) : '0.0' ?>%
                </span>
            </div>
        </div>

        <!-- Antrean Transaksi -->
        <div class="p-5 rounded-2xl bg-[#0d0e15] border border-white/10 space-y-2 hover:border-white/20 transition-colors">
            <div class="flex items-center justify-between text-xs font-mono text-text-muted uppercase">
                <span>Antrean Berjalan</span>
                <span class="text-[10px] text-cyan-400 font-bold bg-cyan-500/10 px-2 py-0.5 rounded">Antrean</span>
            </div>
            <div class="text-2xl sm:text-3xl font-display font-black text-text-strong tracking-tight tabular-nums">
                <?= $pendingCount ?>
            </div>
            <div class="text-xs text-text-muted font-mono flex items-center justify-between pt-1 border-t border-white/5">
                <span>Menunggu status:</span>
                <a href="/<?= esc($adminPath) ?>/transaksi" class="text-brand-400 hover:text-brand-300 font-semibold transition-colors">
                    Periksa &rarr;
                </a>
            </div>
        </div>

        <!-- Memerlukan Perhatian -->
        <div class="p-5 rounded-2xl bg-[#0d0e15] border border-white/10 space-y-2 hover:border-white/20 transition-colors">
            <div class="flex items-center justify-between text-xs font-mono text-text-muted uppercase">
                <span>Perlu Tinjauan</span>
                <span class="text-[10px] <?= $needsReviewCount > 0 ? 'text-amber-400 bg-amber-500/10 animate-pulse' : 'text-emerald-400 bg-emerald-500/10' ?> font-bold px-2 py-0.5 rounded">
                    <?= $needsReviewCount > 0 ? 'Perlu Aksi' : 'Aman' ?>
                </span>
            </div>
            <div class="text-2xl sm:text-3xl font-display font-black <?= $needsReviewCount > 0 ? 'text-amber-400' : 'text-text-strong' ?> tracking-tight tabular-nums">
                <?= $needsReviewCount ?>
            </div>
            <div class="text-xs text-text-muted font-mono flex items-center justify-between pt-1 border-t border-white/5">
                <span>Gagal provider:</span>
                <span class="<?= $failedProviderCount > 0 ? 'text-rose-400 font-bold' : 'text-text-muted' ?>">
                    <?= $failedProviderCount ?> kasus
                </span>
            </div>
        </div>
    </div>

    <!-- 4. 14-DAY PERFORMANCE TREND (Telemetry Line Chart) -->
    <div class="p-5 sm:p-6 rounded-2xl bg-[#0d0e15] border border-white/10 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/5 pb-3">
            <div>
                <div class="flex items-center gap-2 mb-0.5">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    <span class="font-display font-bold uppercase tracking-wider text-xs text-brand-400">
                        Telemetri Performa
                    </span>
                </div>
                <h3 class="text-lg sm:text-xl font-display font-black text-text-strong uppercase tracking-tight">
                    Tren Transaksi 14 Hari Terakhir
                </h3>
            </div>

            <!-- Metric Mode Switcher -->
            <div class="flex items-center gap-1.5 bg-[#141520] p-1 rounded-xl border border-white/10">
                <button
                    type="button"
                    @click="activeGraphMetric = 'orders'"
                    class="px-3 py-1 rounded-lg text-xs font-mono font-semibold transition-all cursor-pointer"
                    :class="activeGraphMetric === 'orders' ? 'bg-brand-500 text-white font-bold' : 'text-text-muted hover:text-white'"
                >
                    Volume Order
                </button>
                <button
                    type="button"
                    @click="activeGraphMetric = 'revenue'"
                    class="px-3 py-1 rounded-lg text-xs font-mono font-semibold transition-all cursor-pointer"
                    :class="activeGraphMetric === 'revenue' ? 'bg-brand-500 text-white font-bold' : 'text-text-muted hover:text-white'"
                >
                    Omzet (Rp)
                </button>
            </div>
        </div>

        <!-- Clean SVG Chart Area -->
        <div class="relative w-full h-64 select-none pt-2">
            <!-- Discrete Faint Gridlines -->
            <div class="absolute inset-x-0 inset-y-2 flex flex-col justify-between pointer-events-none text-[10px] font-mono text-text-muted/40">
                <div class="border-b border-white/5 pb-0.5 flex justify-between">
                    <span x-text="activeGraphMetric === 'orders' ? 'Maks: ' + <?= $maxOrders ?> + ' order' : 'Maks: Rp ' + Number(<?= $maxRev ?>).toLocaleString('id-ID')"></span>
                    <span>100%</span>
                </div>
                <div class="border-b border-white/5 pb-0.5 flex justify-end">
                    <span>75%</span>
                </div>
                <div class="border-b border-white/5 pb-0.5 flex justify-end">
                    <span>50%</span>
                </div>
                <div class="border-b border-white/5 pb-0.5 flex justify-end">
                    <span>25%</span>
                </div>
                <div class="border-b border-white/10 pb-0.5 flex justify-between text-text-muted/60">
                    <span>0 (Dasar)</span>
                    <span>0%</span>
                </div>
            </div>

            <!-- SVG Spline Curves -->
            <svg class="w-full h-full overflow-visible" viewBox="0 0 1000 220" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="brandAreaGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#e2203c" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#e2203c" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>

                <?php
                    $pointsOrders = [];
                    $pointsRevenue = [];
                    $count = count($chartData);
                    $stepX = 1000 / max(1, $count - 1);

                    foreach ($chartData as $i => $cd) {
                        $x = $i * $stepX;

                        // Orders ratio
                        $oRatio = min(1.0, max(0.02, $cd['orders'] / $maxOrders));
                        $yOrder = 205 - ($oRatio * 180);
                        $pointsOrders[] = ['x' => $x, 'y' => $yOrder, 'data' => $cd];

                        // Revenue ratio
                        $rRatio = min(1.0, max(0.02, $cd['revenue'] / $maxRev));
                        $yRev = 205 - ($rRatio * 180);
                        $pointsRevenue[] = ['x' => $x, 'y' => $yRev, 'data' => $cd];
                    }

                    // Build SVG bezier curves
                    $buildPath = function(array $pts): string {
                        $d = "M " . $pts[0]['x'] . " " . $pts[0]['y'];
                        for ($i = 0; $i < count($pts) - 1; $i++) {
                            $p0 = $pts[$i];
                            $p1 = $pts[$i + 1];
                            $cp1x = $p0['x'] + ($p1['x'] - $p0['x']) / 2;
                            $cp1y = $p0['y'];
                            $cp2x = $p1['x'] - ($p1['x'] - $p0['x']) / 2;
                            $cp2y = $p1['y'];
                            $d .= " C $cp1x $cp1y, $cp2x $cp2y, {$p1['x']} {$p1['y']}";
                        }
                        return $d;
                    };

                    $pathOrders = $buildPath($pointsOrders);
                    $areaOrders = $pathOrders . " L 1000 220 L 0 220 Z";

                    $pathRevenue = $buildPath($pointsRevenue);
                    $areaRevenue = $pathRevenue . " L 1000 220 L 0 220 Z";
                ?>

                <!-- Orders Layer -->
                <g x-show="activeGraphMetric === 'orders'">
                    <path d="<?= $areaOrders ?>" fill="url(#brandAreaGrad)"/>
                    <path d="<?= $pathOrders ?>" fill="none" stroke="#e2203c" stroke-width="2.5"/>
                    <?php foreach ($pointsOrders as $idx => $pt): ?>
                        <g @mouseenter="hoveredPoint = <?= $idx ?>" @mouseleave="hoveredPoint = null" class="cursor-pointer">
                            <circle cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="4.5" fill="#0d0e15" stroke="#e2203c" stroke-width="2"/>
                        </g>
                    <?php endforeach; ?>
                </g>

                <!-- Revenue Layer -->
                <g x-show="activeGraphMetric === 'revenue'">
                    <path d="<?= $areaRevenue ?>" fill="url(#brandAreaGrad)"/>
                    <path d="<?= $pathRevenue ?>" fill="none" stroke="#10b981" stroke-width="2.5"/>
                    <?php foreach ($pointsRevenue as $idx => $pt): ?>
                        <g @mouseenter="hoveredPoint = <?= $idx ?>" @mouseleave="hoveredPoint = null" class="cursor-pointer">
                            <circle cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="4.5" fill="#0d0e15" stroke="#10b981" stroke-width="2"/>
                        </g>
                    <?php endforeach; ?>
                </g>
            </svg>

            <!-- Precise Hover Tooltip Card -->
            <template x-if="hoveredPoint !== null">
                <div
                    class="absolute z-20 p-3 rounded-xl bg-[#141520] border border-white/20 shadow-xl text-xs space-y-1 pointer-events-none transform -translate-x-1/2 -translate-y-full"
                    :style="'left: ' + ((hoveredPoint / <?= max(1, count($chartData) - 1) ?>) * 92 + 4) + '%; top: 38%;'"
                >
                    <div class="font-mono text-brand-400 font-bold text-[11px]" x-text="'Tanggal: ' + <?= json_encode(array_column($chartData, 'label')) ?>[hoveredPoint]"></div>
                    <div class="text-text-strong font-bold" x-text="'Total Order: ' + <?= json_encode(array_column($chartData, 'orders')) ?>[hoveredPoint] + ' Transaksi'"></div>
                    <div class="text-emerald-400 font-mono text-[11px]" x-text="'Omzet: Rp ' + Number(<?= json_encode(array_column($chartData, 'revenue')) ?>[hoveredPoint]).toLocaleString('id-ID')"></div>
                </div>
            </template>
        </div>

        <!-- Date X-Axis Labels -->
        <div class="flex items-center justify-between text-[10px] font-mono text-text-muted/60 pt-1 border-t border-white/5">
            <?php foreach ($chartData as $idx => $cd): ?>
                <?php if ($idx % 2 === 0 || $idx === count($chartData) - 1): ?>
                    <span><?= esc($cd['label']) ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 5. REAL PRODUCT CATALOG TELEMETRY & GATEWAY CONNECTIVITY (2 Columns) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Col 1: Top Real Games (7 Cols) -->
        <div class="lg:col-span-7 p-5 sm:p-6 rounded-2xl bg-[#0d0e15] border border-white/10 space-y-4">
            <div class="flex items-center justify-between border-b border-white/5 pb-3">
                <div>
                    <h3 class="text-base sm:text-lg font-display font-black text-text-strong uppercase tracking-wide">
                        Performa Game Teratas
                    </h3>
                    <p class="text-xs text-text-muted mt-0.5">Kontribusi omzet dan total pesanan per judul game di etalase.</p>
                </div>
                <a href="/<?= esc($adminPath) ?>/katalog/game" class="text-xs font-semibold text-brand-400 hover:text-brand-300 transition-colors">
                    Kelola Game &rarr;
                </a>
            </div>

            <div class="space-y-3.5">
                <?php foreach ($topGames as $g): ?>
                    <?php
                        $rev = (float) ($g['total_revenue'] ?? 0);
                        $pct = ($totalGamesRev > 0) ? min(100, round(($rev / $totalGamesRev) * 100)) : 0;
                    ?>
                    <div class="p-3.5 rounded-xl bg-[#141520] border border-white/5 space-y-2.5">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <?php if (! empty($g['image'])): ?>
                                    <img src="<?= esc($g['image']) ?>" alt="<?= esc($g['name']) ?>" class="w-10 h-10 rounded-lg object-cover border border-white/10 shrink-0">
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-text-muted font-bold shrink-0">
                                        <?= strtoupper(substr($g['name'] ?? 'G', 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="min-w-0 truncate">
                                    <div class="text-xs font-bold text-text-strong truncate"><?= esc($g['name']) ?></div>
                                    <div class="text-[11px] text-text-muted font-mono truncate"><?= esc($g['publisher'] ?? 'Publisher') ?></div>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-xs font-mono font-bold text-text-strong">
                                    Rp <?= number_format($rev, 0, ',', '.') ?>
                                </div>
                                <div class="text-[10px] text-text-muted font-mono">
                                    <?= (int) ($g['order_count'] ?? 0) ?> pesanan
                                </div>
                            </div>
                        </div>

                        <!-- Proportion Bar -->
                        <div class="w-full h-1.5 rounded-full bg-white/5 overflow-hidden">
                            <div class="h-full bg-brand-500 rounded-full" style="width: <?= max(4, $pct) ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Col 2: Gateway & Fulfillment Connectivity Status (5 Cols) -->
        <div class="lg:col-span-5 p-5 sm:p-6 rounded-2xl bg-[#0d0e15] border border-white/10 space-y-4 flex flex-col justify-between">
            <div class="space-y-4">
                <div class="border-b border-white/5 pb-3">
                    <h3 class="text-base sm:text-lg font-display font-black text-text-strong uppercase tracking-wide">
                        Konektivitas &amp; Integrasi
                    </h3>
                    <p class="text-xs text-text-muted mt-0.5">Status webhook gateway, provider API, dan proteksi margin.</p>
                </div>

                <div class="space-y-3">
                    <!-- Midtrans Gateway -->
                    <div class="p-3.5 rounded-xl bg-[#141520] border border-white/5 space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-text-strong">Payment Gateway (Midtrans)</span>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 font-mono text-[10px] font-bold">200 OK</span>
                        </div>
                        <p class="text-[11px] text-text-muted leading-relaxed">
                            QRIS Dinamis, Virtual Account Bank (BCA, Mandiri, BRI, BNI), dan E-Wallet terhubung via Sandbox.
                        </p>
                    </div>

                    <!-- Digiflazz Provider -->
                    <div class="p-3.5 rounded-xl bg-[#141520] border border-white/5 space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-text-strong">Provider Fulfillment (Digiflazz)</span>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 font-mono text-[10px] font-bold">Aktif</span>
                        </div>
                        <p class="text-[11px] text-text-muted leading-relaxed">
                            Injeksi otomatis 24 jam nonstop via API resmi dengan verifikasi status berkala.
                        </p>
                    </div>

                    <!-- Margin Guard & Idempotency -->
                    <div class="p-3.5 rounded-xl bg-[#141520] border border-white/5 space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-text-strong">Margin Guard &amp; Idempotensi</span>
                            <span class="px-2 py-0.5 rounded-full bg-cyan-500/10 text-cyan-400 font-mono text-[10px] font-bold">Enforced</span>
                        </div>
                        <p class="text-[11px] text-text-muted leading-relaxed">
                            Mencegah pesanan ganda (idempotency key), mendeteksi selisih kurs, dan menghentikan penjualan bila margin modal minus.
                        </p>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-white/5 flex items-center justify-between">
                <span class="text-[11px] font-mono text-text-muted">A2 Engine v4.7 &bull; PHP 8.4</span>
                <a href="/fake-payment/simulator" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300 transition-colors">
                    Test Simulator &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- 6. LIVE TRANSACTIONS FEED (Recent Orders Table) -->
    <div class="p-5 sm:p-6 rounded-2xl bg-[#0d0e15] border border-white/10 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/5 pb-3">
            <div>
                <h3 class="text-base sm:text-lg font-display font-black text-text-strong uppercase tracking-wide">
                    Transaksi Terbaru
                </h3>
                <p class="text-xs text-text-muted mt-0.5">Feed pesanan dan mutasi status pembayaran real-time.</p>
            </div>
            <a href="/<?= esc($adminPath) ?>/transaksi" class="text-xs font-semibold text-brand-400 hover:text-brand-300 transition-colors flex items-center gap-1">
                <span>Lihat Semua Transaksi</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs whitespace-nowrap">
                <thead>
                    <tr class="border-b border-white/10 text-text-muted font-mono uppercase text-[10px]">
                        <th class="py-3 px-3">Invoice</th>
                        <th class="py-3 px-3">Game &amp; Paket</th>
                        <th class="py-3 px-3">Kontak</th>
                        <th class="py-3 px-3 text-right">Nominal</th>
                        <th class="py-3 px-3">Metode</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if (empty($recentOrders)): ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-text-muted font-mono">
                                Belum ada transaksi tercatat.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="py-3 px-3 font-mono font-bold text-text-strong">
                                    <?= esc($order['invoice_no']) ?>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="font-bold text-text-strong"><?= esc($order['game_name'] ?? 'Game') ?></div>
                                    <div class="text-[11px] text-text-muted font-mono"><?= esc($order['product_name'] ?? 'Paket') ?></div>
                                </td>
                                <td class="py-3 px-3 font-mono text-text-muted">
                                    <?= esc($order['masked_contact'] ?? '-') ?>
                                </td>
                                <td class="py-3 px-3 font-mono font-bold text-text-strong text-right tabular-nums">
                                    Rp <?= number_format((float) ($order['total'] ?? 0), 0, ',', '.') ?>
                                </td>
                                <td class="py-3 px-3 font-mono uppercase text-brand-400">
                                    <?= esc($order['payment_method'] ?? '-') ?>
                                </td>
                                <td class="py-3 px-3">
                                    <?php
                                        $st = $order['status'] ?? 'PENDING_PAYMENT';
                                        if ($st === 'SUCCESS') {
                                            $badgeClass = 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20';
                                        } elseif ($st === 'NEEDS_REVIEW') {
                                            $badgeClass = 'bg-amber-500/15 text-amber-300 border-amber-500/30 font-bold';
                                        } elseif ($st === 'FAILED_PROVIDER' || $st === 'EXPIRED') {
                                            $badgeClass = 'bg-rose-500/10 text-rose-400 border-rose-500/20';
                                        } else {
                                            $badgeClass = 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20';
                                        }
                                    ?>
                                    <span class="px-2 py-0.5 rounded-full border text-[10px] font-mono <?= $badgeClass ?>">
                                        <?= esc($st) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <a href="/<?= esc($adminPath) ?>/transaksi/<?= esc($order['invoice_no']) ?>" class="px-3 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[11px] font-semibold text-text-strong transition-colors">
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
