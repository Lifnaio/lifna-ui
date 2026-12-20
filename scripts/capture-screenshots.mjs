// Captures the screenshots in docs/screenshots from the built showcase. Run `npm run build:showcase` first.
// Usage: npm run screenshots
import { chromium } from '@playwright/test';
import { mkdirSync } from 'node:fs';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('..', import.meta.url));
const showcase = `file://${root}showcase/dist/index.html`;
const out = `${root}docs/screenshots`;

// [file name, showcase hash, viewport width, viewport height]
const shots = [
    ['overview', 'overview', 1440, 900],
    ['servers', 'servers', 1440, 900],
    ['project-settings', 'project-settings', 1440, 900],
    ['pilot', 'pilot', 1440, 900],
    ['foundations', 'foundations', 1440, 900],
    ['components', 'components', 1440, 900],
    ['patterns', 'patterns', 1440, 900],
    ['states', 'states', 1440, 900],
    ['brand', 'brand', 1440, 900],
    ['layout-top-nav', 'demo-cloud-top', 1440, 900],
    ['layout-sidebar', 'demo-cloud-sidebar', 1440, 900],
    ['layout-hybrid', 'demo-settings-hybrid', 1440, 900],
    ['layout-task-sidebar', 'demo-pilot-sidebar', 1440, 900],
    ['layout-master-detail', 'demo-cloud-split', 1440, 900],
    ['overview-phone', 'overview', 390, 844],
];

const examples = [
    ['composer', 'patterns', 'ex-composer'],
    ['composer-states', 'patterns', 'ex-composer-states'],
    ['activity-summary', 'patterns', 'ex-activity-summary'],
    ['steps', 'components', 'ex-steps'],
];

mkdirSync(out, { recursive: true });
const browser = await chromium.launch();
for (const theme of ['light', 'dark']) {
    const context = await browser.newContext({ deviceScaleFactor: 2, colorScheme: theme, reducedMotion: 'reduce' });
    const page = await context.newPage();
    for (const [name, hash, width, height] of shots) {
        await page.setViewportSize({ width, height });
        await page.goto(`${showcase}#${hash}`);
        await page.waitForFunction(() => window.lifnaBehaviours === true);
        await page.evaluate(() => document.fonts.ready);
        // The layout previews float review controls over the page; they aren't part of the design.
        await page.addStyleTag({ content: 'aside[aria-label="Layout preview"] { display: none !important; }' });
        await page.screenshot({ path: `${out}/${name}-${theme}.png` });
        console.log(`${name}-${theme}.png`);
    }
    // One example on its own, at desktop and phone width: [file name, showcase view, example id]
    for (const [name, view, id] of examples) {
        for (const [size, width, height] of [['', 1440, 900], ['-phone', 390, 844]]) {
            await page.setViewportSize({ width, height });
            await page.goto(`${showcase}#${view}`);
            await page.waitForFunction(() => window.lifnaBehaviours === true);
            await page.evaluate(() => document.fonts.ready);
            await page.addStyleTag({ content: '.sticky, [class*=":sticky"] { position: static !important; }' });
            await page.locator(`#${id}`).screenshot({ path: `${out}/${name}${size}-${theme}.png` });
            console.log(`${name}${size}-${theme}.png`);
        }
    }
    await context.close();
}
await browser.close();
