<?= $this->extend('layouts/public') ?>

<?= $this->section('head') ?>
<?php
    $prices = array_map(static fn ($p) => (float) ($p['sell_price'] ?? 0), $products);
    $lowPrice = ! empty($prices) ? min($prices) : 0;
    $highPrice = ! empty($prices) ? max($prices) : 0;
    $ldImage = $metaImage ?? base_url('assets/img/icon.svg');
?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "Product",
            "name": "Top Up <?= esc($game['name'], 'js') ?>",
            "description": "<?= esc($metaDescription ?? ('Top up ' . $game['name'] . ' resmi dan otomatis 24 jam.'), 'js') ?>",
            "image": "<?= esc($ldImage, 'js') ?>",
            "brand": {
                "@type": "Brand",
                "name": "<?= esc($game['publisher'] ?? $game['name'], 'js') ?>"
            },
            "offers": {
                "@type": "AggregateOffer",
                "priceCurrency": "IDR",
                "lowPrice": "<?= (int) $lowPrice ?>",
                "highPrice": "<?= (int) $highPrice ?>",
                "offerCount": "<?= count($products) ?>",
                "availability": "https://schema.org/InStock"
            }
        },
        {
            "@type": "BreadcrumbList",
            "itemListElement": [
                {"@type": "ListItem", "position": 1, "name": "Beranda", "item": "<?= base_url() ?>"},
                {"@type": "ListItem", "position": 2, "name": "Katalog Game", "item": "<?= base_url('game') ?>"},
                {"@type": "ListItem", "position": 3, "name": "<?= esc($game['name'], 'js') ?>", "item": "<?= base_url('game/' . $game['slug']) ?>"}
            ]
        }
    ]
}
</script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 pb-28 lg:pb-12" x-data="topupForm()">
    <?php if (session()->has('error')): ?>
        <div class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-sm flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?= esc(session('error')) ?></span>
        </div>
    <?php endif; ?>

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 mb-6 text-xs text-text-muted" aria-label="Breadcrumb">
        <a href="/" class="hover:text-brand-400 transition-colors">Beranda</a>
        <span class="text-text-muted">/</span>
        <a href="/game" class="hover:text-brand-400 transition-colors">Daftar Game</a>
        <span class="text-text-muted">/</span>
        <span class="text-text-strong font-semibold truncate"><?= esc($game['name']) ?></span>
    </nav>

    <!-- Game Banner / Header Info -->
    <div class="relative overflow-hidden bg-ink-900 border border-white/10 rounded-3xl p-5 sm:p-7 mb-8">
        <div class="absolute -right-16 -top-16 w-80 h-80 bg-brand-600/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center gap-5 sm:gap-6">
            <?php
                $gameImage = $game['image'] ?? $game['icon'] ?? null;
                $slug = $game['slug'] ?? '';
                if (! empty($slug)) {
                    foreach (['webp', 'png', 'jpg', 'jpeg'] as $ext) {
                        if (file_exists(FCPATH . "assets/img/games/{$slug}.{$ext}")) {
                            $gameImage = "/assets/img/games/{$slug}.{$ext}";
                            break;
                        }
                    }
                }
            ?>
            <?php if (! empty($gameImage)): ?>
                <img src="<?= esc($gameImage) ?>" alt="<?= esc($game['name']) ?>" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover bg-ink-800 border border-brand-500/40 p-1 shrink-0 shadow-card">
            <?php else: ?>
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-ink-800 border border-brand-500/40 p-2 shrink-0 flex items-center justify-center shadow-card">
                    <span class="font-display font-black text-2xl text-brand-400 uppercase tracking-wider text-center">
                        <?= esc(substr($game['name'], 0, 3)) ?>
                    </span>
                </div>
            <?php endif; ?>

            <div class="space-y-2 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded text-xs font-bold uppercase tracking-wider bg-brand-500 text-white">
                        <?= esc($game['category']) ?>
                    </span>
                    <span class="text-xs font-semibold text-text-muted">
                        <?= esc($game['publisher'] ?? 'Official') ?>
                    </span>
                    <span class="inline-flex items-center gap-1 text-xs font-mono text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Fulfillment Otomatis 24 Jam</span>
                    </span>
                </div>
                <h1 class="font-display font-black text-2xl sm:text-4xl text-text-strong uppercase tracking-tight">
                    Top Up <?= esc($game['name']) ?>
                </h1>
                <p class="text-xs sm:text-sm text-text-muted max-w-2xl leading-relaxed">
                    <?= esc($game['instructions'] ?? 'Masukkan akun dengan benar. Proses otomatis 10 - 60 detik langsung masuk ke akun Anda.') ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Main Layout Grid: Steps (Left) + Sticky Summary (Right) -->
    <form id="topup-form" action="<?= base_url('order') ?>" method="post" @submit="handleSubmit" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <?= csrf_field() ?>
        <input type="hidden" name="game_id" value="<?= (int) $game['id'] ?>">
        <input type="hidden" name="product_id" :value="selectedProductId">
        <input type="hidden" name="payment_method" :value="selectedPaymentCode">
        <input type="hidden" name="idempotency_key" :value="idempotencyKey">
        <input type="hidden" name="promo_code" :value="appliedPromoCode">

        <!-- Left Column: 4 Form Steps -->
        <div class="lg:col-span-8 space-y-7">

            <!-- LANGKAH 1: Masukkan Data Akun Game -->
            <section class="bg-ink-900 border border-white/10 rounded-3xl p-5 sm:p-7 space-y-5" id="step-1">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-full bg-brand-500 text-white font-sans font-bold flex items-center justify-center text-xs shadow">
                            1
                        </div>
                        <h2 class="font-sans font-black text-lg sm:text-xl uppercase tracking-wider text-text-strong">
                            Masukkan Data Akun
                        </h2>
                    </div>

                    <!-- Petunjuk Modal Trigger -->
                    <button
                        type="button"
                        @click="guideModalOpen = true"
                        class="text-xs text-brand-400 hover:text-brand-300 font-semibold flex items-center gap-1.5 transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Petunjuk ID</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 <?= $game['has_zone'] ? 'sm:grid-cols-2' : '' ?> gap-4">
                    <!-- User ID Input -->
                    <div class="space-y-1.5">
                        <label for="customer_no" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                            <?= esc($game['user_id_label'] ?? 'User ID') ?> <span class="text-brand-400">*</span>
                        </label>
                        <div class="relative">
                            <input
                                type="text"
                                id="customer_no"
                                name="customer_no"
                                x-model="customerNo"
                                @input="validateUserId"
                                placeholder="Contoh: 12345678"
                                required
                                class="w-full bg-ink-950 border rounded-xl px-4 py-3 text-sm text-text-strong placeholder:text-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all font-mono"
                                :class="userIdError ? 'border-rose-500 focus:ring-rose-500' : (customerNo && !userIdError ? 'border-emerald-500/60 focus:ring-emerald-400' : 'border-white/10')"
                            >
                            <span x-show="customerNo && !userIdError" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-emerald-400 pointer-events-none" style="display: none;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                        </div>
                        <!-- Inline Validation Error -->
                        <p x-show="userIdError" x-text="userIdError" class="text-xs text-rose-400 font-medium" style="display: none;"></p>
                    </div>

                    <!-- Server / Zone ID Input (Conditional) -->
                    <?php if ($game['has_zone']): ?>
                        <div class="space-y-1.5">
                            <label for="zone_id" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                                <?= esc($game['zone_label'] ?? 'Server / Zone ID') ?> <span class="text-brand-400">*</span>
                            </label>
                            <input
                                type="text"
                                id="zone_id"
                                name="zone_id"
                                x-model="zoneId"
                                placeholder="Contoh: 1234"
                                required
                                class="w-full bg-ink-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-text-strong placeholder:text-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all font-mono"
                            >
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Nickname Checker Action & Verification Status -->
                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                    <button
                        type="button"
                        @click="checkNickname"
                        :disabled="isCheckingNickname || !customerNo.trim() || (<?= $game['has_zone'] ? 'true' : 'false' ?> && !zoneId.trim())"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-ink-950 hover:bg-ink-800 border border-white/10 text-xs font-semibold text-text-strong hover:text-white transition-all disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                    >
                        <span x-show="isCheckingNickname" class="inline-flex">
                            <?= view('components/spinner', ['size' => 'sm', 'variant' => 'eclipse']) ?>
                        </span>
                        <svg x-show="!isCheckingNickname" class="w-3.5 h-3.5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span x-text="isCheckingNickname ? 'Memeriksa...' : 'Cek Nama Akun'">Cek Nama Akun</span>
                    </button>
                    <div x-show="verifiedNickname" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-500/10 border border-emerald-500/20 text-xs font-mono font-bold text-emerald-400" style="display: none;">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="'Nama Akun: ' + verifiedNickname"></span>
                    </div>
                </div>
                <p x-show="nicknameError" x-text="nicknameError" class="text-xs text-rose-400 font-medium" style="display: none;"></p>

                <div class="rounded-xl bg-ink-950/70 border border-white/5 p-3 flex items-start gap-2.5 text-xs text-text-muted">
                    <svg class="w-4 h-4 text-brand-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span><?= esc($game['instructions'] ?? 'Masukkan User ID Anda dengan benar agar item langsung masuk ke akun tanpa kendala.') ?></span>
                </div>
            </section>

            <!-- LANGKAH 2: Pilih Nominal Top Up -->
            <section class="bg-ink-900 border border-white/10 rounded-3xl p-5 sm:p-7 space-y-5" id="step-2">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-full bg-brand-500 text-white font-sans font-bold flex items-center justify-center text-xs shadow">
                            2
                        </div>
                        <div>
                            <h2 class="font-sans font-black text-lg sm:text-xl uppercase tracking-wider text-text-strong">
                                Pilih Nominal
                            </h2>
                            <p class="text-xs text-text-muted">Pilih paket item game atau voucher yang diinginkan</p>
                        </div>
                    </div>
                    <span class="text-xs font-mono text-text-muted hidden sm:inline"><?= count($products) ?> Pilihan Tersedia</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <?php foreach ($products as $product): ?>
                        <button
                            type="button"
                            @click="selectProduct(<?= (int) $product['id'] ?>, '<?= esc($product['name']) ?>', <?= (float) $product['sell_price'] ?>)"
                            class="relative text-left p-3.5 sm:p-4 rounded-2xl border transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-brand-400 cursor-pointer group"
                            :class="selectedProductId === <?= (int) $product['id'] ?> ? 'bg-ink-950 border-brand-500 shadow-glow-brand ring-1 ring-brand-500' : 'bg-ink-950/60 border-white/10 hover:border-white/20 hover:bg-ink-950'"
                        >
                            <?php if (! empty($product['badge'])): ?>
                                <span class="absolute -top-2.5 right-3 px-2 py-0.5 rounded text-xs font-bold uppercase tracking-wider bg-brand-500 text-white shadow">
                                    <?= esc($product['badge']) ?>
                                </span>
                            <?php endif; ?>

                            <div class="space-y-1">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-sans font-bold text-xs sm:text-sm text-text-strong tracking-normal group-hover:text-brand-400 transition-colors leading-snug">
                                        <?= esc($product['name']) ?>
                                    </h3>
                                    <!-- Selection dot indicator -->
                                    <div
                                        class="w-3.5 h-3.5 rounded-full border flex items-center justify-center shrink-0 ml-1"
                                        :class="selectedProductId === <?= (int) $product['id'] ?> ? 'border-brand-500 bg-brand-500' : 'border-white/20'"
                                    >
                                        <div x-show="selectedProductId === <?= (int) $product['id'] ?>" class="w-1.5 h-1.5 rounded-full bg-white"></div>
                                    </div>
                                </div>
                                <div class="font-sans font-bold text-sm sm:text-base text-brand-400 tabular-nums">
                                    Rp <?= number_format((float) $product['sell_price'], 0, ',', '.') ?>
                                </div>
                            </div>
                        </button>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- LANGKAH 3: Pilih Metode Pembayaran -->
            <section class="bg-ink-900 border border-white/10 rounded-3xl p-5 sm:p-7 space-y-5" id="step-3">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-full bg-brand-500 text-white font-sans font-bold flex items-center justify-center text-xs shadow">
                            3
                        </div>
                        <div>
                            <h2 class="font-sans font-black text-lg sm:text-xl uppercase tracking-wider text-text-strong">
                                Pilih Metode Pembayaran
                            </h2>
                            <p class="text-xs text-text-muted">Konfirmasi instan &bull; Biaya admin transparan</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-5">
                    <?php foreach ($paymentMethods as $group): ?>
                        <div class="space-y-2.5">
                            <span class="text-xs font-bold uppercase tracking-wider text-brand-400 block font-mono">
                                <?= esc($group['group']) ?>
                            </span>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <?php foreach ($group['methods'] as $m): ?>
                                    <button
                                        type="button"
                                        @click="selectPayment('<?= esc($m['code']) ?>', '<?= esc($m['name']) ?>', '<?= esc($m['fee_type']) ?>', <?= (float) $m['fee_rate'] ?>, <?= (float) $m['min_fee'] ?>)"
                                        class="flex items-center justify-between p-3.5 rounded-2xl border text-left transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-brand-400 cursor-pointer group"
                                        :class="selectedPaymentCode === '<?= esc($m['code']) ?>' ? 'bg-ink-950 border-brand-500 shadow-glow-brand ring-1 ring-brand-500' : 'bg-ink-950/60 border-white/10 hover:border-white/20 hover:bg-ink-950'"
                                    >
                                        <div class="flex items-center gap-3 min-w-0">
                                            <!-- Official Payment Logo SVG -->
                                            <?php if (! empty($m['logo'])): ?>
                                                <img src="<?= esc($m['logo']) ?>" alt="<?= esc($m['name']) ?>" class="w-14 h-8 object-contain rounded-md bg-white p-1 shrink-0 border border-white/10 shadow-sm">
                                            <?php else: ?>
                                                <div class="w-14 h-8 rounded-md bg-white/10 flex items-center justify-center font-bold text-xs text-white shrink-0">
                                                    <?= strtoupper(substr($m['code'], 0, 3)) ?>
                                                </div>
                                            <?php endif; ?>

                                            <div class="min-w-0">
                                                <div class="font-sans font-bold text-xs sm:text-sm text-text-strong uppercase tracking-wide truncate">
                                                    <?= esc($m['name']) ?>
                                                </div>
                                                <div class="text-xs text-text-muted font-mono">
                                                    Biaya: <?= $m['fee_type'] === 'percentage' ? ($m['fee_rate'] * 100) . '%' : 'Rp ' . number_format($m['fee_rate'], 0, ',', '.') ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="text-right shrink-0 pl-2">
                                            <!-- Dynamic Calculated Total for this Payment Channel -->
                                            <div class="font-sans font-bold text-xs sm:text-sm text-brand-400 tabular-nums" x-text="formatRupiah(calculateTotalForMethod('<?= esc($m['fee_type']) ?>', <?= (float) $m['fee_rate'] ?>, <?= (float) $m['min_fee'] ?>))">
                                                -
                                            </div>
                                            <?php if (! empty($m['badge'])): ?>
                                                <span class="inline-block px-1.5 py-0.2 rounded text-xs font-bold bg-white/5 border border-white/10 text-emerald-400 uppercase">
                                                    <?= esc($m['badge']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- LANGKAH 4: Kontak Bukti Pembayaran -->
            <section class="bg-ink-900 border border-white/10 rounded-3xl p-5 sm:p-7 space-y-4" id="step-4">
                <div class="flex items-center gap-3 pb-3 border-b border-white/10">
                    <div class="w-7 h-7 rounded-full bg-brand-500 text-white font-sans font-bold flex items-center justify-center text-xs shadow">
                        4
                    </div>
                    <div>
                        <h2 class="font-sans font-black text-lg sm:text-xl uppercase tracking-wider text-text-strong">
                            Nomor Kontak
                        </h2>
                        <p class="text-xs text-text-muted">Untuk bukti transaksi dan notifikasi status pesanan</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="space-y-1.5">
                        <label for="contact" class="block text-xs font-bold uppercase tracking-wider text-text-strong">
                            Nomor WhatsApp atau Email Aktif <span class="text-brand-400">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-text-muted">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </span>
                            <input
                                type="text"
                                id="contact"
                                name="contact"
                                x-model="contact"
                                placeholder="Contoh: 081234567890 atau email@domain.com"
                                required
                                class="w-full bg-ink-950 border border-white/10 rounded-xl pl-10 pr-4 py-3 text-sm text-text-strong placeholder:text-text-muted focus:outline-none focus:ring-2 focus:ring-brand-400 transition-all font-mono"
                            >
                        </div>
                    </div>
                    <p class="text-xs text-text-muted">
                        Invoice pembayaran, status pengisian, dan riwayat pesanan dikirimkan secara otomatis ke kontak ini.
                    </p>
                </div>
            </section>
        </div>

        <!-- Right Column: LANGKAH 5 Sticky Ringkasan Pesanan (Desktop) -->
        <div class="lg:col-span-4 sticky top-24 space-y-4">
            <div class="bg-ink-900 border border-white/10 rounded-3xl p-5 sm:p-6 space-y-5 shadow-card">
                <div class="flex items-center gap-3 pb-3 border-b border-white/10">
                    <div class="w-7 h-7 rounded-full bg-brand-500 text-white font-sans font-bold flex items-center justify-center text-xs shadow">
                        5
                    </div>
                    <h3 class="font-sans font-black text-lg uppercase tracking-wider text-text-strong">
                        Ringkasan Pesanan
                    </h3>
                </div>

                <div class="space-y-3 text-xs">
                    <!-- Game Info -->
                    <div class="flex justify-between py-1 border-b border-white/5">
                        <span class="text-text-muted">Game</span>
                        <span class="font-bold text-text-strong"><?= esc($game['name']) ?></span>
                    </div>

                    <!-- User ID -->
                    <div class="flex justify-between py-1 border-b border-white/5">
                        <span class="text-text-muted">ID Akun</span>
                        <span class="font-bold text-text-strong font-mono" x-text="customerNo ? customerNo + (zoneId ? ' (' + zoneId + ')' : '') : '-'">-</span>
                    </div>

                    <!-- Selected Product Item -->
                    <div class="flex justify-between py-1 border-b border-white/5">
                        <span class="text-text-muted">Item Nominal</span>
                        <span class="font-bold text-text-strong text-right" x-text="selectedProductName || 'Belum dipilih'">Belum dipilih</span>
                    </div>

                    <!-- Selected Payment -->
                    <div class="flex justify-between py-1 border-b border-white/5">
                        <span class="text-text-muted">Metode Pembayaran</span>
                        <span class="font-bold text-text-strong uppercase font-mono" x-text="selectedPaymentName || 'Belum dipilih'">Belum dipilih</span>
                    </div>

                    <!-- Promo Code Box -->
                    <div class="p-3 rounded-2xl bg-ink-950 border border-white/10 space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="promo_input" class="text-xs font-bold uppercase tracking-wider text-text-strong flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                <span>Kode Promo</span>
                            </label>
                            <span x-show="appliedPromoCode" class="text-xs text-emerald-400 font-bold font-mono" style="display: none;">Aktif</span>
                        </div>

                        <div x-show="!appliedPromoCode" class="flex gap-2">
                            <input
                                type="text"
                                id="promo_input"
                                x-model="promoInput"
                                placeholder="Contoh: PROMOHEMAT"
                                class="flex-1 min-w-0 bg-ink-900 border border-white/10 rounded-xl px-3 py-2 text-xs font-mono uppercase text-text-strong placeholder:text-text-muted focus:outline-none focus:ring-1 focus:ring-brand-400"
                                @keydown.enter.prevent="applyPromo"
                            >
                            <button
                                type="button"
                                @click="applyPromo"
                                :disabled="isApplyingPromo || !promoInput.trim()"
                                class="px-3.5 py-2 rounded-xl bg-brand-500 hover:bg-brand-600 disabled:opacity-40 disabled:cursor-not-allowed text-white text-xs font-bold tracking-wider uppercase transition-colors shrink-0 flex items-center gap-1.5 cursor-pointer"
                            >
                                <span x-show="isApplyingPromo" class="inline-flex">
                                    <?= view('components/spinner', ['size' => 'sm', 'variant' => 'eclipse']) ?>
                                </span>
                                <span x-text="isApplyingPromo ? '...' : 'Gunakan'">Gunakan</span>
                            </button>
                        </div>

                        <!-- Active Promo Pill -->
                        <div x-show="appliedPromoCode" class="flex items-center justify-between p-2 rounded-xl bg-emerald-500/10 border border-emerald-500/30" style="display: none;">
                            <div class="flex items-center gap-1.5 text-xs text-emerald-400 font-mono font-bold truncate">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="truncate" x-text="appliedPromoCode + ' (-' + formatRupiah(promoDiscount) + ')'"></span>
                            </div>
                            <button type="button" @click="removePromo" class="text-xs text-rose-400 hover:text-rose-300 font-semibold px-1 py-0.5 rounded cursor-pointer shrink-0">
                                Hapus
                            </button>
                        </div>

                        <p x-show="promoMessage" x-text="promoMessage" :class="appliedPromoCode ? 'text-emerald-400' : 'text-rose-400'" class="text-xs font-medium" style="display: none;"></p>
                    </div>

                    <!-- Price -->
                    <div class="flex justify-between py-1">
                        <span class="text-text-muted">Harga Produk</span>
                        <span class="font-semibold text-text-strong font-mono tabular-nums" x-text="formatRupiah(selectedProductPrice)">Rp 0</span>
                    </div>

                    <!-- Promo Discount -->
                    <div x-show="promoDiscount > 0" class="flex justify-between py-1 text-emerald-400 font-semibold" style="display: none;">
                        <span>Potongan Promo</span>
                        <span class="font-mono tabular-nums" x-text="'-' + formatRupiah(promoDiscount)">-Rp 0</span>
                    </div>

                    <!-- Fee -->
                    <div class="flex justify-between py-1">
                        <span class="text-text-muted">Biaya Layanan</span>
                        <span class="font-semibold text-text-strong font-mono tabular-nums" x-text="formatRupiah(paymentFee)">Rp 0</span>
                    </div>

                    <!-- Total -->
                    <div class="pt-3 border-t border-brand-500/30 flex justify-between items-baseline">
                        <span class="font-sans font-bold uppercase text-sm text-text-strong">Total Bayar</span>
                        <span class="font-display font-black text-2xl text-brand-400 tabular-nums" x-text="formatRupiah(totalAmount)">Rp 0</span>
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="!isFormValid || isSubmitting"
                    :aria-busy="isSubmitting"
                    class="cut-corner w-full bg-brand-500 hover:bg-brand-600 disabled:opacity-40 disabled:cursor-not-allowed text-white font-sans font-bold tracking-wider text-base py-3.5 uppercase shadow-glow-brand transition-all flex items-center justify-center gap-2 cursor-pointer"
                >
                    <span x-show="isSubmitting" x-cloak class="inline-flex items-center">
                        <?= view('components/spinner', ['size' => 'sm', 'variant' => 'eclipse']) ?>
                    </span>
                    <span x-text="isSubmitting ? 'Memproses Pesanan...' : 'Bayar Sekarang'">Bayar Sekarang</span>
                    <svg x-show="!isSubmitting" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>

                <p class="text-xs text-center text-text-muted">
                    Dengan mengeklik Bayar Sekarang, Anda menyetujui <a href="/syarat" class="text-brand-400 underline hover:text-brand-300">Syarat &amp; Ketentuan</a> kami.
                </p>
            </div>
        </div>

        <!-- Sticky Mobile Bottom Bar (High Conversion UX on Mobile) -->
        <div class="fixed bottom-0 inset-x-0 bg-ink-950/95 border-t border-brand-500/30 p-3.5 z-40 lg:hidden backdrop-blur-md shadow-2xl">
            <div class="flex items-center justify-between gap-3 max-w-lg mx-auto">
                <div class="min-w-0">
                    <div class="text-xs text-text-muted uppercase font-mono truncate" x-text="selectedProductName ? selectedProductName : 'Pilih nominal dahulu'">
                        Pilih nominal dahulu
                    </div>
                    <div class="text-lg font-sans font-black text-brand-400 tabular-nums" x-text="formatRupiah(totalAmount)">
                        Rp 0
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="!isFormValid || isSubmitting"
                    :aria-busy="isSubmitting"
                    class="cut-corner px-6 py-3 bg-brand-500 hover:bg-brand-600 disabled:opacity-40 disabled:cursor-not-allowed text-white font-sans font-bold tracking-wider text-sm uppercase shadow-glow-brand transition-all flex items-center gap-1.5 shrink-0 cursor-pointer"
                >
                    <span x-show="isSubmitting" x-cloak class="inline-flex items-center">
                        <?= view('components/spinner', ['size' => 'sm', 'variant' => 'eclipse']) ?>
                    </span>
                    <span x-text="isSubmitting ? 'Memproses...' : 'Bayar Sekarang'">Bayar Sekarang</span>
                    <svg x-show="!isSubmitting" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </div>
        </div>
    </form>

    <!-- Account ID Guide Modal -->
    <div
        x-show="guideModalOpen"
        x-cloak
        style="display: none;"
        class="fixed inset-0 z-50 overflow-y-auto bg-black/80 flex items-center justify-center p-4 backdrop-blur-sm"
        @keydown.escape.window="guideModalOpen = false"
    >
        <div
            class="bg-ink-900 border border-white/15 rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl relative"
            @click.outside="guideModalOpen = false"
        >
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <h3 class="font-sans font-black text-lg uppercase text-text-strong tracking-wide">
                        Petunjuk ID <?= esc($game['name']) ?>
                    </h3>
                </div>
                <button type="button" @click="guideModalOpen = false" aria-label="Tutup panduan" class="text-text-muted hover:text-white p-1 rounded-lg cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="space-y-3 text-xs leading-relaxed text-text-body">
                <p>
                    <?= esc($game['instructions'] ?? 'Buka menu profil di dalam game untuk melihat User ID Anda.') ?>
                </p>

                <!-- Visual Box Diagram -->
                <div class="p-4 rounded-2xl bg-ink-950 border border-white/10 space-y-2">
                    <div class="font-mono text-xs text-text-muted uppercase">Contoh Format:</div>
                    <div class="flex items-center gap-2 font-mono text-sm">
                        <span class="bg-brand-500/20 text-brand-400 px-2 py-1 rounded font-bold">User ID: 12345678</span>
                        <?php if ($game['has_zone']): ?>
                            <span class="bg-white/10 text-white px-2 py-1 rounded font-bold">Zone: (1234)</span>
                        <?php endif; ?>
                    </div>
                </div>

                <ul class="space-y-1.5 text-text-muted text-xs">
                    <li class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Pastikan Anda memasukkan angka tanpa spasi atau simbol tambahan.</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Item akan dikirimkan otomatis sesuai ID yang Anda masukkan.</span>
                    </li>
                </ul>
            </div>

            <div class="pt-2">
                <button
                    type="button"
                    @click="guideModalOpen = false"
                    class="w-full py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-white font-semibold text-xs transition-colors"
                >
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>

    <!-- Full Screen Payment Creation Loading Overlay -->
    <?= view('components/loading_overlay', ['binding' => 'isSubmitting']) ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script {csp-script-nonce}>
document.addEventListener('alpine:init', () => {
    Alpine.data('topupForm', () => ({
        customerNo: new URLSearchParams(window.location.search).get('user_id') || '',
        zoneId: new URLSearchParams(window.location.search).get('zone_id') || '',
        selectedProductId: null,
        selectedProductName: '',
        selectedProductPrice: 0,
        selectedPaymentCode: 'qris',
        selectedPaymentName: 'QRIS',
        paymentFeeType: 'percentage',
        paymentFeeRate: 0.007,
        paymentMinFee: 0,
        contact: '',
        userIdError: '',
        idempotencyKey: 'IDEM-' + Date.now() + '-' + Math.random().toString(36).substring(2, 9),
        isSubmitting: new URLSearchParams(window.location.search).get('submitting') === '1' || false,
        guideModalOpen: false,
        regexPattern: <?= json_encode($game['rules_regex'] ?? '') ?>,

        promoInput: '',
        appliedPromoCode: '',
        promoDiscount: 0,
        isApplyingPromo: false,
        promoMessage: '',

        verifiedNickname: '',
        isCheckingNickname: false,
        nicknameError: '',

        async checkNickname() {
            if (!this.customerNo.trim()) return;
            this.isCheckingNickname = true;
            this.nicknameError = '';
            try {
                const formData = new FormData();
                formData.append('game_id', '<?= (int) $game['id'] ?>');
                formData.append('customer_no', this.customerNo.trim());
                formData.append('zone_id', this.zoneId.trim());

                const res = await fetch('/api/check-nickname', {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success) {
                    this.verifiedNickname = data.nickname;
                } else {
                    this.nicknameError = data.message || 'Akun tidak ditemukan.';
                    this.verifiedNickname = '';
                }
            } catch (e) {
                this.nicknameError = 'Gagal memeriksa akun. Silakan coba lagi.';
            } finally {
                this.isCheckingNickname = false;
            }
        },

        async applyPromo() {
            if (!this.promoInput.trim()) return;
            this.isApplyingPromo = true;
            this.promoMessage = '';
            try {
                const formData = new FormData();
                formData.append('code', this.promoInput.trim());
                formData.append('product_id', this.selectedProductId || 0);
                formData.append('contact', this.contact.trim());

                const res = await fetch('/api/promo/validate', {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success) {
                    this.appliedPromoCode = data.code;
                    this.promoDiscount = data.discount_amount;
                    this.promoMessage = data.message;
                } else {
                    this.appliedPromoCode = '';
                    this.promoDiscount = 0;
                    this.promoMessage = data.message || 'Kode promo tidak valid.';
                }
            } catch (e) {
                this.promoMessage = 'Terjadi kesalahan saat memverifikasi promo.';
            } finally {
                this.isApplyingPromo = false;
            }
        },

        removePromo() {
            this.appliedPromoCode = '';
            this.promoDiscount = 0;
            this.promoInput = '';
            this.promoMessage = '';
        },

        init() {
            // Default first product if available
            <?php if (!empty($products[0])): ?>
                this.selectProduct(<?= (int) $products[0]['id'] ?>, '<?= esc($products[0]['name']) ?>', <?= (float) $products[0]['sell_price'] ?>);
            <?php endif; ?>
        },

        validateUserId() {
            if (!this.regexPattern || this.customerNo.trim() === '') {
                this.userIdError = '';
                return true;
            }
            try {
                const regex = new RegExp(this.regexPattern);
                if (!regex.test(this.customerNo.trim())) {
                    this.userIdError = 'Format ID tidak sesuai. Harap periksa kembali.';
                    return false;
                }
            } catch (e) {
                // Ignore regex parse errors
            }
            this.userIdError = '';
            return true;
        },

        selectProduct(id, name, price) {
            this.selectedProductId = id;
            this.selectedProductName = name;
            this.selectedProductPrice = price;
        },

        selectPayment(code, name, feeType, feeRate, minFee) {
            this.selectedPaymentCode = code;
            this.selectedPaymentName = name;
            this.paymentFeeType = feeType;
            this.paymentFeeRate = feeRate;
            this.paymentMinFee = minFee;
        },

        calculateTotalForMethod(feeType, feeRate, minFee) {
            if (this.selectedProductPrice <= 0) return 0;
            let fee = 0;
            if (feeType === 'fixed') {
                fee = feeRate;
            } else {
                fee = Math.max(Math.round(this.selectedProductPrice * feeRate), minFee);
            }
            return this.selectedProductPrice + fee;
        },

        get paymentFee() {
            if (this.selectedProductPrice <= 0) return 0;
            if (this.paymentFeeType === 'fixed') {
                return this.paymentFeeRate;
            }
            const calculated = Math.round(this.selectedProductPrice * this.paymentFeeRate);
            return Math.max(calculated, this.paymentMinFee);
        },

        get totalAmount() {
            if (this.selectedProductPrice <= 0) return 0;
            const subtotal = this.selectedProductPrice + this.paymentFee;
            return Math.max(0, subtotal - this.promoDiscount);
        },

        get isFormValid() {
            return this.customerNo.trim() !== '' &&
                !this.userIdError &&
                this.selectedProductId !== null &&
                this.selectedPaymentCode !== '' &&
                this.contact.trim() !== '';
        },

        formatRupiah(num) {
            if (!num || num <= 0) return 'Rp 0';
            return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        },

        handleSubmit(e) {
            if (!this.validateUserId()) {
                e.preventDefault();
                document.getElementById('customer_no')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            if (!this.isFormValid) {
                e.preventDefault();
                if (!this.customerNo.trim()) {
                    document.getElementById('customer_no')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else if (!this.selectedProductId) {
                    document.getElementById('step-2')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else if (!this.contact.trim()) {
                    document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }
            this.isSubmitting = true;
        }
    }));
});
</script>
<?= $this->endSection() ?>
