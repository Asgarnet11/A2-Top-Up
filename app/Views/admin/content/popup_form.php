<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                <?= $isEdit ? 'Edit' : 'Tambah' ?> <span class="text-brand-400">Pop-up Promo</span>
            </h1>
            <p class="text-xs sm:text-sm text-text-muted mt-1 max-w-[65ch]">
                Konfigurasi pop-up promosi dengan unggah gambar WebP otomatis dan penargetan frekuensi.
            </p>
        </div>

        <a href="/<?= esc($adminPath) ?>/konten/popup" class="px-4 py-2 bg-surface-base hover:bg-white/10 text-text-strong border border-white/10 rounded-xl text-xs font-sans font-medium transition-colors">
            Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-6 sm:p-8" x-data="popupFormPreview()">
        <form action="<?= $isEdit ? "/{$adminPath}/konten/popup/{$popup['id']}/edit" : "/{$adminPath}/konten/popup/tambah" ?>" method="post" enctype="multipart/form-data" class="space-y-6 font-sans">
            <?= csrf_field() ?>

            <!-- Title & Alt Text -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">
                        Judul Internal <span class="text-brand-400">*</span>
                    </label>
                    <input type="text" name="title" value="<?= old('title', $popup['title'] ?? '') ?>" placeholder="Misal: Promo Weekend Top Up MLBB" required class="w-full px-4 py-3 bg-surface-base border border-white/10 rounded-xl text-xs sm:text-sm text-text-strong placeholder:text-text-muted focus:outline-none focus:border-brand-500 transition-colors">
                    <p class="text-xs text-text-muted mt-1.5">Nama internal untuk pengingat promosi.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">
                        Alt Text (Aksesibilitas) <span class="text-brand-400">*</span>
                    </label>
                    <input type="text" name="alt_text" value="<?= old('alt_text', $popup['alt_text'] ?? '') ?>" placeholder="Deskripsi gambar untuk pembaca layar" required class="w-full px-4 py-3 bg-surface-base border border-white/10 rounded-xl text-xs sm:text-sm text-text-strong placeholder:text-text-muted focus:outline-none focus:border-brand-500 transition-colors">
                    <p class="text-xs text-text-muted mt-1.5">Deskripsi banner bagi pengguna tuna netra / screen reader.</p>
                </div>
            </div>

            <!-- Image Upload Section with Live Preview -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2 border-t border-white/5">
                <!-- Desktop Banner Image -->
                <div class="space-y-3">
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider">
                        Gambar Desktop (Rekomendasi: 480x600 px) <span class="text-brand-400">*</span>
                    </label>
                    <input type="file" name="image_desktop_file" accept="image/png,image/jpeg,image/webp" @change="previewDesktop($event)" class="w-full px-3 py-2 bg-surface-base border border-white/10 rounded-xl text-xs text-text-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-500 file:text-white hover:file:bg-brand-600 cursor-pointer">
                    <input type="hidden" name="image_desktop" value="<?= esc($popup['image_desktop'] ?? '') ?>" x-model="desktopPath">

                    <!-- Preview Frame -->
                    <div class="p-3 rounded-2xl bg-surface-dark border border-white/10 flex flex-col items-center justify-center min-h-[160px]">
                        <template x-if="desktopPreview || desktopPath">
                            <div class="space-y-1 text-center">
                                <img :src="desktopPreview || desktopPath" alt="Pratinjau Desktop" class="max-h-48 max-w-full rounded-xl object-contain border border-white/10 shadow-md">
                                <span class="text-xs font-mono text-emerald-400 block mt-1">Pratinjau Desktop WebP</span>
                            </div>
                        </template>
                        <template x-if="!desktopPreview && !desktopPath">
                            <span class="text-xs text-text-muted">Pilih berkas JPG/PNG untuk dikonversi otomatis ke WebP</span>
                        </template>
                    </div>
                </div>

                <!-- Mobile Banner Image (Optional) -->
                <div class="space-y-3">
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider">
                        Gambar Mobile (Opsional)
                    </label>
                    <input type="file" name="image_mobile_file" accept="image/png,image/jpeg,image/webp" @change="previewMobile($event)" class="w-full px-3 py-2 bg-surface-base border border-white/10 rounded-xl text-xs text-text-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-surface-card file:text-text-strong hover:file:bg-white/10 cursor-pointer">
                    <input type="hidden" name="image_mobile" value="<?= esc($popup['image_mobile'] ?? '') ?>" x-model="mobilePath">

                    <!-- Preview Frame -->
                    <div class="p-3 rounded-2xl bg-surface-dark border border-white/10 flex flex-col items-center justify-center min-h-[160px]">
                        <template x-if="mobilePreview || mobilePath">
                            <div class="space-y-1 text-center">
                                <img :src="mobilePreview || mobilePath" alt="Pratinjau Mobile" class="max-h-48 max-w-full rounded-xl object-contain border border-white/10 shadow-md">
                                <span class="text-xs font-mono text-emerald-400 block mt-1">Pratinjau Mobile WebP</span>
                            </div>
                        </template>
                        <template x-if="!mobilePreview && !mobilePath">
                            <span class="text-xs text-text-muted">Bila kosong, otomatis menggunakan gambar desktop</span>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Target URL & Button Text -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2 border-t border-white/5">
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">
                        Target URL / Rute Tujuan
                    </label>
                    <input type="text" name="target_url" value="<?= old('target_url', $popup['target_url'] ?? '') ?>" placeholder="/game/mobile-legends atau https://..." class="w-full px-4 py-3 bg-surface-base border border-white/10 rounded-xl text-xs sm:text-sm text-text-strong placeholder:text-text-muted focus:outline-none focus:border-brand-500 font-mono transition-colors">
                    <p class="text-xs text-text-muted mt-1.5">Tujuan klik saat banner ditekan.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">
                        Teks Tombol Aksi
                    </label>
                    <input type="text" name="button_text" value="<?= old('button_text', $popup['button_text'] ?? 'Klaim Promo') ?>" placeholder="Klaim Promo" class="w-full px-4 py-3 bg-surface-base border border-white/10 rounded-xl text-xs sm:text-sm text-text-strong placeholder:text-text-muted focus:outline-none focus:border-brand-500 transition-colors">
                    <p class="text-xs text-text-muted mt-1.5">Label pada tombol tindakan pop-up.</p>
                </div>
            </div>

            <!-- Frequency, Priority & Status -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2 border-t border-white/5">
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">
                        Frekuensi Tampil <span class="text-brand-400">*</span>
                    </label>
                    <select name="frequency" class="w-full px-4 py-3 bg-surface-base border border-white/10 rounded-xl text-xs sm:text-sm text-text-strong focus:outline-none focus:border-brand-500 transition-colors">
                        <option value="once_per_session" <?= old('frequency', $popup['frequency'] ?? '') === 'once_per_session' ? 'selected' : '' ?>>1 Kali per Sesi (SessionStorage)</option>
                        <option value="once_per_day" <?= old('frequency', $popup['frequency'] ?? 'once_per_day') === 'once_per_day' ? 'selected' : '' ?>>1 Kali per 24 Jam (Rekomendasi)</option>
                        <option value="once_per_week" <?= old('frequency', $popup['frequency'] ?? '') === 'once_per_week' ? 'selected' : '' ?>>1 Kali per Minggu</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">
                        Prioritas (Tinggi = Diutamakan) <span class="text-brand-400">*</span>
                    </label>
                    <input type="number" name="priority" value="<?= old('priority', $popup['priority'] ?? 10) ?>" min="0" max="999" class="w-full px-4 py-3 bg-surface-base border border-white/10 rounded-xl text-xs sm:text-sm text-text-strong font-mono focus:outline-none focus:border-brand-500 transition-colors">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">
                        Status Publikasi <span class="text-brand-400">*</span>
                    </label>
                    <select name="is_active" class="w-full px-4 py-3 bg-surface-base border border-white/10 rounded-xl text-xs sm:text-sm text-text-strong focus:outline-none focus:border-brand-500 transition-colors">
                        <option value="1" <?= old('is_active', (string) ($popup['is_active'] ?? '1')) === '1' ? 'selected' : '' ?>>Aktif (Publikasikan)</option>
                        <option value="0" <?= old('is_active', (string) ($popup['is_active'] ?? '1')) === '0' ? 'selected' : '' ?>>Nonaktif (Draft)</option>
                    </select>
                </div>
            </div>

            <!-- Schedule Dates -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2 border-t border-white/5">
                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">
                        Waktu Mulai Tayang (Opsional)
                    </label>
                    <input type="datetime-local" name="start_at" value="<?= old('start_at', !empty($popup['start_at']) ? date('Y-m-d\TH:i', strtotime($popup['start_at'])) : '') ?>" class="w-full px-4 py-3 bg-surface-base border border-white/10 rounded-xl text-xs sm:text-sm text-text-strong focus:outline-none focus:border-brand-500 font-mono transition-colors">
                    <p class="text-xs text-text-muted mt-1.5">Kosongkan jika ingin langsung tayang.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">
                        Waktu Selesai Tayang (Opsional)
                    </label>
                    <input type="datetime-local" name="end_at" value="<?= old('end_at', !empty($popup['end_at']) ? date('Y-m-d\TH:i', strtotime($popup['end_at'])) : '') ?>" class="w-full px-4 py-3 bg-surface-base border border-white/10 rounded-xl text-xs sm:text-sm text-text-strong focus:outline-none focus:border-brand-500 font-mono transition-colors">
                    <p class="text-xs text-text-muted mt-1.5">Kosongkan jika berlaku tanpa batas waktu.</p>
                </div>
            </div>

            <!-- Routes (show_on) -->
            <div class="pt-2 border-t border-white/5 space-y-2">
                <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider">
                    Target Rute Halaman (Pisahkan dengan baris baru atau koma)
                </label>
                <?php
                $currentShowOn = old('show_on');
                if ($currentShowOn === null && !empty($popup['show_on'])) {
                    $decoded = json_decode($popup['show_on'], true);
                    $currentShowOn = is_array($decoded) ? implode("\n", $decoded) : $popup['show_on'];
                }
                $currentShowOn = $currentShowOn ?? "/\n/game";
                ?>
                <textarea name="show_on" rows="3" class="w-full px-4 py-3 bg-surface-base border border-white/10 rounded-xl text-xs sm:text-sm text-text-strong font-mono focus:outline-none focus:border-brand-500 transition-colors" placeholder="/&#10;/game"><?= esc($currentShowOn) ?></textarea>
                <p class="text-xs text-text-muted leading-relaxed">
                    Default hanya beranda (<code class="text-text-strong">/</code>) dan katalog (<code class="text-text-strong">/game</code>). Sistem secara ketat melarang pop-up muncul pada halaman checkout, lacak pesanan, atau dashboard pengguna.
                </p>
            </div>

            <!-- Submit Button -->
            <div class="pt-6 border-t border-white/5 flex items-center justify-end gap-3">
                <a href="/<?= esc($adminPath) ?>/konten/popup" class="px-5 py-2.5 bg-surface-base hover:bg-white/10 text-text-strong border border-white/10 rounded-xl text-xs font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-brand-500 hover:bg-brand-600 text-white rounded-xl text-xs font-semibold shadow-glow-brand transition-all cursor-pointer">
                    <?= $isEdit ? 'Simpan Perubahan' : 'Terbitkan Pop-up' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<script {csp-script-nonce}>
function popupFormPreview() {
    return {
        desktopPath: <?= json_encode($popup['image_desktop'] ?? '') ?>,
        mobilePath: <?= json_encode($popup['image_mobile'] ?? '') ?>,
        desktopPreview: '',
        mobilePreview: '',
        previewDesktop(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => { this.desktopPreview = e.target.result; };
            reader.readAsDataURL(file);
        },
        previewMobile(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => { this.mobilePreview = e.target.result; };
            reader.readAsDataURL(file);
        }
    };
}
</script>
<?= $this->endSection() ?>
