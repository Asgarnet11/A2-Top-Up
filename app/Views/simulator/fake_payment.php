<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto px-4 py-12 sm:py-16">
    <!-- Sandbox Badge -->
    <div class="mb-6 flex items-center justify-center gap-2">
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-mono font-bold tracking-wider uppercase">
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
            Simulasi Gateway Sandbox (Local Test)
        </span>
    </div>

    <!-- Payment Simulator Box -->
    <div class="bg-surface-card border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-white/5 pb-4">
            <div>
                <h1 class="font-display font-bold text-2xl text-text-strong uppercase tracking-wide">
                    Simulasi Pembayaran
                </h1>
                <p class="text-xs text-text-muted mt-0.5">
                    Halaman simulasi sandbox untuk pengujian checkout lokal tanpa gateway riil.
                </p>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-brand-500/10 border border-brand-500/20 flex items-center justify-center text-brand-400 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>

        <!-- Total Bill Highlight -->
        <div class="p-5 rounded-2xl bg-surface-base border border-white/10 text-center">
            <span class="text-xs font-mono uppercase text-text-muted tracking-wider block mb-1">Total Tagihan</span>
            <div class="text-3xl sm:text-4xl font-extrabold font-display text-brand-400">
                Rp <?= number_format((float) $order['total'], 0, ',', '.') ?>
            </div>
            <div class="mt-2 text-[11px] font-mono text-text-muted">
                Metode Pembayaran: <strong class="text-text-strong uppercase"><?= esc($order['payment_method']) ?></strong>
            </div>
        </div>

        <!-- Order Information Table -->
        <div class="p-4 bg-surface-base/60 rounded-2xl border border-white/5 space-y-2.5 text-xs">
            <div class="flex items-center justify-between">
                <span class="text-text-muted">Nomor Invoice:</span>
                <span class="font-mono font-bold text-text-strong"><?= esc($order['invoice_no']) ?></span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-text-muted">Game & Produk:</span>
                <span class="font-semibold text-text-strong">
                    <?= esc($order['game_name'] ?? $game['name'] ?? '-') ?> - <?= esc($order['product_name'] ?? $product['name'] ?? '-') ?>
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-text-muted">ID Akun Tujuan:</span>
                <span class="font-mono text-text-strong">
                    <?= esc($order['customer_no']) ?><?= ! empty($order['zone_id']) ? ' (' . esc($order['zone_id']) . ')' : '' ?>
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-text-muted">Status Saat Ini:</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold <?= $order['status'] === 'PENDING_PAYMENT' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' ?>">
                    <?= esc($order['status']) ?>
                </span>
            </div>
        </div>

        <!-- Action Buttons -->
        <?php if ($order['status'] === 'PENDING_PAYMENT'): ?>
            <div class="space-y-3 pt-2">
                <!-- Submit Success -->
                <form action="<?= base_url('fake-payment/' . esc($order['invoice_no']) . '/pay') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="token" value="<?= esc($token) ?>">
                    <button type="submit" class="w-full py-3.5 px-4 bg-brand-500 hover:bg-brand-600 text-white font-bold rounded-xl text-center shadow-lg shadow-brand-500/25 transition-all text-sm uppercase tracking-wider cursor-pointer">
                        Simulasikan Pembayaran Sukses (Settlement)
                    </button>
                </form>

                <!-- Cancel -->
                <form action="<?= base_url('fake-payment/' . esc($order['invoice_no']) . '/cancel') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="token" value="<?= esc($token) ?>">
                    <button type="submit" class="w-full py-2.5 px-4 bg-surface-base hover:bg-rose-500/10 text-rose-400 font-semibold rounded-xl text-center border border-white/10 hover:border-rose-500/30 transition-all text-xs uppercase tracking-wider cursor-pointer">
                        Batalkan Pembayaran (Cancel / Expire)
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs text-center font-medium">
                Pesanan ini sudah berhasil diselesaikan (Status: <?= esc($order['status']) ?>).
            </div>
        <?php endif; ?>

        <!-- Back to Order -->
        <div class="pt-2 text-center">
            <a href="<?= base_url('order/' . esc($order['invoice_no']) . '?token=' . esc($token)) ?>" class="text-xs text-text-muted hover:text-text-strong transition-colors font-mono">
                &larr; Kembali ke Rincian Pesanan
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

