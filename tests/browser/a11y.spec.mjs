import { test, expect } from '@playwright/test';
import { open, axe, views } from './helpers.mjs';

// Automated checks find many problems, not all; docs/accessibility.md lists the manual checks.
for (const theme of ['light', 'dark']) {
    for (const view of views) {
        test(`axe finds no WCAG 2.2 AA issues on ${view} in ${theme}`, async ({ page }) => {
            await open(page, view, { theme });
            expect(await axe(page)).toEqual([]);
        });
    }
}

for (const view of ['overview', 'project-settings', 'pilot', 'components']) {
    test(`axe finds no issues on ${view} at phone width`, async ({ page }) => {
        await open(page, view, { width: 390, height: 844 });
        expect(await axe(page)).toEqual([]);
    });
}

test('open menus, dialogs and the command palette pass axe too', async ({ page }) => {
    await open(page, 'components');
    await page.getByRole('button', { name: 'Actions', exact: true }).click();
    expect(await axe(page)).toEqual([]);
    await page.keyboard.press('Escape');
    await page.getByRole('button', { name: 'Open dialog' }).click();
    expect(await axe(page)).toEqual([]);
    await page.keyboard.press('Escape');
    await page.keyboard.press('Control+k');
    expect(await axe(page)).toEqual([]);
});
