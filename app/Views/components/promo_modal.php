<?php

declare(strict_types=1);

/**
 * Component: Promotional Banner Modal (PRD 4.5)
 * Accessibility: WCAG 2.1 AA (role="dialog", aria-modal="true", aria-labelledby, focus trap, escape key, body scroll lock)
 * Performance: Lazy loaded images, zero CLS with explicit aspect-ratio
 */

if (empty($popup) || empty($popup['id'])) {
    return;
}

$popupId = (int) $popup['id'];
$frequency = (string) ($popup['frequency'] ?? 'once_per_session');
$targetUrl = !empty($popup['target_url']) ? (string) $popup['target_url'] : null;
$buttonText = !empty($popup['button_text']) ? (string) $popup['button_text'] : 'Klaim Promo';
$title = (string) ($popup['title'] ?? 'Promo Spesial');
$altText = !empty($popup['alt_text']) ? (string) $popup['alt_text'] : $title;
$imageDesktop = (string) ($popup['image_desktop'] ?: ($popup['image_mobile'] ?? ''));
$imageMobile = (string) ($popup['image_mobile'] ?: $imageDesktop);
?>

<div
    x-data="promoModal({
        id: <?= $popupId ?>,
        frequency: '<?= esc($frequency, 'js') ?>'
    })"
    x-cloak
    x-show="isOpen"
    @keydown.escape.window="if (isOpen) close()"
    @keydown.tab="handleTrap($event)"
    role="dialog"
    aria-modal="true"
    aria-labelledby="promo-popup-title"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink-950/80 backdrop-blur-sm"
    style="display: none;"
