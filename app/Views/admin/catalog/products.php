<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-text-muted mb-1">
                <a href="/<?= esc($adminPath) ?>/katalog/game" class="hover:text-text-strong transition-colors">&larr; Kembali ke Daftar Game</a>
            </div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-text-strong uppercase tracking-wide flex items-center gap-3">
                <span>Nominal: <span class="text-brand-500"><?= esc($game['name']) ?></span></span>
            </h1>
            <p class="text-xs sm:text-sm text-text-muted mt-1">
                Kelola item nominal, SKU provider, margin keuntungan, dan perlindungan margin otomatis (Margin Guard).
            </p>
        </div>

        <a href="/<?= esc($adminPath) ?>/katalog/game/<?= esc($game['id']) ?>/nominal/tambah" class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-xl shadow-glow-brand transition-colors inline-flex items-center gap-2 self-start sm:self-auto cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Nominal Baru</span>
        </a>
    </div>

    <!-- Products Table Card -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-5 sm:p-7 space-y-4">
        <div class="overflow-x-auto -mx-5 sm:mx-0">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-white/5 text-text-muted uppercase tracking-wider font-semibold">
                        <th class="py-3 px-4">Nama Nominal</th>
                        <th class="py-3 px-4">SKU Provider</th>
                        <th class="py-3 px-4">Harga Modal</th>
                        <th class="py-3 px-4">Margin Setting</th>
                        <th class="py-3 px-4">Harga Jual</th>
                        <th class="py-3 px-4">Laba Kotor</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-text-body">
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="8" class="py-12 text-center text-text-muted">
                                Belum ada nominal produk untuk game ini. Silakan tambahkan nominal baru.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $p): ?>
                            <?php
                                $base = (float) $p['base_price'];
                                $sell = (float) $p['sell_price'];
                                $marginRp = $sell - $base;
                                $isNegativeMargin = $sell < $base;
                            ?>
                            <tr class="hover:bg-white/[0.02] transition-colors <?= $isNegativeMargin ? 'bg-rose-500/5' : '' ?>">
                                <td class="py-3.5 px-4 font-semibold text-text-strong">
                                    <div class="flex items-center gap-2">
                                        <span><?= esc($p['name']) ?></span>
                                        <?php if (! empty($p['is_promo'])): ?>
                                            <span class="px-1.5 py-0.5 rounded bg-rose-500/10 text-rose-400 border border-rose-500/20 text-xs font-mono uppercase">Promo</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs text-brand-400">
                                    <?= esc($p['provider_sku']) ?>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-text-muted">
                                    Rp <?= number_format($base, 0, ',', '.') ?>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs">
                                    <?php if ($p['margin_type'] === 'percentage'): ?>
                                        <span class="text-cyan-400">+<?= (float) $p['margin_value'] ?>%</span>
                                    <?php else: ?>
                                        <span class="text-cyan-400 tabular-nums">+Rp <?= number_format((float) $p['margin_value'], 0, ',', '.') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-text-strong">
                                    Rp <?= number_format($sell, 0, ',', '.') ?>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-semibold">
                                    <?php if ($isNegativeMargin): ?>
                                        <span class="text-rose-400 tabular-nums">Rp <?= number_format($marginRp, 0, ',', '.') ?> (MINUS!)</span>
                                    <?php else: ?>
                                        <span class="text-emerald-400 tabular-nums">+Rp <?= number_format($marginRp, 0, ',', '.') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <?php
                                        $statusClass = match ($p['status']) {
                                            'active' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30',
                                            'empty' => 'bg-amber-500/10 text-amber-400 border-amber-500/30',
                                            default => 'bg-rose-500/10 text-rose-400 border-rose-500/30',
                                        };
                                    ?>
                                    <span class="inline-block px-2.5 py-0.5 rounded-full border text-xs font-mono font-semibold <?= $statusClass ?>">
                                        <?= strtoupper(esc($p['status'])) ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a href="/<?= esc($adminPath) ?>/katalog/nominal/<?= esc($p['id']) ?>/edit" class="px-2.5 py-1.5 bg-surface-base hover:bg-white/10 text-text-strong border border-white/10 rounded-lg text-xs font-medium transition-colors inline-block">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

