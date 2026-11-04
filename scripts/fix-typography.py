#!/usr/bin/env python3
import glob
import re
import os

view_files = sorted(glob.glob('app/Views/**/*.php', recursive=True))

def fix_content(content, filepath):
    # 1. Arbitrary font sizes
    # Replace arbitrary px sizes with Tailwind rem scale tokens
    content = re.sub(r'\btext-\[(?:[1-9]|1[0-2])px\]', 'text-xs', content)
    content = re.sub(r'\btext-\[(?:1[3-4])px\]', 'text-sm', content)
    content = re.sub(r'\btext-\[(?:1[5-6])px\]', 'text-base', content)
    content = re.sub(r'\btext-\[(?:1[7-8])px\]', 'text-lg', content)
    content = re.sub(r'\btext-\[(?:19|20)px\]', 'text-xl', content)
    content = re.sub(r'\btext-\[(?:2[1-4])px\]', 'text-2xl', content)
    content = re.sub(r'\btext-\[(?:2[5-9]|30)px\]', 'text-3xl', content)
    content = re.sub(r'\btext-\[(?:3[1-9]|4[0-5])px\]', 'text-4xl', content)
    content = re.sub(r'\btext-\[0\.[0-9]+(?:rem|em)\]', 'text-xs', content)
    content = re.sub(r'\btext-\[1\.[0-9]+(?:rem|em)\]', 'text-base', content)

    # 2. Low contrast color utilities
    content = re.sub(r'\btext-zinc-500\b', 'text-text-muted', content)
    content = re.sub(r'\btext-zinc-600\b', 'text-text-muted', content)
    content = re.sub(r'\btext-slate-500\b', 'text-text-muted', content)
    content = re.sub(r'\btext-gray-500\b', 'text-text-muted', content)
    content = re.sub(r'\btext-white\/[234]0\b', 'text-text-muted', content)
    content = re.sub(r'\btext-text-muted\/[456]0\b', 'text-text-muted', content)
    content = re.sub(r'\btext-text-muted\/50\b', 'text-text-muted', content)

    # 3. Rule 3: font-display forbidden on buttons, inputs, selects, textareas, p, table, and text < 20px
    lines = content.split('\n')
    fixed_lines = []
    for line in lines:
        if 'font-display' in line:
            # If line has text-xs, text-sm, text-base, text-lg
            if re.search(r'\b(text-xs|text-sm|text-base|text-lg)\b', line):
                line = re.sub(r'\bfont-display\b', 'font-sans', line)

            # If line is button, input, select, textarea, p, or button link
            if re.search(r'<(button|input|select|textarea|p|table|th|td)\b', line) or 'btn-shine' in line or 'cut-corner' in line:
                line = re.sub(r'\bfont-display\b', 'font-sans', line)

        # 4. Rule 8: Tabular nums for prices
        if ('Rp ' in line or 'min_price' in line or 'sell_price' in line or 'base_price' in line or 'total' in line) and ('class=' in line or 'class="' in line):
            if 'tabular-nums' not in line and ('class="' in line or "class='" in line):
                # Add tabular-nums to class
                line = re.sub(r'class="([^"]*)"', lambda m: f'class="{m.group(1)} tabular-nums"' if 'tabular-nums' not in m.group(1) else m.group(0), line)
                line = re.sub(r"class='([^']*)'", lambda m: f"class='{m.group(1)} tabular-nums'" if 'tabular-nums' not in m.group(1) else m.group(0), line)

        fixed_lines.append(line)

    return '\n'.join(fixed_lines)

changed_files = 0
for f in view_files:
    if 'app/Views/errors/cli' in f:
        continue
    with open(f, 'r', encoding='utf-8') as fp:
        orig = fp.read()
    fixed = fix_content(orig, f)
    if fixed != orig:
        with open(f, 'w', encoding='utf-8') as fp:
            fp.write(fixed)
        changed_files += 1

print(f'Successfully updated {changed_files} files.')

