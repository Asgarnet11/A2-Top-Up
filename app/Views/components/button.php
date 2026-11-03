<?php
/**
 * Button Component
 *
 * @var string $variant 'primary' | 'secondary' | 'ghost' | 'danger'
 * @var string|null $href
 * @var string $type 'button' | 'submit'
 * @var string $label
 * @var string $class
 * @var bool $disabled
 */
$variant = $variant ?? 'primary';
$type = $type ?? 'button';
$label = $label ?? '';
$class = $class ?? '';
$href = $href ?? null;
$disabled = $disabled ?? false;

$baseStyles = "inline-flex items-center justify-center font-display font-bold uppercase tracking-wider transition-all focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 focus:ring-offset-ink-950";

$variantStyles = match ($variant) {
    'primary'   => 'cut-corner bg-brand-500 hover:bg-brand-600 text-white shadow-glow-brand px-6 py-3 text-sm sm:text-base hover:translate-y-[-1px]',
    'secondary' => 'rounded-xl border border-white/10 hover:border-white/20 text-text-strong bg-white/5 hover:bg-white/10 px-5 py-2.5 text-xs sm:text-sm',
    'ghost'     => 'rounded-full glass text-text-muted hover:text-text-strong hover:border-brand-500/40 p-2.5 text-xs',
    'danger'    => 'rounded-xl bg-danger/20 border border-danger/40 text-danger hover:bg-danger/30 px-4 py-2 text-xs',
    default     => 'cut-corner bg-brand-500 text-white px-5 py-2.5 text-sm',
};

if ($disabled) {
    $variantStyles .= ' opacity-40 cursor-not-allowed pointer-events-none';
}

$fullClass = trim("{$baseStyles} {$variantStyles} {$class}");
?>
<?php if ($href !== null): ?>
    <a href="<?= esc($href) ?>" class="<?= esc($fullClass) ?>" <?= $disabled ? 'aria-disabled="true"' : '' ?>>
        <?= $slot ?? esc($label) ?>
    </a>
<?php else: ?>
    <button type="<?= esc($type) ?>" class="<?= esc($fullClass) ?>" <?= $disabled ? 'disabled' : '' ?>>
        <?= $slot ?? esc($label) ?>
    </button>
<?php endif; ?>

