<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <!-- Header Breadcrumb & Invoice -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs text-text-muted mb-1">
                <a href="<?= base_url() ?>" class="hover:text-white transition-colors">Beranda</a>
                <span>/</span>
                <a href="<?= base_url('order/check') ?>" class="hover:text-white transition-colors">Lacak Pesanan</a>
                <span>/</span>
                <span class="text-brand-400 font-mono"><?= esc($order['invoice_no']) ?></span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black font-heading uppercase tracking-wide text-white flex items-center gap-3">
                <span>Invoice: <span class="font-mono text-brand-400"><?= esc($order['invoice_no']) ?></span></span>
            </h1>
        </div>

        <div class="flex items-center gap-2">
            <?= view('components/status_pill', ['status' => $order['status']]) ?>
        </div>
    </div>

    <!-- Status Alert Banner -->
    <?php
    $status = $order['status'];
    $bannerTheme = match ($status) {
        'SUCCESS' => ['bg' => 'bg-emerald-500/10', 'border' => 'border-emerald-500/25', 'text' => 'text-emerald-400', 'title' => 'Top Up Berhasil Diselesaikan!', 'desc' => 'Produk digital telah berhasil dikirimkan ke akun game Anda. Terima kasih telah berbelanja di A2 Topup Game.'],
        'PAID', 'PROCESSING' => ['bg' => 'bg-blue-500/10', 'border' => 'border-blue-500/25', 'text' => 'text-blue-400', 'title' => 'Pembayaran Terkonfirmasi!', 'desc' => 'Sistem sedang memproses pengisian saldo ke provider secara otomatis dalam hitungan detik.'],
        'FAILED_PROVIDER', 'REFUND_PENDING', 'REFUNDED' => ['bg' => 'bg-amber-500/10', 'border' => 'border-amber-500/25', 'text' => 'text-amber-400', 'title' => 'Kendala Pengisian & Pengembalian Dana', 'desc' => 'Pengisian ke ID game mengalami kendala dari server pusat. Pesanan dijadwalkan pengembalian dana 100% oleh tim admin.'],
        'NEEDS_REVIEW' => ['bg' => 'bg-amber-500/10', 'border' => 'border-amber-500/25', 'text' => 'text-amber-400', 'title' => 'Pesanan Ditinjau Tim Kami', 'desc' => 'Terdapat penyesuaian nominal atau sistem verifikasi keamanan. Tim CS kami akan menghubungi Anda segera.'],
        'EXPIRED', 'CANCELED' => ['bg' => 'bg-red-500/10', 'border' => 'border-red-500/25', 'text' => 'text-red-400', 'title' => 'Pesanan Dibatalkan / Kedaluwarsa', 'desc' => 'Batas waktu pembayaran pesanan telah habis atau dibatalkan.'],
        default => ['bg' => 'bg-brand-500/10', 'border' => 'border-brand-500/25', 'text' => 'text-brand-400', 'title' => 'Menunggu Pembayaran', 'desc' => 'Selesaikan pembayaran sebelum batas waktu berakhir untuk memproses otomatis top up Anda.'],
    };
    ?>
    <div class="mb-8 p-5 rounded-2xl <?= $bannerTheme['bg'] ?> border <?= $bannerTheme['border'] ?> flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-white/5 flex-shrink-0 flex items-center justify-center <?= $bannerTheme['text'] ?>">
            <?php if ($status === 'SUCCESS'): ?>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            <?php elseif (in_array($status, ['PAID', 'PROCESSING'])): ?>
                <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
            <?php else: ?>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            <?php endif; ?>
        </div>
        <div>
            <h2 class="text-base font-bold <?= $bannerTheme['text'] ?>"><?= esc($bannerTheme['title']) ?></h2>
            <p class="text-sm text-text-muted mt-1"><?= esc($bannerTheme['desc']) ?></p>
        </div>
    </div>

    <!-- 2 Column Layout: Details and Payment/Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Order Details & Status Timeline (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Details Card -->
            <div class="bg-surface-card border border-white/10 rounded-2xl p-6 shadow-xl">
                <h3 class="text-base font-bold font-heading uppercase tracking-wider text-white border-b border-white/10 pb-4 mb-5 flex items-center justify-between">
                    <span>Rincian Pembelian</span>
                    <span class="text-xs font-normal normal-case text-text-muted"><?= date('d M Y, H:i', strtotime((string)$order['created_at'])) ?> WIB</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="space-y-1">
                        <span class="text-xs uppercase tracking-wider text-text-muted">Game</span>
                        <p class="text-white font-semibold text-base"><?= esc($order['game_name']) ?></p>
                    </div>

                    <div class="space-y-1">
                        <span class="text-xs uppercase tracking-wider text-text-muted">Item / Nominal</span>
                        <p class="text-brand-400 font-bold text-base"><?= esc($order['product_name']) ?></p>
                    </div>

                    <div class="space-y-1">
                        <span class="text-xs uppercase tracking-wider text-text-muted">User ID Akun</span>
                        <p class="text-white font-mono font-semibold"><?= esc($order['customer_no']) ?></p>
                    </div>

                    <?php if (!empty($order['zone_id'])): ?>
                    <div class="space-y-1">
                        <span class="text-xs uppercase tracking-wider text-text-muted">Server / Zone ID</span>
                        <p class="text-white font-mono font-semibold"><?= esc($order['zone_id']) ?></p>
                    </div>
                    <?php endif; ?>

                    <div class="space-y-1">
                        <span class="text-xs uppercase tracking-wider text-text-muted">Metode Pembayaran</span>
                        <p class="text-white font-semibold uppercase"><?= esc($order['payment_method']) ?></p>
                    </div>

                    <div class="space-y-1">
                        <span class="text-xs uppercase tracking-wider text-text-muted">Kontak Pembeli</span>
                        <p class="text-white font-mono"><?= esc($order['contact']) ?></p>
                    </div>
                </div>

                <!-- Price Breakdown Divider -->
                <div class="border-t border-white/10 mt-6 pt-5 space-y-2 text-sm">
                    <div class="flex justify-between text-text-muted">
                        <span>Harga Nominal</span>
                        <span>Rp <?= number_format((float)$order['sell_price'], 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between text-text-muted">
                        <span>Biaya Layanan</span>
                        <span>Rp <?= number_format((float)$order['fee'], 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between text-white font-bold text-base pt-2 border-t border-white/5">
                        <span>Total Pembayaran</span>
                        <span class="text-brand-400 text-lg font-heading">Rp <?= number_format((float)$order['total'], 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>

            <!-- Status Transition History Timeline -->
            <div class="bg-surface-card border border-white/10 rounded-2xl p-6 shadow-xl">
                <h3 class="text-base font-bold font-heading uppercase tracking-wider text-white border-b border-white/10 pb-4 mb-5">
                    Riwayat Transaksi
                </h3>

                <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-white/10">
                    <?php if (!empty($statusLogs)): ?>
                        <?php foreach ($statusLogs as $log): ?>
                            <div class="relative flex items-start gap-4">
                                <div class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-surface-base border-2 border-brand-500 flex items-center justify-center">
                                    <div class="w-1.5 h-1.5 rounded-full bg-brand-400"></div>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-semibold text-white font-mono"><?= esc($log['new_status']) ?></span>
                                        <span class="text-xs text-text-muted/60">• <?= esc($log['source']) ?></span>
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

        <!-- Right: Payment & Action Card (1 col) -->
        <div class="space-y-6">
            <?php if ($status === 'PENDING_PAYMENT'): ?>
                <div class="bg-surface-card border border-brand-500/30 rounded-2xl p-6 shadow-2xl relative overflow-hidden">
                    <div class="absolute -right-8 -top-8 w-24 h-24 bg-brand-500/10 rounded-full blur-xl pointer-events-none"></div>

                    <h3 class="text-base font-bold font-heading uppercase tracking-wider text-white mb-2">Instruksi Pembayaran</h3>
                    <p class="text-xs text-text-muted mb-5">Total yang harus dibayar tepat hingga 3 digit terakhir:</p>

                    <div class="p-4 rounded-xl bg-surface-base border border-white/10 text-center mb-6">
                        <span class="text-xs uppercase text-text-muted tracking-wider block mb-1">Nominal Transfer</span>
                        <div class="text-2xl font-black font-heading text-brand-400">
                            Rp <?= number_format((float)$order['total'], 0, ',', '.') ?>
                        </div>
                    </div>

                    <?php if (!empty($payment['snap_token'])): ?>
                        <!-- Midtrans Snap Pay Button -->
                        <div class="space-y-3">
                            <a
                                href="<?= esc($payment['snap_redirect_url'] ?? '#') ?>"
                                target="_blank"
                                class="w-full block py-3.5 px-4 bg-brand-500 hover:bg-brand-600 text-white font-bold rounded-xl text-center shadow-lg shadow-brand-500/25 transition-all text-sm uppercase tracking-wider"
                            >
                                Bayar Sekarang
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- Local Testing Simulation Trigger (if Fake gateway) -->
                    <?php if (($payment['gateway'] ?? '') === 'fake'): ?>
                        <div class="mt-6 pt-5 border-t border-white/10 space-y-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-amber-400 block">Simulasi Pengujian Lokal</span>
                            <form action="<?= base_url('webhook/midtrans') ?>" method="post" class="space-y-2" onsubmit="setTimeout(() => window.location.reload(), 800)">
                                <input type="hidden" name="order_id" value="<?= esc($order['invoice_no']) ?>">
                                <input type="hidden" name="status_code" value="200">
                                <input type="hidden" name="gross_amount" value="<?= esc($order['total']) ?>">
                                <input type="hidden" name="transaction_status" value="settlement">
                                <input type="hidden" name="signature_key" value="valid-fake-signature">
                                <button
                                    type="submit"
                                    class="w-full py-2.5 px-3 bg-white/10 hover:bg-white/15 text-white text-xs font-bold rounded-lg border border-white/10 transition-colors"
                                >
                                    Simulasikan Bayar Sukses (Webhook)
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Customer Service Box -->
            <div class="bg-surface-card border border-white/10 rounded-2xl p-6 shadow-xl">
                <h4 class="text-sm font-bold text-white mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Butuh Bantuan Pesanan?</span>
                </h4>
                <p class="text-xs text-text-muted mb-4">
                    Hubungi Customer Service kami bila pengisian belum masuk lebih dari 5 menit setelah pembayaran.
                </p>
                <a
                    href="https://wa.me/6281234567890?text=Halo%20A2%20Topup,%20mohon%20bantuan%20untuk%20pesanan%20invoice%20<?= urlencode($order['invoice_no']) ?>"
                    target="_blank"
                    rel="noopener"
                    class="block w-full py-2.5 px-3 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 border border-emerald-500/20 text-center font-bold text-xs rounded-xl transition-colors"
                >
                    Hubungi CS via WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

