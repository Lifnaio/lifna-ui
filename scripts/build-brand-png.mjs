// Rasterises brand/app/*.svg and brand/*.svg into the PNG sizes browsers and launchers still ask for.
// Uses the Playwright Chromium the test suite already installs, so it adds no dependency.
import { chromium } from 'playwright';
import { readFileSync } from 'node:fs';

const products = ['cloud', 'pilot', 'energy'];
const jobs = [];
for (const p of products) {
    jobs.push([`brand/${p}.svg`, `brand/${p}-32.png`, 32]);
    // Android draws this one from its transparency alone, in the status bar and beside a notification's text.
    jobs.push([`brand/${p}-mono.svg`, `brand/app/${p}-badge-96.png`, 96, (svg) => svg.replace(/<rect[^>]*>/, '').replace('translate(6.4 6.4) scale(0.8)', 'translate(2 2) scale(1.1667)')]);
    for (const size of [180, 192, 512]) jobs.push([`brand/app/${p}.svg`, `brand/app/${p}-${size}.png`, size]);
}

const browser = await chromium.launch();
const page = await browser.newPage({ deviceScaleFactor: 1 });
for (const [src, out, size, edit = (svg) => svg] of jobs) {
    const svg = edit(readFileSync(src, 'utf8')).replace(/width="\d+" height="\d+"/, `width="${size}" height="${size}"`);
    await page.setViewportSize({ width: size, height: size });
    await page.setContent(`<style>html,body{margin:0;background:transparent}svg{display:block}</style>${svg}`);
    await page.locator('svg').screenshot({ path: out, omitBackground: true });
}
await browser.close();
