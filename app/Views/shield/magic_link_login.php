<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-surface-card p-8 border border-white/10 rounded-3xl shadow-2xl relative overflow-hidden">
        <div class="text-center space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-brand-500/10 text-brand-400 border border-brand-500/20">
                Pemulihan Akun
            </span>
            <h1 class="text-3xl font-black font-heading uppercase tracking-wide text-white">
                Masuk Tanpa Sandi
            </h1>
            <p class="text-xs text-text-muted">
                Masukkan email Anda. Kami akan mengirimkan tautan masuk instan (Magic Link) ke kotak masuk Anda.
            </p>
        </div>

        <?php if (session('error') !== null) : ?>
            <div class="p-3.5 rounded-xl bg-red-500/10 border border-red-500/25 text-red-400 text-xs">
                <?= session('error') ?>
            </div>
        <?php elseif (session('errors') !== null) : ?>
            <div class="p-3.5 rounded-xl bg-red-500/10 border border-red-500/25 text-red-400 text-xs space-y-1">
                <?php if (is_array(session('errors'))) : ?>
                    <?php foreach (session('errors') as $error) : ?>
                        <p><?= esc($error) ?></p>
                    <?php endforeach ?>
                <?php else : ?>
                    <p><?= esc(session('errors')) ?></p>
                <?php endif ?>
            </div>
        <?php endif ?>

        <form action="<?= url_to('magic-link') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>

            <!-- Email Input -->
            <div class="space-y-1.5">
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                    Alamat Email <span class="text-brand-400">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    autocomplete="email"
                    placeholder="nama@domain.com"
                    value="<?= old('email', auth()->user()->email ?? null) ?>"
                    required
                    class="w-full bg-ink-950 border border-white/10 rounded-xl px-4 py-3.5 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all"
                >
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                class="cut-corner w-full bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-base py-3.5 uppercase shadow-glow-brand transition-all flex items-center justify-center gap-2"
            >
                <span>Kirim Magic Link</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </button>
        </form>

        <div class="pt-4 border-t border-white/5 text-center text-xs text-text-muted">
            Ingat kata sandi Anda?
            <a href="<?= url_to('login') ?>" class="font-semibold text-brand-400 hover:text-brand-300 underline transition-colors">
                Kembali ke Login
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
