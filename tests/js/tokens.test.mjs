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

test('the preset locks purple-700 to the primary colour', () => {
    const preset = require('../../tailwind/preset.cjs');
    const colors = preset.theme.extend.colors;
    assert.equal(colors.purple['700'], '#6d28d9');
    assert.equal(colors.primary.DEFAULT, colors.purple['700']);
    assert.equal(preset.theme.extend.fontFamily.sans[0], 'Inter');
});

test('the preset compiles with Tailwind', async () => {
    const postcss = require('postcss');
    const tailwind = require('tailwindcss');
    const result = await postcss([
        tailwind({
            presets: [require('../../tailwind/preset.cjs')],
            content: [{ raw: '<div class="bg-primary text-purple-700 rounded-card shadow-surface"></div>' }],
            corePlugins: { preflight: false },
        }),
    ]).process('@tailwind utilities;', { from: undefined });

    assert.match(result.css, /\.bg-primary\s*\{[^}]*109 40 217/);
    assert.match(result.css, /\.rounded-card\s*\{[^}]*10px/);
    assert.match(result.css, /\.shadow-surface/);
});

test('the npm package ships the Blade components for Tailwind to scan', () => {
    const pkg = require('../../package.json');
    assert.ok(pkg.files.includes('resources/views'));
});

test('the preset swaps slate for the neutral greys and tightens small text', () => {
    const preset = require('../../tailwind/preset.cjs');
    const { colors, fontSize, borderRadius } = preset.theme.extend;
    assert.equal(colors.slate, tokens.color.neutral);
    assert.equal(colors.slate['200'], tokens.color.border);
    assert.equal(fontSize.sm[0], '0.8125rem');
    assert.equal(borderRadius.xl, tokens.radius.card);
    assert.equal(borderRadius.lg, tokens.radius.control);
});
