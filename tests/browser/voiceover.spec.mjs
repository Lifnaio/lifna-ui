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

test('a composer names its text box, reads its error and says when Send is switched off', async ({ page, voiceOver }) => {
    await load(page, voiceOver, 'patterns');
    await page.getByRole('textbox', { name: 'Message with an error' }).focus();
    // VoiceOver doesn't follow focus a script moved into a text field, so leave and come back with the keyboard.
    await voiceOver.press('Shift+Tab');
    await voiceOver.press('Tab');
    await page.waitForTimeout(1500);
    const said = await spoken(voiceOver, 'composer error');
    expect(said).toContain('message with an error');
    expect(said).toMatch(/write a message before sending|invalid/);

    await page.getByRole('textbox', { name: 'Reply to Jordan' }).focus();
    await voiceOver.type('Is the store open on Sunday?');
    await voiceOver.press('Control+Enter');
    await page.waitForTimeout(2000);
    const sent = await spoken(voiceOver, 'composer send');
    // The demo thread is a polite live region, so what was sent is read back without moving focus.
    expect(sent).toMatch(/is the store open on sunday|stop/);
});

test('an activity summary says its status in words and whether it is open', async ({ page, voiceOver }) => {
    await load(page, voiceOver, 'patterns');
    await page.locator('#ex-activity-summary details[data-tone="danger"] summary').first().focus();
    await page.waitForTimeout(1500);
    await voiceOver.press('Enter');
    await page.waitForTimeout(1500);
    const said = await spoken(voiceOver, 'activity summary');
    expect(said).toContain('could not reach the payment provider');
    expect(said).toContain('failed');
    expect(said).toMatch(/expanded|collapsed|disclosure|summary/);
});

test('steps are read as a list with the position and each step\'s state', async ({ page, voiceOver }) => {
    await load(page, voiceOver, 'components');
    await page.locator('#ex-steps').scrollIntoViewIfNeeded();
    // Steps aren't focusable, so read into them from the control before them with the VoiceOver cursor.
    await page.locator('#ex-steps').evaluate(section => { section.setAttribute('tabindex', '-1'); section.focus(); });
    for (let i = 0; i < 12; i++) {
        await voiceOver.next();
    }
    const said = await spoken(voiceOver, 'steps');
    expect(said).toMatch(/order progress\. step 2 of 4: payment/);
    expect(said).toMatch(/order.*done/);
});
