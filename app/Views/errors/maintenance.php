<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-20">
    <div class="relative bg-ink-900 border border-brand-500/30 rounded-3xl p-6 sm:p-12 text-center shadow-2xl overflow-hidden space-y-6">
        <!-- Corner Accents -->
        <div class="absolute top-0 right-0 w-4 h-4 border-t-2 border-r-2 border-brand-500 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-4 h-4 border-b-2 border-l-2 border-brand-500 pointer-events-none"></div>

        <!-- Maintenance Icon -->
        <div class="w-16 h-16 rounded-2xl bg-brand-500/10 border border-brand-500/25 text-brand-400 mx-auto flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </div>

        <div class="space-y-2 max-w-md mx-auto">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-bold uppercase tracking-wider bg-brand-500/10 text-brand-400 border border-brand-500/20">
                <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                <span>Pemeliharaan Sistem Terjadwal</span>
            </div>

            <h1 class="font-display font-black text-2xl sm:text-4xl text-text-strong uppercase tracking-tight">
                Sistem Sedang Ditingkatkan
            </h1>

            <p class="font-sans text-xs sm:text-sm text-text-muted leading-relaxed">
                Kami sedang melakukan pemeliharaan berkala untuk meningkatkan keandalan dan kecepatan transaksi Anda. Sistem akan segera aktif kembali dalam beberapa menit.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 justify-center pt-2">
            <button
                type="button"
                onclick="window.location.reload()"
                class="cut-corner px-6 py-3.5 bg-brand-500 hover:bg-brand-600 text-white font-sans font-bold text-xs uppercase tracking-wider shadow-glow-brand transition-all cursor-pointer"
            >
                Muat Ulang Halaman
            </button>
            <a
                href="https://wa.me/6281234567890"
                target="_blank"
                rel="noopener"
                class="px-6 py-3.5 rounded-xl border border-white/15 bg-white/5 hover:bg-white/10 text-white font-sans font-semibold text-xs transition-colors"
            >
                Hubungi Bantuan CS
            </a>
        </div>

        <div class="pt-4 border-t border-white/5 text-xs text-text-muted font-mono">
            Kode Status: HTTP 503 Service Unavailable (Retry-After: 300)
        </div>
    </div>
</div>
<?= $this->endSection() ?>

