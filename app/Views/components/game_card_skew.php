<?php
/**
 * Skew Game Card Component (Landing Page "Choose Your Game" section)
 *
 * @var array $game
 * @var int $index
 */
$game = $game ?? [];
$slug = $game['slug'] ?? '#';
$name = $game['name'] ?? 'Game';
$publisher = $game['publisher'] ?? 'Official';
$category = $game['category'] ?? 'Game';
$image = $game['image'] ?? $game['icon'] ?? null;
$displayName = $game['short_name'] ?? (str_contains($name, ':') ? explode(':', $name)[0] : $name);
?>
<a href="/game/<?= esc($slug) ?>" class="group block relative shrink-0 w-44 sm:w-52 h-64 focus:outline-none focus:ring-2 focus:ring-brand-400 rounded-lg">
    <!-- Skewed Card Container -->
    <div class="skew-card w-full h-full bg-ink-900 border-x-2 border-brand-600/40 group-hover:border-brand-500 overflow-hidden relative transition-all duration-200 group-hover:-translate-y-1 group-hover:shadow-glow-brand">
        <?php if (! empty($image)): ?>
            <!-- Actual Game Poster Image -->
            <img src="<?= esc($image) ?>" alt="<?= esc($name) ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            <!-- Vignette & Gradient for text legibility -->
            <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/60 to-transparent"></div>
        <?php else: ?>
            <!-- Fallback Visual Backdrop Graphic -->
            <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-900/60 to-brand-900/20"></div>
            <div class="absolute inset-0 flex items-center justify-center opacity-20 group-hover:opacity-30 transition-opacity">
                <span class="font-display font-black text-4xl text-brand-400 uppercase tracking-widest text-center select-none rotate-[-12deg]">
                    <?= esc(substr($name, 0, 8)) ?>
                </span>
            </div>
        <?php endif; ?>

        <!-- Red Corner Accent Bracket -->
        <div class="absolute top-2 right-4 w-3 h-3 border-t-2 border-r-2 border-brand-500 z-10"></div>
        <div class="absolute bottom-2 left-4 w-3 h-3 border-b-2 border-l-2 border-brand-500 z-10"></div>

        <!-- Content at Bottom -->
        <div class="absolute bottom-4 inset-x-5 z-20 text-left">
            <span class="inline-block text-[10px] uppercase font-bold tracking-widest text-brand-400 bg-black/60 px-2 py-0.5 rounded border border-brand-500/30 mb-1">
                <?= esc($category) ?>
            </span>
            <h3 class="font-display font-black text-base sm:text-lg text-text-strong uppercase tracking-tight leading-snug group-hover:text-brand-400 transition-colors line-clamp-2" title="<?= esc($name) ?>">
                <?= esc($displayName) ?>
            </h3>
            <p class="text-[11px] text-text-muted/80 uppercase font-medium">
                <?= esc($publisher) ?>
            </p>
        </div>
    </div>
</a>

