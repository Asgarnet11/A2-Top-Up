<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="space-y-8 max-w-4xl">
    <div>
        <h1 class="font-display font-black text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
            Akun Game Tersimpan
        </h1>
        <p class="text-xs sm:text-sm text-text-muted">
            Simpan User ID dan Server Zone game favoritmu untuk pengisian otomatis lebih cepat saat checkout.
        </p>
    </div>

    <?php if (session()->has('message')): ?>
        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold flex items-center gap-2.5">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span><?= esc(session('message')) ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->has('error')): ?>
        <div class="p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-400 text-xs font-semibold flex items-center gap-2.5">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?= esc(session('error')) ?></span>
        </div>
    <?php endif; ?>

    <!-- Form: Add Saved Game Account -->
    <div class="glass p-6 sm:p-8 rounded-3xl border border-white/10 space-y-5 shadow-card">
        <h3 class="font-display font-bold text-base uppercase tracking-wider text-text-strong flex items-center gap-2">
            <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah ID Akun Game Baru</span>
        </h3>

        <form action="/dashboard/favorit" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?= csrf_field() ?>

            <!-- Game Selection -->
            <div class="space-y-1.5 sm:col-span-2">
                <label for="game_id" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                    Pilih Game <span class="text-brand-400">*</span>
                </label>
                <select
                    id="game_id"
                    name="game_id"
                    required
                    class="w-full bg-ink-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-text-strong focus:outline-none focus:ring-2 focus:ring-brand-400"
                >
                    <option value="">-- Pilih Game --</option>
                    <?php foreach ($games as $g): ?>
                        <option value="<?= (int) $g['id'] ?>"><?= esc($g['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Customer No (User ID) -->
            <div class="space-y-1.5">
                <label for="customer_no" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                    User ID Akun <span class="text-brand-400">*</span>
                </label>
                <input
                    type="text"
                    id="customer_no"
                    name="customer_no"
                    placeholder="Contoh: 12345678"
                    required
                    class="w-full bg-ink-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400"
                >
            </div>

            <!-- Server / Zone ID -->
            <div class="space-y-1.5">
                <label for="zone_id" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                    Server / Zone ID (Bila ada)
                </label>
                <input
                    type="text"
                    id="zone_id"
                    name="zone_id"
                    placeholder="Contoh: 1234"
                    class="w-full bg-ink-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400"
                >
            </div>

            <!-- Nickname / Label -->
            <div class="space-y-1.5 sm:col-span-2">
                <label for="nickname" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                    Nama Panggilan / Nickname (Opsional)
                </label>
                <input
                    type="text"
                    id="nickname"
                    name="nickname"
                    placeholder="Contoh: Akun Utama / Smurf"
                    class="w-full bg-ink-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-text-strong placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400"
                >
            </div>

            <div class="sm:col-span-2 pt-2">
                <button
                    type="submit"
                    class="cut-corner bg-brand-500 hover:bg-brand-600 text-white font-display font-bold tracking-wider text-sm px-6 py-3 uppercase shadow-glow-brand transition-all"
                >
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>

    <!-- Saved Accounts List -->
    <div class="space-y-4">
        <h3 class="font-display font-bold text-base uppercase tracking-wider text-text-strong">
            Daftar ID Tersimpan
        </h3>

        <?php if (!empty($accounts)): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php foreach ($accounts as $acc): ?>
                    <div class="glass p-5 rounded-2xl border border-white/10 space-y-3 relative group">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-brand-400 tracking-wider block">
                                    <?= esc($acc['game_name']) ?>
                                </span>
                                <h4 class="text-base font-bold text-white font-mono">
                                    <?= esc($acc['customer_no']) ?>
                                    <?php if (!empty($acc['zone_id'])): ?>
                                        <span class="text-text-muted font-normal text-xs">(<?= esc($acc['zone_id']) ?>)</span>
                                    <?php endif; ?>
                                </h4>
                                <?php if (!empty($acc['nickname'])): ?>
                                    <p class="text-xs text-text-muted font-medium"><?= esc($acc['nickname']) ?></p>
                                <?php endif; ?>
                            </div>

                            <!-- Delete Form (with CSRF) -->
                            <form action="/dashboard/favorit/delete/<?= (int) $acc['id'] ?>" method="POST" onsubmit="return confirm('Hapus akun ini dari daftar tersimpan?')">
                                <?= csrf_field() ?>
                                <button
                                    type="submit"
                                    class="p-2 rounded-xl text-text-muted hover:text-danger hover:bg-danger/10 transition-colors"
                                    title="Hapus ID Akun"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>

                        <div class="pt-2 border-t border-white/5 flex justify-between items-center text-xs">
                            <span class="text-text-muted/60 text-[11px]">Tersimpan: <?= date('d M Y', strtotime((string)$acc['created_at'])) ?></span>
                            <a href="/game/<?= esc($acc['game_slug']) ?>" class="font-bold text-brand-400 hover:underline">
                                Top Up Game Ini &rarr;
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="glass p-8 rounded-2xl text-center space-y-2">
                <p class="text-xs text-text-muted">Belum ada ID game yang tersimpan.</p>
                <p class="text-[11px] text-text-muted/60">Gunakan form di atas untuk menyimpan ID game favoritmu.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
