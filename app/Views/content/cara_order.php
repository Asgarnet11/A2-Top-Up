<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <!-- Header -->
    <div class="text-center space-y-3 mb-12">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-500/10 text-brand-400 border border-brand-500/20">
            Panduan Lengkap
        </span>
        <h1 class="font-display font-black text-3xl sm:text-5xl text-text-strong uppercase tracking-tight">
            Cara Order Top Up Game
        </h1>
        <p class="text-xs sm:text-sm text-text-muted max-w-xl mx-auto">
            Selesaikan pengisian game favorit Anda hanya dalam 4 langkah mudah tanpa perlu registrasi akun.
        </p>
    </div>

    <!-- 4 Steps -->
    <div class="space-y-6">
        <!-- Step 1 -->
        <div class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-8 flex items-start gap-6">
            <div class="w-12 h-12 rounded-2xl bg-brand-500 text-white font-display font-black text-xl flex items-center justify-center shrink-0 shadow-glow-brand">
                1
            </div>
            <div class="space-y-2">
                <h2 class="font-display font-bold text-xl uppercase tracking-wide text-text-strong">
                    Pilih Game &amp; Masukkan ID Akun
                </h2>
                <p class="text-xs sm:text-sm text-text-muted leading-relaxed">
                    Buka halaman game yang ingin Anda beli. Masukkan User ID dan Server/Zone ID (jika ada) sesuai yang tertera di menu profil game Anda. Pastikan angka tidak tertukar.
                </p>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-8 flex items-start gap-6">
            <div class="w-12 h-12 rounded-2xl bg-brand-500 text-white font-display font-black text-xl flex items-center justify-center shrink-0 shadow-glow-brand">
                2
            </div>
            <div class="space-y-2">
                <h2 class="font-display font-bold text-xl uppercase tracking-wide text-text-strong">
                    Pilih Paket Nominal
                </h2>
                <p class="text-xs sm:text-sm text-text-muted leading-relaxed">
                    Pilih jumlah diamond, koin, atau voucher yang Anda butuhkan. Kami menyediakan harga grosir bersaing dengan diskon event mingguan.
                </p>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-8 flex items-start gap-6">
            <div class="w-12 h-12 rounded-2xl bg-brand-500 text-white font-display font-black text-xl flex items-center justify-center shrink-0 shadow-glow-brand">
                3
            </div>
            <div class="space-y-2">
                <h2 class="font-display font-bold text-xl uppercase tracking-wide text-text-strong">
                    Tentukan Metode Pembayaran &amp; Kontak
                </h2>
                <p class="text-xs sm:text-sm text-text-muted leading-relaxed">
                    Pilih saluran bayar favorit Anda (QRIS untuk semua e-wallet, atau Virtual Account bank BCA, Mandiri, BNI, BRI). Masukkan nomor WhatsApp atau email untuk menerima bukti invoice dan nomor serial.
                </p>
            </div>
        </div>

        <!-- Step 4 -->
        <div class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-8 flex items-start gap-6">
            <div class="w-12 h-12 rounded-2xl bg-brand-500 text-white font-display font-black text-xl flex items-center justify-center shrink-0 shadow-glow-brand">
                4
            </div>
            <div class="space-y-2">
                <h2 class="font-display font-bold text-xl uppercase tracking-wide text-text-strong">
                    Bayar &amp; Pesanan Selesai Otomatis
                </h2>
                <p class="text-xs sm:text-sm text-text-muted leading-relaxed">
                    Lakukan pembayaran sesuai nominal persis yang tertera. Dalam waktu 10 hingga 60 detik setelah pembayaran terverifikasi, item game akan langsung bertambah di dalam akun game Anda secara otomatis.
                </p>
            </div>
        </div>
    </div>

    <!-- CTA Box -->
    <div class="mt-12 text-center pt-8 border-t border-white/5">
        <a href="/game" class="cut-corner bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-base px-8 py-3.5 uppercase shadow-glow-brand transition-all inline-flex items-center gap-2">
            <span>Mulai Top Up Sekarang</span>
            <span>&rarr;</span>
        </a>
    </div>
</div>
<?= $this->endSection() ?>

