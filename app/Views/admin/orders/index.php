<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                Daftar <span class="text-brand-500">Transaksi</span>
            </h1>
            <p class="text-xs sm:text-sm text-text-muted mt-1">
                Total: <?= number_format($totalOrders, 0, ',', '.') ?> pesanan ditemukan. Kontak pembeli disamarkan di daftar.
            </p>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-surface-card border border-white/5 rounded-2xl p-5">
        <form action="/<?= esc($adminPath) ?>/transaksi" method="get" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
            <!-- Search -->
            <div class="lg:col-span-1">
                <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">Pencarian</label>
                <input type="text" name="search" value="<?= esc($filters['search']) ?>" placeholder="Invoice / ID Game / Kontak"
                    class="w-full px-3 py-2 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong placeholder-text-muted/40 focus:outline-none focus:border-brand-500">
            </div>

            <!-- Status -->
            <div>
                <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">Status Pesanan</label>
                <select name="status" class="w-full px-3 py-2 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                    <option value="">Semua Status</option>
                    <?php
                        $statusOptions = [
                            'PENDING_PAYMENT' => 'Menunggu Bayar',
                            'PAID'            => 'Sudah Bayar',
                            'PROCESSING'      => 'Diproses',
                            'SUCCESS'         => 'Sukses',
                            'FAILED_PROVIDER' => 'Gagal Provider',
                            'REFUND_PENDING'  => 'Refund Diproses',
                            'REFUNDED'        => 'Refunded',
                            'NEEDS_REVIEW'    => 'Needs Review',
                            'EXPIRED'         => 'Kedaluwarsa',
                            'CANCELLED'       => 'Dibatalkan',
                        ];
                    ?>
                    <?php foreach ($statusOptions as $key => $label): ?>
                        <option value="<?= $key ?>" <?= $filters['status'] === $key ? 'selected' : '' ?>>
                            <?= $key ?> (<?= $label ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Date From -->
            <div>
                <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">Dari Tanggal</label>
                <input type="date" name="date_from" value="<?= esc($filters['date_from']) ?>"
                    class="w-full px-3 py-2 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
            </div>

            <!-- Date To -->
            <div>
                <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
                <input type="date" name="date_to" value="<?= esc($filters['date_to']) ?>"
                    class="w-full px-3 py-2 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
            </div>

            <!-- Filter Actions -->
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-brand-500 hover:bg-brand-600 text-white rounded-xl text-xs font-semibold transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span>Filter</span>
                </button>
                <a href="/<?= esc($adminPath) ?>/transaksi" class="py-2 px-3 bg-surface-base hover:bg-white/10 border border-white/10 text-text-muted hover:text-white rounded-xl text-xs transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Orders Table Card -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-5 sm:p-7 space-y-4">
        <div class="overflow-x-auto -mx-5 sm:mx-0">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-white/5 text-text-muted uppercase tracking-wider font-semibold">
                        <th class="py-3 px-4">Tanggal & Waktu</th>
                        <th class="py-3 px-4">No Invoice</th>
                        <th class="py-3 px-4">Game & Produk</th>
                        <th class="py-3 px-4">ID Game</th>
                        <th class="py-3 px-4">Kontak (Masked)</th>
                        <th class="py-3 px-4">Total Bayar</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-text-body">
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="8" class="py-12 text-center text-text-muted">
                                Tidak ada transaksi yang sesuai dengan filter pencarian Anda.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="py-3.5 px-4 font-mono text-text-muted text-[11px] whitespace-nowrap">
                                    <?= esc($order['created_at']) ?>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-semibold text-text-strong whitespace-nowrap">
                                    <a href="/<?= esc($adminPath) ?>/transaksi/<?= esc($order['invoice_no']) ?>" class="hover:text-brand-400 transition-colors">
                                        <?= esc($order['invoice_no']) ?>
                                    </a>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-text-strong"><?= esc($order['game_name'] ?? '-') ?></div>
                                    <div class="text-[11px] text-text-muted"><?= esc($order['product_name'] ?? '-') ?></div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-[11px] text-text-muted">
                                    <?= esc($order['customer_no']) ?>
                                    <?= ! empty($order['zone_id']) ? '(' . esc($order['zone_id']) . ')' : '' ?>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-[11px] text-text-muted">
                                    <?= esc($order['masked_contact']) ?>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-text-strong whitespace-nowrap">
                                    Rp <?= number_format((float) ($order['total'] ?? $order['total_amount'] ?? 0), 0, ',', '.') ?>
                                </td>
                                <td class="py-3.5 px-4">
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
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a href="/<?= esc($adminPath) ?>/transaksi/<?= esc($order['invoice_no']) ?>" class="px-3 py-1.5 bg-surface-base hover:bg-white/10 border border-white/10 rounded-lg text-xs font-medium text-text-strong transition-colors inline-block">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <?php if ($totalPages > 1): ?>
            <div class="pt-4 border-t border-white/5 flex items-center justify-between text-xs">
                <div class="text-text-muted">
                    Halaman <?= $currentPage ?> dari <?= $totalPages ?>
                </div>
                <div class="flex items-center gap-1.5">
                    <?php if ($currentPage > 1): ?>
                        <a href="?<?= http_build_query(array_merge($filters, ['page' => $currentPage - 1])) ?>" class="px-3 py-1.5 rounded-lg bg-surface-base border border-white/10 text-text-strong hover:bg-white/5 transition-colors">
                            Sebelumnya
                        </a>
                    <?php endif; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?<?= http_build_query(array_merge($filters, ['page' => $currentPage + 1])) ?>" class="px-3 py-1.5 rounded-lg bg-surface-base border border-white/10 text-text-strong hover:bg-white/5 transition-colors">
                            Selanjutnya
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
