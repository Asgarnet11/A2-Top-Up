<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6 max-w-2xl">
    <div>
        <div class="flex items-center gap-2 text-xs text-text-muted mb-1">
            <a href="/<?= esc($adminPath) ?>/konten/banner" class="hover:text-text-strong transition-colors">&larr; Kembali ke Daftar Banner</a>
        </div>
        <h1 class="font-display font-bold text-2xl text-text-strong uppercase tracking-wide">
            <?= $isEdit ? 'Edit Banner: <span class="text-brand-500">' . esc($banner['title']) . '</span>' : 'Tambah <span class="text-brand-500">Banner Baru</span>' ?>
        </h1>
    </div>

    <div class="bg-surface-card border border-white/5 rounded-3xl p-6 sm:p-8">
        <form action="<?= $isEdit ? '/' . esc($adminPath) . '/konten/banner/' . esc($banner['id']) . '/edit' : '/' . esc($adminPath) . '/konten/banner/tambah' ?>" method="post" class="space-y-5">
            <?= csrf_field() ?>

            <!-- Title -->
            <div>
                <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Judul Banner *</label>
                <input type="text" name="title" value="<?= old('title', $banner['title'] ?? '') ?>" required
                    placeholder="Contoh: Flash Sale Weekly Diamond Pass"
                    class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
            </div>

            <!-- Subtitle -->
            <div>
                <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Subjudul / Deskripsi Singkat</label>
                <input type="text" name="subtitle" value="<?= old('subtitle', $banner['subtitle'] ?? '') ?>"
                    placeholder="Contoh: Dapatkan diskon hingga 30% untuk top up pertama minggu ini"
                    class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
            </div>

            <!-- Image URL -->
            <div>
                <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">URL Gambar Banner *</label>
                <input type="url" name="image" value="<?= old('image', $banner['image'] ?? '') ?>" required
                    placeholder="https://images.unsplash.com/..."
                    class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs font-mono text-text-strong focus:outline-none focus:border-brand-500">
            </div>

            <!-- Target URL & Badge -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Target Link URL</label>
                    <input type="text" name="target_url" value="<?= old('target_url', $banner['target_url'] ?? '') ?>"
                        placeholder="/game/mobile-legends"
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs font-mono text-text-strong focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Label Badge</label>
                    <input type="text" name="badge" value="<?= old('badge', $banner['badge'] ?? 'Promo') ?>"
                        placeholder="Promo, Event, Diskon..."
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                </div>
            </div>

            <!-- Position, Order, Status -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Posisi Banner</label>
                    <select name="position" class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                        <option value="hero" <?= old('position', $banner['position'] ?? 'hero') === 'hero' ? 'selected' : '' ?>>Hero Carousel</option>
                        <option value="promo" <?= old('position', $banner['position'] ?? 'hero') === 'promo' ? 'selected' : '' ?>>Section Promo</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="<?= old('sort_order', $banner['sort_order'] ?? 0) ?>" required
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Status Tampil</label>
                    <select name="is_active" class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                        <option value="1" <?= old('is_active', $banner['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>Aktif (Tampil)</option>
                        <option value="0" <?= old('is_active', $banner['is_active'] ?? 1) == 0 ? 'selected' : '' ?>>Nonaktif (Sembunyikan)</option>
                    </select>
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 flex items-center justify-end gap-3 border-t border-white/5">
                <a href="/<?= esc($adminPath) ?>/konten/banner" class="px-4 py-2.5 bg-surface-base hover:bg-white/10 text-text-muted hover:text-white rounded-xl text-xs font-medium transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-brand-500 hover:bg-brand-600 text-white rounded-xl text-xs font-semibold shadow-glow-brand transition-colors cursor-pointer">
                    <?= $isEdit ? 'Simpan Perubahan Banner' : 'Tambah Banner' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

