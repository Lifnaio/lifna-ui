import { test, expect } from '@playwright/test';
import { open, axe } from './helpers.mjs';

// The composer, activity summary and steps, tested on their own showcase examples in every browser.
const demo = page => page.locator('#demo-composer');
const box = page => demo(page).getByRole('textbox', { name: 'Reply to Jordan' });
const thread = page => page.locator('[data-demo-thread] [data-demo-message]');
const states = page => page.locator('#ex-composer-states');

// Sends a composer's requests into a frame instead of the page, and counts the ones that really went.
async function countSends(form) {
    await form.evaluate(el => {
        const sink = document.createElement('iframe');
        sink.name = 'sink';
        sink.hidden = true;
        document.body.append(sink);
        el.method = 'get';
        el.action = 'about:blank';
        el.target = 'sink';
        window.sends = 0;
        // Runs after the shared behaviours, so a submit they cancelled isn't counted.
        window.addEventListener('submit', e => { if (e.target === el && !e.defaultPrevented) window.sends++; });
    });
}

test.describe('composer', () => {
    test('the text box grows with what is typed, stops at its limit and shrinks again', async ({ page }) => {
        await open(page, 'patterns');
        const input = box(page);
        const height = async () => (await input.boundingBox()).height;
        const empty = await height();
        expect(empty).toBeLessThan(60);

        await input.fill('One\nTwo\nThree\nFour\nFive\nSix');
        const grown = await height();
        expect(grown).toBeGreaterThan(empty + 60);

        await input.fill(Array.from({ length: 80 }, (_, i) => `Line ${i}`).join('\n'));
        // 40dvh of a 900px viewport, after which the box scrolls instead of pushing Send off the screen.
        expect(await height()).toBeLessThanOrEqual(361);
        const send = demo(page).getByRole('button', { name: 'Send' });
        await send.scrollIntoViewIfNeeded();
        await expect(send).toBeInViewport();
        await expect(input).toBeInViewport();

        await input.fill('');
        expect(await height()).toBeCloseTo(empty, 0);
    });

    test('a browser without CSS field-sizing gets the same growing box from the script', async ({ page }) => {
        // Reported as unsupported, and the declaration itself removed, so only the fallback can be doing the work.
        await page.addInitScript(() => {
            const supports = CSS.supports.bind(CSS);
            CSS.supports = (...args) => (String(args[0]).includes('field-sizing') ? false : supports(...args));
        });
        await open(page, 'patterns');
        await page.addStyleTag({ content: '[data-lifna-composer-input] { field-sizing: fixed !important; }' });
        const input = box(page);
        await input.fill('x');
        await expect(input).toHaveAttribute('data-sized', '');
        const one = (await input.boundingBox()).height;
        await input.fill('One\nTwo\nThree\nFour\nFive\nSix');
        expect((await input.boundingBox()).height).toBeGreaterThan(one + 60);
        await input.fill('');
        expect((await input.boundingBox()).height).toBeLessThan(one + 2);
    });

    test('Enter makes a new line and Ctrl+Enter sends', async ({ page }) => {
        await open(page, 'patterns');
        await box(page).click();
        await page.keyboard.type('First line');
        await page.keyboard.press('Enter');
        await page.keyboard.type('Second line');
        await expect(thread(page)).toHaveCount(0);
        await expect(box(page)).toHaveValue('First line\nSecond line');

        await page.keyboard.press('Control+Enter');
        await expect(thread(page)).toHaveCount(1);
        await expect(thread(page).first()).toContainText('Second line');
        await expect(box(page)).toHaveValue('');
    });

    test('while a reply is on its way Send gives way to Stop, nothing more is sent, and Stop hands focus back', async ({ page }) => {
        await open(page, 'patterns');
        await box(page).fill('Is the Leeds store open on Sunday?');
        await demo(page).getByRole('button', { name: 'Send' }).click();
        await expect(demo(page)).toHaveAttribute('aria-busy', 'true');
        await expect(demo(page).getByRole('button', { name: 'Send' })).toHaveCount(0);
        const stop = demo(page).getByRole('button', { name: 'Stop' });
        await expect(stop).toBeVisible();

        // Typing ahead is allowed; sending it is not.
        await box(page).fill('And on bank holidays?');
        await page.keyboard.press('Control+Enter');
        await expect(thread(page)).toHaveCount(1);
        await expect(box(page)).toHaveValue('And on bank holidays?');

        await stop.click();
        await expect(demo(page)).not.toHaveAttribute('aria-busy', 'true');
        await expect(thread(page)).toHaveCount(2);
        await expect(box(page)).toBeFocused();
        await expect(demo(page).getByRole('button', { name: 'Send' })).toBeEnabled();
    });

    test('a message is sent once however fast Send is pressed, until the app says it is ready again', async ({ page }) => {
        await open(page, 'patterns');
        const form = states(page).locator('form[data-lifna-composer]').first();
        await countSends(form);
        const input = form.getByRole('textbox');
        const send = form.getByRole('button', { name: 'Send' });
        await input.fill('Hello');

        await send.click();
        await expect(form).toHaveAttribute('data-sending', '');
        await expect(send).toHaveAttribute('aria-disabled', 'true');
        await send.click({ force: true });
        await input.press('Control+Enter');
        expect(await page.evaluate(() => window.sends)).toBe(1);

        await form.dispatchEvent('lifna:composer-ready');
        await expect(form).not.toHaveAttribute('data-sending', '');
        await send.click();
        expect(await page.evaluate(() => window.sends)).toBe(2);
    });

    test('busy with no stop control keeps Send in place but switched off, from the mouse and the keyboard', async ({ page }) => {
        await open(page, 'patterns');
        const form = states(page).locator('form[data-lifna-composer]').nth(1);
        await countSends(form);
        const send = form.locator('[data-lifna-composer-send]');
        await expect(send).toBeDisabled();
        await expect(send).toHaveAccessibleName(/^Send ?, a reply is on its way$/);
        await form.getByRole('textbox').press('Control+Enter');
        await form.evaluate(el => el.requestSubmit());
        expect(await page.evaluate(() => window.sends)).toBe(0);
    });

    test('an error is tied to the text box and announced, and a closed conversation can\'t be typed in', async ({ page }) => {
        await open(page, 'patterns');
        const failed = states(page).getByRole('textbox', { name: 'Message with an error' });
        await expect(failed).toHaveAttribute('aria-invalid', 'true');
        await expect(failed).toHaveAccessibleDescription('Write a message before sending.');
        await expect(states(page).getByRole('alert')).toHaveText('Write a message before sending.');

        const closed = states(page).getByRole('textbox', { name: 'Message in a closed conversation' });
        await expect(closed).toBeDisabled();
        await expect(closed.locator('xpath=ancestor::form').locator('[data-lifna-composer-send]')).toBeDisabled();
    });

    test('several composers on one page each have their own ids and labels', async ({ page }) => {
        await open(page, 'patterns');
        const problems = await page.evaluate(() => {
            const forms = [...document.querySelectorAll('[data-view="patterns"] form[data-lifna-composer]')];
            const ids = [...document.querySelectorAll('[data-view="patterns"] [id]')].map(el => el.id);
            const repeated = ids.filter((id, i) => ids.indexOf(id) !== i);
            const unlabelled = forms.filter(form => {
                const input = form.querySelector('textarea');
                return !input.labels.length || input.labels[0].htmlFor !== input.id || !input.id.startsWith(form.id + '-');
            }).map(form => form.id);
            return { count: forms.length, repeated, unlabelled };
        });
        expect(problems.count).toBe(5);
        expect(problems.repeated).toEqual([]);
        expect(problems.unlabelled).toEqual([]);
    });

    test('files can be attached and removed with the keyboard, and focus returns to the text box', async ({ page }) => {
        await open(page, 'patterns');
        await demo(page).locator('[data-demo-file-input]').setInputFiles([
            { name: 'receipt.pdf', mimeType: 'application/pdf', buffer: Buffer.from('receipt') },
            { name: 'jacket.jpg', mimeType: 'image/jpeg', buffer: Buffer.from('jacket') },
        ]);
        const files = demo(page).getByRole('list', { name: 'Attachments' }).getByRole('listitem');
        await expect(files).toHaveCount(2);
        await expect(box(page)).toBeFocused();

        const remove = demo(page).getByRole('button', { name: 'Remove receipt.pdf' });
        await remove.focus();
        await page.keyboard.press('Enter');
        await expect(files).toHaveCount(1);
        await expect(box(page)).toBeFocused();

        await box(page).fill('Here is the photo.');
        await page.keyboard.press('Control+Enter');
        await expect(thread(page).first()).toContainText('(1 attached)');
        await expect(files).toHaveCount(0);
    });

    test('Tab moves through the box in reading order with a visible focus mark on every stop', async ({ page }) => {
        await open(page, 'patterns');
        await box(page).focus();
        // The whole box carries the ring while the caret is in the text.
        expect(await demo(page).evaluate(el => getComputedStyle(el).boxShadow)).not.toBe('none');

        const stops = [];
        for (let i = 0; i < 3; i++) {
            await page.keyboard.press('Tab');
            stops.push(await page.evaluate(() => {
                const el = document.activeElement;
                const marked = el.closest('label') || el;
                const style = getComputedStyle(marked);
                return { name: el.getAttribute('aria-label') || el.labels?.[0]?.textContent.trim() || el.textContent.trim(), marked: style.outlineStyle !== 'none' || style.boxShadow !== 'none' };
            }));
        }
        expect(stops.map(stop => stop.name)).toEqual(['Attach files', 'Tone of voice', 'Send']);
        expect(stops.every(stop => stop.marked)).toBe(true);
    });

    for (const width of [320, 390]) {
        test(`the bar wraps instead of overflowing at ${width}px, with touch-sized controls`, async ({ page }) => {
            await open(page, 'patterns', { width, height: 700 });
            await box(page).fill('A reply long enough to wrap on a narrow phone screen, to be sure nothing is pushed out sideways.');
            const fits = await demo(page).evaluate(form => {
                const edge = form.getBoundingClientRect();
                const inside = [...form.querySelectorAll('button, select, label, textarea')].every(el => {
                    const r = el.getBoundingClientRect();
                    return r.width === 0 || (r.left >= edge.left - 0.5 && r.right <= edge.right + 0.5);
                });
                return { inside, form: form.scrollWidth <= form.clientWidth, page: document.documentElement.scrollWidth <= window.innerWidth };
            });
            expect(fits).toEqual({ inside: true, form: true, page: true });
            await demo(page).getByRole('button', { name: 'Send' }).scrollIntoViewIfNeeded();
            await expect(demo(page).getByRole('button', { name: 'Send' })).toBeInViewport();
        });
    }

    test('at 400% zoom (a 320px-wide page with large text) the box still works and nothing is cut off', async ({ page }) => {
        await open(page, 'patterns', { width: 320, height: 480 });
        await page.addStyleTag({ content: 'html { font-size: 200% !important; }' });
        await box(page).fill('Still readable');
        await expect(demo(page).getByRole('button', { name: 'Send' })).toBeVisible();
        // Measured on the new examples themselves: other examples on this page have their own limits at this size.
        const spills = await page.evaluate(() => ['#ex-composer', '#ex-composer-states', '#ex-activity-summary'].flatMap(id => {
            const edge = document.querySelector(id).getBoundingClientRect().right;
            return [...document.querySelectorAll(id + ' form *, ' + id + ' details[data-lifna-activity-summary] *')]
                .filter(el => el.getBoundingClientRect().width > 2 && el.getBoundingClientRect().right > edge + 1)
                .map(el => id + ' ' + el.tagName + ' ' + el.textContent.trim().slice(0, 30));
        }));
        expect(spills).toEqual([]);
        expect(await demo(page).evaluate(form => form.scrollWidth <= form.clientWidth)).toBe(true);
    });
});

