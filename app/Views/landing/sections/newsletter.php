<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="relative overflow-hidden bg-ink-900 border border-brand-600/30 rounded-2xl p-6 sm:p-8">
        <!-- Background Glow -->
        <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-brand-600/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <!-- Left Info -->
            <div class="lg:col-span-6 space-y-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    <span class="font-sans font-bold uppercase tracking-wider text-xs text-brand-400">
                        Notifikasi Promo &amp; Diskon
                    </span>
                </div>
                <h2 class="font-display font-black text-xl sm:text-2xl text-text-strong uppercase tracking-tight">
                    DAPATKAN INFO FLASH SALE &amp; VOUCHER
                </h2>
                <p class="text-xs text-text-muted leading-relaxed">
                    Daftarkan alamat email Anda untuk menerima info event promo mingguan dan penawaran harga spesial.
                </p>
            </div>

            <!-- Right Form -->
            <div class="lg:col-span-6">
                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Terima kasih! Alamat email Anda telah terdaftar.');" class="flex flex-col sm:flex-row gap-2.5">
                    <?= csrf_field() ?>
                    <input
                        type="email"
                        required
                        placeholder="Masukkan alamat email aktif..."
                        class="flex-1 bg-ink-950 border border-white/15 rounded-xl px-4 py-3 text-xs sm:text-sm text-text-strong placeholder:text-text-muted focus:outline-none focus:border-brand-500 transition-colors"
                    >
                    <?= view('components/button_loading', [
                        'text'        => 'Langganan',
                        'loadingText' => 'Memproses...',
                        'type'        => 'submit',
                        'class'       => 'cut-corner bg-brand-500 hover:bg-brand-600 text-white font-sans font-bold tracking-wider text-xs sm:text-sm px-6 py-3 uppercase shadow-glow-brand transition-all shrink-0 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-1.5',
                        'icon'        => '<span aria-hidden="true">&rarr;</span>',
                    ]) ?>
                </form>
                <p class="text-xs text-text-muted mt-1.5 font-mono">
                    Bebas berhenti berlangganan kapan saja. Privasi email Anda terjamin 100%.
                </p>
            </div>
        </div>
    </div>
</section>
