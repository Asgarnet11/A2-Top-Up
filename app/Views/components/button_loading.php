<?php

declare(strict_types=1);

/**
 * Component: Button with Loading State (PRD / UI System)
 * Prevents double submission, incorporates 300ms anti-flicker delay,
 * updates text to 'Memproses...', disables button, and sets aria-busy.
 */

$text = $text ?? 'Kirim';
$loadingText = $loadingText ?? 'Memproses...';
$type = $type ?? 'submit';
$class = $class ?? 'cut-corner px-6 py-3.5 bg-brand-500 hover:bg-brand-600 text-white font-sans font-bold text-sm uppercase tracking-wider shadow-glow-brand transition-all flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed';
$disabled = !empty($disabled);
$initialLoading = !empty($initialLoading);
$id = $id ?? null;
$name = $name ?? null;
$value = $value ?? null;
$spinnerVariant = $spinnerVariant ?? 'eclipse';
$spinnerSize = $spinnerSize ?? 'sm';
$icon = $icon ?? null;
$xClick = $xClick ?? null;
$xDisabled = $xDisabled ?? null;
?>
<button
    type="<?= esc($type) ?>"
    <?php if ($id): ?>id="<?= esc($id) ?>"<?php endif; ?>
    <?php if ($name): ?>name="<?= esc($name) ?>"<?php endif; ?>
    <?php if ($value): ?>value="<?= esc($value) ?>"<?php endif; ?>
    x-data="{
        btnLoading: <?= $initialLoading ? 'true' : 'false' ?>,
        spinnerVisible: <?= $initialLoading ? 'true' : 'false' ?>,
        timer: null,
        triggerLoad() {
            if (this.btnLoading) return;
            this.btnLoading = true;
            this.timer = setTimeout(() => {
                if (this.btnLoading) {
                    this.spinnerVisible = true;
                }
            }, 300);
        },
        resetLoad() {
            if (this.timer) {
                clearTimeout(this.timer);
                this.timer = null;
            }
            this.btnLoading = false;
            this.spinnerVisible = false;
        }
    }"
    x-init="
        if ($el.form) {
            $el.form.addEventListener('submit', (e) => {
                setTimeout(() => {
                    if (!e.defaultPrevented) {
                        triggerLoad();
                    }
                }, 0);
            });
        }
    "
    @click="
        <?php if ($xClick): ?>
            <?= $xClick ?>;
        <?php endif; ?>
        if (!btnLoading && !$el.form) {
            triggerLoad();
        }
    "
    :disabled="btnLoading || <?= $xDisabled ? '(' . $xDisabled . ')' : ($disabled ? 'true' : 'false') ?>"
    :aria-busy="btnLoading"
    class="<?= esc($class) ?>"
>
    <!-- Inline Spinner with 300ms anti-flicker delay -->
    <span x-show="spinnerVisible" x-cloak class="inline-flex items-center" style="display: none;">
        <?= view('components/spinner', ['size' => $spinnerSize, 'variant' => $spinnerVariant]) ?>
    </span>

    <!-- Button Text -->
    <span x-text="btnLoading ? '<?= esc($loadingText) ?>' : '<?= esc($text) ?>'">
        <?= esc($text) ?>
    </span>

    <!-- Optional Icon (hidden when loading) -->
    <?php if (!empty($icon)): ?>
        <span x-show="!btnLoading" class="inline-flex items-center">
            <?= $icon ?>
        </span>
    <?php endif; ?>
</button>
