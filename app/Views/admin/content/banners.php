<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                Banner <span class="text-brand-500">Promo</span>
            </h1>
            <p class="text-xs sm:text-sm text-text-muted mt-1">
                Kelola banner carousel beranda publik dan promosi event top-up.
            </p>
        </div>

        <a href="/<?= esc($adminPath) ?>/konten/banner/tambah" class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-xl shadow-glow-brand transition-colors inline-flex items-center gap-2 self-start sm:self-auto cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Banner Baru</span>
        </a>
    </div>

    <!-- Banners Table Card -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-5 sm:p-7 space-y-4">
        <div class="overflow-x-auto -mx-5 sm:mx-0">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-white/5 text-text-muted uppercase tracking-wider font-semibold">
                        <th class="py-3 px-4">Urutan</th>
                        <th class="py-3 px-4">Gambar Preview</th>
                        <th class="py-3 px-4">Judul & Subjudul</th>
                        <th class="py-3 px-4">Badge / Posisi</th>
                        <th class="py-3 px-4">Target URL</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-text-body">
                    <?php if (empty($banners)): ?>
                        <tr>
                            <td colspan="7" class="py-12 text-center text-text-muted">
                                Belum ada banner promo. Silakan tambahkan banner baru.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($banners as $b): ?>
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="py-3.5 px-4 font-mono text-text-muted">
                                    <?= (int) $b['sort_order'] ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <img src="<?= esc($b['image']) ?>" alt="<?= esc($b['title']) ?>" class="w-24 h-12 rounded-lg object-cover bg-surface-base border border-white/10 shrink-0">
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-text-strong"><?= esc($b['title']) ?></div>
                                    <div class="text-[11px] text-text-muted"><?= esc($b['subtitle'] ?: '-') ?></div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded bg-brand-500/10 text-brand-400 border border-brand-500/20 text-[10px] font-mono">
                                        <?= esc($b['badge'] ?? 'Promo') ?>
                                    </span>
                                    <span class="text-[10px] text-text-muted block mt-0.5 font-mono"><?= esc($b['position']) ?></span>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-[11px] text-text-muted truncate max-w-[150px]">
                                    <?= esc($b['target_url'] ?: '-') ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full border text-[10px] font-mono font-semibold <?= $b['is_active'] ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' : 'bg-rose-500/10 text-rose-400 border-rose-500/30' ?>">
                                        <?= $b['is_active'] ? 'AKTIF' : 'NONAKTIF' ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1.5">
                                    <a href="/<?= esc($adminPath) ?>/konten/banner/<?= esc($b['id']) ?>/edit" class="px-2.5 py-1.5 bg-surface-base hover:bg-white/10 text-text-strong border border-white/10 rounded-lg text-xs font-medium transition-colors inline-block">
                                        Edit
                                    </a>
                                    <form action="/<?= esc($adminPath) ?>/konten/banner/<?= esc($b['id']) ?>/delete" method="post" class="inline" onsubmit="return confirm('Hapus banner ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="px-2.5 py-1.5 bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 border border-rose-500/30 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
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

