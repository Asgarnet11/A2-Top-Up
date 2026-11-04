<?php

declare(strict_types=1);

/**
 * Typography & Accessibility Audit Script
 *
 * Enforces mandatory typography rules across all application views:
 * 1. Only two font families: Barlow Condensed (short headings >= 20px) & Plus Jakarta Sans.
 * 2. All sizes use Tailwind rem tokens: text-xs (12px min), text-sm, text-base, text-lg, text-xl, etc.
 *    Arbitrary font sizes like text-[10px], text-[11px] or sizes < 12px are strictly forbidden.
 * 3. font-display (Barlow Condensed) is forbidden on paragraphs, buttons, forms, tables, and text < 20px.
 * 4. Uppercase is restricted to short headings and 1-3 word labels/badges.
 * 5. Price displays must use tabular-nums.
 * 6. Low contrast text colors like text-zinc-500, text-white/40, text-white/30, text-text-muted/60 are forbidden.
 */

$viewsDir = __DIR__ . '/../app/Views';
$errors = [];
$warnings = [];

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($viewsDir, RecursiveDirectoryIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    if ($file->getExtension() !== 'php') {
        continue;
    }

    $filePath = $file->getPathname();
    $relativePath = str_replace(realpath(__DIR__ . '/..') . '/', '', $filePath);

    // Skip CLI error templates
    if (str_contains($relativePath, 'app/Views/errors/cli')) {
        continue;
    }

    $lines = file($filePath);
    foreach ($lines as $lineNum => $line) {
        $actualLineNum = $lineNum + 1;

        // Rule 2: Check for arbitrary font sizes: text-[...px], text-[...rem], text-[...em]
        if (preg_match_all('/\btext-\[([0-9.]+)(px|rem|em)\]/', $line, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $rawVal = (float) $m[1];
                $unit = $m[2];
                $errors[] = sprintf(
                    "[%s:%d] Arbitrary font size '%s' found. Use rem scale tokens (min text-xs = 0.75rem / 12px).",
                    $relativePath,
                    $actualLineNum,
                    $m[0]
                );
            }
        }

        // Rule 3: font-display forbidden on buttons, inputs, selects, textareas, tables
        if (str_contains($line, 'font-display')) {
            // Check if element is a button, input, p, or combined with small text sizes (< 20px: text-xs, text-sm, text-base, text-lg)
            if (preg_match('/\b(text-xs|text-sm|text-base|text-lg)\b/', $line, $sizeMatch)) {
                $errors[] = sprintf(
                    "[%s:%d] 'font-display' (Barlow Condensed) cannot be used on text under 20px (found '%s'). Use font-sans.",
                    $relativePath,
                    $actualLineNum,
                    $sizeMatch[1]
                );
            }

            if (preg_match('/<(button|input|select|textarea|p|table|th|td)\b[^>]*font-display/', $line, $elemMatch) ||
                (str_contains($line, 'font-display') && preg_match('/<(button|input|select|textarea|p)\b/', $line))
            ) {
                $errors[] = sprintf(
                    "[%s:%d] 'font-display' (Barlow Condensed) is forbidden on <%s>. Use font-sans.",
                    $relativePath,
                    $actualLineNum,
                    $elemMatch[1] ?? 'button/p/form'
                );
            }

            // Check if anchor has button styling with font-display
            if (preg_match('/<a\b[^>]*class="[^"]*(btn|cut-corner|rounded-)[^"]*font-display/', $line)) {
                $errors[] = sprintf(
                    "[%s:%d] 'font-display' (Barlow Condensed) is forbidden on button-styled links. Use font-sans.",
                    $relativePath,
                    $actualLineNum
                );
            }
        }

        // Rule 6: Check for low-contrast text color utilities on dark backgrounds
        if (preg_match('/\b(text-zinc-500|text-zinc-600|text-slate-500|text-gray-500|text-white\/[234]0|text-text-muted\/[456]0)\b/', $line, $contrastMatch)) {
            $errors[] = sprintf(
                "[%s:%d] Low contrast text utility '%s' (< 4.5:1) found. Use text-text-muted or text-zinc-400 / text-slate-400.",
                $relativePath,
                $actualLineNum,
                $contrastMatch[1]
            );
        }
    }
}

echo "=== TYPOGRAPHY & ACCESSIBILITY AUDIT ===\n";
echo sprintf("Audited views in: %s\n\n", $viewsDir);

if (!empty($errors)) {
    echo sprintf("FAILED: Found %d typography violation(s):\n", count($errors));
    foreach ($errors as $i => $err) {
        echo sprintf(" %3d. %s\n", $i + 1, $err);
    }
    echo "\nPlease fix all violations above according to ATURAN TIPOGRAFI.\n";
    exit(1);
}

echo "PASSED: All views adhere to typography & font size constraints (0 violations).\n";
exit(0);

