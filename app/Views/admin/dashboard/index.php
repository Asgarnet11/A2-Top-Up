<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-8">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                Ringkasan <span class="text-brand-500">Operasional</span>
            </h1>
            <p class="text-xs sm:text-sm text-text-muted mt-1">
                Data real-time penjualan, margin laba kotor, dan status pemenuhan sistem.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-mono">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Sistem Normal</span>
            </span>
        </div>
    </div>

    <!-- Emergency or Security Warnings -->
    <?php if ($emergencyCheckout || $emergencyFulfillment): ?>
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div>
                    <div class="font-semibold text-rose-400">Saklar Darurat Sistem Sedang Aktif!</div>
                    <div class="text-xs text-rose-300/80 mt-0.5">
                        <?= $emergencyCheckout ? 'Checkout publik dinonaktifkan. ' : '' ?>
                        <?= $emergencyFulfillment ? 'Pengiriman otomatis ke provider dinonaktifkan.' : '' ?>
                    </div>
                </div>
            </div>
            <a href="/<?= esc($adminPath) ?>/pengaturan" class="px-3 py-1 bg-rose-500 hover:bg-rose-600 text-white text-xs font-semibold rounded-lg transition-colors shrink-0">
                Ubah Pengaturan
            </a>
        </div>
    <?php endif; ?>

    <?php if ($needsReviewCount > 0): ?>
        <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-300 text-sm flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <div class="font-semibold text-amber-400"><?= $needsReviewCount ?> Transaksi Memerlukan Perhatian (NEEDS_REVIEW)</div>
                    <div class="text-xs text-amber-300/80 mt-0.5">Terdapat order dengan indikasi anomali nominal pembayaran atau verifikasi manual yang tertahan.</div>
                </div>
            </div>
            <a href="/<?= esc($adminPath) ?>/transaksi?status=NEEDS_REVIEW" class="px-3 py-1 bg-amber-500 hover:bg-amber-600 text-black text-xs font-semibold rounded-lg transition-colors shrink-0">
                Lihat Daftar
            </a>
        </div>
    <?php endif; ?>

    <?php if (! empty($negativeMarginProducts)): ?>
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <div class="font-semibold text-rose-400"><?= count($negativeMarginProducts) ?> Produk Dinonaktifkan Otomatis (Margin Guard)</div>
                    <div class="text-xs text-rose-300/80 mt-0.5">Produk berikut memiliki harga jual lebih rendah dari harga modal provider dan dinonaktifkan otomatis demi keamanan saldo:
                        <?= esc(implode(', ', array_column($negativeMarginProducts, 'name'))) ?>
                    </div>
                </div>
            </div>
            <a href="/<?= esc($adminPath) ?>/katalog/game" class="px-3 py-1 bg-rose-500 hover:bg-rose-600 text-white text-xs font-semibold rounded-lg transition-colors shrink-0">
                Atur Margin
            </a>
        </div>
    <?php endif; ?>

    <!-- Stat Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <!-- Today's Omzet -->
        <div class="bg-surface-card border border-white/5 rounded-2xl p-5 relative overflow-hidden">
            <div class="text-xs font-semibold text-text-muted uppercase tracking-wider">Omzet Hari Ini</div>
            <div class="mt-2 text-2xl font-display font-bold text-text-strong">
                Rp <?= number_format($todayOmzet, 0, ',', '.') ?>
            </div>
            <div class="mt-2 text-xs text-brand-400 flex items-center gap-1">
                <span><?= $todaySuccessCount ?> transaksi sukses hari ini</span>
            </div>
        </div>

        <!-- Today's Margin -->
        <div class="bg-surface-card border border-white/5 rounded-2xl p-5 relative overflow-hidden">
            <div class="text-xs font-semibold text-text-muted uppercase tracking-wider">Laba Kotor Hari Ini</div>
            <div class="mt-2 text-2xl font-display font-bold text-emerald-400">
                Rp <?= number_format($todayMargin, 0, ',', '.') ?>
            </div>
            <div class="mt-2 text-xs text-text-muted">
                <?= $todayOmzet > 0 ? number_format(($todayMargin / $todayOmzet) * 100, 1) . '% margin kotor' : '0% margin' ?>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="bg-surface-card border border-white/5 rounded-2xl p-5 relative overflow-hidden">
            <div class="text-xs font-semibold text-text-muted uppercase tracking-wider">Menunggu / Proses</div>
            <div class="mt-2 text-2xl font-display font-bold text-amber-400">
                <?= $pendingCount ?>
            </div>
            <div class="mt-2 text-xs text-text-muted">
                Order menunggu bayar atau antrian
            </div>
        </div>

        <!-- Failed Provider -->
        <div class="bg-surface-card border border-white/5 rounded-2xl p-5 relative overflow-hidden">
            <div class="text-xs font-semibold text-text-muted uppercase tracking-wider">Gagal Provider</div>
            <div class="mt-2 text-2xl font-display font-bold <?= $failedProviderCount > 0 ? 'text-rose-400' : 'text-text-muted' ?>">
                <?= $failedProviderCount ?>
            </div>
            <div class="mt-2 text-xs text-text-muted">
                Perlu retry atau refund
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-5 sm:p-7 space-y-5">
        <div class="flex items-center justify-between">
            <h2 class="font-display font-bold text-lg text-text-strong uppercase tracking-wide">
                Transaksi Terbaru
            </h2>
            <a href="/<?= esc($adminPath) ?>/transaksi" class="text-xs font-medium text-brand-400 hover:text-brand-300 transition-colors flex items-center gap-1">
                <span>Lihat Semua Transaksi</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="overflow-x-auto -mx-5 sm:mx-0">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-white/5 text-text-muted uppercase tracking-wider font-semibold">
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Game & Produk</th>
                        <th class="py-3 px-4">Kontak (Masked)</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Metode</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-text-body">
                    <?php if (empty($recentOrders)): ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-text-muted">Belum ada transaksi di sistem.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="py-3 px-4 font-mono font-medium text-text-strong">
                                    <?= esc($order['invoice_no']) ?>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-text-strong"><?= esc($order['game_name'] ?? '-') ?></div>
                                    <div class="text-[11px] text-text-muted"><?= esc($order['product_name'] ?? '-') ?></div>
                                </td>
                                <td class="py-3 px-4 font-mono text-text-muted">
                                    <?= esc($order['masked_contact']) ?>
                                </td>
                                <td class="py-3 px-4 font-semibold text-text-strong">
                                    Rp <?= number_format((float) ($order['total'] ?? $order['total_amount'] ?? 0), 0, ',', '.') ?>
                                </td>
                                <td class="py-3 px-4 uppercase text-[11px] font-mono text-text-muted">
                                    <?= esc($order['payment_method']) ?>
                                </td>
                                <td class="py-3 px-4">
                                    <?php
                                        $statusClass = match ($order['status']) {
                                            'SUCCESS' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30',
                                            'PENDING_PAYMENT' => 'bg-amber-500/10 text-amber-400 border-amber-500/30',
                                            'PAID', 'PROCESSING' => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/30',
                                            'FAILED_PROVIDER', 'CANCELLED' => 'bg-rose-500/10 text-rose-400 border-rose-500/30',
                                            'REFUNDED', 'REFUND_PENDING' => 'bg-purple-500/10 text-purple-400 border-purple-500/30',
                                            'NEEDS_REVIEW' => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                                            default => 'bg-white/10 text-text-muted border-white/20'
                                        };
                                    ?>
                                    <span class="inline-block px-2.5 py-0.5 rounded-full border text-[10px] font-mono font-semibold <?= $statusClass ?>">
                                        <?= esc($order['status']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <a href="/<?= esc($adminPath) ?>/transaksi/<?= esc($order['invoice_no']) ?>" class="px-2.5 py-1 bg-surface-base hover:bg-white/10 border border-white/10 rounded-lg text-[11px] font-medium text-text-strong transition-colors inline-block">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Audit Logs -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-5 sm:p-7 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="font-display font-bold text-lg text-text-strong uppercase tracking-wide">
                Aktivitas Admin Terakhir
            </h2>
            <?php if (auth()->user()->inGroup('owner')): ?>
                <a href="/<?= esc($adminPath) ?>/audit-log" class="text-xs font-medium text-brand-400 hover:text-brand-300 transition-colors flex items-center gap-1">
                    <span>Lihat Seluruh Log</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            <?php endif; ?>
        </div>

        <div class="space-y-2.5">
            <?php if (empty($recentLogs)): ?>
                <div class="text-xs text-text-muted py-4 text-center">Belum ada aktivitas tercatat.</div>
            <?php else: ?>
                <?php foreach ($recentLogs as $log): ?>
                    <div class="p-3 bg-surface-base rounded-xl border border-white/5 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-3">
                            <span class="font-mono text-[11px] text-brand-400 font-bold bg-brand-500/10 px-2 py-0.5 rounded border border-brand-500/20">
                                <?= esc($log['action']) ?>
                            </span>
                            <span class="text-text-muted">oleh <strong class="text-text-strong"><?= esc($log['admin_username'] ?? 'User #' . ($log['user_id'] ?? '?')) ?></strong></span>
                            <?php if (! empty($log['entity_type'])): ?>
                                <span class="text-text-muted font-mono text-[11px]">[<?= esc($log['entity_type']) ?> #<?= esc($log['entity_id'] ?? '-') ?>]</span>
                            <?php endif; ?>
                        </div>
                        <div class="text-[11px] text-text-muted font-mono">
                            <?= esc($log['created_at']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
