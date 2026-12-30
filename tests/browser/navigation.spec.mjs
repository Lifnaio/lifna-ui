import { test, expect } from '@playwright/test';
import { open, axe } from './helpers.mjs';

// The full-page layout previews: each is a real app shell built from the navigation components.
const demos = ['demo-cloud-top', 'demo-cloud-sidebar', 'demo-settings-hybrid', 'demo-pilot-sidebar', 'demo-pilot-hybrid', 'demo-cloud-split'];
const phone = { width: 390, height: 844 };

for (const demo of demos) {
    for (const theme of ['light', 'dark']) {
        test(`axe finds no WCAG 2.2 AA issues on ${demo} in ${theme}`, async ({ page }) => {
            await open(page, demo, { theme });
            expect(await axe(page)).toEqual([]);
        });
    }

    test(`${demo} passes axe at phone width with its drawer open`, async ({ page }) => {
        await open(page, demo, phone);
        expect(await axe(page)).toEqual([]);
        await page.locator(`[data-demo="${demo}"] [data-lifna-drawer-open]`).first().click();
        await expect(page.locator('[data-lifna-drawer][data-open]')).toBeVisible();
        expect(await axe(page)).toEqual([]);
    });

    test(`${demo} reflows to 320px without sideways scrolling`, async ({ page }) => {
        await open(page, demo, { width: 320, height: 640 });
        expect(await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth)).toBeLessThanOrEqual(0);
    });

    test(`${demo} has one main landmark, a skip link to it, and one current page per navigation`, async ({ page }) => {
        await open(page, demo);
        const root = page.locator(`[data-demo="${demo}"]`);
        await expect(root.getByRole('main')).toHaveCount(1);
        await page.keyboard.press('Tab');
        const skip = root.getByRole('link', { name: 'Skip to content' });
        await expect(skip).toBeFocused();
        await page.keyboard.press('Enter');
        await expect(root.getByRole('main')).toBeFocused();
        for (const nav of await root.locator('nav:visible').all()) {
            expect(await nav.locator('[data-nav-item][aria-current="page"]').count()).toBeLessThanOrEqual(1);
        }
    });

    test(`${demo} keeps every header and sidebar control at least 24px at phone width`, async ({ page }) => {
        await open(page, demo, phone);
        await page.locator(`[data-demo="${demo}"] [data-lifna-drawer-open]`).first().click();
        const small = await page.evaluate(() => Array.from(document.querySelectorAll('[data-lifna-app-header] :is(a, button), [data-lifna-drawer][data-open] :is(a, button, summary)'))
            .map(el => ({ el: el.textContent.trim().slice(0, 30) || el.getAttribute('aria-label'), r: el.getBoundingClientRect() }))
            .filter(({ r }) => r.width > 0 && (r.width < 24 || r.height < 24))
            .map(({ el }) => el));
        expect(small).toEqual([]);
    });
}

test('the phone drawer moves focus in, makes the page inert, wraps Tab and returns focus on Escape', async ({ page }) => {
    await open(page, 'demo-cloud-top', phone);
    const opener = page.getByRole('button', { name: 'Open navigation' });
    await opener.click();
    const drawer = page.locator('#cloud-top-nav');
    await expect(opener).toHaveAttribute('aria-expanded', 'true');
    await expect(drawer.getByRole('link', { name: 'Projects' })).toBeFocused();
    expect(await page.evaluate(() => document.getElementById('main-cloud-top').closest('[inert]') !== null)).toBe(true);
    for (let i = 0; i < 12; i++) await page.keyboard.press('Tab');
    expect(await page.evaluate(() => document.getElementById('cloud-top-nav').contains(document.activeElement))).toBe(true);
    await page.keyboard.press('Escape');
    await expect(drawer).not.toHaveAttribute('data-open', '');
    await expect(opener).toBeFocused();
    await expect(opener).toHaveAttribute('aria-expanded', 'false');
    expect(await page.evaluate(() => document.querySelectorAll('[inert]').length)).toBe(0);
});

test('the drawer closes from its close button, the backdrop, a link, and when the window widens', async ({ page }) => {
    await open(page, 'demo-pilot-sidebar', phone);
    const opener = page.getByRole('button', { name: 'Open tasks and navigation' });
    const drawer = page.locator('#pilot-side');
    await opener.click();
    await drawer.getByRole('button', { name: 'Close tasks navigation' }).click();
    await expect(opener).toBeFocused();
    await opener.click();
    await page.mouse.click(380, 400);
    await expect(drawer).not.toHaveAttribute('data-open', '');
    await opener.click();
    await drawer.getByRole('link', { name: /^Inbox/ }).click();
    await expect(drawer).not.toHaveAttribute('data-open', '');
    await opener.click();
    await page.setViewportSize({ width: 1280, height: 860 });
    await expect(drawer).not.toHaveAttribute('data-open', '');
    expect(await page.evaluate(() => document.querySelectorAll('[inert]').length)).toBe(0);
});

