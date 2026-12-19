import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync, readdirSync } from 'node:fs';
import { createRequire } from 'node:module';
import { renderTokensCss } from '../../scripts/build-tokens.mjs';

const require = createRequire(import.meta.url);
const tokens = require('../../tokens/tokens.json');

test('css/tokens.css matches tokens.json', () => {
    const committed = readFileSync(new URL('../../css/tokens.css', import.meta.url), 'utf8');
    assert.equal(committed, renderTokensCss(tokens), 'Run npm run build:tokens');
});

test('the preset maps colours to theme variables and keeps the v0.1 names', () => {
    const preset = require('../../tailwind/preset.cjs');
    const colors = preset.theme.extend.colors;
    assert.equal(colors.purple['700'], '#6d28d9');
    assert.equal(colors.fg.DEFAULT, 'rgb(var(--lifna-fg) / <alpha-value>)');
    assert.equal(colors.primary.DEFAULT, colors.accent.DEFAULT);
    assert.equal(colors.muted, colors.fg.muted);
    assert.deepEqual(preset.darkMode, ['selector', '[data-theme="dark"]']);
    assert.equal(preset.theme.screens.lg, '64em');
    assert.equal(preset.theme.extend.fontFamily.sans[0], 'Inter');
    assert.equal(colors.danger.solid, 'rgb(var(--lifna-danger-solid) / <alpha-value>)');
    assert.equal(colors.danger.on, 'rgb(var(--lifna-danger-on) / <alpha-value>)');
    assert.equal(colors.line.control, 'rgb(var(--lifna-line-control) / <alpha-value>)');
    assert.equal(colors.brand.on, 'rgb(var(--lifna-on-brand) / <alpha-value>)');
});

test('light and dark themes define the same tokens', () => {
    assert.deepEqual(Object.keys(tokens.theme.dark), Object.keys(tokens.theme.light));
    assert.deepEqual(Object.keys(tokens.shadow.dark), Object.keys(tokens.shadow.light));
});

const luminance = hex => {
    const [r, g, b] = [1, 3, 5].map(i => parseInt(hex.slice(i, i + 2), 16) / 255)
        .map(c => (c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4));
    return 0.2126 * r + 0.7152 * g + 0.0722 * b;
};
const contrast = (a, b) => {
    const [hi, lo] = [luminance(a), luminance(b)].sort((x, y) => y - x);
    return (hi + 0.05) / (lo + 0.05);
};

const tones = ['accent', 'success', 'warning', 'danger', 'info'];
const ratio = (t, fg, bg) => contrast(t[fg], t[bg]);
const atLeast = (t, fg, bg, min) => assert.ok(ratio(t, fg, bg) >= min, `${fg} on ${bg}: ${ratio(t, fg, bg).toFixed(2)} < ${min}`);

