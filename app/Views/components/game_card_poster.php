<?php
/**
 * Game Poster Card Component (Catalog & Dashboard)
 *
 * @var array $game
 */
$game = $game ?? [];
$slug = $game['slug'] ?? '#';
$name = $game['name'] ?? 'Game';
$publisher = $game['publisher'] ?? 'Official';
$isPopular = !empty($game['is_popular']);
$image = $game['image'] ?? $game['icon'] ?? null;
if (! empty($slug) && $slug !== '#') {
    foreach (['webp', 'png', 'jpg', 'jpeg'] as $ext) {
        if (file_exists(FCPATH . "assets/img/games/{$slug}.{$ext}")) {
            $image = "/assets/img/games/{$slug}.{$ext}";
            break;
        }
    }
}
?>
<a href="/game/<?= esc($slug) ?>" class="group block bg-ink-900/90 border border-white/5 hover:border-brand-500/60 rounded-2xl sm:rounded-3xl p-3 sm:p-4 transition-all duration-200 hover:-translate-y-1 hover:shadow-card focus:outline-none focus:ring-2 focus:ring-brand-400">
    <div class="aspect-[3/4] bg-ink-800 rounded-xl sm:rounded-2xl mb-3 overflow-hidden relative flex flex-col justify-end p-3 sm:p-4 border border-white/5">
        <?php if (! empty($image)): ?>
            <!-- Actual Game Poster Image -->
            <img src="<?= esc($image) ?>" alt="<?= esc($name) ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            <!-- Background Gradient for readability -->
            <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/40 to-transparent z-10"></div>
        <?php else: ?>
            <!-- Fallback Background Gradient -->
            <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/40 to-transparent z-10"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-brand-900/30 to-ink-900 flex items-center justify-center p-3">
                <span class="font-display font-black text-2xl text-text-muted/20 uppercase tracking-widest text-center select-none">
                    <?= esc($publisher) ?>
                </span>
            </div>
        <?php endif; ?>

        <?php if ($isPopular): ?>
            <span class="absolute top-2.5 right-2.5 z-20 px-2 py-0.5 rounded-full text-[10px] font-bold bg-brand-500 text-white uppercase tracking-wider shadow">
                Populer
            </span>
        <?php endif; ?>

        <!-- Text Info -->
        <div class="relative z-20">
            <span class="text-[10px] uppercase font-semibold text-brand-400 tracking-wider">
                <?= esc($publisher) ?>
            </span>
            <h3 class="font-display font-bold text-base sm:text-lg text-text-strong uppercase tracking-wide group-hover:text-brand-400 transition-colors line-clamp-1">
                <?= esc($name) ?>
            </h3>
        </div>
    </div>

    <div class="flex items-center justify-between text-xs text-text-muted px-1">
        <span>Mulai Top Up</span>
        <span class="text-brand-400 font-semibold group-hover:translate-x-1 transition-transform">&rarr;</span>
    </div>
</a>

