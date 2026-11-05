<?php

declare(strict_types=1);

/**
 * Component: Spinner (PRD / UI System)
 * Variants: eclipse (smooth 0.6s linear for inline/button), dots (stepped 0.75s 8-step for modals/blocks)
 * Sizes: sm (16px), md (24px), lg (48px)
 * Accessibility: role="status", screen reader text, prefers-reduced-motion fallback
 */

$variant = $variant ?? 'eclipse';
$size = $size ?? 'md';
$text = $text ?? 'Memuat...';
$class = $class ?? '';

$dim = match ($size) {
    'sm'    => 16,
    'lg'    => 48,
    default => 24,
};

$sizeClass = match ($size) {
    'sm'    => 'w-4 h-4',
    'lg'    => 'w-12 h-12',
    default => 'w-6 h-6',
};
?>
<span role="status" class="inline-flex items-center justify-center shrink-0 <?= esc($class) ?>">
    <?php if ($variant === 'dots'): ?>
        <!-- 6-Dots Stepped Spinner (8-dot arc gradient, fill="currentColor", 0.75s stepped) -->
        <svg
            viewBox="0 0 48 48"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            class="<?= $sizeClass ?> animate-spin-dots shrink-0"
            width="<?= $dim ?>"
            height="<?= $dim ?>"
            aria-hidden="true"
        >
            <circle cx="40" cy="24" r="3.5" fill="currentColor" opacity="1.0" />
            <circle cx="35.3" cy="35.3" r="3.5" fill="currentColor" opacity="0.85" />
            <circle cx="24" cy="40" r="3.5" fill="currentColor" opacity="0.72" />
            <circle cx="12.7" cy="35.3" r="3.5" fill="currentColor" opacity="0.60" />
            <circle cx="8" cy="24" r="3.5" fill="currentColor" opacity="0.48" />
            <circle cx="12.7" cy="12.7" r="3.5" fill="currentColor" opacity="0.36" />
            <circle cx="24" cy="8" r="3.5" fill="currentColor" opacity="0.25" />
            <circle cx="35.3" cy="12.7" r="3.5" fill="currentColor" opacity="0.15" />
        </svg>
    <?php else: ?>
        <!-- Eclipse Spinner (Smooth 0.6s linear, fill="currentColor") -->
        <svg
            viewBox="0 0 48 48"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            class="<?= $sizeClass ?> animate-spin-eclipse shrink-0"
            width="<?= $dim ?>"
            height="<?= $dim ?>"
            aria-hidden="true"
        >
            <circle cx="24" cy="24" r="18" stroke="currentColor" stroke-width="4" stroke-opacity="0.25" fill="none" />
            <path d="M6 24A18 18 0 0 0 42 24A18 19 0 0 1 6 24" fill="currentColor" />
        </svg>
    <?php endif; ?>

    <span class="sr-only"><?= esc($text) ?></span>
</span>

