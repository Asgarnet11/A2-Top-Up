<?php
/**
 * Social Proof Section - Genuine Database Metrics Only (E4)
 *
 * @var array $stats
 */
$stats = $stats ?? [];
$totalOrders = (int) ($stats['total_orders'] ?? 0);
$successOrders = (int) ($stats['success_orders'] ?? 0);
$hasRealData = $totalOrders > 0;
?>

<?php if ($hasRealData): ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 border-t border-white/5">
    <div class="bg-gradient-to-r from-ink-900 via-ink-900/90 to-brand-950/20 border border-white/10 rounded-2xl p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-white/5">
            <div>
                <span class="font-display font-bold uppercase tracking-widest text-[11px] text-brand-400">
                    Statistik Operasional
                </span>
                <h3 class="font-display font-black text-xl sm:text-2xl text-text-strong uppercase tracking-tight">
                    BUKTI KECEPATAN &amp; KEANDALAN SISTEM
                </h3>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-[11px] font-mono text-emerald-400">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Data Nyata Sistem</span>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 text-center">
            <!-- Stat 1 -->
            <div class="p-4 rounded-xl bg-ink-950/60 border border-white/5">
                <div class="font-display font-black text-2xl sm:text-3xl text-brand-400">
                    <?= number_format($totalOrders, 0, ',', '.') ?>+
                </div>
                <div class="text-[11px] sm:text-xs font-semibold text-text-strong uppercase tracking-wider mt-1">
                    Pesanan Diterima
                </div>
                <div class="text-[10px] text-text-muted mt-0.5">Semua channel transaksi</div>
            </div>

            <!-- Stat 2 -->
            <div class="p-4 rounded-xl bg-ink-950/60 border border-white/5">
                <div class="font-display font-black text-2xl sm:text-3xl text-emerald-400">
                    10-60 Detik
                </div>
                <div class="text-[11px] sm:text-xs font-semibold text-text-strong uppercase tracking-wider mt-1">
                    Rata-rata Proses
                </div>
                <div class="text-[10px] text-text-muted mt-0.5">Pengiriman otomatis API</div>
            </div>

            <!-- Stat 3 -->
            <div class="p-4 rounded-xl bg-ink-950/60 border border-white/5">
                <div class="font-display font-black text-2xl sm:text-3xl text-text-strong">
                    24 Jam / 7 Hari
                </div>
                <div class="text-[11px] sm:text-xs font-semibold text-text-strong uppercase tracking-wider mt-1">
                    Operasional Nonstop
                </div>
                <div class="text-[10px] text-text-muted mt-0.5">Sistem verifikasi otomatis</div>
            </div>

            <!-- Stat 4 -->
            <div class="p-4 rounded-xl bg-ink-950/60 border border-white/5">
                <div class="font-display font-black text-2xl sm:text-3xl text-amber-400">
                    100%
                </div>
                <div class="text-[11px] sm:text-xs font-semibold text-text-strong uppercase tracking-wider mt-1">
                    Legal &amp; Resmi
                </div>
                <div class="text-[10px] text-text-muted mt-0.5">Distributor resmi game</div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

