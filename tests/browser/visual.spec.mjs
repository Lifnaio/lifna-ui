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

// The conversation components on their own, so a change to one of them shows up without the rest of its page.
const examples = [['patterns', 'ex-composer'], ['patterns', 'ex-composer-states'], ['patterns', 'ex-activity-summary'], ['components', 'ex-steps']];
for (const theme of ['light', 'dark']) {
    for (const width of [1280, 390]) {
        for (const [view, id] of examples) {
            test(`${id} at ${width}px in ${theme} looks as approved`, async ({ page }) => {
                await open(page, view, { theme, width, height: 900 });
                // The spinner would be caught mid-turn.
                await page.emulateMedia({ colorScheme: theme, reducedMotion: 'reduce' });
                // On a phone the sticky header would sit over the top of a tall example.
                await page.addStyleTag({ content: '.sticky, [class*=":sticky"] { position: static !important; }' });
                await expect(page.locator(`#${id}`)).toHaveScreenshot(`${id.slice(3)}-${width}-${theme}.png`);
            });
        }
    }
}
