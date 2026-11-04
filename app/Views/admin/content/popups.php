<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                Pop-up <span class="text-brand-400">Promo Modal</span>
            </h1>
            <p class="text-xs sm:text-sm text-text-muted mt-1 max-w-[65ch]">
                Kelola modal promosi pop-up berjangka dengan unggah gambar WebP, pengaturan frekuensi, dan penargetan rute.
            </p>
        </div>

        <a href="/<?= esc($adminPath) ?>/konten/popup/tambah" class="px-4 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-xs font-sans font-semibold rounded-xl shadow-glow-brand transition-colors inline-flex items-center gap-2 self-start sm:self-auto cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Pop-up Baru</span>
        </a>
    </div>

    <!-- Active Popup Rule Notice -->
    <div class="p-4 rounded-2xl bg-brand-500/10 border border-brand-500/20 flex items-start gap-3 text-xs text-text-body">
        <svg class="w-5 h-5 text-brand-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="leading-relaxed">
            <strong class="text-text-strong font-semibold">Aturan Tampilan:</strong> Hanya satu pop-up aktif yang akan muncul di sisi pengunjung pada satu waktu, yaitu pop-up berstatus aktif dengan prioritas tertinggi yang tanggal jadwalnya sedang berlaku.
        </p>
    </div>

    <!-- Table Card -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-5 sm:p-7 space-y-4">
        <div class="overflow-x-auto -mx-5 sm:mx-0">
            <table class="w-full text-left border-collapse text-xs font-sans">
                <thead>
                    <tr class="border-b border-white/5 text-text-muted uppercase tracking-wider font-semibold">
                        <th class="py-3 px-4">Prioritas</th>
                        <th class="py-3 px-4">Gambar</th>
                        <th class="py-3 px-4">Judul &amp; Target</th>
                        <th class="py-3 px-4">Jadwal Berlaku</th>
                        <th class="py-3 px-4">Frekuensi &amp; Rute</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-text-body">
                    <?php if (empty($popups)): ?>
                        <tr>
                            <td colspan="7" class="py-12 text-center text-text-muted">
                                Belum ada pop-up promo. Silakan tambahkan pop-up baru.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($popups as $p): ?>
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="py-3.5 px-4 font-mono font-bold text-brand-400">
                                    #<?= (int) $p['priority'] ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2">
                                        <img src="<?= esc($p['image_desktop']) ?>" alt="<?= esc($p['alt_text']) ?>" class="w-16 h-20 rounded-lg object-cover bg-surface-base border border-white/10 shrink-0" loading="lazy">
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-text-strong"><?= esc($p['title']) ?></div>
                                    <div class="text-xs text-text-muted mt-0.5"><?= esc($p['alt_text']) ?></div>
                                    <?php if (! empty($p['target_url'])): ?>
                                        <div class="text-xs font-mono text-brand-400 mt-1 truncate max-w-[200px]">
                                            <?= esc($p['target_url']) ?> &bull; <?= esc($p['button_text'] ?: 'Klaim Promo') ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs text-text-muted">
                                    <div>Mulai: <?= $p['start_at'] ? date('d M Y H:i', strtotime($p['start_at'])) : 'Langsung' ?></div>
                                    <div>Selesai: <?= $p['end_at'] ? date('d M Y H:i', strtotime($p['end_at'])) : 'Tanpa batas' ?></div>
                                </td>
                                <td class="py-3.5 px-4 text-xs font-mono">
                                    <span class="inline-block px-2 py-0.5 rounded bg-white/5 border border-white/10 text-text-strong">
                                        <?= esc(match($p['frequency']) {
                                            'once_per_session' => '1x per sesi',
                                            'once_per_day'     => '1x per hari',
                                            'once_per_week'    => '1x per minggu',
                                            default            => $p['frequency'],
                                        }) ?>
                                    </span>
                                    <div class="text-xs text-text-muted mt-1 truncate max-w-[150px]">
                                        <?= esc($p['show_on'] ?? '["/"]') ?>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <form action="/<?= esc($adminPath) ?>/konten/popup/<?= esc($p['id']) ?>/toggle" method="post" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="inline-block px-2.5 py-0.5 rounded-full border text-xs font-mono font-semibold cursor-pointer transition-colors <?= $p['is_active'] ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30 hover:bg-emerald-500/20' : 'bg-rose-500/10 text-rose-400 border-rose-500/30 hover:bg-rose-500/20' ?>">
                                            <?= $p['is_active'] ? 'AKTIF' : 'NONAKTIF' ?>
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1.5">
                                    <a href="/<?= esc($adminPath) ?>/konten/popup/<?= esc($p['id']) ?>/edit" class="px-2.5 py-1.5 bg-surface-base hover:bg-white/10 text-text-strong border border-white/10 rounded-lg text-xs font-medium transition-colors inline-block">
                                        Edit
                                    </a>
                                    <form action="/<?= esc($adminPath) ?>/konten/popup/<?= esc($p['id']) ?>/delete" method="post" class="inline" onsubmit="return confirm('Hapus pop-up promo ini?');">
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

