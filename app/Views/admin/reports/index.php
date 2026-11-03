<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                Laporan <span class="text-brand-500">Keuangan & Margin</span>
            </h1>
            <p class="text-xs sm:text-sm text-text-muted mt-1">
                Analisis omzet penjualan, harga modal provider, dan laba kotor per periode waktu (Khusus Owner).
            </p>
        </div>

        <!-- Export CSV Button -->
        <a href="/<?= esc($adminPath) ?>/laporan/export-csv?start_date=<?= esc($startDate) ?>&end_date=<?= esc($endDate) ?>"
            class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-semibold rounded-xl shadow-glow-brand transition-colors inline-flex items-center gap-2 self-start sm:self-auto cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span>Ekspor Data ke CSV</span>
        </a>
    </div>

    <!-- Date Range Filter -->
    <div class="bg-surface-card border border-white/5 rounded-2xl p-5">
        <form action="/<?= esc($adminPath) ?>/laporan" method="get" class="flex flex-wrap items-end gap-3.5">
            <div>
                <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">Mulai Tanggal</label>
                <input type="date" name="start_date" value="<?= esc($startDate) ?>" required
                    class="px-3.5 py-2 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
                <input type="date" name="end_date" value="<?= esc($endDate) ?>" required
                    class="px-3.5 py-2 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
            </div>

            <button type="submit" class="py-2 px-4 bg-brand-500 hover:bg-brand-600 text-white rounded-xl text-xs font-semibold transition-colors flex items-center gap-1.5 cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <span>Terapkan Periode</span>
            </button>
        </form>
    </div>

    <!-- Metrics Cards -->
    <?php
        $omzet = (float) ($summary['total_omzet'] ?? 0);
        $modal = (float) ($summary['total_modal'] ?? 0);
        $margin = (float) ($summary['total_margin'] ?? 0);
        $trxCount = (int) ($summary['total_trx'] ?? 0);
        $marginPercentage = $omzet > 0 ? ($margin / $omzet) * 100 : 0;
    ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <!-- Total Omzet -->
        <div class="bg-surface-card border border-white/5 rounded-2xl p-5">
            <div class="text-xs font-semibold text-text-muted uppercase tracking-wider">Total Omzet Penjualan</div>
            <div class="mt-2 text-2xl font-display font-bold text-text-strong">
                Rp <?= number_format($omzet, 0, ',', '.') ?>
            </div>
            <div class="mt-2 text-xs text-brand-400">
                <?= $trxCount ?> pesanan sukses
            </div>
        </div>

        <!-- Total Modal -->
        <div class="bg-surface-card border border-white/5 rounded-2xl p-5">
            <div class="text-xs font-semibold text-text-muted uppercase tracking-wider">Total Modal Provider (HPP)</div>
            <div class="mt-2 text-2xl font-display font-bold text-text-muted">
                Rp <?= number_format($modal, 0, ',', '.') ?>
            </div>
            <div class="mt-2 text-xs text-text-muted">
                Biaya stok produk digital
            </div>
        </div>

        <!-- Total Margin -->
        <div class="bg-surface-card border border-white/5 rounded-2xl p-5">
            <div class="text-xs font-semibold text-text-muted uppercase tracking-wider">Laba Kotor (Gross Margin)</div>
            <div class="mt-2 text-2xl font-display font-bold text-emerald-400">
                Rp <?= number_format($margin, 0, ',', '.') ?>
            </div>
            <div class="mt-2 text-xs text-emerald-400/80">
                <?= number_format($marginPercentage, 1) ?>% margin keuntungan
            </div>
        </div>

        <!-- Average Order Value -->
        <div class="bg-surface-card border border-white/5 rounded-2xl p-5">
            <div class="text-xs font-semibold text-text-muted uppercase tracking-wider">Rata-rata Nilai Order (AOV)</div>
            <div class="mt-2 text-2xl font-display font-bold text-cyan-400">
                Rp <?= $trxCount > 0 ? number_format($omzet / $trxCount, 0, ',', '.') : '0' ?>
            </div>
            <div class="mt-2 text-xs text-text-muted">
                Per transaksi sukses
            </div>
        </div>
    </div>

    <!-- Breakdown Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Breakdown per Game (2 cols) -->
        <div class="lg:col-span-2 bg-surface-card border border-white/5 rounded-3xl p-5 sm:p-7 space-y-4">
            <h2 class="font-display font-bold text-lg text-text-strong uppercase tracking-wide">
                Penjualan per Game
            </h2>

            <div class="overflow-x-auto -mx-5 sm:mx-0">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-white/5 text-text-muted uppercase tracking-wider font-semibold">
                            <th class="py-3 px-4">Nama Game</th>
                            <th class="py-3 px-4 text-center">Transaksi</th>
                            <th class="py-3 px-4">Total Omzet</th>
                            <th class="py-3 px-4">Laba Kotor</th>
                            <th class="py-3 px-4 text-right">Kontribusi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-text-body">
                        <?php if (empty($gameBreakdown)): ?>
                            <tr>
                                <td colspan="5" class="py-8 text-center text-text-muted">Tidak ada transaksi pada periode ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($gameBreakdown as $gb): ?>
                                <?php
                                    $gOmzet = (float) $gb['game_omzet'];
                                    $gMargin = (float) $gb['game_margin'];
                                    $share = $omzet > 0 ? ($gOmzet / $omzet) * 100 : 0;
                                ?>
                                <tr class="hover:bg-white/[0.02] transition-colors">
                                    <td class="py-3 px-4 font-semibold text-text-strong">
                                        <?= esc($gb['game_name'] ?? 'Game Lainnya') ?>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-center text-text-muted">
                                        <?= (int) $gb['trx_count'] ?>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-text-strong">
                                        Rp <?= number_format($gOmzet, 0, ',', '.') ?>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-emerald-400 font-semibold">
                                        Rp <?= number_format($gMargin, 0, ',', '.') ?>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-right text-brand-400">
                                        <?= number_format($share, 1) ?>%
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Breakdown per Payment Method (1 col) -->
        <div class="bg-surface-card border border-white/5 rounded-3xl p-5 sm:p-7 space-y-4">
            <h2 class="font-display font-bold text-lg text-text-strong uppercase tracking-wide">
                Metode Pembayaran
            </h2>

            <div class="overflow-x-auto -mx-5 sm:mx-0">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-white/5 text-text-muted uppercase tracking-wider font-semibold">
                            <th class="py-3 px-4">Metode</th>
                            <th class="py-3 px-4 text-center">Trx</th>
                            <th class="py-3 px-4 text-right">Omzet</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-text-body">
                        <?php if (empty($paymentBreakdown)): ?>
                            <tr>
                                <td colspan="3" class="py-8 text-center text-text-muted">Tidak ada data pembayaran.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($paymentBreakdown as $pb): ?>
                                <tr class="hover:bg-white/[0.02] transition-colors">
                                    <td class="py-3 px-4 uppercase font-mono font-semibold text-text-strong">
                                        <?= esc($pb['payment_method']) ?>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-center text-text-muted">
                                        <?= (int) $pb['trx_count'] ?>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-right text-text-strong">
                                        Rp <?= number_format((float) $pb['method_omzet'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

