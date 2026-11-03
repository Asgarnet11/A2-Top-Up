<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="relative overflow-hidden bg-ink-900 border border-brand-600/30 rounded-3xl p-8 sm:p-12">
        <!-- Background Glow -->
        <div class="absolute -right-10 -bottom-10 w-80 h-80 bg-brand-600/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Left Info -->
            <div class="lg:col-span-6 space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-brand-500/20 border border-brand-500/40 flex items-center justify-center text-brand-400 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <span class="font-display font-bold uppercase tracking-wider text-sm text-brand-400">
                        Notifikasi Promo Eksklusif
                    </span>
                </div>

                <h2 class="font-display font-black text-2xl sm:text-3xl text-text-strong uppercase tracking-tight">
                    JANGAN LEWATKAN FLASH SALE &amp; DISKON
                </h2>
                <p class="text-xs sm:text-sm text-text-muted leading-relaxed">
                    Daftarkan alamat email Anda untuk mendapatkan kode voucher diskon dan pemberitahuan harga promo setiap minggu.
                </p>
            </div>

            <!-- Right Form -->
            <div class="lg:col-span-6">
                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Terima kasih! Anda telah terdaftar.');" class="flex flex-col sm:flex-row gap-3">
                    <?= csrf_field() ?>
                    <input
                        type="email"
                        required
                        placeholder="Masukkan alamat email aktif..."
                        class="flex-1 bg-ink-950 border border-white/10 rounded-xl px-4 py-3.5 text-xs sm:text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent transition-all"
                    >
                    <button type="submit" class="cut-corner bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-sm sm:text-base px-6 py-3.5 uppercase shadow-glow-brand transition-all shrink-0">
                        Berlangganan &rarr;
                    </button>
                </form>
                <p class="text-[11px] text-text-muted/60 mt-2">
                    Kami menghormati privasi Anda. Bebas berhenti berlangganan kapan saja tanpa syarat.
                </p>
            </div>
        </div>
    </div>
</section>

