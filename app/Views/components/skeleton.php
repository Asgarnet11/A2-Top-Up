<?php

declare(strict_types=1);

/**
 * Component: Skeleton Loading Placeholder (PRD / UI System)
 * Fixed dimensions to prevent layout shift (CLS: 0).
 * Shimmer wave animation disabled on prefers-reduced-motion.
 *
 * Variants:
 *  - game_card: Game poster card skeleton
 *  - denomination: Nominal packet button skeleton
 *  - table_row: Dashboard transaction table row (desktop & mobile)
 *  - promo_card: Promotional banner card skeleton
 */

$variant = $variant ?? 'game_card';
$count = max(1, (int) ($count ?? 1));
$class = $class ?? '';
?>

<?php for ($i = 0; $i < $count; $i++): ?>
    <?php if ($variant === 'game_card'): ?>
        <!-- Skeleton: Game Card (matches game_card_poster) -->
        <div class="bg-ink-900/90 border border-white/5 rounded-2xl sm:rounded-3xl p-3 sm:p-4 select-none <?= esc($class) ?>" aria-hidden="true">
            <div class="aspect-[3/4] bg-ink-800 rounded-xl sm:rounded-2xl mb-3 overflow-hidden relative flex flex-col justify-end p-3 sm:p-4 border border-white/5 skeleton-shimmer">
                <div class="relative z-10 space-y-2 w-full">
                    <div class="w-16 h-3 bg-white/10 rounded-full"></div>
                    <div class="w-4/5 h-5 bg-white/15 rounded-md"></div>
                </div>
            </div>
            <div class="flex items-center justify-between px-1 pt-1">
                <div class="w-20 h-3 bg-white/10 rounded-full"></div>
                <div class="w-4 h-3 bg-white/10 rounded-full"></div>
            </div>
        </div>

    <?php elseif ($variant === 'denomination'): ?>
        <!-- Skeleton: Denomination Item (matches game/show nominal grid) -->
        <div class="p-3.5 sm:p-4 rounded-2xl border border-white/10 bg-ink-950/60 select-none <?= esc($class) ?>" aria-hidden="true">
            <div class="space-y-2.5">
                <div class="flex items-center justify-between">
                    <div class="w-24 h-4 bg-white/15 rounded-md skeleton-shimmer"></div>
                    <div class="w-3.5 h-3.5 rounded-full border border-white/20 bg-white/5 shrink-0"></div>
                </div>
                <div class="w-20 h-5 bg-white/10 rounded-md skeleton-shimmer"></div>
            </div>
        </div>

    <?php elseif ($variant === 'table_row'): ?>
        <!-- Skeleton: Table Row (Desktop TR or Mobile Card) -->
        <div class="p-4 space-y-3 bg-white/[0.02] border-b border-white/5 select-none <?= esc($class) ?>" aria-hidden="true">
            <div class="flex items-center justify-between">
                <div class="w-28 h-4 bg-white/15 rounded-md skeleton-shimmer"></div>
                <div class="w-16 h-5 bg-white/10 rounded-full"></div>
            </div>
            <div class="space-y-1.5">
                <div class="w-36 h-4 bg-white/15 rounded-md skeleton-shimmer"></div>
                <div class="w-24 h-3 bg-white/10 rounded-md"></div>
                <div class="w-32 h-3 bg-white/5 rounded-md"></div>
            </div>
            <div class="flex items-center justify-between pt-2 border-t border-white/5">
                <div class="w-20 h-4 bg-white/15 rounded-md"></div>
                <div class="w-14 h-6 bg-white/10 rounded-xl"></div>
            </div>
        </div>

    <?php elseif ($variant === 'promo_card'): ?>
        <!-- Skeleton: Promo Card (matches news/promo cards) -->
        <div class="bg-ink-900 border border-white/10 rounded-2xl overflow-hidden select-none <?= esc($class) ?>" aria-hidden="true">
            <div class="aspect-[16/9] bg-ink-800 relative skeleton-shimmer"></div>
            <div class="p-5 space-y-3">
                <div class="w-24 h-3 bg-white/10 rounded-full"></div>
                <div class="space-y-1.5">
                    <div class="w-full h-4 bg-white/15 rounded-md skeleton-shimmer"></div>
                    <div class="w-3/4 h-4 bg-white/15 rounded-md skeleton-shimmer"></div>
                </div>
                <div class="pt-2 flex items-center justify-between border-t border-white/5">
                    <div class="w-20 h-3 bg-white/10 rounded-full"></div>
                    <div class="w-4 h-3 bg-white/10 rounded-full"></div>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endfor; ?>

