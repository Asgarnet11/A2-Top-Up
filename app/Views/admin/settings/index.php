<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6 max-w-3xl">
    <div>
        <h1 class="font-display font-bold text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
            Pengaturan <span class="text-brand-500">Sistem & Saklar Darurat</span>
        </h1>
        <p class="text-xs sm:text-sm text-text-muted mt-1">
            Konfigurasi saklar kill-switch, batasan keamanan, dan batas peringatan saldo (Khusus Owner).
        </p>
    </div>

    <div class="bg-surface-card border border-white/5 rounded-3xl p-6 sm:p-8">
        <form action="/<?= esc($adminPath) ?>/pengaturan" method="post" class="space-y-6">
            <?= csrf_field() ?>

            <!-- Section 1: Emergency Kill-Switches -->
            <div class="space-y-4">
                <div class="border-b border-white/5 pb-2">
                    <h2 class="font-sans font-bold text-base text-rose-400 uppercase tracking-wide flex items-center gap-2">
                        <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span>Saklar Darurat Operasional (Kill-Switch)</span>
                    </h2>
                    <p class="text-xs text-text-muted mt-1">
                        Gunakan saklar ini saat terjadi serangan, lonjakan fraud, atau insiden keamanan lainnya.
                    </p>
                </div>

                <!-- Emergency Maintenance Mode Switch -->
                <div class="p-4 bg-surface-base rounded-2xl border border-white/5 flex items-start justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-text-strong">Mode Pemeliharaan Situs (HTTP 503 Maintenance)</div>
                        <div class="text-xs text-text-muted mt-0.5 leading-relaxed">
                            Bila diaktifkan, seluruh halaman publik akan menampilkan halaman pemeliharaan sistem dengan status <code class="font-mono text-amber-400">HTTP 503 (Retry-After: 300)</code>. Akses panel admin dan webhook gateway pembayaran tetap berjalan normal.
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0 mt-1">
                        <input type="checkbox" name="maintenance_mode" value="1" <?= (!empty($maintenanceMode)) ? 'checked' : '' ?> class="sr-only peer">
                        <div class="w-11 h-6 bg-surface-card peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500 border border-white/10"></div>
                    </label>
                </div>

                <!-- Emergency Checkout Switch -->
                <div class="p-4 bg-surface-base rounded-2xl border border-white/5 flex items-start justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-text-strong">Matikan Checkout Publik Secara Global</div>
                        <div class="text-xs text-text-muted mt-0.5 leading-relaxed">
                            Bila diaktifkan, endpoint pemesanan <code class="font-mono text-brand-400">POST /order</code> akan mengembalikan HTTP 503 Service Unavailable dan menolak semua pesanan baru dari publik.
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0 mt-1">
                        <input type="checkbox" name="emergency_checkout_disabled" value="1" <?= $checkoutDisabled ? 'checked' : '' ?> class="sr-only peer">
                        <div class="w-11 h-6 bg-surface-card peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-500 border border-white/10"></div>
                    </label>
                </div>

                <!-- Emergency Fulfillment Switch -->
                <div class="p-4 bg-surface-base rounded-2xl border border-white/5 flex items-start justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-text-strong">Matikan Pengiriman Otomatis ke Provider (Digiflazz)</div>
                        <div class="text-xs text-text-muted mt-0.5 leading-relaxed">
                            Bila diaktifkan, pembayaran tetap diterima tetapi pesanan ditahan pada status <code class="font-mono text-cyan-400">PAID</code> dan tidak dikirim ke Digiflazz sampai saklar dimatikan atau diproses manual.
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0 mt-1">
                        <input type="checkbox" name="emergency_fulfillment_disabled" value="1" <?= $fulfillmentDisabled ? 'checked' : '' ?> class="sr-only peer">
                        <div class="w-11 h-6 bg-surface-card peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-500 border border-white/10"></div>
                    </label>
                </div>
            </div>

            <!-- Section 2: Alert Thresholds -->
            <div class="space-y-4 pt-4 border-t border-white/5">
                <div class="border-b border-white/5 pb-2">
                    <h2 class="font-sans font-bold text-base text-text-strong uppercase tracking-wide">
                        Ambang Batas Peringatan Saldo
                    </h2>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">
                        Ambang Minimum Saldo Digiflazz (IDR)
                    </label>
                    <input type="number" step="1000" name="low_balance_threshold" value="<?= (float) $lowBalanceThreshold ?>" required
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs font-mono text-text-strong focus:outline-none focus:border-brand-500">
                    <p class="text-xs text-text-muted mt-1">
                        Cron job <code class="font-mono text-brand-400">a2:check-balance</code> akan mengirim alert jika saldo provider berada di bawah nominal ini.
                    </p>
                </div>
            </div>

            <!-- Section 3: Sensitive Action Password Re-confirmation -->
            <div class="p-4 bg-rose-500/10 border border-rose-500/30 rounded-2xl space-y-3">
                <div class="flex items-center gap-2 text-rose-400 text-xs font-semibold uppercase tracking-wider">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <span>Konfirmasi Password Owner Wajib</span>
                </div>
                <p class="text-xs text-rose-300/80 leading-relaxed">
                    Karena pengaturan sistem dan saklar darurat mempengaruhi kelangsungan transaksi, masukkan password akun Owner Anda untuk menyimpan perubahan:
                </p>
                <div>
                    <input type="password" name="confirm_password" required placeholder="Masukkan password Owner..."
                        class="w-full px-3.5 py-2.5 bg-surface-dark border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-rose-500">
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-2 flex items-center justify-end gap-3">
                <button type="submit" class="px-5 py-2.5 bg-brand-500 hover:bg-brand-600 text-white rounded-xl text-xs font-semibold shadow-glow-brand transition-colors cursor-pointer">
                    Simpan Pengaturan Sistem
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

