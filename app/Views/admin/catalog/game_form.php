<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6 max-w-3xl">
    <div>
        <div class="flex items-center gap-2 text-xs text-text-muted mb-1">
            <a href="/<?= esc($adminPath) ?>/katalog/game" class="hover:text-text-strong transition-colors">&larr; Kembali ke Katalog Game</a>
        </div>
        <h1 class="font-display font-bold text-2xl text-text-strong uppercase tracking-wide">
            <?= $isEdit ? 'Edit Game: <span class="text-brand-500">' . esc($game['name']) . '</span>' : 'Tambah <span class="text-brand-500">Game Baru</span>' ?>
        </h1>
    </div>

    <div class="bg-surface-card border border-white/5 rounded-3xl p-6 sm:p-8">
        <form action="<?= $isEdit ? '/' . esc($adminPath) . '/katalog/game/' . esc($game['id']) . '/edit' : '/' . esc($adminPath) . '/katalog/game/tambah' ?>" method="post" class="space-y-5">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Name -->
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Nama Game *</label>
                    <input type="text" name="name" value="<?= old('name', $game['name'] ?? '') ?>" required
                        placeholder="Mobile Legends: Bang Bang"
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                </div>

                <!-- Slug -->
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Slug URL *</label>
                    <input type="text" name="slug" value="<?= old('slug', $game['slug'] ?? '') ?>" required
                        placeholder="mobile-legends"
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs font-mono text-text-strong focus:outline-none focus:border-brand-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Category -->
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Kategori *</label>
                    <input type="text" name="category" value="<?= old('category', $game['category'] ?? 'MOBA') ?>" required
                        placeholder="MOBA, Battle Royale, RPG..."
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                </div>

                <!-- Developer -->
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Developer</label>
                    <input type="text" name="developer" value="<?= old('developer', $game['developer'] ?? '') ?>"
                        placeholder="Moonton, Garena, Riot..."
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                </div>

                <!-- Publisher -->
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Publisher</label>
                    <input type="text" name="publisher" value="<?= old('publisher', $game['publisher'] ?? '') ?>"
                        placeholder="Tencent, Level Infinite..."
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                </div>
            </div>

            <!-- Account Labels & Validation -->
            <div class="p-4 bg-surface-base rounded-2xl border border-white/5 space-y-4">
                <div class="text-xs font-semibold text-brand-400 uppercase tracking-wider">Format Input Akun Pelanggan</div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">Label Input User ID *</label>
                        <input type="text" name="user_id_label" value="<?= old('user_id_label', $game['user_id_label'] ?? 'User ID') ?>" required
                            class="w-full px-3 py-2 bg-surface-card border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">Validasi Regex User ID</label>
                        <input type="text" name="validation_regex" value="<?= old('validation_regex', $game['validation_regex'] ?? '^[0-9]{5,12}$') ?>"
                            class="w-full px-3 py-2 bg-surface-card border border-white/10 rounded-xl text-xs font-mono text-text-strong focus:outline-none focus:border-brand-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                    <div>
                        <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">Perlu Zone / Server ID?</label>
                        <select name="has_zone_id" class="w-full px-3 py-2 bg-surface-card border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                            <option value="0" <?= old('has_zone_id', $game['has_zone_id'] ?? 0) == 0 ? 'selected' : '' ?>>Tidak (Hanya User ID)</option>
                            <option value="1" <?= old('has_zone_id', $game['has_zone_id'] ?? 0) == 1 ? 'selected' : '' ?>>Ya (Memerlukan Zone/Server ID)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">Label Zone ID</label>
                        <input type="text" name="zone_label" value="<?= old('zone_label', $game['zone_label'] ?? 'Server / Zone ID') ?>"
                            class="w-full px-3 py-2 bg-surface-card border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                    </div>
                </div>
            </div>

            <!-- Media URLs -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">URL Icon Game *</label>
                    <input type="url" name="icon" value="<?= old('icon', $game['icon'] ?? '') ?>" required
                        placeholder="https://..."
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">URL Poster / Banner Game</label>
                    <input type="url" name="poster" value="<?= old('poster', $game['poster'] ?? '') ?>"
                        placeholder="https://..."
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                </div>
            </div>

            <!-- Instructions -->
            <div>
                <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Petunjuk Topup Pelanggan</label>
                <textarea name="instructions" rows="2" placeholder="Buka profil game Anda, salin User ID dan Zone ID di bawah avatar..."
                    class="w-full px-3.5 py-2 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500"><?= old('instructions', $game['instructions'] ?? '') ?></textarea>
            </div>

            <!-- Status, Popular, and Sort Order -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Status Tampil</label>
                    <select name="status" class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                        <option value="active" <?= old('status', $game['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif (Tampil Publik)</option>
                        <option value="inactive" <?= old('status', $game['status'] ?? 'active') === 'inactive' ? 'selected' : '' ?>>Nonaktif (Sembunyikan)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Koleksi Populer</label>
                    <select name="is_popular" class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                        <option value="0" <?= old('is_popular', $game['is_popular'] ?? 0) == 0 ? 'selected' : '' ?>>Standar</option>
                        <option value="1" <?= old('is_popular', $game['is_popular'] ?? 0) == 1 ? 'selected' : '' ?>>Game Populer (Unggulan)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="<?= old('sort_order', $game['sort_order'] ?? 0) ?>"
                        class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 flex items-center justify-end gap-3 border-t border-white/5">
                <a href="/<?= esc($adminPath) ?>/katalog/game" class="px-4 py-2.5 bg-surface-base hover:bg-white/10 text-text-muted hover:text-white rounded-xl text-xs font-medium transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-brand-500 hover:bg-brand-600 text-white rounded-xl text-xs font-semibold shadow-glow-brand transition-colors cursor-pointer">
                    <?= $isEdit ? 'Simpan Perubahan Game' : 'Tambah Game ke Katalog' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

