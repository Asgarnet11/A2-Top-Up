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
if (! empty($slug) && $slug !== '#') {
    foreach (['webp', 'png', 'jpg', 'jpeg'] as $ext) {
        if (file_exists(FCPATH . "assets/img/games/{$slug}.{$ext}")) {
            $image = "/assets/img/games/{$slug}.{$ext}";
            break;
        }
    }
}
$minPrice = ! empty($game['min_price']) ? (float) $game['min_price'] : null;
$isPromo = ! empty($game['promo_count']) && (int) $game['promo_count'] > 0;
$displayName = $game['short_name'] ?? (str_contains($name, ':') ? explode(':', $name)[0] : $name);
$status = $game['status'] ?? 'active';

// Badge determination
if ($status === 'maintenance') {
    $badgeText = 'Gangguan';
    $badgeClass = 'bg-rose-500/90 text-white border-rose-500';
} elseif ($isPromo) {
    $badgeText = 'Promo';
    $badgeClass = 'bg-amber-500 text-black font-extrabold border-amber-400';
} else {
    $badgeText = 'Instan';
    $badgeClass = 'bg-emerald-500/90 text-white border-emerald-400';
}
?>
<a href="/game/<?= esc($slug) ?>" class="group block relative shrink-0 w-44 sm:w-52 h-64 sm:h-72 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 rounded-lg">
    <!-- Skewed Card Container -->
    <div class="skew-card w-full h-full bg-ink-900 border-x-2 border-brand-600/40 group-hover:border-brand-500 overflow-hidden relative transition-all duration-200 group-hover:-translate-y-1.5 group-hover:shadow-glow-brand">
        <?php if (! empty($image)): ?>
            <!-- Actual Game Poster Image with aspect fill -->
            <img src="<?= esc($image) ?>" alt="<?= esc($name) ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
            <!-- Strong bottom vignette & gradient for high-contrast legibility -->
            <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/75 to-transparent"></div>
        <?php else: ?>
            <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-900/70 to-brand-900/20"></div>
            <div class="absolute inset-0 flex items-center justify-center opacity-20 group-hover:opacity-30 transition-opacity">
                <span class="font-display font-black text-4xl text-brand-400 uppercase tracking-widest text-center select-none rotate-[-12deg]">
                    <?= esc(substr($name, 0, 8)) ?>
                </span>
            </div>
        <?php endif; ?>

        <!-- Red Corner Accent Brackets -->
        <div class="absolute top-2 right-4 w-3 h-3 border-t-2 border-r-2 border-brand-500 z-10 pointer-events-none"></div>
        <div class="absolute bottom-2 left-4 w-3 h-3 border-b-2 border-l-2 border-brand-500 z-10 pointer-events-none"></div>

        <!-- Status Badge Top Left -->
        <div class="absolute top-3 left-4 z-20">
            <span class="inline-block text-[9px] uppercase font-mono tracking-wider px-2 py-0.5 rounded border shadow-sm <?= $badgeClass ?>">
                <?= esc($badgeText) ?>
            </span>
        </div>

        <!-- Content at Bottom -->
        <div class="absolute bottom-3.5 inset-x-4 sm:inset-x-5 z-20 text-left">
            <span class="inline-block text-[10px] uppercase font-mono font-bold tracking-wider text-brand-400 bg-black/70 px-2 py-0.5 rounded border border-brand-500/30 mb-1">
                <?= esc($category) ?>
            </span>
            <h3 class="font-display font-black text-base sm:text-lg text-text-strong uppercase tracking-tight leading-snug group-hover:text-brand-400 transition-colors line-clamp-1" title="<?= esc($name) ?>">
                <?= esc($displayName) ?>
            </h3>
            <div class="flex items-center justify-between text-[11px] mt-1 pt-1 border-t border-white/10 font-mono">
                <span class="text-text-muted text-[10px] uppercase truncate mr-2"><?= esc($publisher) ?></span>
                <?php if ($minPrice !== null): ?>
                    <span class="font-bold text-brand-400 shrink-0">
                        Rp <?= number_format($minPrice, 0, ',', '.') ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</a>