test.describe('composer on a touch screen', () => {
    test.use({ hasTouch: true });

    test('a tap puts the caret in the box and a tap on Send sends', async ({ page }) => {
        await open(page, 'patterns', { width: 390, height: 844 });
        await box(page).tap();
        await expect(box(page)).toBeFocused();
        await page.keyboard.type('Sent from a phone');
        await demo(page).getByRole('button', { name: 'Send' }).tap();
        await expect(thread(page)).toHaveCount(1);
    });

    test('an activity summary opens and closes with a tap', async ({ page }) => {
        await open(page, 'patterns', { width: 390, height: 844 });
        const row = page.locator('#ex-activity-summary [data-theme="light"] details').first();
        await row.locator('summary').tap();
        await expect(row).toHaveAttribute('open', '');
        await row.locator('summary').tap();
        await expect(row).not.toHaveAttribute('open', '');
    });
});

test.describe('activity summary', () => {
    const rows = page => page.locator('#ex-activity-summary [data-theme="light"] details');

    test('opens and closes with Enter, Space and a click, and shows its focus', async ({ page }) => {
        await open(page, 'patterns');
        const row = rows(page).first();
        const summary = row.locator('summary');
        await expect(row.getByText('returns/policy.md')).toBeHidden();

        await summary.focus();
        await page.keyboard.press('Tab');
        await page.keyboard.press('Shift+Tab');
        await expect(summary).toBeFocused();
        expect(await summary.evaluate(el => getComputedStyle(el).outlineStyle)).not.toBe('none');

        await page.keyboard.press('Enter');
        await expect(row.getByText('returns/policy.md')).toBeVisible();
        await page.keyboard.press('Space');
        await expect(row.getByText('returns/policy.md')).toBeHidden();
        await summary.click();
        await expect(row.getByText('returns/policy.md')).toBeVisible();
    });

    test('every status has words and its own mark, and problems show their words', async ({ page }) => {
        await open(page, 'patterns');
        const seen = await rows(page).evaluateAll(list => list.map(row => {
            const status = row.querySelector('[data-lifna-activity-status]');
            const mark = row.querySelector('[data-lifna-activity-mark]');
            return {
                tone: row.dataset.tone,
                status: status ? status.textContent.trim() : null,
                // sr-only text is clipped to a 1px box.
                shown: status ? status.getBoundingClientRect().width > 2 : false,
                mark: mark.tagName === 'svg' ? mark.innerHTML : 'dot',
                name: row.querySelector('summary').textContent.replace(/\s+/g, ' ').trim(),
            };
        }));
        expect(seen.map(row => [row.tone, row.status, row.shown])).toEqual([
            ['success', 'Done', false],
            ['running', 'In progress', false],
            ['neutral', null, false],
            ['warning', 'Needs attention', true],
            ['danger', 'Failed', true],
        ]);
        // Five tones, five different shapes: none is told apart by colour alone.
        expect(new Set(seen.map(row => row.mark)).size).toBe(5);
        expect(seen[4].name).toContain('Could not reach the payment provider Failed 30s');
    });

    test('nothing moves for someone who asked for reduced motion', async ({ page }) => {
        await open(page, 'patterns');
        const running = rows(page).nth(1);
        const motion = () => running.evaluate(row => ({
            spin: getComputedStyle(row.querySelector('[data-lifna-activity-mark]')).animationName,
            chevron: getComputedStyle(row.querySelector('summary > :last-child')).transitionDuration,
        }));
        expect((await motion()).spin).not.toBe('none');

        await page.emulateMedia({ reducedMotion: 'reduce' });
        const still = await motion();
        expect(still.spin).toBe('none');
        // The package's reduced-motion rule leaves a duration too short to see, so transitionend still fires.
        expect(parseFloat(still.chevron)).toBeLessThan(0.001);
    });

    test('a long title wraps rather than being cut off on a phone', async ({ page }) => {
        await open(page, 'patterns', { width: 320, height: 700 });
        const title = rows(page).nth(3).locator('summary > span > span').first();
        expect(await title.evaluate(el => el.scrollWidth <= el.clientWidth + 1)).toBe(true);
        expect((await title.boundingBox()).height).toBeGreaterThan(30);
        expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
    });
});

