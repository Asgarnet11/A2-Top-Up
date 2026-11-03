<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="space-y-4 mb-10 pb-6 border-b border-white/5">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/5 text-brand-400 border border-white/10">
            Perlindungan Data
        </span>
        <h1 class="font-display font-black text-3xl sm:text-5xl text-text-strong uppercase tracking-tight">
            Kebijakan Privasi
        </h1>
        <p class="text-xs sm:text-sm text-text-muted">
            Terakhir diperbarui: <?= date('d F Y') ?>
        </p>
    </div>

    <div class="space-y-8 text-xs sm:text-sm text-text-body leading-relaxed bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-10">
        <section class="space-y-3">
            <h2 class="font-display font-bold text-lg uppercase tracking-wide text-text-strong text-brand-400">
                1. Data yang Kami Kumpulkan
            </h2>
            <p>
                Kami menerapkan prinsip pengumpulan data seminimal mungkin untuk menunjang transaksi Anda, meliputi:
            </p>
            <ul class="list-disc pl-5 space-y-1 text-text-muted">
                <li>User ID dan Server/Zone ID game untuk pengiriman produk.</li>
                <li>Nomor WhatsApp atau alamat email untuk pengiriman notifikasi invoice dan serial voucher.</li>
                <li>Data teknis transaksi (alamat IP, tanggal pemesanan, dan metode pembayaran).</li>
            </ul>
        </section>

        <section class="space-y-3">
            <h2 class="font-display font-bold text-lg uppercase tracking-wide text-text-strong text-brand-400">
                2. Data Pembayaran yang Aman
            </h2>
            <p>
                Kami <strong>tidak pernah menyimpan</strong> data kartu kredit, PIN, atau kata sandi perbankan Anda di server kami. Seluruh proses pembayaran disalurkan langsung melalui payment gateway berlisensi resmi Bank Indonesia dengan standar enkripsi PCI-DSS.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="font-display font-bold text-lg uppercase tracking-wide text-text-strong text-brand-400">
                3. Penggunaan Informasi
            </h2>
            <p>
                Informasi yang dikumpulkan hanya digunakan untuk:
            </p>
            <ul class="list-disc pl-5 space-y-1 text-text-muted">
                <li>Memvalidasi dan mengirimkan item top up ke akun game yang dituju.</li>
                <li>Mengirimkan tanda terima pembayaran dan status penanganan pesanan.</li>
                <li>Mencegah aktivitas mencurigakan, penipuan, atau transaksi ganda.</li>
            </ul>
        </section>

        <section class="space-y-3">
            <h2 class="font-display font-bold text-lg uppercase tracking-wide text-text-strong text-brand-400">
                4. Keamanan dan Perlindungan Data
            </h2>
            <p>
                Kami menerapkan standar pengamanan tingkat lanjut, termasuk enkripsi SSL/TLS 256-bit, pembatasan akses database, serta penyembunyian (masking) nomor kontak pada tampilan log sistem untuk mencegah akses tanpa hak.
            </p>
        </section>
    </div>
</div>
<?= $this->endSection() ?>

