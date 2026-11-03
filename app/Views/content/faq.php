<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <!-- Header -->
    <div class="text-center space-y-3 mb-12">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-500/10 text-brand-400 border border-brand-500/20">
            Pusat Bantuan
        </span>
        <h1 class="font-display font-black text-3xl sm:text-5xl text-text-strong uppercase tracking-tight">
            Pertanyaan yang Sering Diajukan
        </h1>
        <p class="text-xs sm:text-sm text-text-muted max-w-xl mx-auto">
            Temukan jawaban cepat seputar proses pemesanan, verifikasi pembayaran, dan penanganan kendala top up.
        </p>
    </div>

    <!-- FAQ Accordion Items -->
    <div class="space-y-4">
        <?php foreach ($faqs as $faq): ?>
            <details class="group bg-ink-900 border border-white/5 rounded-2xl p-5 sm:p-6 transition-all [&_summary::-webkit-details-marker]:hidden">
                <summary class="flex items-center justify-between gap-4 cursor-pointer focus:outline-none">
                    <h2 class="font-display font-bold text-base sm:text-lg text-text-strong uppercase tracking-wide group-hover:text-brand-400 transition-colors">
                        <?= esc($faq['question']) ?>
                    </h2>
                    <span class="w-7 h-7 rounded-full bg-white/5 group-hover:bg-brand-500/20 text-brand-400 flex items-center justify-center shrink-0 transition-transform group-open:rotate-180">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </span>
                </summary>
                <div class="pt-4 mt-4 border-t border-white/5 text-xs sm:text-sm text-text-muted leading-relaxed">
                    <?= esc($faq['answer']) ?>
                </div>
            </details>
        <?php endforeach; ?>
    </div>

    <!-- Contact Support Card -->
    <div class="mt-12 bg-ink-900/60 border border-brand-600/30 rounded-3xl p-8 text-center space-y-4">
        <h3 class="font-display font-black text-xl uppercase tracking-wider text-text-strong">
            Masih Mengalami Kendala atau Pertanyaan Lain?
        </h3>
        <p class="text-xs sm:text-sm text-text-muted max-w-md mx-auto">
            Layanan pelanggan kami siap melayani dan membantu keluhan transaksi Anda dengan cepat.
        </p>
        <div class="pt-2">
            <a href="/kontak" class="cut-corner bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-sm px-6 py-3 uppercase shadow-glow-brand transition-all inline-flex items-center gap-2">
                <span>Hubungi CS Kami</span>
                <span>&rarr;</span>
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

