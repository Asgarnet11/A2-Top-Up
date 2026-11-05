<?php

declare(strict_types=1);

/**
 * Component: Empty State (PRD / UI System)
 * Generic helpful empty state with icon, title, description, and CTA.
 * Zero emojis, accessible, strictly compliant with design tokens and contrast rules.
 *
 * Types:
 *  - 'transaction': Riwayat transaksi kosong
 *  - 'search': Hasil pencarian game atau item kosong
 *  - 'notification': Kotak notifikasi kosong
 *  - 'general': Keadaan kosong umum
 */

$type = $type ?? 'general';
$class = $class ?? '';

$defaultTitle = match ($type) {
    'transaction'  => 'Belum Ada Transaksi',
    'search'       => 'Tidak Ada Hasil Ditemukan',
    'notification' => 'Belum Ada Notifikasi',
    default        => 'Belum Ada Data',
};

$defaultDesc = match ($type) {
    'transaction'  => 'Anda belum melakukan pembelian. Mulai top up game favorit Anda sekarang dengan proses kilat 24 jam.',
    'search'       => 'Kata kunci yang Anda masukkan tidak cocok dengan katalog kami. Silakan coba kata kunci lain atau lihat seluruh daftar game.',
    'notification' => 'Pemberitahuan terkait status pesanan, pembayaran, dan pembaruan akun akan ditampilkan di sini.',
    default        => 'Data yang Anda cari saat ini belum tersedia dalam sistem.',
};

$defaultCtaText = match ($type) {
    'transaction'  => 'Mulai Top Up Sekarang',
    'search'       => 'Reset Pencarian',
    'notification' => null,
    default        => null,
};

$defaultCtaUrl = match ($type) {
    'transaction'  => '/game',
    'search'       => '/game',
    default        => null,
};

$title = (!empty($title) && $title !== 'Menyiapkan Pembayaran...') ? $title : $defaultTitle;
$description = $description ?? $defaultDesc;
$ctaText = $ctaText ?? $defaultCtaText;
$ctaUrl = $ctaUrl ?? $defaultCtaUrl;
$ctaOnClick = $ctaOnClick ?? null;
?>

<div class="bg-ink-900 border border-white/10 rounded-3xl p-8 sm:p-12 text-center max-w-lg mx-auto my-6 space-y-4 shadow-card <?= esc($class) ?>">
    <!-- Icon Container -->
    <div class="w-14 h-14 rounded-2xl bg-brand-500/10 border border-brand-500/25 text-brand-400 mx-auto flex items-center justify-center shrink-0">
        <?php if (!empty($icon)): ?>
            <?= $icon ?>
        <?php elseif ($type === 'transaction'): ?>
            <!-- Receipt / Orders Icon -->
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
        <?php elseif ($type === 'search'): ?>
            <!-- Search Missing Icon -->
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 8v4m0 0l2 2" />
            </svg>
        <?php elseif ($type === 'notification'): ?>
            <!-- Notification Bell Icon -->
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
        <?php else: ?>
            <!-- General Inbox / Folder Icon -->
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
        <?php endif; ?>
    </div>

    <!-- Title (Headings in Plus Jakarta Sans bold or Barlow Condensed for >= 20px) -->
    <h2 class="font-sans font-bold text-lg text-text-strong uppercase tracking-wide">
        <?= esc($title) ?>
    </h2>

    <!-- Description (max-w 65ch, readable font-sans 12px or 14px) -->
    <p class="font-sans text-xs sm:text-sm text-text-muted leading-relaxed max-w-sm mx-auto">
        <?= esc($description) ?>
    </p>

    <!-- Optional CTA Button -->
    <?php if ($ctaText && ($ctaUrl || $ctaOnClick)): ?>
        <div class="pt-2">
            <?php if ($ctaUrl): ?>
                <a
                    href="<?= esc($ctaUrl) ?>"
                    class="cut-corner inline-flex items-center justify-center gap-2 px-6 py-3 bg-brand-500 hover:bg-brand-600 text-white font-sans font-bold text-xs uppercase tracking-wider shadow-glow-brand transition-all cursor-pointer"
                >
                    <span><?= esc($ctaText) ?></span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            <?php else: ?>
                <button
                    type="button"
                    onclick="<?= esc($ctaOnClick) ?>"
                    class="cut-corner inline-flex items-center justify-center gap-2 px-6 py-3 bg-brand-500 hover:bg-brand-600 text-white font-sans font-bold text-xs uppercase tracking-wider shadow-glow-brand transition-all cursor-pointer"
                >
                    <span><?= esc($ctaText) ?></span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
