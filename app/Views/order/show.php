<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<?php
    $status = $order['status'];
    $bannerTheme = match ($status) {
        'SUCCESS' => [
            'bg' => 'bg-emerald-500/10',
            'border' => 'border-emerald-500/30',
            'text' => 'text-emerald-400',
            'title' => 'Top Up Berhasil Terkirim!',
            'desc' => 'Produk digital telah berhasil dikirimkan ke akun game Anda secara instan. Terima kasih telah berbelanja di A2 Topup.',
            'step' => 4,
        ],
        'PAID', 'PROCESSING' => [
            'bg' => 'bg-cyan-500/10',
            'border' => 'border-cyan-500/30',
            'text' => 'text-cyan-400',
            'title' => 'Pembayaran Diterima & Sedang Diproses',
            'desc' => 'Sistem otomatis sedang meneruskan permintaan top up ke server provider. Item akan masuk dalam 10-60 detik.',
            'step' => 3,
        ],
        'FAILED_PROVIDER', 'REFUND_PENDING', 'REFUNDED' => [
            'bg' => 'bg-amber-500/10',
            'border' => 'border-amber-500/30',
            'text' => 'text-amber-400',
            'title' => 'Kendala Server Provider & Penanganan Dana',
            'desc' => 'Pengisian ke ID game mengalami kendala jaringan provider. Transaksi diproses pengembalian dana 100% oleh tim operasional.',
            'step' => 3,
        ],
        'NEEDS_REVIEW' => [
            'bg' => 'bg-amber-500/10',
            'border' => 'border-amber-500/30',
            'text' => 'text-amber-400',
            'title' => 'Pesanan Sedang Ditinjau Admin',
            'desc' => 'Pembayaran sudah diterima dan saat ini sedang dalam penanganan manual tim CS untuk verifikasi akun.',
            'step' => 3,
        ],
        'EXPIRED', 'CANCELED' => [
            'bg' => 'bg-rose-500/10',
            'border' => 'border-rose-500/30',
            'text' => 'text-rose-400',
            'title' => 'Pesanan Kedaluwarsa / Dibatalkan',
            'desc' => 'Batas waktu pembayaran pesanan telah habis. Silakan buat pesanan baru jika ingin melakukan top up kembali.',
            'step' => 2,
        ],
        default => [
            'bg' => 'bg-brand-500/10',
            'border' => 'border-brand-500/30',
            'text' => 'text-brand-400',
            'title' => 'Menunggu Pembayaran',
            'desc' => 'Selesaikan pembayaran sebelum batas waktu berakhir untuk memproses pengiriman top up otomatis 24 jam.',
            'step' => 2,
        ],
    };

    $createdAtTs = strtotime((string) $order['created_at']);
    $expiryTs = $createdAtTs + 86400; // 24 hours expiry default
?>

<div
    class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10"
    x-data="invoiceViewer({
        invoiceNo: '<?= esc($order['invoice_no']) ?>',
        token: '<?= esc($token) ?>',
        initialStatus: '<?= esc($status) ?>',
        expiryTimestamp: <?= $expiryTs ?>,
    })"
