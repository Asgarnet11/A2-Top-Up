<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6 max-w-2xl">
    <div>
        <div class="flex items-center gap-2 text-xs text-text-muted mb-1">
            <a href="/<?= esc($adminPath) ?>/konten/faq" class="hover:text-text-strong transition-colors">&larr; Kembali ke Daftar FAQ</a>
        </div>
        <h1 class="font-display font-bold text-2xl text-text-strong uppercase tracking-wide">
            <?= $isEdit ? 'Edit FAQ' : 'Tambah <span class="text-brand-500">FAQ Baru</span>' ?>
        </h1>
    </div>

    <div class="bg-surface-card border border-white/5 rounded-3xl p-6 sm:p-8">
        <form action="<?= $isEdit ? '/' . esc($adminPath) . '/konten/faq/' . esc($faq['id']) . '/edit' : '/' . esc($adminPath) . '/konten/faq/tambah' ?>" method="post" class="space-y-5">
            <?= csrf_field() ?>

            <!-- Question -->
            <div>
                <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Pertanyaan *</label>
                <input type="text" name="question" value="<?= old('question', $faq['question'] ?? '') ?>" required
                    placeholder="Contoh: Berapa lama waktu pengiriman diamond setelah pembayaran?"
                    class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
            </div>

            <!-- Answer -->
            <div>
                <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Jawaban *</label>
                <textarea name="answer" rows="4" required placeholder="Tulis penjelasan lengkap jawaban di sini..."
                    class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500"><?= old('answer', $faq['answer'] ?? '') ?></textarea>
            </div>

            <!-- Category, Order, Status -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Kategori</label>
                    <input type="text" name="category" value="<?= old('category', $faq['category'] ?? 'umum') ?>" required
                        placeholder="umum, pembayaran, game..."
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="<?= old('sort_order', $faq['sort_order'] ?? 0) ?>" required
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Status Tampil</label>
                    <select name="is_active" class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                        <option value="1" <?= old('is_active', $faq['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>Aktif (Tampil)</option>
                        <option value="0" <?= old('is_active', $faq['is_active'] ?? 1) == 0 ? 'selected' : '' ?>>Nonaktif (Sembunyikan)</option>
                    </select>
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 flex items-center justify-end gap-3 border-t border-white/5">
                <a href="/<?= esc($adminPath) ?>/konten/faq" class="px-4 py-2.5 bg-surface-base hover:bg-white/10 text-text-muted hover:text-white rounded-xl text-xs font-medium transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-brand-500 hover:bg-brand-600 text-white rounded-xl text-xs font-semibold shadow-glow-brand transition-colors cursor-pointer">
                    <?= $isEdit ? 'Simpan Perubahan FAQ' : 'Tambah FAQ' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

