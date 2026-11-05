<?php

declare(strict_types=1);

/**
 * Component: Full-Screen Loading Overlay (PRD / UI System)
 * Dark frosted glass overlay with 6-dots LG spinner, 300ms anti-flicker delay,
 * focus lock, and polite aria-live announcement.
 */

$title = $title ?? 'Menyiapkan Pembayaran...';
$subtitle = $subtitle ?? 'Mohon tunggu sebentar, sistem sedang menghubungkan ke gateway pembayaran resmi.';
$binding = $binding ?? 'isSubmitting';
$id = $id ?? 'global-loading-overlay';
?>
<div
    id="<?= esc($id) ?>"
    x-data="{ showDelayed: new URLSearchParams(window.location.search).get('overlay') === '1' || false, overlayTimer: null }"
    x-effect="
        if (<?= $binding ?>) {
            overlayTimer = setTimeout(() => { showDelayed = true; }, 300);
        } else {
            clearTimeout(overlayTimer);
            showDelayed = false;
        }
    "
    x-cloak
    x-show="showDelayed"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    role="dialog"
    aria-modal="true"
    aria-live="polite"
    aria-labelledby="<?= esc($id) ?>-title"
    class="fixed inset-0 z-50 flex flex-col items-center justify-center p-6 bg-ink-950/85 backdrop-blur-md select-none"
    style="display: none;"
    @keydown.tab.prevent
>
    <!-- Modal Dialog Surface -->
    <div class="relative bg-ink-900 border border-brand-500/30 p-8 rounded-3xl shadow-glow-brand flex flex-col items-center text-center max-w-sm w-full mx-auto">
        <!-- 6-Dots Spinner LG (48px) with brand crimson -->
        <div class="text-brand-500 mb-5">
            <?= view('components/spinner', ['size' => 'lg', 'variant' => 'dots', 'class' => 'text-brand-500']) ?>
        </div>

        <h3 id="<?= esc($id) ?>-title" class="font-display font-bold text-xl uppercase tracking-tight text-text-strong">
            <?= esc($title) ?>
        </h3>

        <p class="font-sans text-xs text-text-muted mt-2 leading-relaxed">
            <?= esc($subtitle) ?>
        </p>

        <!-- Cyber accent lines -->
        <div class="mt-6 w-full flex items-center justify-center gap-1.5 opacity-60">
            <span class="w-8 h-0.5 bg-brand-500/50 rounded-full"></span>
            <span class="w-2 h-2 rounded-full bg-brand-500 animate-ping"></span>
            <span class="w-8 h-0.5 bg-brand-500/50 rounded-full"></span>
        </div>
    </div>
</div>
