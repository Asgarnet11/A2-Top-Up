<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                Katalog <span class="text-brand-500">Game</span>
            </h1>
            <p class="text-xs sm:text-sm text-text-muted mt-1">
                Kelola game, format validasi ID, dan daftar nominal produk top-up.
            </p>
        </div>

        <a href="/<?= esc($adminPath) ?>/katalog/game/tambah" class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-xl shadow-glow-brand transition-colors inline-flex items-center gap-2 self-start sm:self-auto cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Game Baru</span>
        </a>
    </div>

    <!-- Games Table Card -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-5 sm:p-7 space-y-4">
        <div class="overflow-x-auto -mx-5 sm:mx-0">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-white/5 text-text-muted uppercase tracking-wider font-semibold">
                        <th class="py-3 px-4">Urutan</th>
                        <th class="py-3 px-4">Game</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Input Akun</th>
                        <th class="py-3 px-4">Total Nominal</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-text-body">
                    <?php if (empty($games)): ?>
                        <tr>
                            <td colspan="7" class="py-12 text-center text-text-muted">
                                Belum ada game di katalog. Silakan tambahkan game baru.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($games as $game): ?>
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="py-3.5 px-4 font-mono text-text-muted">
                                    <?= (int) $game['sort_order'] ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <?php $imgUrl = $game['image'] ?? $game['icon'] ?? null; ?>
                                        <?php if (! empty($imgUrl)): ?>
                                            <img src="<?= esc($imgUrl) ?>" alt="<?= esc($game['name']) ?>" class="w-9 h-9 rounded-xl object-cover bg-surface-base border border-white/10 shrink-0">
                                        <?php else: ?>
                                            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-brand-600 to-ink-800 text-white flex items-center justify-center font-display font-bold text-xs shrink-0 border border-white/10">
                                                <?= esc(strtoupper(substr($game['name'] ?? 'G', 0, 2))) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="font-bold text-text-strong flex items-center gap-2">
                                                <span><?= esc($game['name']) ?></span>
                                                <?php if (! empty($game['is_popular'])): ?>
                                                    <span class="px-1.5 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/20 text-[9px] font-mono uppercase">Populer</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-[11px] text-text-muted font-mono"><?= esc($game['slug']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-text-muted">
                                    <?= esc($game['category']) ?>
                                </td>
                                <td class="py-3.5 px-4 text-[11px] text-text-muted">
                                    <div><?= esc($game['user_id_label']) ?></div>
                                    <?php if (! empty($game['has_zone']) || ! empty($game['has_zone_id'])): ?>
                                        <div class="text-brand-400 font-mono text-[10px]">+ <?= esc($game['zone_label'] ?? 'Server / Zone ID') ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-semibold text-text-strong">
                                    <?= (int) $game['product_count'] ?> item
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full border text-[10px] font-mono font-semibold <?= $game['status'] === 'active' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' : 'bg-rose-500/10 text-rose-400 border-rose-500/30' ?>">
                                        <?= strtoupper(esc($game['status'])) ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1.5">
                                    <a href="/<?= esc($adminPath) ?>/katalog/game/<?= esc($game['id']) ?>/nominal" class="px-2.5 py-1.5 bg-brand-500/10 hover:bg-brand-500/20 text-brand-400 border border-brand-500/30 rounded-lg text-xs font-semibold transition-colors inline-block">
                                        Atur Nominal
                                    </a>
                                    <a href="/<?= esc($adminPath) ?>/katalog/game/<?= esc($game['id']) ?>/edit" class="px-2.5 py-1.5 bg-surface-base hover:bg-white/10 text-text-strong border border-white/10 rounded-lg text-xs font-medium transition-colors inline-block">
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