test('a hybrid layout keeps the main menu and the contextual sidebar in separate drawers', async ({ page }) => {
    await open(page, 'demo-settings-hybrid', phone);
    await page.getByRole('button', { name: 'Settings sections' }).click();
    await expect(page.locator('#settings-nav')).toHaveAttribute('data-open', '');
    await expect(page.locator('#settings-top-nav')).not.toHaveAttribute('data-open', '');
    await expect(page.locator('#settings-nav').getByRole('link', { name: 'General' })).toBeFocused();
});

test('collapsing the sidebar keeps names, shows them as tooltips, and is remembered', async ({ page }) => {
    await open(page, 'demo-cloud-sidebar');
    await page.evaluate(() => localStorage.clear());
    await page.reload();
    const sidebar = page.locator('#cloud-side');
    const toggle = page.getByRole('button', { name: 'Collapse sidebar' });
    await expect(toggle).toHaveAttribute('aria-expanded', 'true');
    const events = page.evaluate(() => new Promise(r => document.addEventListener('lifna:sidebar', e => r(e.detail), { once: true })));
    await toggle.click();
    expect(await events).toEqual({ id: 'cloud-side', collapsed: true });
    await expect(sidebar).toHaveAttribute('data-collapsed', 'true');
    const expand = page.getByRole('button', { name: 'Expand sidebar' });
    await expect(expand).toHaveAttribute('aria-expanded', 'false');
    await expect.poll(async () => (await sidebar.boundingBox()).width).toBeLessThan(64);

    // Labels are visually hidden, not removed, so each link keeps its accessible name.
    const environments = sidebar.getByRole('link', { name: 'Environments' });
    await expect(environments).toBeVisible();
    await environments.focus();
    await page.keyboard.press('ArrowDown'); // no-op; makes the focus keyboard-initiated
    await page.keyboard.press('Shift+Tab');
    await page.keyboard.press('Tab');
    const tip = page.locator('.lifna-rail-tip');
    await expect(tip).toBeVisible();
    await expect(tip).toHaveText('Environments');
    await page.keyboard.press('Escape');
    await expect(tip).toBeHidden();

    await page.reload();
    await expect(sidebar).toHaveAttribute('data-collapsed', 'true');
    await page.getByRole('button', { name: 'Expand sidebar' }).click();
    await expect(sidebar).toHaveAttribute('data-collapsed', 'false');
    expect(await page.evaluate(() => localStorage.getItem('lifna.showcase.cloud-sidebar'))).toBe('expanded');
});

test('a menu opened from the sidebar covers deployment steps on the page behind it', async ({ page }) => {
    await open(page, 'demo-cloud-sidebar');
    await page.getByRole('button', { name: 'Collapse sidebar' }).click();
    await expect.poll(async () => (await page.locator('#cloud-side').boundingBox()).width).toBeLessThan(64);
    // Timeline marks are positioned, which is what used to put them in front of the menu.
    await page.evaluate(() => {
        const steps = [...document.querySelectorAll('ol')].find(list => list.textContent.includes('Run release hook')).cloneNode(true);
        for (const step of [...steps.children]) steps.append(step.cloneNode(true), step.cloneNode(true));
        document.querySelector('#main-cloud-sidebar').prepend(steps);
    });
    await page.locator('#cs-team-button').click();
    const menu = page.locator('#cs-team-menu');
    await expect(menu).toBeVisible();
    const result = await menu.evaluate(el => {
        const box = el.getBoundingClientRect();
        const covers = (x, y) => el.contains(document.elementFromPoint(x, y));
        const marks = [...document.querySelectorAll('#main-cloud-sidebar > ol > li > span.rounded-full')]
            .map(mark => mark.getBoundingClientRect())
            .map(mark => [mark.x + mark.width / 2, mark.y + mark.height / 2])
            .filter(([x, y]) => x > box.left + 2 && x < box.right - 2 && y > box.top + 2 && y < box.bottom - 2);
        return { marks: marks.length, covered: marks.every(([x, y]) => covers(x, y)) };
    });
    expect(result.marks).toBeGreaterThan(0);
    expect(result.covered).toBe(true);
});

test('an account menu with a header, nine items and a footer shows in full without scrolling', async ({ page }) => {
    await open(page, 'demo-cloud-top');
    await page.locator('[data-demo="demo-cloud-top"] button:visible', { hasText: 'account menu' }).click();
    const menu = page.locator('[role="menu"]:visible');
    const overflow = await menu.evaluate(el => {
        const item = el.querySelector('[role="menuitem"]');
        while (el.querySelectorAll('[role="menuitem"]').length < 9) item.after(item.cloneNode(true));
        for (const place of ['prepend', 'append']) {
            const block = document.createElement('div');
            block.style.height = place === 'prepend' ? '54px' : '34px';
            el[place](block);
        }
        return el.scrollHeight - el.clientHeight;
    });
    expect(overflow).toBeLessThanOrEqual(0);
});

test('collapse has no effect on phones, where the sidebar is a drawer instead', async ({ page }) => {
    await open(page, 'demo-cloud-sidebar', phone);
    await expect(page.getByRole('button', { name: 'Collapse sidebar' })).toBeHidden();
    await page.getByRole('button', { name: 'Open navigation' }).click();
    await expect(page.locator('#cloud-side').getByRole('link', { name: 'Environments' })).toBeFocused();
});

