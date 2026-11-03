<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="space-y-4 mb-10 pb-6 border-b border-white/5">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/5 text-brand-400 border border-white/10">
            Legalitas Layanan
        </span>
        <h1 class="font-display font-black text-3xl sm:text-5xl text-text-strong uppercase tracking-tight">
            Syarat dan Ketentuan
        </h1>
        <p class="text-xs sm:text-sm text-text-muted">
            Terakhir diperbarui: <?= date('d F Y') ?>
        </p>
    </div>

    <div class="space-y-8 text-xs sm:text-sm text-text-body leading-relaxed bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-10">
        <section class="space-y-3">
            <h2 class="font-display font-bold text-lg uppercase tracking-wide text-text-strong text-brand-400">
                1. Ketentuan Umum
            </h2>
            <p>
                Dengan mengakses dan menggunakan layanan <?= esc(config('App')->siteName) ?>, Anda menyetujui untuk terikat oleh syarat dan ketentuan yang berlaku. Layanan ini menyediakan jasa pengisian voucher dan saldo virtual untuk game dan aplikasi digital secara resmi dan otomatis.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="font-display font-bold text-lg uppercase tracking-wide text-text-strong text-brand-400">
                2. Tanggung Jawab Data Akun
            </h2>
            <p>
                Pengguna bertanggung jawab penuh atas kebenaran data akun yang dimasukkan, termasuk User ID, Server ID, atau Zone ID. Sistem kami memproses transaksi secara otomatis segera setelah pembayaran terverifikasi. Kami tidak bertanggung jawab dan tidak dapat membatalkan pesanan yang salah kirim akibat kesalahan input oleh pengguna.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="font-display font-bold text-lg uppercase tracking-wide text-text-strong text-brand-400">
                3. Pembayaran dan Batas Waktu
            </h2>
            <p>
                Setiap pembuatan pesanan memiliki batas waktu pembayaran (default 30-60 menit). Apabila pembayaran dilakukan melewati batas waktu tersebut, pesanan otomatis berstatus kedaluwarsa (EXPIRED). Jika dana terlanjur terpotong pada pesanan kedaluwarsa, pengguna wajib menghubungi layanan pelanggan dengan melampirkan bukti transfer sah.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="font-display font-bold text-lg uppercase tracking-wide text-text-strong text-brand-400">
                4. Kebijakan Pengembalian Dana (Refund)
            </h2>
            <p>
                Refund hanya berlaku apabila produk yang dipesan mengalami kegagalan permanen dari sisi provider resmi dan tidak dapat dipulihkan dalam batas waktu SLA (1x24 jam). Refund akan dikembalikan ke metode pembayaran asal atau melalui kesepakatan tertulis dengan admin resmi.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="font-display font-bold text-lg uppercase tracking-wide text-text-strong text-brand-400">
                5. Batasan Tanggung Jawab
            </h2>
            <p>
                <?= esc(config('App')->siteName) ?> bukan bagian resmi dari publisher game yang terdaftar. Seluruh merek dagang, nama, dan logo game adalah hak milik mutlak publisher masing-masing dan hanya digunakan untuk tujuan identifikasi produk dagang.
            </p>
        </section>
    </div>
</div>
<?= $this->endSection() ?>

