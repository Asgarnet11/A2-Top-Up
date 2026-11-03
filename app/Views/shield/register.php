<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-surface-card p-8 border border-white/10 rounded-3xl shadow-2xl relative overflow-hidden">
        <div class="absolute -right-12 -top-12 w-32 h-32 bg-brand-500/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="text-center space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-brand-500/10 text-brand-400 border border-brand-500/20">
                Pendaftaran Baru
            </span>
            <h1 class="text-3xl font-black font-heading uppercase tracking-wide text-white">
                Buat Akun A2
            </h1>
            <p class="text-xs text-text-muted">
                Daftar sekarang untuk mendapatkan kemudahan simpan akun game favorit dan lacak seluruh transaksi top up Anda.
            </p>
        </div>

        <?php if (session('error') !== null) : ?>
            <div class="p-3.5 rounded-xl bg-red-500/10 border border-red-500/25 text-red-400 text-xs flex items-center gap-2.5">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span><?= session('error') ?></span>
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

        <form action="<?= url_to('register') ?>" method="post" class="space-y-4">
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
                    inputmode="email"
                    autocomplete="email"
                    placeholder="nama@domain.com"
                    value="<?= old('email') ?>"
                    required
                    class="w-full bg-ink-950 border border-white/10 rounded-xl px-4 py-3.5 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all"
                >
            </div>

            <!-- Username Input -->
            <div class="space-y-1.5">
                <label for="username" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                    Username <span class="text-brand-400">*</span>
                </label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    inputmode="text"
                    autocomplete="username"
                    placeholder="Contoh: gamer123"
                    value="<?= old('username') ?>"
                    required
                    class="w-full bg-ink-950 border border-white/10 rounded-xl px-4 py-3.5 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all"
                >
            </div>

            <!-- Password Input -->
            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                    Kata Sandi <span class="text-brand-400">*</span>
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    inputmode="text"
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    required
                    class="w-full bg-ink-950 border border-white/10 rounded-xl px-4 py-3.5 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all font-mono"
                >
            </div>

            <!-- Password Confirm Input -->
            <div class="space-y-1.5">
                <label for="password_confirm" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                    Konfirmasi Kata Sandi <span class="text-brand-400">*</span>
                </label>
                <input
                    type="password"
                    id="password_confirm"
                    name="password_confirm"
                    inputmode="text"
                    autocomplete="new-password"
                    placeholder="Ulangi kata sandi"
                    required
                    class="w-full bg-ink-950 border border-white/10 rounded-xl px-4 py-3.5 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all font-mono"
                >
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                class="cut-corner w-full bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-base py-3.5 uppercase shadow-glow-brand transition-all flex items-center justify-center gap-2"
            >
                <span>Daftar Sekarang</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </button>
        </form>

        <div class="pt-4 border-t border-white/5 text-center text-xs text-text-muted">
            Sudah memiliki akun?
            <a href="<?= url_to('login') ?>" class="font-semibold text-brand-400 hover:text-brand-300 underline transition-colors">
                Masuk di sini
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
