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
            Masukkan nomor invoice pesanan Anda untuk melihat riwayat proses dan status pembayaran terkini.
        </p>
    </div>

    <!-- Search Box -->
    <div class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-8 space-y-6 shadow-card">
        <form action="/order" method="GET" class="space-y-4">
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
                        name="invoice"
                        placeholder="Contoh: INV-202611-XXXXXX"
                        required
                        class="w-full bg-ink-950 border border-white/10 rounded-xl pl-10 pr-4 py-3.5 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all font-mono"
                    >
                </div>
            </div>

            <button
                type="submit"
                class="cut-corner w-full bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-base py-3.5 uppercase shadow-glow-brand transition-all flex items-center justify-center gap-2"
            >
                <span>Cari Pesanan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </button>
        </form>

        <div class="pt-4 border-t border-white/5 text-[11px] text-text-muted leading-relaxed text-center">
            Nomor invoice dikirimkan ke nomor WhatsApp atau email yang Anda masukkan saat checkout. Jika lupa, silakan hubungi <a href="/kontak" class="text-brand-400 hover:underline">Customer Service</a>.
        </div>
    </div>
</div>
<?= $this->endSection() ?>
