import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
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
    assert.equal(preset.theme.extend.fontFamily.sans[0], 'Inter');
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

for (const mode of ['light', 'dark']) {
    test(`${mode} text meets WCAG AA on every surface`, () => {
        const t = tokens.theme[mode];
        for (const bg of ['canvas', 'surface', 'subtle']) {
            for (const fg of ['fg', 'fg-muted', 'accent-fg']) {
                assert.ok(contrast(t[fg], t[bg]) >= 4.5, `${fg} on ${bg}: ${contrast(t[fg], t[bg]).toFixed(2)}`);
            }
        }
        for (const name of ['success', 'warning', 'danger', 'info', 'accent']) {
            const c = contrast(t[`${name}-fg`], t[`${name}-soft`]);
            assert.ok(c >= 4.5, `${name}-fg on ${name}-soft: ${c.toFixed(2)}`);
        }
        assert.ok(contrast(t['fg-inverse'], t.fg) >= 4.5, 'primary button text');
    });
}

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

test('the npm package ships the Blade components for Tailwind to scan', () => {
    const pkg = require('../../package.json');
    assert.ok(pkg.files.includes('resources/views'));
});
