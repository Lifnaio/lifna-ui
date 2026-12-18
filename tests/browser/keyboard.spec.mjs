import { test, expect } from '@playwright/test';
import { open } from './helpers.mjs';

test('the skip link is the first stop and moves focus to the main content', async ({ page }) => {
    await open(page, 'overview');
    await page.keyboard.press('Tab');
    const skip = page.getByRole('link', { name: 'Skip to content' });
    await expect(skip).toBeFocused();
    await expect(skip).toBeInViewport();
    await page.keyboard.press('Enter');
    await expect(page.locator('#main')).toBeFocused();
});

test('a menu opens from the keyboard, moves with arrows, skips disabled items and returns focus on Escape', async ({ page }) => {
    await open(page, 'components');
    const button = page.getByRole('button', { name: 'Actions', exact: true });
    await button.focus();
    await page.keyboard.press('ArrowDown');
    await expect(button).toHaveAttribute('aria-expanded', 'true');
    await expect(page.getByRole('menuitem', { name: /Open a shell/ })).toBeFocused();
    await page.keyboard.press('ArrowDown');
    await expect(page.getByRole('menuitem', { name: /Back up now/ })).toBeFocused();
    await page.keyboard.press('ArrowDown');
    await expect(page.getByRole('menuitem', { name: /Delete environment/ })).toBeFocused();
    await page.keyboard.press('Home');
    await expect(page.getByRole('menuitem', { name: /Open a shell/ })).toBeFocused();
    await page.keyboard.press('d');
    await expect(page.getByRole('menuitem', { name: /Delete environment/ })).toBeFocused();
    await page.keyboard.press('Escape');
    await expect(button).toBeFocused();
    await expect(button).toHaveAttribute('aria-expanded', 'false');
    await expect(page.locator('#demo-menu-menu')).toBeHidden();
});

test('Tab out of an open menu closes it', async ({ page }) => {
    await open(page, 'components');
    await page.getByRole('button', { name: 'Actions', exact: true }).click();
    await page.keyboard.press('Tab');
    await expect(page.locator('#demo-menu-menu')).toBeHidden();
});

test('a dialog takes focus, keeps it inside and gives it back to its opener', async ({ page }) => {
    await open(page, 'components');
    const opener = page.getByRole('button', { name: 'Open dialog' });
    await opener.click();
    const dialog = page.getByRole('dialog', { name: 'Add a domain' });
    await expect(dialog).toBeVisible();
    await expect(page.locator('#demo-domain')).toBeFocused();
    for (let i = 0; i < 6; i++) {
        await page.keyboard.press('Tab');
        expect(await page.evaluate(() => !!document.activeElement.closest('#demo-dialog'))).toBe(true);
    }
    await page.keyboard.press('Escape');
    await expect(dialog).toBeHidden();
    await expect(opener).toBeFocused();
});

test('a confirmation starts on Cancel, the safe choice', async ({ page }) => {
    await open(page, 'components');
    await page.getByRole('button', { name: 'Delete backup…' }).click();
    await expect(page.getByRole('alertdialog', { name: 'Delete this backup?' })).toBeVisible();
    await expect(page.locator('#demo-confirm').getByRole('button', { name: 'Cancel' })).toBeFocused();
    await page.keyboard.press('Enter');
    await expect(page.locator('#demo-confirm')).toBeHidden();
});

test('the command palette opens with Ctrl K, filters, and opens the chosen result', async ({ page }) => {
    await open(page, 'overview');
    await page.keyboard.press('Control+k');
    const input = page.getByRole('combobox');
    await expect(input).toBeFocused();
    await input.fill('found');
    await expect(page.getByRole('option', { name: /Foundations/ })).toHaveAttribute('aria-selected', 'true');
    await expect(page.locator('[data-command-count]')).toHaveText('1 result');
    await page.keyboard.press('Enter');
    await expect(page).toHaveURL(/#foundations$/);
    await expect(page.locator('[data-view="foundations"]')).toBeVisible();
});

test('the mobile navigation drawer manages focus and closes on Escape', async ({ page }) => {
    await open(page, 'overview', { width: 390, height: 844 });
    const opener = page.getByRole('button', { name: 'Open navigation' });
    await opener.click();
    await expect(page.getByRole('dialog', { name: 'Navigation' })).toBeVisible();
    await page.keyboard.press('Escape');
    await expect(opener).toBeFocused();
});

test('charts can be read point by point with the arrow keys', async ({ page }) => {
    await open(page, 'components');
    const plot = page.locator('#ex-charts [data-chart-plot]').first();
    await plot.focus();
    await page.keyboard.press('ArrowRight');
    await expect(plot).toHaveAttribute('aria-label', /12 Dec.*\$4\.10/);
    await expect(plot.locator('[data-chart-col][data-active] [data-chart-tip]')).toBeVisible();
    await page.keyboard.press('End');
    await expect(plot).toHaveAttribute('aria-label', /18 Dec/);
});

test('tooltips show on focus and Escape hides them without moving focus', async ({ page }) => {
    await open(page, 'components');
    const trigger = page.getByRole('button', { name: 'Copy SSH command' });
    await trigger.focus();
    const tip = page.getByRole('tooltip', { name: 'Copies the SSH command to your clipboard' });
    await expect(tip).toBeVisible();
    await expect(trigger).toHaveAccessibleDescription('Copies the SSH command to your clipboard');
    await page.keyboard.press('Escape');
    await expect(tip).toBeHidden();
    await expect(trigger).toBeFocused();
});

test('every focusable control shows a visible focus indicator', async ({ page }) => {
    await open(page, 'components');
    const missing = [];
    for (let i = 0; i < 60; i++) {
        await page.keyboard.press('Tab');
        const info = await page.evaluate(() => {
            const el = document.activeElement;
            const s = getComputedStyle(el);
            const ring = s.outlineStyle !== 'none' && parseFloat(s.outlineWidth) >= 2;
            const shadow = s.boxShadow && s.boxShadow !== 'none';
            // A sr-only switch input draws its ring on the sibling track.
            const peer = el.matches('.peer') && getComputedStyle(el.nextElementSibling).outlineStyle !== 'none';
            return { ok: ring || shadow || peer, name: el.outerHTML.slice(0, 80) };
        });
        if (!info.ok) missing.push(info.name);
    }
    expect(missing).toEqual([]);
});
