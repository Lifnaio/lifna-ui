import { test, expect } from '@playwright/test';
import { open, views } from './helpers.mjs';

// Measures contrast as rendered, in every interaction state, rather than trusting the token pairs: hover and pressed
// backgrounds, translucent fills and nested text colours all show up here. Chromium only, because forcing :hover and
// :active needs the DevTools protocol.
const interactive = 'button, a[href], summary, [role="menuitem"], [role="menuitemradio"], [role="tab"], [role="option"], [role="switch"], label:has(> input)';

async function measure(page, cdp, state) {
    if (state !== 'default') {
        const { root } = await cdp.send('DOM.getDocument', { depth: -1 });
        const { nodeIds } = await cdp.send('DOM.querySelectorAll', { nodeId: root.nodeId, selector: '[data-cx]' });
        const forced = state === 'focus' ? ['focus', 'focus-visible', 'focus-within'] : state === 'active' ? ['hover', 'active'] : ['hover'];
        await Promise.all(nodeIds.map(nodeId => cdp.send('CSS.forcePseudoState', { nodeId, forcedPseudoClasses: forced })));
    }
    return page.evaluate(() => {
        const parse = c => { const m = c.match(/[\d.]+/g); if (!m) return [0, 0, 0, 0]; const [r, g, b, a = 1] = m.map(Number); return [r, g, b, c.startsWith('rgba') || m.length > 3 ? a : 1]; };
        const over = (top, bottom) => { const a = top[3]; return [0, 1, 2].map(i => top[i] * a + bottom[i] * (1 - a)).concat(1); };
        const background = el => {
            const layers = [];
            for (let n = el; n; n = n.parentElement) {
                const c = parse(getComputedStyle(n).backgroundColor);
                if (c[3] > 0) layers.push(c);
                if (c[3] >= 1) break;
            }
            return layers.reverse().reduce((acc, c) => over(c, acc), [255, 255, 255, 1]);
        };
        const lum = ([r, g, b]) => [r, g, b].map(v => v / 255).map(v => (v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4)).reduce((s, v, i) => s + v * [0.2126, 0.7152, 0.0722][i], 0);
        const ratio = (a, b) => { const [hi, lo] = [lum(a), lum(b)].sort((x, y) => y - x); return (hi + 0.05) / (lo + 0.05); };
        const faded = el => { for (let n = el; n; n = n.parentElement) if (parseFloat(getComputedStyle(n).opacity) < 1) return true; return false; };
        const out = [];
        for (const el of document.querySelectorAll('[data-cx]')) {
            if (el.matches(':disabled, [aria-disabled="true"]') || faded(el)) continue;
            const carriers = [el, ...el.querySelectorAll('*')].filter(n => n.offsetParent !== null && !n.closest('.sr-only, [aria-hidden="true"]:not(iconify-icon)')
                && ([...n.childNodes].some(t => t.nodeType === 3 && t.textContent.trim()) || n.tagName === 'ICONIFY-ICON'));
            for (const n of carriers) {
                const cs = getComputedStyle(n);
                const fg = over(parse(cs.color), background(n));
                const size = parseFloat(cs.fontSize), bold = parseInt(cs.fontWeight, 10) >= 700;
                const icon = n.tagName === 'ICONIFY-ICON';
                const need = icon || size >= 24 || (bold && size >= 18.66) ? 3 : 4.5;
                const r = ratio(fg, background(n));
                if (r < need) out.push(`${(el.getAttribute('aria-label') || el.textContent).trim().replace(/\s+/g, ' ').slice(0, 40)} › ${icon ? 'icon' : n.textContent.trim().slice(0, 20)}: ${r.toFixed(2)} < ${need}`);
            }
        }
        return [...new Set(out)];
    });
}

for (const theme of ['light', 'dark']) {
    test(`interactive text keeps its contrast when hovered, pressed and focused (${theme})`, async ({ page, browserName }) => {
        test.skip(browserName !== 'chromium', 'Forcing pseudo-classes needs the Chromium DevTools protocol');
        test.setTimeout(120_000);
        const cdp = await page.context().newCDPSession(page);
        const failures = [];
        for (const view of views) {
            await open(page, view, { theme });
            await page.addStyleTag({ content: '*, *::before, *::after { transition: none !important; animation: none !important; }' });
            await page.evaluate(sel => document.querySelectorAll(`[data-view]:not([hidden]) :is(${sel})`).forEach(el => { if (el.offsetParent !== null) el.setAttribute('data-cx', ''); }), interactive);
            await cdp.send('DOM.enable');
            await cdp.send('CSS.enable');
            for (const state of ['default', 'hover', 'active', 'focus']) {
                for (const f of await measure(page, cdp, state)) failures.push(`${view} ${state}: ${f}`);
            }
            await cdp.send('CSS.disable');
            await cdp.send('DOM.disable');
        }
        expect([...new Set(failures)]).toEqual([]);
    });
}

test('brand logos follow the nearest theme, so a light panel in a dark page keeps the light colour', async ({ page }) => {
    await open(page, 'brand', { theme: 'dark' });
    const color = theme => page.locator(`#ex-brand-logos [data-theme="${theme}"] [data-brand-logo="logzio"]`).evaluate(el => getComputedStyle(el).color);
    expect(await color('light')).toBe('rgb(5, 52, 71)');
    expect(await color('dark')).toBe('rgb(255, 255, 255)');
});
