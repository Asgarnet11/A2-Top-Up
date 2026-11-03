<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                Tanya Jawab <span class="text-brand-500">FAQ</span>
            </h1>
            <p class="text-xs sm:text-sm text-text-muted mt-1">
                Kelola daftar pertanyaan dan jawaban seputar pemesanan, pembayaran, dan bantuan.
            </p>
        </div>

        <a href="/<?= esc($adminPath) ?>/konten/faq/tambah" class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-xl shadow-glow-brand transition-colors inline-flex items-center gap-2 self-start sm:self-auto cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah FAQ Baru</span>
        </a>
    </div>

    <!-- FAQs Table Card -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-5 sm:p-7 space-y-4">
        <div class="overflow-x-auto -mx-5 sm:mx-0">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-white/5 text-text-muted uppercase tracking-wider font-semibold">
                        <th class="py-3 px-4">Urutan</th>
                        <th class="py-3 px-4">Pertanyaan</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Jawaban Preview</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-text-body">
                    <?php if (empty($faqs)): ?>
                        <tr>
                            <td colspan="6" class="py-12 text-center text-text-muted">
                                Belum ada data FAQ. Silakan tambahkan FAQ baru.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($faqs as $f): ?>
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="py-3.5 px-4 font-mono text-text-muted">
                                    <?= (int) $f['sort_order'] ?>
                                </td>
                                <td class="py-3.5 px-4 font-bold text-text-strong max-w-xs">
                                    <?= esc($f['question']) ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded bg-surface-base border border-white/10 text-[10px] font-mono text-cyan-400">
                                        <?= esc($f['category']) ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-text-muted text-[11px] max-w-md truncate">
                                    <?= esc($f['answer']) ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full border text-[10px] font-mono font-semibold <?= $f['is_active'] ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' : 'bg-rose-500/10 text-rose-400 border-rose-500/30' ?>">
                                        <?= $f['is_active'] ? 'AKTIF' : 'NONAKTIF' ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1.5">
                                    <a href="/<?= esc($adminPath) ?>/konten/faq/<?= esc($f['id']) ?>/edit" class="px-2.5 py-1.5 bg-surface-base hover:bg-white/10 text-text-strong border border-white/10 rounded-lg text-xs font-medium transition-colors inline-block">
                                        Edit
                                    </a>
                                    <form action="/<?= esc($adminPath) ?>/konten/faq/<?= esc($f['id']) ?>/delete" method="post" class="inline" onsubmit="return confirm('Hapus FAQ ini?');">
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