test('the top navigation sits in the header from 64em and marks the current item with the accent rail', async ({ page }) => {
    await open(page, 'demo-cloud-top');
    const current = page.locator('#cloud-top-nav [aria-current="page"]');
    await expect(current).toHaveText(/Projects/);
    const rail = current.locator('[data-rail]');
    const [item, bar] = [await current.boundingBox(), await rail.boundingBox()];
    expect(bar.height).toBeLessThanOrEqual(2);
    expect(Math.abs(bar.y + bar.height - (item.y + item.height))).toBeLessThanOrEqual(1);
    await expect(page.getByRole('button', { name: 'Open navigation' })).toBeHidden();
});

test('the navigation reference page shows the sidebar expanded and collapsed side by side', async ({ page }) => {
    await open(page, 'navigation');
    await expect(page.locator('#nav-demo-open')).toHaveAttribute('data-collapsed', 'false');
    await expect(page.locator('#nav-demo-rail')).toHaveAttribute('data-collapsed', 'true');
    for (const demo of demos) await expect(page.locator(`[data-view="navigation"] a[href="#${demo}"]`)).not.toHaveCount(0);
});

test('the split view shows both panes from 64em and one at a time on phones, with a way back to the list', async ({ page }) => {
    await open(page, 'demo-cloud-split');
    const root = page.locator('[data-demo="demo-cloud-split"]');
    await expect(root.getByRole('region', { name: 'Deployments' })).toBeVisible();
    await expect(root.getByRole('heading', { level: 1 })).toBeVisible();
    await expect(root.getByRole('link', { name: 'All deployments' })).toBeHidden();
    await expect(root.getByRole('region', { name: 'Deployments' }).locator('[aria-current="page"]')).toHaveCount(1);

    await page.setViewportSize({ width: 390, height: 844 });
    await expect(root.getByRole('region', { name: 'Deployments' })).toBeHidden();
    await root.getByRole('link', { name: 'All deployments' }).click();
    const list = page.locator('[data-demo="demo-cloud-split-list"]');
    await expect(list.getByRole('region', { name: 'Deployments' })).toBeVisible();
    await expect(list.getByRole('heading', { level: 1 })).toBeHidden();
});

test('the context panel is a column on wide screens and a right-hand drawer on phones', async ({ page }) => {
    await open(page, 'demo-cloud-split');
    const panel = page.locator('#demo-cloud-split-details');
    await expect(panel).toBeVisible();
    expect((await panel.boundingBox()).x).toBeGreaterThan(900);
    await expect(page.getByRole('button', { name: 'Details', exact: true })).toBeHidden();

    await page.setViewportSize({ width: 390, height: 844 });
    await expect(panel).toBeHidden();
    const opener = page.getByRole('button', { name: 'Details', exact: true });
    await opener.click();
    await expect(panel).toBeVisible();
    await expect.poll(async () => Math.round((await panel.boundingBox()).x + (await panel.boundingBox()).width)).toBe(390);
    await expect(panel.getByRole('button', { name: 'Close deployment details' })).toBeFocused();
    await page.keyboard.press('Escape');
    await expect(opener).toBeFocused();
});

test('Escape closes the uppermost overlay first: a menu inside the drawer, then the drawer', async ({ page }) => {
    await open(page, 'demo-cloud-top', phone);
    const opener = page.getByRole('button', { name: 'Open navigation' });
    await opener.click();
    const drawer = page.locator('#cloud-top-nav');
    const switcher = drawer.getByRole('button', { name: /switch team/ });
    await switcher.click();
    await expect(drawer.getByRole('menu')).toBeVisible();
    await page.keyboard.press('Escape');
    await expect(drawer.getByRole('menu')).toBeHidden();
    await expect(drawer).toHaveAttribute('data-open', '');
    await expect(switcher).toBeFocused();
    await page.keyboard.press('Escape');
    await expect(drawer).not.toHaveAttribute('data-open', '');
    await expect(opener).toBeFocused();
    expect(await page.evaluate(() => window.lifnaOverlays.top())).toBeNull();
});

test('every control in an open sidebar drawer is at least 44px tall, and the desktop sidebar stays compact', async ({ page }) => {
    await open(page, 'demo-cloud-sidebar', phone);
    await page.locator('[data-demo="demo-cloud-sidebar"] [data-lifna-drawer-open]').first().click();
    const drawer = page.locator('[data-lifna-drawer][data-open]');
    await expect(drawer).toBeVisible();
    const heights = await drawer.locator('a:visible, button:visible').evaluateAll(els => els.map(e => Math.round(e.getBoundingClientRect().height)));
    expect(heights.length).toBeGreaterThan(0);
    expect(heights.filter(h => h < 44)).toEqual([]);

    await open(page, 'demo-cloud-sidebar', { width: 1280, height: 900 });
    const item = page.locator('[data-demo="demo-cloud-sidebar"] [data-lifna-sidebar] [data-nav-item]').first();
    expect((await item.boundingBox()).height).toBeLessThan(44);
});
