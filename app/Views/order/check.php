<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-20">
    <div class="text-center space-y-3 mb-10">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-500/10 text-brand-400 border border-brand-500/20">
            Lacak Transaksi
        </span>
        <h1 class="font-display font-black text-3xl sm:text-4xl text-text-strong uppercase tracking-tight">
            Cek Status Pesanan
        </h1>
        <p class="text-xs sm:text-sm text-text-muted">
            Masukkan nomor invoice pesanan dan nomor kontak Anda untuk melihat riwayat proses dan status terkini secara aman.
        </p>
    </div>

    <!-- Flash Error Message -->
    <?php if (session()->has('error')): ?>
        <div class="mb-6 p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?= esc(session('error')) ?></span>
        </div>
    <?php endif; ?>

    <!-- Search Box -->
    <div class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-8 space-y-6 shadow-card">
        <form action="<?= base_url('order/check') ?>" method="post" class="space-y-5">
            <?= csrf_field() ?>

            <!-- Invoice No Input -->
            <div class="space-y-2">
                <label for="invoice_no" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                    Nomor Invoice <span class="text-brand-400">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-text-muted">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </span>
                    <input
                        type="text"
                        id="invoice_no"
                        name="invoice_no"
                        value="<?= old('invoice_no') ?>"
                        placeholder="Contoh: INV20261103XXXX"
                        required
                        class="w-full bg-ink-950 border border-white/10 rounded-xl pl-10 pr-4 py-3.5 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all font-mono"
                    >
                </div>
            </div>

            <!-- Contact Input (IDOR Protection) -->
            <div class="space-y-2">
                <label for="contact" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                    Nomor WhatsApp / Email Kontak <span class="text-brand-400">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-text-muted">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </span>
                    <input
                        type="text"
                        id="contact"
                        name="contact"
                        value="<?= old('contact') ?>"
                        placeholder="Nomor WhatsApp saat checkout"
                        required
                        class="w-full bg-ink-950 border border-white/10 rounded-xl pl-10 pr-4 py-3.5 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all"
                    >
                </div>
            </div>

            <button
                type="submit"
                class="cut-corner w-full bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-base py-3.5 uppercase shadow-glow-brand transition-all flex items-center justify-center gap-2"
            >
                <span>Lacak Pesanan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </button>
        </form>

        <div class="pt-4 border-t border-white/5 text-[11px] text-text-muted leading-relaxed text-center">
            Nomor invoice dikirimkan ke nomor WhatsApp atau email yang Anda masukkan saat checkout. Jika Anda membutuhkan bantuan, silakan hubungi <a href="/kontak" class="text-brand-400 hover:underline">Customer Service</a>.
        </div>
    </div>
</div>
<?= $this->endSection() ?>
