<?php
/**
 * Tag / Badge Component
 *
 * @var string $label
 * @var string $variant 'default' | 'brand' | 'success' | 'warning'
 */
$label = $label ?? '';
$variant = $variant ?? 'default';

$styles = match ($variant) {
    'brand'   => 'bg-brand-500/20 text-brand-400 border-brand-500/40',
    'success' => 'bg-ok/20 text-ok border-ok/40',
    'warning' => 'bg-warn/20 text-warn border-warn/40',
    default   => 'bg-white/5 text-text-muted border-white/10',
};
?>
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border <?= esc($styles) ?>">
    <?= esc($label) ?>
</span>