test.describe('steps', () => {
    const lists = page => page.locator('#ex-steps [data-theme="light"] [data-lifna-steps]');
    const statesOf = list => list.locator('li').evaluateAll(items => items.map(item => item.dataset.state));

    test('completed, current, upcoming and failed steps are each marked for sight and for assistive technology', async ({ page }) => {
        await open(page, 'components');
        const [underway, failed, done] = [lists(page).nth(0), lists(page).nth(1), lists(page).nth(2)];

        expect(await statesOf(underway)).toEqual(['done', 'current', 'upcoming', 'upcoming']);
        await expect(underway).toHaveAttribute('aria-label', 'Order progress. Step 2 of 4: Payment');
        await expect(underway.locator('[aria-current="step"]')).toHaveText(/Payment/);

        expect(await statesOf(failed)).toEqual(['done', 'done', 'failed', 'upcoming']);
        await expect(failed).toHaveAttribute('aria-label', 'Order progress. Step 3 of 4 failed: Packing');
        await expect(failed.locator('[data-state="failed"]')).toHaveText(/Packing\s*\(failed\)/);

        expect(await statesOf(done)).toEqual(['done', 'done', 'done', 'done']);
        await expect(done).toHaveAttribute('aria-label', 'Order progress. All 4 steps done');
        await expect(done.locator('[aria-current]')).toHaveCount(0);
    });

    test('each state has its own shape, so the bar reads without colour', async ({ page }) => {
        await open(page, 'components');
        const shapes = await lists(page).nth(1).locator('li').evaluateAll(items => items.map(item => {
            const bar = getComputedStyle(item.querySelector('[data-lifna-step-bar]'));
            const filled = bar.backgroundColor !== 'rgba(0, 0, 0, 0)' && bar.backgroundColor !== 'transparent';
            return `${item.dataset.state}:${filled ? 'filled' : bar.borderTopStyle}:${bar.height}:${item.querySelector('svg') ? 'icon' : 'no icon'}`;
        }));
        const current = await lists(page).nth(0).locator('[data-state="current"]').evaluate(item => {
            const bar = getComputedStyle(item.querySelector('[data-lifna-step-bar]'));
            return `${bar.height}:${getComputedStyle(item.lastElementChild).fontWeight}`;
        });
        expect(shapes).toEqual(['done:filled:4px:icon', 'done:filled:4px:icon', 'failed:dashed:6px:icon', 'upcoming:solid:4px:no icon']);
        expect(current).toBe('6px:500');
    });

    for (const width of [1280, 320]) {
        test(`long labels wrap in full at ${width}px`, async ({ page }) => {
            await open(page, 'components', { width, height: 800 });
            const long = lists(page).nth(3);
            const labels = await long.locator('li').evaluateAll(items => items.map(item => {
                const text = item.querySelector('span:last-child > span:last-child') || item.querySelector('span:last-child');
                const label = item.lastElementChild;
                return { cut: label.scrollWidth > label.clientWidth + 1 || getComputedStyle(text).textOverflow === 'ellipsis', lines: Math.round(label.getBoundingClientRect().height / parseFloat(getComputedStyle(label).lineHeight)) };
            }));
            expect(labels.every(label => !label.cut)).toBe(true);
            expect(Math.max(...labels.map(label => label.lines))).toBeGreaterThan(1);
            expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
        });
    }

    test('without labels the position is still spoken', async ({ page }) => {
        await open(page, 'components');
        const bare = lists(page).nth(4);
        await expect(bare).toHaveAttribute('aria-label', 'Order progress. Step 3 of 4: Packing');
        // The labels are there for assistive technology, clipped out of sight.
        expect(await bare.locator('li').first().evaluate(item => item.lastElementChild.getBoundingClientRect().width)).toBeLessThanOrEqual(2);
    });
});

for (const theme of ['light', 'dark']) {
    for (const width of [1280, 390]) {
        test(`axe finds no issues in the new examples at ${width}px in ${theme}, with every summary open`, async ({ page }) => {
            for (const view of ['patterns', 'components']) {
                await open(page, view, { theme, width, height: 900 });
                await page.locator('[data-lifna-activity-summary]').evaluateAll(list => list.forEach(row => { row.open = true; }));
                expect(await axe(page)).toEqual([]);
            }
        });
    }
}
