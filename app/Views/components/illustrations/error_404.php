<?php

declare(strict_types=1);

/**
 * Component: Original Line-Art 404 Illustration (PRD / UI System)
 * Line-art SVG style with browser window + 404 + sad face in brand crimson.
 * Transparent background, fully dark mode compatible, zero raster/GIF dependencies.
 */

$class = $class ?? '';
?>
<div class="inline-flex items-center justify-center <?= esc($class) ?>">
    <?= file_get_contents(FCPATH . 'assets/img/illustrations/404.svg') ?>
</div>

