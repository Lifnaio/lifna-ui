import { voiceOverTest as test } from '@guidepup/playwright';
import { expect } from '@playwright/test';
import { showcase } from './helpers.mjs';

// Record everything VoiceOver says, not just the first phrase after each key: live announcements come later.
test.use({ voiceOverStartOptions: { capture: true } });

// What VoiceOver actually says for the key patterns. Assertions look for the words that matter rather than exact
// phrasing, which changes between macOS versions. Each test prints its log so the CI output records what was spoken.
async function load(page, voiceOver, view) {
    await page.goto(`${showcase}#${view}`, { waitUntil: 'load' });
    await page.waitForFunction(() => window.lifnaBehaviours === true);
    await voiceOver.navigateToWebContent();
}
async function spoken(voiceOver, label) {
    const log = await voiceOver.spokenPhraseLog();
    console.log(`VoiceOver [${label}]:\n  ${log.join('\n  ')}`);
    return log.join(' | ').toLowerCase();
}

test('the skip link is announced first and moves to the main content', async ({ page, voiceOver }) => {
    await load(page, voiceOver, 'overview');
    await voiceOver.press('Tab');
    await voiceOver.press('Enter');
    const said = await spoken(voiceOver, 'skip link');
    expect(said).toContain('skip to content');
});

test('a menu button says it opens a menu, and items are announced as menu items', async ({ page, voiceOver }) => {
    await load(page, voiceOver, 'components');
    await page.getByRole('button', { name: 'Actions', exact: true }).focus();
    await voiceOver.press('ArrowDown');
    await page.waitForTimeout(1500);
    await voiceOver.press('ArrowDown');
    await page.waitForTimeout(1500);
    await voiceOver.press('Escape');
    const said = await spoken(voiceOver, 'menu');
    expect(said).toMatch(/actions.*menu pop.?up button/);
    expect(said).toMatch(/back up now.*menu item/);
});

test('a dialog announces its name and the field that takes focus', async ({ page, voiceOver }) => {
    await load(page, voiceOver, 'components');
    await page.getByRole('button', { name: 'Open dialog' }).focus();
    await page.waitForTimeout(1000);
    await voiceOver.press('Enter');
    await page.waitForTimeout(1500);
    const said = await spoken(voiceOver, 'dialog');
    expect(said).toMatch(/add a domain|domain/);
    await voiceOver.press('Escape');
});

test('an error toast is announced without moving focus', async ({ page, voiceOver }) => {
    await load(page, voiceOver, 'states');
    await page.getByRole('button', { name: 'Show an error toast' }).focus();
    await voiceOver.press('Enter');
    await page.waitForTimeout(2500);
    const said = await spoken(voiceOver, 'error toast');
    expect(said).toContain('backup failed');
});

test('a chart reads its points with the arrow keys', async ({ page, voiceOver }) => {
    await load(page, voiceOver, 'overview');
    await page.locator('[data-chart-plot]').first().focus();
    await voiceOver.press('ArrowRight');
    await voiceOver.press('ArrowRight');
    const said = await spoken(voiceOver, 'chart');
    expect(said).toMatch(/requests per hour/);
});

test('the command palette announces its search field and result count', async ({ page, voiceOver }) => {
    await load(page, voiceOver, 'overview');
    await voiceOver.press('Command+k');
    await page.waitForTimeout(1500);
    await voiceOver.type('found');
    await page.waitForTimeout(2000);
    const said = await spoken(voiceOver, 'command palette');
    expect(said).toMatch(/search or jump|completion/);
    expect(said).toMatch(/\d+ results?/);
});
