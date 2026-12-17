import { readFileSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('..', import.meta.url));
const tokens = JSON.parse(readFileSync(`${root}tokens/tokens.json`, 'utf8'));

export function renderTokensCss(t) {
    const lines = [];
    for (const [shade, value] of Object.entries(t.color.purple)) {
        lines.push(`    --lifna-purple-${shade}: ${value};`);
    }
    for (const [shade, value] of Object.entries(t.color.neutral)) {
        lines.push(`    --lifna-neutral-${shade}: ${value};`);
    }
    for (const [name, value] of Object.entries(t.color)) {
        if (typeof value === 'string') lines.push(`    --lifna-${name}: ${value};`);
    }
    lines.push(`    --lifna-font-sans: '${t.font.sans}', ui-sans-serif, system-ui, sans-serif;`);
    lines.push(`    --lifna-font-mono: '${t.font.mono}', ui-monospace, SFMono-Regular, Menlo, monospace;`);
    for (const [name, value] of Object.entries(t.radius)) lines.push(`    --lifna-radius-${name}: ${value};`);
    for (const [name, value] of Object.entries(t.shadow)) lines.push(`    --lifna-shadow-${name}: ${value};`);

    return `/* Generated from tokens/tokens.json by scripts/build-tokens.mjs. Do not edit. */\n:root {\n${lines.join('\n')}\n}\n`;
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
    writeFileSync(`${root}css/tokens.css`, renderTokensCss(tokens));
}
