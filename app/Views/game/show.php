<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" x-data="topupForm()">
    <?php if (session()->has('error')): ?>
        <div class="mb-6 p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?= esc(session('error')) ?></span>
        </div>
    <?php endif; ?>

    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 mb-8 text-xs text-text-muted">
        <a href="/" class="hover:text-brand-400 transition-colors">Beranda</a>
        <span>/</span>
        <a href="/game" class="hover:text-brand-400 transition-colors">Daftar Game</a>
        <span>/</span>
        <span class="text-text-strong font-semibold"><?= esc($game['name']) ?></span>
    </div>

    <!-- Game Banner / Header Info -->
    <div class="relative overflow-hidden bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-8 mb-10">
        <div class="absolute -right-16 -top-16 w-80 h-80 bg-brand-600/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center gap-6">
            <?php $gameImage = $game['image'] ?? $game['icon'] ?? null; ?>
            <?php if (! empty($gameImage)): ?>
                <img src="<?= esc($gameImage) ?>" alt="<?= esc($game['name']) ?>" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover bg-ink-800 border border-brand-500/40 p-1 shrink-0 shadow-card">
            <?php else: ?>
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-ink-800 border border-brand-500/40 p-2 shrink-0 flex items-center justify-center shadow-card">
                    <span class="font-display font-black text-2xl text-brand-400 uppercase tracking-wider text-center">
                        <?= esc(substr($game['name'], 0, 3)) ?>
                    </span>
                </div>
            <?php endif; ?>

            <div class="space-y-1.5 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-brand-500 text-white">
                        <?= esc($game['category']) ?>
                    </span>
                    <span class="text-xs font-semibold text-text-muted">
                        <?= esc($game['publisher'] ?? 'Official') ?>
                    </span>
                </div>
                <h1 class="font-display font-black text-2xl sm:text-4xl text-text-strong uppercase tracking-tight">
                    Top Up <?= esc($game['name']) ?>
                </h1>
                <p class="text-xs sm:text-sm text-text-muted max-w-2xl leading-relaxed">
                    <?= esc($game['instructions'] ?? 'Masukkan akun dengan benar. Proses otomatis 10 - 60 detik langsung masuk ke akun Anda.') ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Main Layout Grid: Steps (Left) + Sticky Summary (Right) -->
    <form id="topup-form" action="<?= base_url('order') ?>" method="post" @submit="handleSubmit" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <?= csrf_field() ?>
        <input type="hidden" name="game_id" value="<?= (int) $game['id'] ?>">
        <input type="hidden" name="product_id" :value="selectedProductId">
        <input type="hidden" name="payment_method" :value="selectedPaymentCode">
        <input type="hidden" name="idempotency_key" :value="idempotencyKey">

        <!-- Left Column: 4 Form Steps -->
        <div class="lg:col-span-8 space-y-8">

            <!-- LANGKAH 1: Masukkan Data Akun Game -->
            <section class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-8 space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-white/5">
                    <div class="w-8 h-8 rounded-full bg-brand-500 text-white font-display font-bold flex items-center justify-center text-sm shadow">
                        1
                    </div>
                    <h2 class="font-display font-black text-xl uppercase tracking-wider text-text-strong">
                        Masukkan Data Akun
                    </h2>
                </div>

                <div class="grid grid-cols-1 <?= $game['has_zone'] ? 'sm:grid-cols-2' : '' ?> gap-4 sm:gap-6">
                    <!-- User ID Input -->
                    <div class="space-y-2">
                        <label for="customer_no" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                            <?= esc($game['user_id_label'] ?? 'User ID') ?> <span class="text-brand-400">*</span>
                        </label>
                        <input
                            type="text"
                            id="customer_no"
                            name="customer_no"
                            x-model="customerNo"
                            @input="validateUserId"
                            placeholder="Contoh: 12345678"
                            required
                            class="w-full bg-ink-950 border rounded-xl px-4 py-3.5 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all"
                            :class="userIdError ? 'border-danger focus:ring-danger' : 'border-white/10'"
                        >
                        <!-- Inline Validation Error -->
                        <p x-show="userIdError" x-text="userIdError" class="text-xs text-danger font-medium" style="display: none;"></p>
                    </div>

                    <!-- Server / Zone ID Input (Conditional) -->
                    <?php if ($game['has_zone']): ?>
                        <div class="space-y-2">
                            <label for="zone_id" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                                <?= esc($game['zone_label'] ?? 'Server / Zone ID') ?> <span class="text-brand-400">*</span>
                            </label>
                            <input
                                type="text"
                                id="zone_id"
                                name="zone_id"
                                x-model="zoneId"
                                placeholder="Contoh: 1234"
                                required
                                class="w-full bg-ink-950 border border-white/10 rounded-xl px-4 py-3.5 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all"
                            >
                        </div>
                    <?php endif; ?>
                </div>

                <div class="rounded-xl bg-ink-950/70 border border-white/5 p-3.5 flex items-start gap-3 text-xs text-text-muted">
                    <svg class="w-4 h-4 text-brand-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Untuk menemukan ID Anda, buka menu profil di dalam game. Contoh petunjuk: <strong><?= esc($game['instructions'] ?? '') ?></strong></span>
                </div>
            </section>

            <!-- LANGKAH 2: Pilih Nominal Top Up -->
            <section class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-8 space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-white/5">
                    <div class="w-8 h-8 rounded-full bg-brand-500 text-white font-display font-bold flex items-center justify-center text-sm shadow">
                        2
                    </div>
                    <div>
                        <h2 class="font-display font-black text-xl uppercase tracking-wider text-text-strong">
                            Pilih Nominal
                        </h2>
                        <p class="text-xs text-text-muted">Pilih paket diamond atau voucher yang diinginkan</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                    <?php foreach ($products as $product): ?>
                        <button
                            type="button"
                            @click="selectProduct(<?= (int) $product['id'] ?>, '<?= esc($product['name']) ?>', <?= (float) $product['sell_price'] ?>)"
                            class="relative text-left p-4 rounded-2xl border transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-brand-400"
                            :class="selectedProductId === <?= (int) $product['id'] ?> ? 'bg-ink-950 border-brand-500 shadow-glow-brand ring-1 ring-brand-500' : 'bg-ink-950/60 border-white/5 hover:border-white/20 hover:bg-ink-950'"
                        >
                            <?php if (!empty($product['badge'])): ?>
                                <span class="absolute -top-2.5 right-3 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-brand-500 text-white shadow">
                                    <?= esc($product['badge']) ?>
                                </span>
                            <?php endif; ?>

                            <div class="space-y-1.5">
                                <h3 class="font-display font-bold text-sm sm:text-base text-text-strong uppercase tracking-tight">
                                    <?= esc($product['name']) ?>
                                </h3>
                                <div class="font-sans font-bold text-sm sm:text-base text-brand-400">
                                    Rp <?= number_format((float) $product['sell_price'], 0, ',', '.') ?>
                                </div>
                            </div>
                        </button>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- LANGKAH 3: Pilih Metode Pembayaran -->
            <section class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-8 space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-white/5">
                    <div class="w-8 h-8 rounded-full bg-brand-500 text-white font-display font-bold flex items-center justify-center text-sm shadow">
                        3
                    </div>
                    <div>
                        <h2 class="font-display font-black text-xl uppercase tracking-wider text-text-strong">
                            Pilih Metode Pembayaran
                        </h2>
                        <p class="text-xs text-text-muted">Konfirmasi otomatis 24 jam via Midtrans</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <?php foreach ($paymentMethods as $group): ?>
                        <div class="space-y-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-brand-400 block">
                                <?= esc($group['group']) ?>
                            </span>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <?php foreach ($group['methods'] as $m): ?>
                                    <button
                                        type="button"
                                        @click="selectPayment('<?= esc($m['code']) ?>', '<?= esc($m['name']) ?>', '<?= esc($m['fee_type']) ?>', <?= (float) $m['fee_rate'] ?>, <?= (float) $m['min_fee'] ?>)"
                                        class="flex items-center justify-between p-3.5 rounded-2xl border text-left transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-brand-400"
                                        :class="selectedPaymentCode === '<?= esc($m['code']) ?>' ? 'bg-ink-950 border-brand-500 shadow-glow-brand ring-1 ring-brand-500' : 'bg-ink-950/60 border-white/5 hover:border-white/20 hover:bg-ink-950'"
                                    >
                                        <div class="space-y-0.5">
                                            <div class="font-display font-bold text-xs sm:text-sm text-text-strong uppercase tracking-wide">
                                                <?= esc($m['name']) ?>
                                            </div>
                                            <div class="text-[11px] text-text-muted">
                                                Biaya: <?= $m['fee_type'] === 'percentage' ? ($m['fee_rate'] * 100) . '%' : 'Rp ' . number_format($m['fee_rate'], 0, ',', '.') ?>
                                            </div>
                                        </div>

                                        <?php if (!empty($m['badge'])): ?>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-white/5 border border-white/10 text-text-muted">
                                                <?= esc($m['badge']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- LANGKAH 4: Kontak Bukti Pembayaran -->
            <section class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-8 space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-white/5">
                    <div class="w-8 h-8 rounded-full bg-brand-500 text-white font-display font-bold flex items-center justify-center text-sm shadow">
                        4
                    </div>
                    <div>
                        <h2 class="font-display font-black text-xl uppercase tracking-wider text-text-strong">
                            Nomor Kontak
                        </h2>
                        <p class="text-xs text-text-muted">Untuk bukti transaksi dan notifikasi status pesanan</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="space-y-2">
                        <label for="contact" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                            Nomor WhatsApp atau Email Aktif <span class="text-brand-400">*</span>
                        </label>
                        <input
                            type="text"
                            id="contact"
                            name="contact"
                            x-model="contact"
                            placeholder="Contoh: 081234567890 atau email@domain.com"
                            required
                            class="w-full bg-ink-950 border border-white/10 rounded-xl px-4 py-3.5 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all"
                        >
                    </div>
                    <p class="text-[11px] text-text-muted">
                        Invoice dan status transaksi akan dikirimkan secara otomatis ke kontak ini.
                    </p>
                </div>
            </section>
        </div>

        <!-- Right Column: LANGKAH 5 Sticky Ringkasan Pesanan -->
        <div class="lg:col-span-4 sticky top-24 space-y-4">
            <div class="bg-ink-900 border border-white/10 rounded-3xl p-6 space-y-5 shadow-card">
                <div class="flex items-center gap-3 pb-4 border-b border-white/5">
                    <div class="w-7 h-7 rounded-full bg-brand-500 text-white font-display font-bold flex items-center justify-center text-xs shadow">
                        5
                    </div>
                    <h3 class="font-display font-black text-lg uppercase tracking-wider text-text-strong">
                        Ringkasan Pesanan
                    </h3>
                </div>

                <div class="space-y-3 text-xs">
                    <!-- Game Info -->
                    <div class="flex justify-between py-1 border-b border-white/5">
                        <span class="text-text-muted">Game</span>
                        <span class="font-bold text-text-strong"><?= esc($game['name']) ?></span>
                    </div>

                    <!-- User ID -->
                    <div class="flex justify-between py-1 border-b border-white/5">
                        <span class="text-text-muted">ID Akun</span>
                        <span class="font-bold text-text-strong" x-text="customerNo ? customerNo + (zoneId ? ' (' + zoneId + ')' : '') : '-'">-</span>
                    </div>

                    <!-- Selected Product Item -->
                    <div class="flex justify-between py-1 border-b border-white/5">
                        <span class="text-text-muted">Item Nominal</span>
                        <span class="font-bold text-text-strong text-right" x-text="selectedProductName || 'Belum dipilih'">Belum dipilih</span>
                    </div>

                    <!-- Price -->
                    <div class="flex justify-between py-1">
                        <span class="text-text-muted">Harga Produk</span>
                        <span class="font-semibold text-text-strong" x-text="formatRupiah(selectedProductPrice)">Rp 0</span>
                    </div>

                    <!-- Fee -->
                    <div class="flex justify-between py-1">
                        <span class="text-text-muted">Biaya Pembayaran</span>
                        <span class="font-semibold text-text-strong" x-text="formatRupiah(paymentFee)">Rp 0</span>
                    </div>

                    <!-- Total -->
                    <div class="pt-3 border-t border-brand-500/30 flex justify-between items-baseline">
                        <span class="font-display font-bold uppercase text-sm text-text-strong">Total Bayar</span>
                        <span class="font-display font-black text-2xl text-brand-400" x-text="formatRupiah(totalAmount)">Rp 0</span>
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="!isFormValid || isSubmitting"
                    class="cut-corner w-full bg-brand-500 hover:bg-brand-600 disabled:opacity-40 disabled:cursor-not-allowed text-white font-display font-bold tracking-wider text-base py-3.5 uppercase shadow-glow-brand transition-all flex items-center justify-center gap-2"
                >
                    <span x-text="isSubmitting ? 'Memproses Pesanan...' : 'Bayar Sekarang'">Bayar Sekarang</span>
                    <svg x-show="!isSubmitting" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                    <svg x-show="isSubmitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </button>

                <p class="text-[11px] text-center text-text-muted">
                    Dengan mengeklik Bayar Sekarang, Anda menyetujui <a href="/syarat" class="text-brand-400 underline hover:text-brand-300">Syarat &amp; Ketentuan</a> kami.
                </p>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Alpine.js for lightweight client interactivity -->
<script src="/assets/js/alpine.min.js" defer></script>
<script {csp-script-nonce}>
document.addEventListener('alpine:init', () => {
    Alpine.data('topupForm', () => ({
        customerNo: new URLSearchParams(window.location.search).get('user_id') || '',
        zoneId: new URLSearchParams(window.location.search).get('zone_id') || '',
        selectedProductId: null,
        selectedProductName: '',
        selectedProductPrice: 0,
        selectedPaymentCode: 'qris',
        selectedPaymentName: 'QRIS',
        paymentFeeType: 'percentage',
        paymentFeeRate: 0.007,
        paymentMinFee: 0,
        contact: '',
        userIdError: '',
        idempotencyKey: 'IDEM-' + Date.now() + '-' + Math.random().toString(36).substring(2, 9),
        isSubmitting: false,
        regexPattern: <?= json_encode($game['rules_regex'] ?? '') ?>,

        init() {
            // Default first product if available
            <?php if (!empty($products[0])): ?>
                this.selectProduct(<?= (int) $products[0]['id'] ?>, '<?= esc($products[0]['name']) ?>', <?= (float) $products[0]['sell_price'] ?>);
            <?php endif; ?>
        },

        validateUserId() {
            if (!this.regexPattern || this.customerNo.trim() === '') {
                this.userIdError = '';
                return true;
            }
            try {
                const regex = new RegExp(this.regexPattern);
                if (!regex.test(this.customerNo.trim())) {
                    this.userIdError = 'Format ID tidak sesuai. Harap periksa kembali.';
                    return false;
                }
            } catch (e) {
                // Ignore regex parse errors
            }
            this.userIdError = '';
            return true;
        },

        selectProduct(id, name, price) {
            this.selectedProductId = id;
            this.selectedProductName = name;
            this.selectedProductPrice = price;
        },

        selectPayment(code, name, feeType, feeRate, minFee) {
            this.selectedPaymentCode = code;
            this.selectedPaymentName = name;
            this.paymentFeeType = feeType;
            this.paymentFeeRate = feeRate;
            this.paymentMinFee = minFee;
        },

        get paymentFee() {
            if (this.selectedProductPrice <= 0) return 0;
            if (this.paymentFeeType === 'fixed') {
                return this.paymentFeeRate;
            }
            const calculated = Math.round(this.selectedProductPrice * this.paymentFeeRate);
            return Math.max(calculated, this.paymentMinFee);
        },

        get totalAmount() {
            if (this.selectedProductPrice <= 0) return 0;
            return this.selectedProductPrice + this.paymentFee;
        },

        get isFormValid() {
            return this.customerNo.trim() !== '' &&
                !this.userIdError &&
                this.selectedProductId !== null &&
                this.selectedPaymentCode !== '' &&
                this.contact.trim() !== '';
        },

        formatRupiah(num) {
            return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        },

        handleSubmit(e) {
            if (!this.validateUserId()) {
                e.preventDefault();
                alert('Silakan periksa kembali format ID akun Anda.');
                return;
            }
            if (!this.isFormValid) {
                e.preventDefault();
                alert('Mohon lengkapi seluruh langkah formulir sebelum melanjutkan.');
                return;
            }
            this.isSubmitting = true;
        }
    }));
});
</script>
<?= $this->endSection() ?>
