<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
    <!-- 2. Hero Section -->
    <?= view('landing/sections/hero', [
        'banners'  => $banners,
        'allGames' => $allGames ?? [],
    ]) ?>

    <!-- 3. Category & Platform Strip -->
    <?= view('landing/sections/platforms', [
        'categories' => $categories,
    ]) ?>

    <!-- 3b. Promotional Banners Showcase (A1: Desktop 3-Col, Mobile Scroll-Snap Carousel with Peek) -->
    <?php if (! empty($banners)): ?>
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 sm:mt-12">
            <div class="flex sm:grid sm:grid-cols-3 gap-4 sm:gap-5 overflow-x-auto sm:overflow-visible pb-4 sm:pb-0 snap-x snap-mandatory no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
                <?php foreach ($banners as $banner): ?>
                    <a href="<?= esc($banner['target_url'] ?: '/game') ?>" class="group shrink-0 w-[82%] sm:w-auto snap-start block relative rounded-2xl overflow-hidden border border-white/10 hover:border-brand-500/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-card h-40 sm:h-44 bg-ink-900 focus:outline-none focus:ring-2 focus:ring-brand-400">
                        <?php if (! empty($banner['image'])): ?>
                            <img src="<?= esc($banner['image']) ?>" alt="<?= esc($banner['title']) ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/75 to-ink-950/20"></div>
                        <?php else: ?>
                            <div class="absolute inset-0 bg-gradient-to-br from-brand-900/40 via-ink-900 to-ink-950"></div>
                        <?php endif; ?>

                        <!-- Red Corner Accent -->
                        <div class="absolute top-2.5 right-2.5 w-3 h-3 border-t-2 border-r-2 border-brand-500 z-20"></div>

                        <div class="relative z-10 p-5 flex flex-col justify-between h-full">
                            <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-brand-500 text-white w-fit shadow">
                                <?= esc($banner['badge'] ?: 'Promo') ?>
                            </span>
                            <div>
                                <h3 class="font-display font-bold text-lg text-text-strong uppercase tracking-wide group-hover:text-brand-400 transition-colors line-clamp-1">
                                    <?= esc($banner['title']) ?>
                                </h3>
                                <?php if (! empty($banner['subtitle'])): ?>
                                    <p class="text-xs text-text-muted line-clamp-1 mt-0.5"><?= esc($banner['subtitle']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <!-- Mobile Carousel Peek Hint Dots -->
            <div class="flex items-center justify-center gap-1.5 mt-3 sm:hidden" aria-hidden="true">
                <?php foreach ($banners as $idx => $b): ?>
                    <span class="w-1.5 h-1.5 rounded-full <?= $idx === 0 ? 'bg-brand-500 w-3' : 'bg-white/20' ?> transition-all"></span>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- 4. Four Value Cards -->
    <?= view('landing/sections/features', [
        'features' => $features,
    ]) ?>

    <!-- 5. Popular Games Section (Skew Cards) -->
    <?= view('landing/sections/popular', [
        'popularGames' => $popularGames,
    ]) ?>

    <!-- 6. Promo & News Section -->
    <?= view('landing/sections/news', [
        'news' => $news,
    ]) ?>

    <!-- 7. Newsletter Section -->
    <?= view('landing/sections/newsletter') ?>
<?= $this->endSection() ?>

