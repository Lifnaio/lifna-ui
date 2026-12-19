import { test, expect } from '@playwright/test';
import { open } from './helpers.mjs';

// Visual regression for representative pages in both themes. Update with: npx playwright test visual --update-snapshots
const shots = [
    ['overview', 1280], ['overview', 390], ['project-settings', 1280], ['pilot', 1280], ['components', 1280], ['brand', 1280],
];
for (const theme of ['light', 'dark']) {
    for (const [view, width] of shots) {
        test(`${view} at ${width}px in ${theme} looks as approved`, async ({ page }) => {
            await open(page, view, { theme, width, height: 900 });
            // A full-page capture freezes sticky bars wherever the viewport was; lay them out in flow instead.
            await page.addStyleTag({ content: '.sticky, [class*=":sticky"] { position: static !important; }' });
            await expect(page).toHaveScreenshot(`${view}-${width}-${theme}.png`, { fullPage: true });
        });
    }
}
