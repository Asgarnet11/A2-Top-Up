<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi 2FA TOTP - A2 Topup Game</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preload" href="/assets/fonts/plus-jakarta-sans.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/barlow-condensed-700.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/css/app.css?v=<?= file_exists(FCPATH . 'assets/css/app.css') ? filemtime(FCPATH . 'assets/css/app.css') : '1.0' ?>">
</head>
<body class="bg-surface-dark text-text-body font-sans antialiased selection:bg-brand-500 selection:text-white min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo and Title -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-3xl bg-surface-card border border-brand-500/30 shadow-glow-brand mb-4">
                <svg class="w-8 h-8 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <h1 class="font-display font-bold text-2xl text-text-strong uppercase tracking-wide">
                Verifikasi <span class="text-brand-500">2FA TOTP</span>
            </h1>
            <p class="text-xs text-text-muted mt-1 font-mono">Buka aplikasi Google Authenticator atau Authy</p>
        </div>

        <!-- 2FA Card -->
        <div class="bg-surface-card border border-white/5 rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-brand-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Flash Error -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="mb-5 p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span><?= esc(session()->getFlashdata('error')) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($isFirstTime): ?>
                <!-- First Time Setup Instructions -->
                <div class="mb-6 p-4 rounded-2xl bg-surface-base border border-brand-500/20 text-xs space-y-3">
                    <div class="font-semibold text-brand-400 uppercase tracking-wider text-[11px] flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Aktivasi 2FA Pertama Kali</span>
                    </div>
                    <p class="text-text-muted leading-relaxed">
                        Akun Anda belum memiliki kunci 2FA. Masukkan kode rahasia di bawah ini ke aplikasi authenticator Anda (Google Authenticator / Authy):
                    </p>

                    <div class="p-3 bg-surface-dark border border-white/10 rounded-xl flex items-center justify-between">
                        <span class="font-mono text-sm tracking-widest text-brand-300 font-bold"><?= esc($formattedSecret) ?></span>
                        <button type="button" onclick="navigator.clipboard.writeText('<?= esc(str_replace(' ', '', $formattedSecret)) ?>'); alert('Kunci rahasia disalin!');"
                            class="text-[11px] font-medium text-text-muted hover:text-white px-2 py-1 rounded bg-white/5 border border-white/10 hover:bg-white/10 transition-colors">
                            Salin
                        </button>
                    </div>

                    <div class="text-[11px] text-text-muted/80">
                        Atau tautan TOTP URI: <code class="break-all font-mono text-[10px] text-brand-400"><?= esc($otpAuthUri) ?></code>
                    </div>
                </div>
            <?php endif; ?>

            <form action="/<?= esc($adminPath) ?>/2fa" method="post" class="space-y-5">
                <?= csrf_field() ?>

                <div>
                    <label for="totp_code" class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2 text-center">
                        Masukkan 6-Digit Kode Keamanan
                    </label>
                    <input type="text" id="totp_code" name="totp_code" required autofocus maxlength="6" pattern="[0-9]{6}" inputmode="numeric" autocomplete="one-time-code"
                        placeholder="000000"
                        class="w-full py-3 text-center bg-surface-base border border-white/10 rounded-xl text-2xl font-mono tracking-[0.5em] text-brand-400 placeholder-text-muted/20 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all">
                </div>

                <div>
                    <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-brand-600 to-brand-500 hover:from-brand-500 hover:to-brand-400 text-white font-semibold text-sm shadow-glow-brand transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Konfirmasi & Masuk Panel</span>
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-white/5 text-center">
                <a href="/<?= esc($adminPath) ?>/logout" class="text-xs text-text-muted hover:text-rose-400 transition-colors inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Batal dan Kembali ke Login</span>
                </a>
            </div>
        </div>
    </div>

</body>
</html>

