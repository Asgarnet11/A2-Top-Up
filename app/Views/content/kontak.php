<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="text-center space-y-3 mb-12">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-500/10 text-brand-400 border border-brand-500/20">
            Dukungan Pengguna
        </span>
        <h1 class="font-display font-black text-3xl sm:text-5xl text-text-strong uppercase tracking-tight">
            Hubungi Layanan Pelanggan
        </h1>
        <p class="text-xs sm:text-sm text-text-muted max-w-xl mx-auto">
            Tim kami siap membantu menyelesaikan kendala transaksi, verifikasi pembayaran, atau konsultasi produk.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
        <!-- Contact Channel Cards -->
        <div class="space-y-4">
            <div class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-7 space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-brand-500/20 text-brand-400 border border-brand-500/40 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="font-display font-bold text-lg uppercase text-text-strong">WhatsApp Resmi</h2>
                    <p class="text-xs text-text-muted mt-1 leading-relaxed">
                        Respon cepat untuk klaim kendala invoice dan bantuan verifikasi manual.
                    </p>
                </div>
                <div class="pt-2">
                    <a href="https://wa.me/6281200000000" target="_blank" rel="noopener noreferrer" class="cut-corner bg-brand-500 hover:bg-brand-600 text-white font-display font-bold text-xs uppercase px-5 py-2.5 inline-flex items-center gap-2 shadow-glow-brand">
                        <span>Chat WhatsApp</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-7 space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-white/5 text-text-strong border border-white/10 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="font-display font-bold text-lg uppercase text-text-strong">Email Bantuan</h2>
                    <p class="text-xs text-text-muted mt-1 leading-relaxed">
                        Kirimkan pertanyaan resmi, kerja sama bisnis, atau laporan kendala sistem.
                    </p>
                </div>
                <div class="pt-2">
                    <a href="mailto:support@a2topup.com" class="text-xs font-bold text-brand-400 hover:text-brand-300">
                        support@a2topup.com
                    </a>
                </div>
            </div>
        </div>

        <!-- Working Hours & Incident Advice -->
        <div class="bg-ink-900 border border-white/5 rounded-3xl p-6 sm:p-8 space-y-6">
            <h2 class="font-display font-black text-xl uppercase tracking-wider text-text-strong pb-3 border-b border-white/5">
                Jam Operasional
            </h2>

            <div class="space-y-4 text-xs sm:text-sm">
                <div class="flex justify-between py-2 border-b border-white/5">
                    <span class="text-text-muted">Sistem Transaksi Otomatis</span>
                    <span class="font-bold text-ok">24 Jam Nonstop</span>
                </div>
                <div class="flex justify-between py-2 border-b border-white/5">
                    <span class="text-text-muted">Customer Service Chat</span>
                    <span class="font-semibold text-text-strong">08:00 - 23:00 WIB</span>
                </div>
                <div class="flex justify-between py-2 border-b border-white/5">
                    <span class="text-text-muted">Hari Operasional</span>
                    <span class="font-semibold text-text-strong">Setiap Hari (Senin - Minggu)</span>
                </div>
            </div>

            <div class="bg-ink-950 p-4 rounded-2xl border border-white/5 space-y-2 text-xs text-text-muted">
                <div class="font-bold text-text-strong flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    <span>Tips Pelaporan Kendala</span>
                </div>
                <p>
                    Saat menghubungi tim kami mengenai transaksi, harap selalu sertakan <strong>Nomor Invoice</strong> dan <strong>Bukti Transfer</strong> agar penelusuran status dapat diselesaikan secara instan.
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

