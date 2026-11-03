<section id="lacak" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 lg:py-16 border-t border-white/5">
    <div class="relative bg-ink-900 border border-brand-500/40 rounded-3xl p-6 sm:p-10 shadow-2xl overflow-hidden backdrop-blur-md">
        <!-- Red Corner Brackets -->
        <div class="absolute top-0 left-0 w-4 h-4 border-t-2 border-l-2 border-brand-500"></div>
        <div class="absolute top-0 right-0 w-4 h-4 border-t-2 border-r-2 border-brand-500"></div>
        <div class="absolute bottom-0 left-0 w-4 h-4 border-b-2 border-l-2 border-brand-500"></div>
        <div class="absolute bottom-0 right-0 w-4 h-4 border-b-2 border-r-2 border-brand-500"></div>

        <!-- Section Header -->
        <div class="text-center max-w-xl mx-auto mb-8">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-500/10 border border-brand-500/30 mb-2">
                <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                <span class="font-display font-bold uppercase tracking-widest text-[11px] text-brand-400">
                    Status Real-Time
                </span>
            </div>
            <h2 class="font-display font-black text-2xl sm:text-3xl text-text-strong uppercase tracking-tight">
                LACAK PESANAN ANDA
            </h2>
            <p class="text-xs sm:text-sm text-text-muted mt-1.5 leading-relaxed">
                Ketik nomor invoice dan nomor WhatsApp yang digunakan saat pemesanan untuk melihat status pengiriman item.
            </p>
        </div>

        <!-- Form Lacak -->
        <form action="/order/check" method="POST" class="space-y-4 max-w-2xl mx-auto">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">
                        Nomor Invoice
                    </label>
                    <input
                        type="text"
                        name="invoice_no"
                        required
                        placeholder="Contoh: INV20261103..."
                        class="w-full px-4 py-3 bg-ink-950 border border-white/15 rounded-xl text-xs sm:text-sm text-text-strong placeholder:text-text-muted/50 focus:outline-none focus:border-brand-500 font-mono focus:ring-1 focus:ring-brand-500 transition-colors"
                    >
                </div>
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">
                        Nomor WhatsApp / Kontak
                    </label>
                    <input
                        type="text"
                        name="contact"
                        required
                        placeholder="Contoh: 081234567890"
                        class="w-full px-4 py-3 bg-ink-950 border border-white/15 rounded-xl text-xs sm:text-sm text-text-strong placeholder:text-text-muted/50 focus:outline-none focus:border-brand-500 font-mono focus:ring-1 focus:ring-brand-500 transition-colors"
                    >
                </div>
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="cut-corner bg-brand-500 hover:bg-brand-600 text-white font-display font-bold uppercase tracking-wider text-xs sm:text-sm py-3.5 w-full shadow-glow-brand transition-all flex items-center justify-center gap-2 cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span>Periksa Status Transaksi</span>
                </button>
            </div>
        </form>

        <p class="text-[11px] text-text-muted/70 text-center mt-4 font-mono">
            Sistem memverifikasi status pembayaran dan pengiriman secara otomatis setiap 5 detik.
        </p>
    </div>
</section>

