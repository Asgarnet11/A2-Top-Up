<?php
/**
 * FAQ Accordion Section with FAQPage Schema (E3)
 *
 * @var array $faqs
 */
$faqs = $faqs ?? [];
$schemaItems = [];
foreach ($faqs as $f) {
    $schemaItems[] = [
        '@type'          => 'Question',
        'name'           => $f['question'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text'  => $f['answer'],
        ],
    ];
}
$schemaJson = json_encode([
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => $schemaItems,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
?>

<section id="faq" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 lg:py-16 border-t border-white/5" x-data="{ activeIndex: 0 }">
    <!-- Header -->
    <div class="text-center mb-8 sm:mb-12">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-500/10 border border-brand-500/30 mb-3">
            <span class="w-2 h-2 rounded-full bg-brand-500"></span>
            <span class="font-display font-bold uppercase tracking-widest text-[11px] sm:text-xs text-brand-400">
                Pusat Bantuan
            </span>
        </div>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-text-strong uppercase tracking-tight">
            PERTANYAAN SERING DIAJUKAN
        </h2>
        <p class="text-xs sm:text-sm text-text-muted mt-2 max-w-lg mx-auto">
            Temukan jawaban cepat untuk pertanyaan umum seputar pemesanan, verifikasi transaksi, dan keamanan akun.
        </p>
    </div>

    <!-- Accordion List -->
    <div class="space-y-3">
        <?php foreach ($faqs as $idx => $faq): ?>
            <div class="bg-ink-900 border border-white/10 hover:border-brand-500/40 rounded-2xl overflow-hidden transition-all duration-200">
                <button
                    type="button"
                    @click="activeIndex = (activeIndex === <?= $idx ?> ? null : <?= $idx ?>)"
                    class="w-full flex items-center justify-between p-4 sm:p-5 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 transition-colors"
                    :class="activeIndex === <?= $idx ?> ? 'bg-white/[0.03]' : ''"
                >
                    <span class="font-display font-bold text-sm sm:text-base text-text-strong pr-4 flex items-center gap-3">
                        <span class="font-mono text-xs text-brand-400 shrink-0">0<?= $idx + 1 ?></span>
                        <span><?= esc($faq['question']) ?></span>
                    </span>
                    <svg
                        class="w-5 h-5 text-text-muted shrink-0 transition-transform duration-200"
                        :class="activeIndex === <?= $idx ?> ? 'rotate-180 text-brand-400' : ''"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div
                    x-show="activeIndex === <?= $idx ?>"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="px-4 pb-5 sm:px-5 sm:pb-6 text-xs sm:text-sm text-text-muted leading-relaxed border-t border-white/5 pt-3"
                >
                    <?= esc($faq['answer']) ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Contact Link -->
    <div class="mt-8 text-center text-xs text-text-muted">
        <span>Masih butuh bantuan lain?</span>
        <a href="/kontak" class="text-brand-400 font-bold hover:text-brand-300 underline ml-1">
            Hubungi Layanan CS 24 Jam &rarr;
        </a>
    </div>

    <!-- SEO FAQPage JSON-LD -->
    <script type="application/ld+json">
    <?= $schemaJson ?>
    </script>
</section>