>
    <!-- Overlay Click Handler -->
    <div
        class="fixed inset-0"
        @click="close()"
        aria-hidden="true"
    ></div>

    <!-- Modal Box (maks lebar 92vw mobile, 480px desktop) -->
    <div
        x-show="isOpen"
        x-transition:enter="motion-safe:transition motion-safe:ease-out motion-safe:duration-200"
        x-transition:enter-start="opacity-0 motion-safe:scale-95"
        x-transition:enter-end="opacity-100 motion-safe:scale-100"
        x-transition:leave="motion-safe:transition motion-safe:ease-in motion-safe:duration-150"
        x-transition:leave-start="opacity-100 motion-safe:scale-100"
        x-transition:leave-end="opacity-0 motion-safe:scale-95"
        class="relative w-[92vw] max-w-[480px] bg-ink-950 border border-brand-500/30 rounded-2xl shadow-glow-brand overflow-hidden z-10"
    >
        <h2 id="promo-popup-title" class="sr-only"><?= esc($title) ?></h2>

        <!-- Close Button (Round, min 44x44px target) -->
        <button
            type="button"
            x-ref="closeBtn"
            @click="close()"
            aria-label="Tutup promo"
            class="absolute top-3 right-3 z-20 w-11 h-11 min-w-[44px] min-h-[44px] flex items-center justify-center rounded-full bg-ink-950/85 hover:bg-brand-500 text-text-strong hover:text-white border border-white/20 hover:border-brand-500 transition-colors focus:outline-none focus:ring-2 focus:ring-brand-400 cursor-pointer shadow-lg"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- Banner Media with Responsive Picture & Lazy Loading -->
        <?php if ($targetUrl): ?>
            <a href="<?= esc($targetUrl) ?>" class="block relative overflow-hidden group focus:outline-none focus:ring-2 focus:ring-brand-400">
                <picture class="block w-full">
                    <?php if (!empty($popup['image_mobile'])): ?>
                        <source media="(max-width: 640px)" srcset="<?= esc($imageMobile) ?>" type="image/webp">
                    <?php endif; ?>
                    <img
                        src="<?= esc($imageDesktop) ?>"
                        alt="<?= esc($altText) ?>"
                        width="480"
                        height="270"
                        loading="lazy"
                        decoding="async"
                        class="w-full h-auto aspect-video object-cover block group-hover:scale-[1.02] transition-transform duration-300"
                    >
                </picture>
            </a>
        <?php else: ?>
            <div class="relative overflow-hidden">
                <picture class="block w-full">
                    <?php if (!empty($popup['image_mobile'])): ?>
                        <source media="(max-width: 640px)" srcset="<?= esc($imageMobile) ?>" type="image/webp">
                    <?php endif; ?>
                    <img
                        src="<?= esc($imageDesktop) ?>"
                        alt="<?= esc($altText) ?>"
                        width="480"
                        height="270"
                        loading="lazy"
                        decoding="async"
                        class="w-full h-auto aspect-video object-cover block"
                    >
                </picture>
            </div>
        <?php endif; ?>

        <!-- Bottom Action Bar (if target_url provided) -->
        <?php if ($targetUrl): ?>
            <div class="p-4 bg-ink-900 border-t border-white/10 flex items-center justify-between gap-3">
                <div class="min-w-0 pr-2">
                    <p class="text-sm font-semibold text-text-strong truncate">
                        <?= esc($title) ?>
                    </p>
                    <p class="text-xs text-text-muted truncate">
                        <?= esc($altText) ?>
                    </p>
                </div>
                <a
                    href="<?= esc($targetUrl) ?>"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-brand-500 hover:bg-brand-600 text-white font-sans text-sm font-bold rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-brand-400 shrink-0"
                >
                    <?= esc($buttonText) ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('promoModal', (config) => ({
        isOpen: false,
        hasTriggered: false,
        timer: null,
        scrollListener: null,
        previousFocus: null,
        popupId: config.id,
        frequency: config.frequency || 'once_per_session',

        init() {
            if (!this.canShow()) {
                return;
            }

            const trigger = () => {
                if (this.hasTriggered || this.isOpen) return;
                this.hasTriggered = true;
                this.cleanupListeners();
                this.open();
            };

            this.scrollListener = () => {
                trigger();
            };

            window.addEventListener('scroll', this.scrollListener, { passive: true, once: true });
            this.timer = setTimeout(trigger, 2500);
        },

        cleanupListeners() {
            if (this.timer) {
                clearTimeout(this.timer);
                this.timer = null;
            }
            if (this.scrollListener) {
                window.removeEventListener('scroll', this.scrollListener);
                this.scrollListener = null;
            }
        },

        canShow() {
            if (!this.popupId) return false;
            try {
                const now = Date.now();
                if (this.frequency === 'once_per_session') {
                    const key = 'a2_popup_viewed_' + this.popupId;
                    if (sessionStorage.getItem(key)) {
                        return false;
                    }
                } else {
                    const key = 'a2_popup_viewed_' + this.popupId;
                    const last = localStorage.getItem(key);
                    if (last) {
                        const diff = now - parseInt(last, 10);
                        if (this.frequency === 'once_per_day' && diff < 86400000) return false;
                        if (this.frequency === 'once_per_week' && diff < 604800000) return false;
                    }
                }
                return true;
            } catch (e) {
                return true;
            }
        },

        markShown() {
            try {
                const now = Date.now().toString();
                if (this.frequency === 'once_per_session') {
                    sessionStorage.setItem('a2_popup_viewed_' + this.popupId, now);
                } else {
                    localStorage.setItem('a2_popup_viewed_' + this.popupId, now);
                }
            } catch (e) {}
        },

        open() {
            if (this.isOpen) return;
            this.previousFocus = document.activeElement;
            this.isOpen = true;
            this.markShown();
            document.body.classList.add('overflow-hidden');
            this.$nextTick(() => {
                this.$refs.closeBtn?.focus();
            });
        },

        close() {
            if (!this.isOpen) return;
            this.isOpen = false;
            document.body.classList.remove('overflow-hidden');
            if (this.previousFocus && typeof this.previousFocus.focus === 'function') {
                this.previousFocus.focus();
            }
        },

        handleTrap(e) {
            if (!this.isOpen || e.key !== 'Tab') return;
            const focusables = Array.from(this.$el.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'))
                .filter(el => !el.hasAttribute('disabled') && el.offsetParent !== null);
            if (!focusables.length) return;
            const first = focusables[0];
            const last = focusables[focusables.length - 1];

            if (e.shiftKey) {
                if (document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                }
            } else {
                if (document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        }
    }));
});
</script>