test('every tone has the same nine roles', () => {
    for (const mode of ['light', 'dark']) {
        for (const tone of tones) {
            for (const key of [tone, `${tone}-fg`, `${tone}-soft`, `${tone}-soft-active`, `${tone}-line`, `${tone}-solid`, `${tone}-solid-hover`, `${tone}-solid-active`, `${tone}-on`]) {
                assert.match(tokens.theme[mode][key] ?? '', /^#[0-9a-f]{6}$/i, `${mode} ${key}`);
            }
        }
    }
});

for (const mode of ['light', 'dark']) {
    test(`${mode}: body, secondary and placeholder text meet 4.5:1 on every surface`, () => {
        const t = tokens.theme[mode];
        for (const bg of ['canvas', 'surface', 'subtle']) {
            for (const fg of ['fg', 'fg-muted', 'fg-subtle', 'accent-fg', 'danger-fg', 'success-fg', 'warning-fg', 'info-fg']) atLeast(t, fg, bg, 4.5);
        }
    });

    test(`${mode}: tinted badges and alerts meet 4.5:1`, () => {
        const t = tokens.theme[mode];
        for (const tone of tones) {
            atLeast(t, `${tone}-fg`, `${tone}-soft`, 4.5);
            atLeast(t, `${tone}-fg`, `${tone}-soft-active`, 4.5);
        }
        // Secondary and ghost buttons when pressed.
        for (const fg of ['fg', 'fg-muted']) atLeast(t, fg, 'subtle-active', 4.5);
    });

    test(`${mode}: filled buttons pair each solid with its on-colour at 4.5:1`, () => {
        const t = tokens.theme[mode];
        for (const tone of tones) {
            for (const state of ['', '-hover', '-active']) atLeast(t, `${tone}-on`, `${tone}-solid${state}`, 4.5);
        }
        for (const bg of ['fg', 'ink-hover', 'ink-active']) atLeast(t, 'fg-inverse', bg, 4.5);
        atLeast(t, 'on-brand', 'brand', 4.5);
    });

    test(`${mode}: field borders, status dots, focus rings and chart marks meet 3:1`, () => {
        const t = tokens.theme[mode];
        for (const bg of ['canvas', 'surface']) {
            atLeast(t, 'line-control', bg, 3);
            atLeast(t, 'accent', bg, 3);
            for (const tone of ['success', 'warning', 'danger', 'info']) atLeast(t, tone, bg, 3);
        }
        // Toggle track off and on, against the card it sits on.
        atLeast(t, 'line-control', 'surface', 3);
        atLeast(t, 'accent-solid', 'surface', 3);
    });
}

test('components use semantic tokens, never raw palette colours or hex values', () => {
    const dir = new URL('../../resources/views/components/', import.meta.url);
    const raw = /\b(?:bg|text|border|fill|stroke|ring|divide|from|to|via|outline|decoration|shadow|accent|caret|placeholder)-(?:slate|gray|zinc|neutral|stone|red|orange|amber|yellow|lime|green|emerald|teal|cyan|sky|blue|indigo|violet|purple|fuchsia|pink|rose)-\d{2,3}\b/;
    const offenders = [];
    const files = readdirSync(dir, { recursive: true }).filter(f => f.endsWith('.blade.php'));
    for (const file of files) {
        const src = readFileSync(new URL(file, dir), 'utf8');
        src.split('\n').forEach((line, i) => {
            if (raw.test(line)) offenders.push(`${file}:${i + 1} ${line.match(raw)[0]}`);
            // Pixel font sizes ignore the browser's text size setting (WCAG 1.4.4); use rem.
            if (/text-\[\d+(\.\d+)?px\]/.test(line)) offenders.push(`${file}:${i + 1} px font size`);
            // Literal colours are allowed only in standalone brand files, which must not depend on the app's CSS.
            if (/#[0-9a-f]{6}\b/i.test(line) && !file.endsWith('product-icon.blade.php')) offenders.push(`${file}:${i + 1} hex colour`);
        });
    }
    assert.deepEqual(offenders, []);
});

test('the preset compiles with Tailwind', async () => {
    const postcss = require('postcss');
    const tailwind = require('tailwindcss');
    const result = await postcss([
        tailwind({
            presets: [require('../../tailwind/preset.cjs')],
            content: [{ raw: '<div class="bg-fg/80 bg-primary text-purple-700 rounded-card shadow-surface dark:text-fg"></div>' }],
            corePlugins: { preflight: false },
        }),
    ]).process('@tailwind utilities;', { from: undefined });

    assert.match(result.css, /\.bg-primary\s*\{[^}]*var\(--lifna-accent\)/);
    assert.match(result.css, /rgb\(var\(--lifna-fg\) \/ 0\.8\)/);
    assert.match(result.css, /\[data-theme="dark"\]/);
    assert.match(result.css, /\.rounded-card\s*\{[^}]*10px/);
    assert.match(result.css, /\.shadow-surface/);
});

test('the npm package ships the Blade components and brand files', () => {
    const pkg = require('../../package.json');
    assert.ok(pkg.files.includes('resources/views'));
    assert.ok(pkg.files.includes('brand'));
});
