import { readFileSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('..', import.meta.url));
const tokens = JSON.parse(readFileSync(`${root}tokens/tokens.json`, 'utf8'));

// Theme colours are emitted as bare RGB channels so Tailwind's opacity modifiers (bg-fg/80) work on them.
export function channels(hex) {
    const n = parseInt(hex.replace('#', ''), 16);
    return `${(n >> 16) & 255} ${(n >> 8) & 255} ${n & 255}`;
}

function themeLines(t, mode) {
    const lines = [`    color-scheme: ${mode};`];
    for (const [name, value] of Object.entries(t.theme[mode])) lines.push(`    --lifna-${name}: ${channels(value)};`);
    for (const [name, value] of Object.entries(t.shadow[mode])) lines.push(`    --lifna-shadow-${name}: ${value};`);
    return lines;
}

export function renderTokensCss(t) {
    const base = [];
    for (const [shade, value] of Object.entries(t.color.purple)) base.push(`    --lifna-purple-${shade}: ${value};`);
    base.push(`    --lifna-font-sans: '${t.font.sans}', ui-sans-serif, system-ui, sans-serif;`);
    base.push(`    --lifna-font-mono: '${t.font.mono}', ui-monospace, SFMono-Regular, Menlo, monospace;`);
    for (const [name, value] of Object.entries(t.radius)) base.push(`    --lifna-radius-${name}: ${value};`);

    const light = themeLines(t, 'light').join('\n');
    const dark = themeLines(t, 'dark').join('\n');
    const darkNested = themeLines(t, 'dark').map(l => `    ${l}`).join('\n');

    return [
        '/* Generated from tokens/tokens.json by scripts/build-tokens.mjs. Do not edit. */',
        `:root {\n${base.join('\n')}\n}`,
        `:root,\n[data-theme='light'] {\n${light}\n}`,
        `[data-theme='dark'] {\n${dark}\n}`,
        // Without the theme script (or with JS off) the page still follows the OS setting.
        `@media (prefers-color-scheme: dark) {\n    :root:not([data-theme]) {\n${darkNested}\n    }\n}`,
        '',
    ].join('\n\n').replace(/\n\n$/, '\n');
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
    writeFileSync(`${root}css/tokens.css`, renderTokensCss(tokens));
}
