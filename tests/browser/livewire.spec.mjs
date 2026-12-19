import { test, expect } from '@playwright/test';
import { createRequire } from 'node:module';
import { open } from './helpers.mjs';

// Livewire updates the page with Alpine's morph. These tests morph the shell back to its server-rendered HTML
// (no data-open, no inert, no backdrop) while a drawer is open, and check the page is left usable.
const require = createRequire(import.meta.url);
const phone = { width: 390, height: 844 };

async function withMorph(page) {
    await page.addScriptTag({ path: require.resolve('@alpinejs/morph/dist/cdn.min.js') });
    await page.addScriptTag({ path: require.resolve('alpinejs/dist/cdn.min.js') });
    await page.waitForFunction(() => window.Alpine && window.Alpine.morph);
}

const pageState = page => page.evaluate(() => ({
    inert: document.querySelectorAll('[inert]').length,
    backdrops: document.querySelectorAll('.lifna-drawer-backdrop').length,
    overflow: document.documentElement.style.overflow,
}));

async function openDrawer(page) {
    await open(page, 'demo-cloud-top', phone);
    await withMorph(page);
    await page.evaluate(() => { window.serverHtml = document.querySelector('[data-demo="demo-cloud-top"]').innerHTML; });
    const opener = page.getByRole('button', { name: 'Open navigation' });
    await opener.click();
    await expect(page.locator('#cloud-top-nav')).toHaveAttribute('data-open', '');
    expect((await pageState(page)).inert).toBeGreaterThan(0);
    return opener;
}

test('a morph that closes the drawer releases scroll, inert and the backdrop, and moves focus out', async ({ page }) => {
    const opener = await openDrawer(page);
    await page.evaluate(() => window.Alpine.morph(document.querySelector('[data-demo="demo-cloud-top"]'), '<div data-demo="demo-cloud-top" id="demo-cloud-top">' + window.serverHtml + '</div>'));
    await expect(page.locator('#cloud-top-nav')).not.toHaveAttribute('data-open', '');
    await expect.poll(() => pageState(page)).toEqual({ inert: 0, backdrops: 0, overflow: '' });
    await expect(opener).toBeFocused();
    await expect(opener).toHaveAttribute('aria-expanded', 'false');
});

test('removing an open drawer cleans up after it', async ({ page }) => {
    const opener = await openDrawer(page);
    await page.evaluate(() => document.getElementById('cloud-top-nav').remove());
    await expect.poll(() => pageState(page)).toEqual({ inert: 0, backdrops: 0, overflow: '' });
    await expect(opener).toBeFocused();
    await expect(opener).toHaveAttribute('aria-expanded', 'false');
});

test('replacing an open drawer cleans up, and the new one works', async ({ page }) => {
    const opener = await openDrawer(page);
    await page.evaluate(() => {
        const d = document.getElementById('cloud-top-nav');
        const fresh = d.cloneNode(true);
        fresh.removeAttribute('data-open');
        d.replaceWith(fresh);
    });
    await expect.poll(() => pageState(page)).toEqual({ inert: 0, backdrops: 0, overflow: '' });
    await expect(opener).toBeFocused();
    // The new drawer still works.
    await opener.click();
    await expect(page.locator('#cloud-top-nav')).toHaveAttribute('data-open', '');
    await page.keyboard.press('Escape');
    await expect.poll(() => pageState(page)).toEqual({ inert: 0, backdrops: 0, overflow: '' });
});

test('re-rendering the page behind an open drawer keeps it modal', async ({ page }) => {
    await openDrawer(page);
    const before = await pageState(page);
    // The server never renders inert or the backdrop, so a morph of the content strips them.
    await page.evaluate(() => {
        const main = document.getElementById('main-cloud-top');
        const html = main.outerHTML.replace('Acme Studio', 'Acme Studio Ltd');
        const inerted = main.closest('[inert]');
        window.Alpine.morph(inerted, inerted.outerHTML.replace(/\sinert=""/, '').replace(main.outerHTML, html));
        document.querySelector('.lifna-drawer-backdrop').remove();
    });
    await expect.poll(() => pageState(page)).toEqual(before);
    expect(await page.evaluate(() => document.getElementById('main-cloud-top').closest('[inert]') !== null)).toBe(true);
    await page.keyboard.press('Escape');
    await expect.poll(() => pageState(page)).toEqual({ inert: 0, backdrops: 0, overflow: '' });
});

test('a morph keeps the remembered sidebar collapse choice', async ({ page }) => {
    await open(page, 'demo-cloud-sidebar');
    await page.evaluate(() => localStorage.clear());
    await page.reload();
    await withMorph(page);
    const sidebar = page.locator('#cloud-side');
    const server = await sidebar.evaluate(s => s.outerHTML);
    await page.getByRole('button', { name: 'Collapse sidebar' }).click();
    await expect(sidebar).toHaveAttribute('data-collapsed', 'true');
    await sidebar.evaluate((s, html) => window.Alpine.morph(s, html), server);
    await expect(sidebar).toHaveAttribute('data-collapsed', 'true');
    await expect(page.getByRole('button', { name: 'Expand sidebar' })).toHaveAttribute('aria-expanded', 'false');
});
