<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <div class="text-center space-y-3 mb-8">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-mono font-bold uppercase tracking-wider bg-brand-500/10 text-brand-400 border border-brand-500/20">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-500 animate-pulse"></span>
            <span>Lacak Transaksi</span>
        </span>
        <h1 class="font-display font-black text-3xl sm:text-4xl text-text-strong uppercase tracking-tight">
            Cek Status Pesanan
        </h1>
        <p class="text-xs sm:text-sm text-text-muted max-w-md mx-auto leading-relaxed">
            Pantau status verifikasi pembayaran dan pengiriman voucher game Anda secara aman dan real-time.
        </p>
    </div>

    <!-- Flash Error Message -->
    <?php if (session()->has('error')): ?>
        <div class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/25 text-rose-400 text-xs sm:text-sm flex items-center gap-3">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?= esc(session('error')) ?></span>
        </div>
    <?php endif; ?>

    <!-- Search Box Card with Corner Accents -->
    <div class="relative bg-ink-900 border border-white/10 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl">
        <div class="absolute -top-2.5 -left-2.5 w-6 h-6 border-t-2 border-l-2 border-brand-500 pointer-events-none"></div>
        <div class="absolute -bottom-2.5 -right-2.5 w-6 h-6 border-b-2 border-r-2 border-brand-500 pointer-events-none"></div>

        <form action="<?= base_url('order/check') ?>" method="post" class="space-y-5">
            <?= csrf_field() ?>

            <!-- Invoice No Input -->
            <div class="space-y-1.5">
                <label for="invoice_no" class="block text-xs font-bold uppercase tracking-wider text-text-strong font-mono">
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
                        autofocus
                        class="w-full bg-ink-950 border border-white/10 rounded-xl pl-10 pr-4 py-3 text-sm text-text-strong placeholder:text-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all font-mono"
                    >
                </div>
            </div>

            <!-- Contact Input (IDOR Protection) -->
            <div class="space-y-1.5">
                <label for="contact" class="block text-xs font-bold uppercase tracking-wider text-text-strong font-mono">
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
                        placeholder="Nomor WhatsApp yang digunakan saat memesan"
                        required
                        class="w-full bg-ink-950 border border-white/10 rounded-xl pl-10 pr-4 py-3 text-sm text-text-strong placeholder:text-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all font-mono"
                    >
                </div>
                <p class="text-xs text-text-muted/70">
                    Verifikasi nomor kontak diperlukan untuk melindungi privasi akun dan transaksi Anda.
                </p>
            </div>

            <?= view('components/button_loading', [
                'text'           => 'Lacak Pesanan',
                'loadingText'    => 'Memeriksa...',
                'type'           => 'submit',
                'initialLoading' => service('request')->getGet('loading') === '1',
                'class'          => 'cut-corner w-full bg-brand-500 hover:bg-brand-600 text-white font-sans font-bold tracking-wider text-base py-3.5 uppercase shadow-glow-brand transition-all flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed',
                'icon'           => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>',
            ]) ?>
        </form>

        <div class="pt-4 border-t border-white/10 text-xs text-text-muted leading-relaxed text-center">
            Nomor invoice dikirimkan ke kontak WhatsApp atau email yang Anda masukkan saat checkout. Jika Anda mengalami kendala atau invoice hilang, silakan hubungi <a href="/kontak" class="text-brand-400 hover:underline">Customer Service</a> kami.
        </div>
    </div>
</div>
<?= $this->endSection() ?>
