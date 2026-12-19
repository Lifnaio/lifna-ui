import { test, expect } from '@playwright/test';
import { open, views } from './helpers.mjs';

for (const width of [320, 390, 768]) {
    test(`no view scrolls sideways at ${width}px`, async ({ page }) => {
        const wide = [];
        for (const view of views) {
            await open(page, view, { width, height: 800 });
            const sw = await page.evaluate(() => document.documentElement.scrollWidth);
            if (sw > width) wide.push(`${view}: ${sw}px`);
        }
        expect(wide).toEqual([]);
    });
}

test('text spacing overrides (WCAG 1.4.12) do not clip content', async ({ page }) => {
    await open(page, 'project-settings', { width: 390, height: 844 });
    await page.addStyleTag({ content: '* { line-height: 1.5 !important; letter-spacing: 0.12em !important; word-spacing: 0.16em !important; } p { margin-bottom: 2em !important; }' });
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(390);
});

test('at 200% zoom the desktop layout reflows to the phone layout', async ({ page }) => {
    // 1280px at 200% zoom is a 640px viewport.
    await open(page, 'overview', { width: 640, height: 450 });
    await expect(page.getByRole('button', { name: 'Open navigation' })).toBeVisible();
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(640);
});

test('touch targets in the phone layout are at least 24px', async ({ page }) => {
    await open(page, 'overview', { width: 390, height: 844 });
    const small = await page.evaluate(() => [...document.querySelectorAll('[data-view]:not([hidden]) a, [data-view]:not([hidden]) button, header button')]
        .filter(el => el.offsetParent !== null && !el.closest('.sr-only, [role="menu"], details:not([open]) > :not(summary)'))
        .map(el => ({ el, r: el.getBoundingClientRect() }))
        .filter(({ r }) => r.width > 0 && (r.width < 24 || r.height < 24))
        // Inline links in a sentence are exempt (WCAG 2.5.8).
        .filter(({ el }) => !el.closest('p, li, dd') || el.matches('button'))
        .map(({ el, r }) => `${el.textContent.trim().slice(0, 30) || el.getAttribute('aria-label')} ${Math.round(r.width)}x${Math.round(r.height)}`));
    expect(small).toEqual([]);
});

test('with reduced motion nothing spins, pulses or slides', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await open(page, 'states');
    await page.emulateMedia({ reducedMotion: 'reduce' });
    const moving = await page.evaluate(() => [...document.querySelectorAll('[data-view]:not([hidden]) *')]
        .filter(el => el.getAnimations().some(a => a.playState === 'running' && a.effect.getComputedTiming().duration > 1))
        .map(el => el.outerHTML.slice(0, 60)));
    expect(moving).toEqual([]);
});

test('the theme follows the system, remembers a choice and has no flash', async ({ page }) => {
    await open(page, 'overview', { theme: 'dark' });
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'dark');
    await page.emulateMedia({ colorScheme: 'light' });
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'light');

    await page.getByRole('button', { name: 'Dark theme' }).first().click();
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'dark');
    await expect(page.getByRole('button', { name: 'Dark theme' }).first()).toHaveAttribute('aria-pressed', 'true');

    // The head script sets data-theme before first paint: it is there before any body content parses.
    const seen = [];
    page.on('console', m => seen.push(m.text()));
    await page.addInitScript(() => {
        new MutationObserver((_, o) => {
            if (document.body) { console.log('theme-at-body:' + document.documentElement.dataset.theme); o.disconnect(); }
        }).observe(document, { childList: true, subtree: true });
    });
    await page.reload();
    await expect.poll(() => seen.find(s => s.startsWith('theme-at-body:'))).toBe('theme-at-body:dark');
});

test('doubling the browser text size (WCAG 1.4.4) steps the layout down instead of overflowing', async ({ page, browserName }) => {
    test.skip(browserName !== 'chromium', 'Setting the default font size needs the Chromium DevTools protocol');
    const cdp = await page.context().newCDPSession(page);
    await cdp.send('Page.enable');
    await cdp.send('Page.setFontSizes', { fontSizes: { standard: 32, fixed: 26 } });
    const wide = [];
    for (const view of views) {
        await open(page, view, { width: 1280, height: 900 });
        const sw = await page.evaluate(() => document.documentElement.scrollWidth);
        if (sw > 1280) wide.push(`${view}: ${sw}px`);
    }
    expect(wide).toEqual([]);
    // The page title keeps its width; actions wrap under it rather than crushing it.
    await open(page, 'overview', { width: 1280, height: 900 });
    expect(await page.locator('[data-view="overview"] h1').evaluate(h => h.getBoundingClientRect().width)).toBeGreaterThan(300);
});

// Catches class-order conflicts such as border-transparent in a base winning over a variant's border colour, which
// once turned every secondary button into a ghost button.
test('every element given a border colour actually shows it', async ({ page }) => {
    const missing = [];
    for (const theme of ['light', 'dark']) {
        for (const view of views) {
            await open(page, view, { theme });
            missing.push(...await page.evaluate(([v, t]) => {
                const coloured = /^border-(line|line-strong|line-control|fg|accent|success|warning|danger|info)(-(line|fg|solid))?$/;
                return [...document.querySelectorAll('[data-view]:not([hidden]) [class*="border-"], body > header [class*="border-"]')]
                    // A ticked checkbox or radio is filled, so the forms plugin clears its border on purpose.
                    .filter(el => el.offsetParent !== null && !el.matches(":checked") && [...el.classList].some(c => coloured.test(c)))
                    .filter(el => {
                        const cs = getComputedStyle(el);
                        return ['Top', 'Right', 'Bottom', 'Left'].some(side => parseFloat(cs[`border${side}Width`]) > 0 && /rgba\(.*,\s*0\)$|transparent/.test(cs[`border${side}Color`]));
                    })
                    .map(el => `${v} ${t}: ${(el.getAttribute('aria-label') || el.textContent).trim().replace(/\s+/g, ' ').slice(0, 40)}`);
            }, [view, theme]));
        }
    }
    expect([...new Set(missing)]).toEqual([]);
});
