<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-20">
    <div class="relative bg-ink-900 border border-white/10 rounded-3xl p-6 sm:p-12 text-center shadow-2xl overflow-hidden space-y-6">
        <!-- Corner Accents -->
        <div class="absolute top-0 right-0 w-4 h-4 border-t-2 border-r-2 border-brand-500 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-4 h-4 border-b-2 border-l-2 border-brand-500 pointer-events-none"></div>

        <!-- Neutral Icon -->
        <div class="w-16 h-16 rounded-2xl bg-brand-500/10 border border-brand-500/25 text-brand-400 mx-auto flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>

        <div class="space-y-2 max-w-md mx-auto">
            <h1 class="font-display font-black text-2xl sm:text-4xl text-text-strong uppercase tracking-tight">
                Terjadi Kendala Sistem
            </h1>
            <p class="font-sans text-xs sm:text-sm text-text-muted leading-relaxed">
                Mohon maaf, sistem kami sedang mengalami kendala sementara saat memproses permintaan Anda. Tim operasional kami telah menerima laporan ini dan sedang menanganinya.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 justify-center pt-2">
            <button
                type="button"
                onclick="window.location.reload()"
                class="cut-corner px-6 py-3.5 bg-brand-500 hover:bg-brand-600 text-white font-sans font-bold text-xs uppercase tracking-wider shadow-glow-brand transition-all cursor-pointer"
            >
                Coba Muat Ulang
            </button>
            <a
                href="/kontak"
                class="px-6 py-3.5 rounded-xl border border-white/15 bg-white/5 hover:bg-white/10 text-white font-sans font-semibold text-xs transition-colors"
            >
                Hubungi Customer Service
            </a>
            <a
                href="/"
                class="px-5 py-3.5 rounded-xl border border-white/10 text-text-muted hover:text-white text-xs font-semibold transition-colors"
            >
                Beranda
            </a>
        </div>

        <div class="pt-4 border-t border-white/5 text-xs text-text-muted font-mono">
            Kode Status: HTTP 500 &bull; Layanan Terpantau 24 Jam
        </div>
    </div>
</div>
<?= $this->endSection() ?>