>
    <!-- Header Breadcrumb & Status Pill -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-text-muted mb-1.5" aria-label="Breadcrumb">
                <a href="<?= base_url() ?>" class="hover:text-brand-400 transition-colors">Beranda</a>
                <span class="text-text-muted">/</span>
                <a href="<?= base_url('order/check') ?>" class="hover:text-brand-400 transition-colors">Lacak Pesanan</a>
                <span class="text-text-muted">/</span>
                <span class="text-brand-400 font-mono font-bold"><?= esc($order['invoice_no']) ?></span>
            </nav>
            <div class="flex items-center gap-2 sm:gap-3">
                <h1 class="text-xl sm:text-2xl font-display font-black uppercase tracking-wide text-text-strong">
                    Invoice <span class="font-mono text-brand-400"><?= esc($order['invoice_no']) ?></span>
                </h1>
                <!-- 1-Click Copy Invoice Button -->
                <button
                    type="button"
                    @click="copyText('<?= esc($order['invoice_no']) ?>', 'invoiceCopied')"
                    class="p-1.5 rounded-lg bg-white/5 hover:bg-white/10 text-text-muted hover:text-white transition-colors relative"
                    title="Salin Nomor Invoice"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span x-show="invoiceCopied" x-cloak class="absolute -top-7 left-1/2 -translate-x-1/2 px-2 py-0.5 rounded bg-emerald-500 text-black font-bold text-xs font-mono whitespace-nowrap shadow">
                        Tersalin!
                    </span>
                </button>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <?= view('components/status_pill', ['status' => $order['status']]) ?>
        </div>
    </div>

    <!-- Stepper Progress Timeline -->
    <div class="bg-ink-900 border border-white/10 rounded-2xl p-4 sm:p-5 mb-6">
        <div class="grid grid-cols-4 gap-2 text-center text-xs">
            <!-- Step 1: Dibuat -->
            <div class="space-y-1">
                <div class="w-7 h-7 sm:w-8 sm:h-8 mx-auto rounded-full bg-emerald-500/20 text-emerald-400 font-bold flex items-center justify-center border border-emerald-500/40">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="font-bold text-text-strong text-xs sm:text-xs">Pesanan Dibuat</div>
            </div>

            <!-- Step 2: Bayar -->
            <div class="space-y-1">
                <?php $isStep2Done = in_array($status, ['PAID', 'PROCESSING', 'SUCCESS']); ?>
                <div class="w-7 h-7 sm:w-8 sm:h-8 mx-auto rounded-full font-bold flex items-center justify-center border <?= $isStep2Done ? 'bg-emerald-500/20 text-emerald-400 border-emerald-500/40' : ($status === 'PENDING_PAYMENT' ? 'bg-brand-500/20 text-brand-400 border-brand-500/40 animate-pulse' : 'bg-white/5 text-text-muted border-white/10') ?>">
                    <?php if ($isStep2Done): ?>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <?php else: ?>
                        <span>2</span>
                    <?php endif; ?>
                </div>
                <div class="font-bold text-xs sm:text-xs <?= $status === 'PENDING_PAYMENT' ? 'text-brand-400' : ($isStep2Done ? 'text-text-strong' : 'text-text-muted') ?>">
                    Pembayaran
                </div>
            </div>

            <!-- Step 3: Proses -->
            <div class="space-y-1">
                <?php $isStep3Active = in_array($status, ['PAID', 'PROCESSING']); $isStep3Done = ($status === 'SUCCESS'); ?>
                <div class="w-7 h-7 sm:w-8 sm:h-8 mx-auto rounded-full font-bold flex items-center justify-center border <?= $isStep3Done ? 'bg-emerald-500/20 text-emerald-400 border-emerald-500/40' : ($isStep3Active ? 'bg-cyan-500/20 text-cyan-400 border-cyan-500/40' : 'bg-white/5 text-text-muted border-white/10') ?>">
                    <?php if ($isStep3Done): ?>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <?php elseif ($isStep3Active): ?>
                        <?= view('components/spinner', ['size' => 'sm', 'variant' => 'dots', 'class' => 'text-cyan-400']) ?>
                    <?php else: ?>
                        <span>3</span>
                    <?php endif; ?>
                </div>
                <div class="font-bold text-xs sm:text-xs <?= $isStep3Active ? 'text-cyan-400' : ($isStep3Done ? 'text-text-strong' : 'text-text-muted') ?>">
                    Fulfillment
                </div>
            </div>

            <!-- Step 4: Selesai -->
            <div class="space-y-1">
                <div class="w-7 h-7 sm:w-8 sm:h-8 mx-auto rounded-full font-bold flex items-center justify-center border <?= $status === 'SUCCESS' ? 'bg-emerald-500/20 text-emerald-400 border-emerald-500/40 shadow-glow-brand' : 'bg-white/5 text-text-muted border-white/10' ?>">
                    <?php if ($status === 'SUCCESS'): ?>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <?php else: ?>
                        <span>4</span>
                    <?php endif; ?>
                </div>
                <div class="font-bold text-xs sm:text-xs <?= $status === 'SUCCESS' ? 'text-emerald-400' : 'text-text-muted' ?>">
                    Selesai
                </div>
            </div>
        </div>
    </div>

    <!-- Status Alert Banner -->
    <div class="mb-8 p-5 rounded-2xl <?= $bannerTheme['bg'] ?> border <?= $bannerTheme['border'] ?> flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-white/5 shrink-0 flex items-center justify-center <?= $bannerTheme['text'] ?>">
            <?php if ($status === 'SUCCESS'): ?>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            <?php elseif (in_array($status, ['PAID', 'PROCESSING'])): ?>
                <?= view('components/spinner', ['size' => 'md', 'variant' => 'dots', 'class' => 'text-cyan-400']) ?>
            <?php else: ?>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            <?php endif; ?>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-bold <?= $bannerTheme['text'] ?>"><?= esc($bannerTheme['title']) ?></h2>
            <p class="text-xs sm:text-sm text-text-muted mt-1 leading-relaxed"><?= esc($bannerTheme['desc']) ?></p>

            <?php if (in_array($status, ['PAID', 'PROCESSING'])): ?>
                <div class="mt-2 text-xs font-semibold text-cyan-300 flex items-center gap-1.5">
                    <span>Estimasi waktu pemrosesan: 10–60 detik</span>
                </div>
            <?php endif; ?>

            <!-- Auto-polling radar indicator with progressive backoff -->
            <template x-if="isPolling">
                <div class="mt-2.5 inline-flex items-center gap-2 text-xs font-mono text-cyan-400 bg-cyan-500/10 px-2.5 py-1 rounded-full border border-cyan-500/20">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                    <span x-text="'Mengecek status berkala (' + Math.round(currentPollDelay / 1000) + 's)...'">Mengecek status otomatis real-time...</span>
                </div>
            </template>
        </div>
    </div>

    <!-- 2 Column Layout: Details and Payment/Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 items-start">
        <!-- Left: Order Details & Status Timeline (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Details Card -->
            <div class="bg-ink-900 border border-white/10 rounded-2xl p-5 sm:p-6 shadow-xl space-y-5">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <h3 class="text-base font-sans font-black uppercase tracking-wider text-text-strong">
                        Rincian Pesanan
                    </h3>
                    <span class="text-xs font-mono text-text-muted"><?= date('d M Y, H:i', strtotime((string) $order['created_at'])) ?> WIB</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="space-y-1">
                        <span class="text-xs uppercase tracking-wider text-text-muted font-mono">Judul Game</span>
                        <p class="text-text-strong font-bold text-sm sm:text-base"><?= esc($order['game_name']) ?></p>
                    </div>

                    <div class="space-y-1">
                        <span class="text-xs uppercase tracking-wider text-text-muted font-mono">Item / Nominal</span>
                        <p class="text-brand-400 font-bold text-sm sm:text-base"><?= esc($order['product_name']) ?></p>
                    </div>

                    <div class="space-y-1">
                        <span class="text-xs uppercase tracking-wider text-text-muted font-mono">ID Akun Tujuan</span>
                        <p class="text-text-strong font-mono font-bold text-sm"><?= esc($order['customer_no']) ?></p>
                    </div>

                    <?php if (! empty($order['zone_id'])): ?>
                    <div class="space-y-1">
                        <span class="text-xs uppercase tracking-wider text-text-muted font-mono">Server / Zone ID</span>
                        <p class="text-text-strong font-mono font-bold text-sm"><?= esc($order['zone_id']) ?></p>
                    </div>
                    <?php endif; ?>

                    <div class="space-y-1">
                        <span class="text-xs uppercase tracking-wider text-text-muted font-mono">Metode Pembayaran</span>
                        <p class="text-text-strong font-semibold uppercase font-mono"><?= esc($order['payment_method']) ?></p>
                    </div>

                    <div class="space-y-1">
                        <span class="text-xs uppercase tracking-wider text-text-muted font-mono">Kontak Pembeli</span>
                        <p class="text-text-strong font-mono"><?= esc($order['contact']) ?></p>
                    </div>
                </div>

                <!-- Price Breakdown Divider -->
                <div class="border-t border-white/10 pt-4 space-y-2 text-xs">
                    <div class="flex justify-between text-text-muted">
                        <span>Harga Produk</span>
                        <span class="font-mono tabular-nums">Rp <?= number_format((float) $order['sell_price'], 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between text-text-muted">
                        <span>Biaya Layanan Payment</span>
                        <span class="font-mono tabular-nums">Rp <?= number_format((float) $order['fee'], 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between text-text-strong font-bold text-sm pt-2 border-t border-white/5">
                        <span>Total Pembayaran</span>
                        <span class="text-brand-400 text-base font-sans font-black tabular-nums">Rp <?= number_format((float) $order['total'], 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>

            <!-- Status Transition History Timeline -->
            <div class="bg-ink-900 border border-white/10 rounded-2xl p-5 sm:p-6 shadow-xl space-y-4">
                <h3 class="text-base font-sans font-black uppercase tracking-wider text-text-strong border-b border-white/10 pb-3">
                    Riwayat Transaksi
                </h3>

                <div class="relative pl-6 space-y-4 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-white/10">
                    <?php if (! empty($statusLogs)): ?>
                        <?php foreach ($statusLogs as $log): ?>
                            <div class="relative flex items-start gap-3">
                                <div class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-ink-950 border-2 border-brand-500 flex items-center justify-center">
                                    <div class="w-1.5 h-1.5 rounded-full bg-brand-400"></div>
                                </div>
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold text-text-strong font-mono uppercase"><?= esc($log['new_status']) ?></span>
                                        <span class="text-xs text-text-muted font-mono">&bull; <?= esc($log['source']) ?></span>
                                    </div>
                                    <p class="text-xs text-text-muted font-mono"><?= date('d M Y, H:i:s', strtotime((string) $log['created_at'])) ?> WIB</p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-xs text-text-muted font-mono">Belum ada riwayat tercatat.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right: Payment & Action Card (1 col) -->
        <div class="space-y-6">
            <?php if ($status === 'PENDING_PAYMENT'): ?>
                <div class="bg-ink-900 border border-brand-500/30 rounded-2xl p-5 sm:p-6 shadow-2xl space-y-5 relative overflow-hidden">
                    <div class="absolute -right-8 -top-8 w-24 h-24 bg-brand-500/10 rounded-full blur-xl pointer-events-none"></div>

                    <!-- Expiry Timer Countdown -->
                    <div class="p-3 rounded-xl bg-ink-950 border border-white/10 text-center space-y-1">
                        <span class="text-xs font-mono uppercase tracking-wider text-text-muted">Batas Waktu Pembayaran</span>
                        <div class="font-mono font-bold text-base text-brand-400" x-text="countdownText">
                            23:59:59
                        </div>
                    </div>

                    <!-- Nominal Amount with Copy Button -->
                    <div class="p-4 rounded-xl bg-ink-950 border border-white/10 text-center space-y-1 relative">
                        <span class="text-xs uppercase text-text-muted font-mono block">Total Nominal Transfer</span>
                        <div class="text-2xl font-display font-black text-brand-400 tabular-nums">
                            Rp <?= number_format((float) $order['total'], 0, ',', '.') ?>
                        </div>
                        <button
                            type="button"
                            @click="copyText('<?= (int) $order['total'] ?>', 'amountCopied')"
                            class="text-xs font-mono text-text-muted hover:text-white inline-flex items-center gap-1 mt-1 cursor-pointer transition-colors"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span x-text="amountCopied ? 'Nominal Tersalin!' : 'Salin Nominal'">Salin Nominal</span>
                        </button>
                    </div>

                    <?php if (! empty($payment['snap_redirect_url'])): ?>
                        <!-- Midtrans Snap Pay Button -->
                        <a
                            href="<?= esc($payment['snap_redirect_url']) ?>"
                            target="_blank"
                            class="cut-corner w-full block py-3.5 px-4 bg-brand-500 hover:bg-brand-600 text-white font-sans font-bold rounded-xl text-center shadow-glow-brand transition-all text-sm uppercase tracking-wider cursor-pointer"
                        >
                            Bayar Sekarang &rarr;
                        </a>
                    <?php endif; ?>

                    <!-- Local Testing Simulation Trigger (if Fake gateway) -->
                    <?php if (($payment['gateway'] ?? '') === 'fake'): ?>
                        <div class="pt-4 border-t border-white/10 space-y-2">
                            <span class="text-xs font-mono uppercase tracking-wider text-amber-400 block font-bold">Simulator Pengujian Sandbox</span>
                            <form action="<?= base_url('webhook/midtrans') ?>" method="post" class="space-y-2" onsubmit="setTimeout(() => window.location.reload(), 600)">
                                <input type="hidden" name="order_id" value="<?= esc($order['invoice_no']) ?>">
                                <input type="hidden" name="status_code" value="200">
                                <input type="hidden" name="gross_amount" value="<?= esc($order['total']) ?>">
                                <input type="hidden" name="transaction_status" value="settlement">
                                <input type="hidden" name="signature_key" value="valid-fake-signature">
                                <button
                                    type="submit"
                                    class="w-full py-2 px-3 bg-white/10 hover:bg-white/15 text-white text-xs font-bold rounded-xl border border-white/10 transition-colors cursor-pointer"
                                >
                                    Simulasikan Bayar Sukses
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Customer Service Box -->
            <div class="bg-ink-900 border border-white/10 rounded-2xl p-5 sm:p-6 shadow-xl space-y-3">
                <h4 class="text-sm font-bold text-text-strong flex items-center gap-2">
                    <svg class="w-4 h-4 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Butuh Bantuan Pesanan?</span>
                </h4>
                <p class="text-xs text-text-muted leading-relaxed">
                    Customer Service kami online setiap hari untuk membantu pengecekan status pesanan dan kendala transaksi.
                </p>
                <a
                    href="https://wa.me/6281234567890?text=Halo%20A2%20Topup,%20mohon%20bantuan%20untuk%20pesanan%20invoice%20<?= urlencode($order['invoice_no']) ?>"
                    target="_blank"
                    rel="noopener"
                    class="block w-full py-2.5 px-3 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 border border-emerald-500/20 text-center font-bold text-xs rounded-xl transition-colors cursor-pointer"
                >
                    Hubungi CS via WhatsApp &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="/assets/js/alpine.min.js" defer></script>
<script {csp-script-nonce}>
document.addEventListener('alpine:init', () => {
    Alpine.data('invoiceViewer', (config) => ({
        invoiceNo: config.invoiceNo,
        token: config.token,
        currentStatus: config.initialStatus,
        expiryTimestamp: config.expiryTimestamp,
        invoiceCopied: false,
        amountCopied: false,
        isPolling: false,
        countdownText: '23:59:59',
        currentPollDelay: 3000,
        pollElapsed: 0,
        maxPollDuration: 300000,
        pollTimer: null,
        clockTimer: null,

        init() {
            this.updateCountdown();
            this.clockTimer = setInterval(() => this.updateCountdown(), 1000);

            // Start auto polling if order is pending/processing
            if (['PENDING_PAYMENT', 'PAID', 'PROCESSING'].includes(this.currentStatus)) {
                this.isPolling = true;
                this.scheduleNextPoll();
            }
        },

        scheduleNextPoll() {
            if (!this.isPolling) return;
            if (this.pollElapsed >= this.maxPollDuration) {
                this.isPolling = false;
                return;
            }

            this.pollTimer = setTimeout(async () => {
                await this.checkStatus();
                this.pollElapsed += this.currentPollDelay;
                // Incremental backoff (3s -> 4s -> 5s up to 10s)
                this.currentPollDelay = Math.min(10000, this.currentPollDelay + 1000);
                if (this.isPolling) {
                    this.scheduleNextPoll();
                }
            }, this.currentPollDelay);
        },

        updateCountdown() {
            const now = Math.floor(Date.now() / 1000);
            const remaining = this.expiryTimestamp - now;
            if (remaining <= 0) {
                this.countdownText = '00:00:00 (Kedaluwarsa)';
                return;
            }
            const hours = Math.floor(remaining / 3600);
            const minutes = Math.floor((remaining % 3600) / 60);
            const seconds = remaining % 60;
            this.countdownText = [
                hours.toString().padStart(2, '0'),
                minutes.toString().padStart(2, '0'),
                seconds.toString().padStart(2, '0')
            ].join(':');
        },

        async checkStatus() {
            try {
                const res = await fetch(`/order/${encodeURIComponent(this.invoiceNo)}?status_only=1&token=${encodeURIComponent(this.token)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    const finalStatuses = ['SUCCESS', 'FAILED_PROVIDER', 'EXPIRED', 'REFUNDED', 'CANCELED'];

                    if (data.status && data.status !== this.currentStatus) {
                        this.currentStatus = data.status;
                        if (finalStatuses.includes(data.status) || data.is_final) {
                            this.isPolling = false;
                            if (this.pollTimer) clearTimeout(this.pollTimer);
                        }
                        // Reload page to reflect updated server state & timeline
                        window.location.reload();
                    } else if (finalStatuses.includes(this.currentStatus) || data.is_final) {
                        this.isPolling = false;
                        if (this.pollTimer) clearTimeout(this.pollTimer);
                    }
                }
            } catch (err) {
                // Silently backoff on temporary network issue
            }
        },

        copyText(val, flag) {
            navigator.clipboard.writeText(val).then(() => {
                this[flag] = true;
                setTimeout(() => this[flag] = false, 2000);
            });
        }
    }));
});
</script>
<?= $this->endSection() ?>
