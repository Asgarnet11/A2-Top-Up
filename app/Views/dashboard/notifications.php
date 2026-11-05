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
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider <?= $theme['badge'] ?>">
                            <?= esc($status) ?>
                        </span>
                        <span class="text-xs text-text-muted font-mono">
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
        <?= view('components/empty_state', [
            'type'        => 'notification',
            'title'       => 'Belum Ada Notifikasi',
            'description' => 'Pemberitahuan status pesanan dan konfirmasi pembayaran akan otomatis tampil di sini.',
            'ctaText'     => 'Eksplor Katalog Game',
            'ctaUrl'      => '/game',
        ]) ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
