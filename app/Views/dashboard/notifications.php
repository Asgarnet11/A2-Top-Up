<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div>
        <h1 class="font-display font-black text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
            Notifikasi Transaksi
        </h1>
        <p class="text-xs sm:text-sm text-text-muted">
            Pembaruan status pemrosesan dan verifikasi pembayaran pesanan Anda.
        </p>
    </div>

    <?php if (!empty($notifications)): ?>
        <div class="space-y-3">
            <?php foreach ($notifications as $n): ?>
                <?php
                $status = (string) $n['new_status'];
                $theme = match($status) {
                    'SUCCESS' => ['border' => 'border-l-emerald-500', 'badge' => 'text-emerald-400 bg-emerald-500/10', 'text' => 'Top Up Berhasil Dikirimkan ke Akun'],
                    'PAID', 'PROCESSING' => ['border' => 'border-l-blue-500', 'badge' => 'text-blue-400 bg-blue-500/10', 'text' => 'Pembayaran Terkonfirmasi, Sedang Diproses'],
                    'FAILED_PROVIDER', 'REFUND_PENDING', 'REFUNDED' => ['border' => 'border-l-amber-500', 'badge' => 'text-amber-400 bg-amber-500/10', 'text' => 'Pemberitahuan Kendala / Refund'],
                    default => ['border' => 'border-l-brand-500', 'badge' => 'text-brand-400 bg-brand-500/10', 'text' => 'Pesanan Dibuat, Menunggu Pembayaran'],
                };
                ?>
                <div class="glass p-5 rounded-2xl border-l-4 <?= $theme['border'] ?> space-y-2 hover:bg-white/5 transition-all">
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider <?= $theme['badge'] ?>">
                            <?= esc($status) ?>
                        </span>
                        <span class="text-[11px] text-text-muted font-mono">
                            <?= date('d M Y, H:i', strtotime((string)$n['created_at'])) ?> WIB
                        </span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <div class="text-sm font-bold text-white"><?= esc($theme['text']) ?></div>
                            <div class="text-xs text-text-muted">
                                Invoice: <a href="/dashboard/transaksi/<?= esc($n['invoice_no']) ?>" class="font-mono text-brand-400 font-semibold hover:underline"><?= esc($n['invoice_no']) ?></a>
                                • <?= esc($n['game_name'] ?? 'Game') ?> (<?= esc($n['product_name'] ?? 'Item') ?>)
                            </div>
                        </div>

                        <a
                            href="/dashboard/transaksi/<?= esc($n['invoice_no']) ?>"
                            class="self-start sm:self-auto text-xs font-bold text-brand-400 hover:text-brand-300 underline"
                        >
                            Lihat Detail
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($pager->getPageCount() > 1): ?>
            <div class="pt-4 flex justify-center">
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="glass p-12 rounded-3xl text-center space-y-3">
            <div class="w-12 h-12 rounded-full bg-white/5 mx-auto flex items-center justify-center text-text-muted">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </div>
            <h3 class="text-base font-bold text-white">Belum ada notifikasi</h3>
            <p class="text-xs text-text-muted">Pemberitahuan status pesanan dan konfirmasi pembayaran akan tampil di sini.</p>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
