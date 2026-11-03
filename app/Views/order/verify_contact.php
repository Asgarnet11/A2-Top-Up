<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="min-h-[60vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-surface-card p-8 border border-white/10 rounded-2xl shadow-2xl">
        <div class="text-center">
            <div class="mx-auto w-12 h-12 rounded-xl bg-brand-500/10 border border-brand-500/20 flex items-center justify-center text-brand-400 mb-4">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold font-heading uppercase tracking-wide text-white">Verifikasi Akses Pesanan</h2>
            <p class="mt-2 text-sm text-text-muted">
                Untuk melindungi privasi, masukkan nomor WhatsApp atau email yang Anda gunakan saat membuat pesanan <span class="font-mono text-brand-400 font-semibold"><?= esc($invoice_no) ?></span>.
            </p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="p-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                <?= esc($error) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('order/' . esc($invoice_no)) ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label for="verify_contact" class="block text-xs font-semibold uppercase tracking-wider text-text-muted mb-1">
                    Nomor WhatsApp / Email
                </label>
                <input
                    type="text"
                    id="verify_contact"
                    name="verify_contact"
                    required
                    placeholder="Contoh: 081234567890"
                    class="w-full px-4 py-3 bg-surface-base border border-white/10 rounded-xl text-white placeholder-text-muted/40 focus:outline-none focus:border-brand-500 transition-colors"
                >
            </div>

            <button
                type="submit"
                class="w-full py-3 px-4 bg-brand-500 hover:bg-brand-600 text-white font-bold rounded-xl shadow-lg shadow-brand-500/25 transition-all text-sm uppercase tracking-wider"
            >
                Buka Data Pesanan
            </button>
        </form>

        <div class="text-center pt-2">
            <a href="<?= base_url('order/check') ?>" class="text-xs text-text-muted hover:text-white transition-colors underline">
                Cari nomor invoice lain
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

