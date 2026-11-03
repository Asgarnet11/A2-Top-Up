<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div>
        <h1 class="font-display font-black text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
            Riwayat Pembayaran
        </h1>
        <p class="text-xs sm:text-sm text-text-muted">
            Daftar mutasi tagihan dan pembayaran melalui payment gateway.
        </p>
    </div>

    <?php if (!empty($payments)): ?>
        <div class="glass rounded-3xl overflow-hidden border border-white/10 shadow-card">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-white/5 border-b border-white/10 uppercase tracking-wider text-text-muted font-bold">
                        <tr>
                            <th class="py-4 px-6">Invoice</th>
                            <th class="py-4 px-6">Game &amp; Item</th>
                            <th class="py-4 px-6">Gateway</th>
                            <th class="py-4 px-6">Metode</th>
                            <th class="py-4 px-6">Nominal</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php foreach ($payments as $p): ?>
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="py-4 px-6 font-mono font-semibold text-text-strong">
                                    <?= esc($p['invoice_no'] ?? '-') ?>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-white"><?= esc($p['game_name'] ?? 'Top Up') ?></div>
                                    <div class="text-text-muted text-[11px]"><?= esc($p['product_name'] ?? '-') ?></div>
                                </td>
                                <td class="py-4 px-6 uppercase text-text-muted">
                                    <?= esc($p['gateway']) ?>
                                </td>
                                <td class="py-4 px-6 uppercase font-medium text-white">
                                    <?= esc($p['method'] ?? '-') ?>
                                </td>
                                <td class="py-4 px-6 font-bold text-brand-400">
                                    Rp <?= number_format((float)$p['amount'], 0, ',', '.') ?>
                                </td>
                                <td class="py-4 px-6">
                                    <?php
                                    $st = (string) $p['status'];
                                    $stClass = match($st) {
                                        'settlement', 'success' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                        'pending' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                        default => 'bg-red-500/10 text-red-400 border-red-500/20',
                                    };
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border <?= $stClass ?>">
                                        <?= esc($st) ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-text-muted">
                                    <?= date('d M Y, H:i', strtotime((string)$p['created_at'])) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($pager->getPageCount() > 1): ?>
            <div class="pt-4 flex justify-center">
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="glass p-12 rounded-3xl text-center space-y-3">
            <div class="w-12 h-12 rounded-full bg-white/5 mx-auto flex items-center justify-center text-text-muted">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <h3 class="text-base font-bold text-white">Belum ada riwayat pembayaran</h3>
            <p class="text-xs text-text-muted">Semua pembayaran yang Anda selesaikan akan otomatis tercatat di sini.</p>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
