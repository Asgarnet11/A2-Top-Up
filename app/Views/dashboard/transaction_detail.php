<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-text-muted mb-1">
                <a href="/dashboard" class="hover:text-white transition-colors">Dashboard</a>
                <span>/</span>
                <a href="/dashboard/transaksi" class="hover:text-white transition-colors">Riwayat Pembelian</a>
                <span>/</span>
                <span class="text-brand-400 font-mono"><?= esc($order['invoice_no']) ?></span>
            </div>
            <h1 class="font-display font-black text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                Invoice: <span class="font-mono text-brand-400"><?= esc($order['invoice_no']) ?></span>
            </h1>
        </div>

        <div class="flex items-center gap-2">
            <?= view('components/status_pill', ['status' => $order['status']]) ?>
            <a
                href="/order/<?= esc($order['invoice_no']) ?>"
                target="_blank"
                class="px-3.5 py-1.5 rounded-xl glass hover:border-brand-500/50 text-xs font-semibold text-text-strong transition-colors flex items-center gap-1.5"
            >
                <span>Halaman Publik</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>
    </div>

    <!-- Details Card -->
    <div class="glass p-6 sm:p-8 rounded-3xl border border-white/10 space-y-6 shadow-card">
        <h3 class="font-sans font-bold text-base uppercase tracking-wider text-text-strong border-b border-white/10 pb-4">
            Rincian Pesanan
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
            <div class="space-y-1">
                <span class="text-xs uppercase tracking-wider text-text-muted">Game</span>
                <div class="text-white font-semibold text-base"><?= esc($order['game_name']) ?></div>
            </div>

            <div class="space-y-1">
                <span class="text-xs uppercase tracking-wider text-text-muted">Item / Nominal</span>
                <div class="text-brand-400 font-bold text-base"><?= esc($order['product_name']) ?></div>
            </div>

            <div class="space-y-1">
                <span class="text-xs uppercase tracking-wider text-text-muted">User ID Akun</span>
                <div class="text-white font-mono font-semibold"><?= esc($order['customer_no']) ?></div>
            </div>

            <?php if (!empty($order['zone_id'])): ?>
                <div class="space-y-1">
                    <span class="text-xs uppercase tracking-wider text-text-muted">Server / Zone ID</span>
                    <div class="text-white font-mono font-semibold"><?= esc($order['zone_id']) ?></div>
                </div>
            <?php endif; ?>

            <div class="space-y-1">
                <span class="text-xs uppercase tracking-wider text-text-muted">Metode Pembayaran</span>
                <div class="text-white font-semibold uppercase"><?= esc($order['payment_method']) ?></div>
            </div>

            <div class="space-y-1">
                <span class="text-xs uppercase tracking-wider text-text-muted">Waktu Transaksi</span>
                <div class="text-white"><?= date('d M Y, H:i:s', strtotime((string)$order['created_at'])) ?> WIB</div>
            </div>
        </div>

        <!-- Breakdown Divider -->
        <div class="border-t border-white/10 pt-5 space-y-2 text-sm">
            <div class="flex justify-between text-text-muted">
                <span>Harga Produk</span>
                <span>Rp <?= number_format((float)$order['sell_price'], 0, ',', '.') ?></span>
            </div>
            <div class="flex justify-between text-text-muted">
                <span>Biaya Layanan</span>
                <span>Rp <?= number_format((float)$order['fee'], 0, ',', '.') ?></span>
            </div>
            <div class="flex justify-between text-white font-bold text-base pt-2 border-t border-white/5">
                <span>Total Pembayaran</span>
                <span class="text-brand-400 text-lg font-heading tabular-nums">Rp <?= number_format((float)$order['total'], 0, ',', '.') ?></span>
            </div>
        </div>
    </div>

    <!-- Status Logs Timeline -->
    <div class="glass p-6 sm:p-8 rounded-3xl border border-white/10 space-y-5 shadow-card">
        <h3 class="font-sans font-bold text-base uppercase tracking-wider text-text-strong border-b border-white/10 pb-4">
            Riwayat Proses
        </h3>

        <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-white/10">
            <?php if (!empty($statusLogs)): ?>
                <?php foreach ($statusLogs as $log): ?>
                    <div class="relative flex items-start gap-4">
                        <div class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-ink-950 border-2 border-brand-500 flex items-center justify-center">
                            <div class="w-1.5 h-1.5 rounded-full bg-brand-400"></div>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-white font-mono"><?= esc($log['new_status']) ?></span>
                                <span class="text-xs text-text-muted">• <?= esc($log['source']) ?></span>
                            </div>
                            <p class="text-xs text-text-muted mt-0.5"><?= date('d M Y, H:i:s', strtotime((string)$log['created_at'])) ?> WIB</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-sm text-text-muted">Belum ada riwayat tercatat.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
