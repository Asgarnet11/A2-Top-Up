<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-surface-card p-8 border border-white/10 rounded-3xl shadow-2xl text-center">
        <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 mx-auto flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>

        <div class="space-y-2">
            <h1 class="text-2xl font-black font-heading uppercase tracking-wide text-white">
                Periksa Email Anda
            </h1>
            <p class="text-sm text-text-muted leading-relaxed">
                Kami telah mengirimkan tautan masuk rahasia ke alamat email Anda. Klik tautan tersebut untuk masuk ke akun A2 Topup Game secara otomatis.
            </p>
        </div>

        <div class="pt-4 border-t border-white/5">
            <a
                href="<?= base_url() ?>"
                class="inline-block py-2.5 px-6 rounded-xl bg-white/10 hover:bg-white/15 text-white font-bold text-xs uppercase tracking-wider transition-colors"
            >
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
