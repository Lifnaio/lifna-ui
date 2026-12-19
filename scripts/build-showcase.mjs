// Builds showcase/dist/index.html: one self-contained page (CSS, fonts and icons inlined) for reviewing the design system.
import { execFileSync } from 'node:child_process';
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import { fileURLToPath } from 'node:url';

const require = createRequire(import.meta.url);
const root = fileURLToPath(new URL('..', import.meta.url));
const postcss = require('postcss');
const tailwind = require('tailwindcss');
const lucide = require('@iconify-json/lucide/icons.json');

let html = execFileSync('php', [`${root}scripts/render-showcase.php`], { encoding: 'utf8', maxBuffer: 32 * 1024 * 1024 });

html = html.replace(/<iconify-icon icon="lucide:([a-z0-9-]+)"([^>]*)><\/iconify-icon>/g, (_, name, attrs) => {
    const icon = lucide.icons[name] ?? lucide.icons[lucide.aliases?.[name]?.parent];
    if (!icon) throw new Error(`Unknown Lucide icon: ${name}`);
    const cls = (attrs.match(/class="([^"]*)"/) || [, ''])[1];
    const rest = attrs.replace(/\s*class="[^"]*"/, '');
    return `<svg class="lifna-icon ${cls}"${rest} width="1em" height="1em" viewBox="0 0 24 24" aria-hidden="true">${icon.body}</svg>`;
});

const font = (family, file) => {
    const data = readFileSync(require.resolve(`@fontsource-variable/${file}/files/${file}-latin-wght-normal.woff2`)).toString('base64');
    return `@font-face{font-family:'${family}';font-style:normal;font-display:swap;font-weight:100 900;src:url(data:font/woff2;base64,${data}) format('woff2');}`;
};

const base = readFileSync(`${root}css/lifna-ui.css`, 'utf8').replace(/@import[^;]+;/, '');
const input = [
    readFileSync(`${root}css/tokens.css`, 'utf8'),
    '@tailwind base;',
    base,
    '@tailwind components;',
    '@tailwind utilities;',
    '.lifna-icon{display:inline-block;vertical-align:-0.125em;flex-shrink:0}',
].join('\n');

// Blade escapes class attributes (`[&>*]` becomes `[&amp;&gt;*]`), which Tailwind can't match. Scan a decoded copy.
const scannable = html.replace(/&amp;/g, '&').replace(/&gt;/g, '>').replace(/&lt;/g, '<').replace(/&quot;/g, '"').replace(/&#039;/g, "'");
const { css } = await postcss([
    tailwind({ presets: [require(`${root}tailwind/preset.cjs`)], content: [{ raw: scannable, extension: 'html' }] }),
]).process(input, { from: undefined });

html = html.replace('/*__STYLES__*/', font('Inter', 'inter') + font('JetBrains Mono', 'jetbrains-mono') + css);

mkdirSync(`${root}showcase/dist`, { recursive: true });
writeFileSync(`${root}showcase/dist/index.html`, html);
console.log(`showcase/dist/index.html ${(html.length / 1024).toFixed(0)} KB`);
