<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
    <!-- 2. Hero Section -->
    <?= view('landing/sections/hero', [
        'banners' => $banners,
    ]) ?>

    <!-- 3. Category & Platform Strip -->
    <?= view('landing/sections/platforms', [
        'categories' => $categories,
    ]) ?>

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

