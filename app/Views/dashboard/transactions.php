<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display font-black text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                Riwayat Pembelian
            </h1>
            <p class="text-xs sm:text-sm text-text-muted">
                Daftar seluruh transaksi pengisian saldo game akun Anda.
            </p>
        </div>

        <!-- Filter by Status -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs">
            <?php
            $statuses = [
                'all'             => 'Semua',
                'SUCCESS'         => 'Sukses',
                'PROCESSING'      => 'Diproses',
                'PENDING_PAYMENT' => 'Menunggu Bayar',
                'FAILED_PROVIDER' => 'Gagal',
                'REFUNDED'        => 'Refund',
            ];
            ?>
            <?php foreach ($statuses as $st => $label): ?>
                <a
                    href="/dashboard/transaksi?status=<?= $st ?><?= !empty($searchQuery) ? '&q=' . urlencode($searchQuery) : '' ?>"
                    class="px-3 py-1.5 rounded-xl font-semibold whitespace-nowrap transition-all <?= $currentStatus === $st ? 'bg-brand-500 text-white shadow-glow-brand' : 'glass text-text-muted hover:text-white' ?>"
                >
                    <?= esc($label) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Search Box -->
    <div class="max-w-md">
        <form action="/dashboard/transaksi" method="GET" class="relative">
            <input type="hidden" name="status" value="<?= esc($currentStatus) ?>">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-text-muted">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input
                type="search"
                name="q"
                value="<?= esc($searchQuery) ?>"
                placeholder="Cari invoice, game, atau User ID..."
                class="w-full bg-ink-950 border border-white/10 rounded-2xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all"
            >
        </form>
    </div>

    <!-- Orders Table (Desktop) / Cards (Mobile) -->
    <?php if (!empty($orders)): ?>
        <div class="glass rounded-3xl overflow-hidden border border-white/10 shadow-card">
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-white/5 border-b border-white/10 uppercase tracking-wider text-text-muted font-bold">
                        <tr>
                            <th class="py-4 px-6">Invoice</th>
                            <th class="py-4 px-6">Game &amp; Item</th>
                            <th class="py-4 px-6">Akun / User ID</th>
                            <th class="py-4 px-6">Total Bayar</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6">Tanggal</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php foreach ($orders as $order): ?>
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="py-4 px-6 font-mono font-semibold text-text-strong">
                                    <a href="/dashboard/transaksi/<?= esc($order['invoice_no']) ?>" class="hover:text-brand-400 transition-colors">
                                        <?= esc($order['invoice_no']) ?>
                                    </a>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-white"><?= esc($order['game_name']) ?></div>
                                    <div class="text-text-muted text-[11px]"><?= esc($order['product_name']) ?></div>
                                </td>
                                <td class="py-4 px-6 font-mono text-text-muted">
                                    <?= esc($order['customer_no']) ?>
                                    <?php if (!empty($order['zone_id'])): ?>
                                        <span class="text-text-muted/60">(<?= esc($order['zone_id']) ?>)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 font-bold text-brand-400">
                                    Rp <?= number_format((float)$order['total'], 0, ',', '.') ?>
                                </td>
                                <td class="py-4 px-6">
                                    <?= view('components/status_pill', ['status' => $order['status']]) ?>
                                </td>
                                <td class="py-4 px-6 text-text-muted">
                                    <?= date('d M Y, H:i', strtotime((string)$order['created_at'])) ?>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a
                                        href="/dashboard/transaksi/<?= esc($order['invoice_no']) ?>"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/5 hover:bg-brand-500 hover:text-white text-text-muted transition-all font-semibold"
                                    >
                                        <span>Detail</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Stacked Cards -->
            <div class="md:hidden divide-y divide-white/5">
                <?php foreach ($orders as $order): ?>
                    <div class="p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-mono font-bold text-xs text-text-strong"><?= esc($order['invoice_no']) ?></span>
                            <?= view('components/status_pill', ['status' => $order['status']]) ?>
                        </div>

                        <div class="space-y-0.5">
                            <div class="font-bold text-sm text-white"><?= esc($order['game_name']) ?></div>
                            <div class="text-xs text-brand-400 font-medium"><?= esc($order['product_name']) ?></div>
                            <div class="text-[11px] text-text-muted font-mono">User ID: <?= esc($order['customer_no']) ?></div>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-white/5">
                            <div>
                                <span class="text-[10px] text-text-muted block">Total Bayar</span>
                                <span class="font-bold text-sm text-text-strong">Rp <?= number_format((float)$order['total'], 0, ',', '.') ?></span>
                            </div>
                            <a
                                href="/dashboard/transaksi/<?= esc($order['invoice_no']) ?>"
                                class="px-3.5 py-1.5 rounded-xl bg-white/10 hover:bg-brand-500 text-white text-xs font-bold transition-all"
                            >
                                Detail
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Pagination -->
        <?php if ($pager->getPageCount() > 1): ?>
            <div class="pt-4 flex justify-center">
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="glass p-12 rounded-3xl text-center space-y-3">
            <div class="w-12 h-12 rounded-full bg-white/5 mx-auto flex items-center justify-center text-text-muted">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h3 class="text-base font-bold text-white">Belum ada transaksi</h3>
            <p class="text-xs text-text-muted">Transaksi top up Anda akan tercatat di sini setelah Anda melakukan pembelian.</p>
            <a href="/game" class="inline-block text-xs font-bold text-brand-400 hover:underline">Top Up Sekarang</a>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
