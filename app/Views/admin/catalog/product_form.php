<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6 max-w-2xl">
    <div>
        <div class="flex items-center gap-2 text-xs text-text-muted mb-1">
            <a href="/<?= esc($adminPath) ?>/katalog/game/<?= esc($game['id']) ?>/nominal" class="hover:text-text-strong transition-colors">&larr; Kembali ke Daftar Nominal <?= esc($game['name']) ?></a>
        </div>
        <h1 class="font-display font-bold text-2xl text-text-strong uppercase tracking-wide">
            <?= $isEdit ? 'Edit Nominal: <span class="text-brand-500">' . esc($product['name']) . '</span>' : 'Tambah <span class="text-brand-500">Nominal Baru</span>' ?>
        </h1>
    </div>

    <!-- Security Margin Guard Notice -->
    <div class="p-4 rounded-2xl bg-cyan-500/10 border border-cyan-500/20 text-cyan-300 text-xs flex items-start gap-2.5">
        <svg class="w-4 h-4 text-cyan-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        <div>
            <span class="font-semibold text-white">Sistem Proteksi Margin (Margin Guard Aktif):</span>
            Setiap produk dengan hasil kalkulasi margin negatif (harga jual &lt; harga modal) akan otomatis dipaksa menjadi status <strong>inactive</strong> dan memicu log peringatan keamanan demi melindungi saldo provider.
        </div>
    </div>

    <div class="bg-surface-card border border-white/5 rounded-3xl p-6 sm:p-8">
        <form action="<?= $isEdit ? '/' . esc($adminPath) . '/katalog/nominal/' . esc($product['id']) . '/edit' : '/' . esc($adminPath) . '/katalog/game/' . esc($game['id']) . '/nominal/tambah' ?>" method="post" class="space-y-5">
            <?= csrf_field() ?>

            <!-- Name -->
            <div>
                <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Nama Nominal Item *</label>
                <input type="text" name="name" value="<?= old('name', $product['name'] ?? '') ?>" required
                    placeholder="Contoh: 86 Diamonds, Weekly Diamond Pass..."
                    class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
            </div>

            <!-- Provider SKU -->
            <div>
                <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">SKU / Kode Produk Provider (Digiflazz) *</label>
                <input type="text" name="provider_sku" value="<?= old('provider_sku', $product['provider_sku'] ?? '') ?>" required
                    placeholder="Contoh: ML86, MLWDP..."
                    class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs font-mono text-text-strong focus:outline-none focus:border-brand-500">
            </div>

            <!-- Pricing & Margin Calculation Box -->
            <div class="p-4 bg-surface-base rounded-2xl border border-white/5 space-y-4">
                <div class="text-xs font-semibold text-brand-400 uppercase tracking-wider">Kalkulasi Harga & Margin</div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <!-- Base Price -->
                    <div>
                        <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1">Harga Modal (Rp) *</label>
                        <input type="number" id="base_price" name="base_price" step="0.01" min="0" value="<?= old('base_price', $product['base_price'] ?? 0) ?>" required
                            class="w-full px-3 py-2 bg-surface-card border border-white/10 rounded-xl text-xs font-mono text-text-strong focus:outline-none focus:border-brand-500"
                            oninput="recalculateSellPrice()">
                    </div>

                    <!-- Margin Type -->
                    <div>
                        <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1">Tipe Margin</label>
                        <select id="margin_type" name="margin_type" class="w-full px-3 py-2 bg-surface-card border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500"
                            onchange="recalculateSellPrice()">
                            <option value="percentage" <?= old('margin_type', $product['margin_type'] ?? 'percentage') === 'percentage' ? 'selected' : '' ?>>Persentase (%)</option>
                            <option value="fixed" <?= old('margin_type', $product['margin_type'] ?? 'percentage') === 'fixed' ? 'selected' : '' ?>>Nominal Tetap (Rp)</option>
                        </select>
                    </div>

                    <!-- Margin Value -->
                    <div>
                        <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1">Nilai Margin *</label>
                        <input type="number" id="margin_value" name="margin_value" step="0.01" value="<?= old('margin_value', $product['margin_value'] ?? 5) ?>" required
                            class="w-full px-3 py-2 bg-surface-card border border-white/10 rounded-xl text-xs font-mono text-text-strong focus:outline-none focus:border-brand-500"
                            oninput="recalculateSellPrice()">
                    </div>
                </div>

                <!-- Live Preview Result -->
                <div class="p-3 bg-surface-dark border border-white/5 rounded-xl flex items-center justify-between text-xs">
                    <div>
                        <span class="text-text-muted">Estimasi Harga Jual:</span>
                        <span id="preview_sell_price" class="font-mono font-bold text-emerald-400 text-sm ml-1 tabular-nums">Rp 0</span>
                    </div>
                    <div id="preview_margin_guard_status">
                        <!-- Filled by JS -->
                    </div>
                </div>
            </div>

            <!-- Status & Promo -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Status Produk</label>
                    <select name="status" class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                        <option value="active" <?= old('status', $product['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif (Tersedia untuk Checkout)</option>
                        <option value="inactive" <?= old('status', $product['status'] ?? 'active') === 'inactive' ? 'selected' : '' ?>>Nonaktif (Disembunyikan)</option>
                        <option value="empty" <?= old('status', $product['status'] ?? 'active') === 'empty' ? 'selected' : '' ?>>Stok Kosong</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Item Promo?</label>
                    <select name="is_promo" class="w-full px-3.5 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
                        <option value="0" <?= old('is_promo', $product['is_promo'] ?? 0) == 0 ? 'selected' : '' ?>>Bukan Promo</option>
                        <option value="1" <?= old('is_promo', $product['is_promo'] ?? 0) == 1 ? 'selected' : '' ?>>Ya, Beri Badge Promo</option>
                    </select>
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 flex items-center justify-end gap-3 border-t border-white/5">
                <a href="/<?= esc($adminPath) ?>/katalog/game/<?= esc($game['id']) ?>/nominal" class="px-4 py-2.5 bg-surface-base hover:bg-white/10 text-text-muted hover:text-white rounded-xl text-xs font-medium transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-brand-500 hover:bg-brand-600 text-white rounded-xl text-xs font-semibold shadow-glow-brand transition-colors cursor-pointer">
                    <?= $isEdit ? 'Simpan Perubahan Nominal' : 'Tambah Nominal' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<script {csp-script-nonce}>
function recalculateSellPrice() {
    const base = parseFloat(document.getElementById('base_price').value) || 0;
    const type = document.getElementById('margin_type').value;
    const value = parseFloat(document.getElementById('margin_value').value) || 0;

    let sell = base;
    if (type === 'percentage') {
        const marginAmount = Math.round((base * value) / 100);
        sell = base + marginAmount;
    } else {
        sell = base + value;
    }

    document.getElementById('preview_sell_price').innerText = 'Rp ' + Math.max(0, sell).toLocaleString('id-ID');

    const statusEl = document.getElementById('preview_margin_guard_status');
    if (sell < base) {
        statusEl.innerHTML = '<span class="text-rose-400 font-mono text-xs font-bold">⚠️ MARGIN NEGATIF! Akan otomatis dinonaktifkan</span>';
    } else {
        const profit = sell - base;
        statusEl.innerHTML = '<span class="text-emerald-400 font-mono text-xs font-semibold tabular-nums">+Rp ' + profit.toLocaleString('id-ID') + ' margin laba</span>';
    }
}
document.addEventListener('DOMContentLoaded', recalculateSellPrice);
</script>
<?= $this->endSection() ?>
