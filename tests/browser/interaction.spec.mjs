import { test, expect } from '@playwright/test';
import { open } from './helpers.mjs';

const activations = page => page.evaluate(() => window.lifnaDemoActivations);
let errors;
test.beforeEach(({ page }) => {
    errors = [];
    page.on('pageerror', e => errors.push(e.message));
});
test.afterEach(() => expect(errors).toEqual([]));

test.describe('disabled menu items do nothing', () => {
    test.beforeEach(async ({ page }) => {
        await open(page, 'components');
        await page.getByRole('button', { name: 'Actions', exact: true }).click();
    });

    test('when clicked', async ({ page }) => {
        const item = page.getByRole('menuitem', { name: /Redeploy/ });
        await expect(item).toBeDisabled();
        await item.click({ force: true });
        expect(await activations(page)).toBe(0);
        await expect(page.locator('#demo-menu-menu')).toBeVisible();
    });

    test('from the keyboard', async ({ page }) => {
        await page.getByRole('menuitem', { name: /Open a shell/ }).focus();
        await page.keyboard.press('ArrowDown');
        await page.keyboard.press('ArrowDown');
        await expect(page.getByRole('menuitem', { name: /Delete environment/ })).toBeFocused();
        // Even if an app moves focus onto it by hand, Enter and Space don't activate it.
        await page.getByRole('menuitem', { name: /Redeploy/ }).evaluate(el => { el.removeAttribute('disabled'); el.focus(); });
        await page.keyboard.press('Enter');
        await page.keyboard.press(' ');
        expect(await activations(page)).toBe(0);
    });

    test('when activated by script, including app handlers', async ({ page }) => {
        const result = await page.getByRole('menuitem', { name: /Redeploy/ }).evaluate(el => {
            let inline = 0;
            el.onclick = () => { inline++; };
            el.addEventListener('click', () => { inline++; }, true);
            el.click();
            el.removeAttribute('disabled'); // an app that only sets aria-disabled
            el.click();
            el.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true }));
            return inline;
        });
        expect(result).toBe(0);
        expect(await activations(page)).toBe(0);
    });
});

test('a menu whose items are all disabled still opens, takes focus and closes from the keyboard', async ({ page }) => {
    await open(page, 'components');
    const button = page.getByRole('button', { name: 'Bulk actions' });
    await button.focus();
    await page.keyboard.press('ArrowDown');
    await expect(page.locator('#demo-menu-locked-menu')).toBeFocused();
    await page.keyboard.press('ArrowDown');
    await page.keyboard.press('Enter');
    expect(await activations(page)).toBe(0);
    await page.keyboard.press('Escape');
    await expect(page.locator('#demo-menu-locked-menu')).toBeHidden();
    await expect(button).toBeFocused();
    await page.keyboard.press('ArrowDown');
    await page.keyboard.press('Tab');
    await expect(page.locator('#demo-menu-locked-menu')).toBeHidden();
});

test('an empty menu says so and returns focus on Escape', async ({ page }) => {
    await open(page, 'components');
    const button = page.getByRole('button', { name: 'Saved filters' });
    await button.focus();
    await page.keyboard.press('Enter');
    const menu = page.locator('#demo-menu-empty-menu');
    await expect(menu).toBeFocused();
    await expect(menu).toContainText('No actions available');
    await page.keyboard.press('Escape');
    await expect(button).toBeFocused();
});

test('a confirmation over a drawer keeps focus on top, and Escape steps back one layer at a time', async ({ page }) => {
    await open(page, 'components');
    const openDrawer = page.getByRole('button', { name: 'Open drawer' });
    await openDrawer.click();
    const drawer = page.locator('#demo-drawer');
    const cancelDeploy = drawer.getByRole('button', { name: 'Cancel deployment…' });
    await cancelDeploy.click();
    const confirm = page.locator('#demo-nested-confirm');
    await expect(confirm.getByRole('button', { name: 'Keep deploying' })).toBeFocused();
    for (let i = 0; i < 6; i++) {
        await page.keyboard.press('Tab');
        expect(await page.evaluate(() => !!document.activeElement.closest('#demo-nested-confirm'))).toBe(true);
    }
    await page.keyboard.press('Shift+Tab');
    expect(await page.evaluate(() => !!document.activeElement.closest('#demo-nested-confirm'))).toBe(true);
    await page.keyboard.press('Escape');
    await expect(confirm).toBeHidden();
    await expect(drawer).toBeVisible();
    await expect(cancelDeploy).toBeFocused();
    await page.keyboard.press('Escape');
    await expect(drawer).toBeHidden();
    await expect(openDrawer).toBeFocused();
});

test('the command palette opens over a dialog and gives focus back to it', async ({ page }) => {
    await open(page, 'components');
    await page.getByRole('button', { name: 'Open dialog' }).click();
    await expect(page.locator('#demo-domain')).toBeFocused();
    await page.keyboard.press('Control+k');
    await expect(page.getByRole('combobox', { name: 'Search or jump to…' })).toBeFocused();
    await page.keyboard.press('Tab');
    expect(await page.evaluate(() => !!document.activeElement.closest('[data-lifna-command]'))).toBe(true);
    await page.keyboard.press('Escape');
    await expect(page.locator('#demo-domain')).toBeFocused();
    await page.keyboard.press('Escape');
    await expect(page.locator('#demo-dialog')).toBeHidden();
});

test('the command palette with no matches says so and Enter does nothing', async ({ page }) => {
    await open(page, 'overview');
    await page.keyboard.press('Control+k');
    await page.keyboard.type('zzzz-nothing');
    await expect(page.locator('[data-command-count]')).toHaveText('0 results');
    await expect(page.locator('[data-command-empty]')).toBeVisible();
    await expect(page.getByRole('combobox', { name: 'Search or jump to…' })).not.toHaveAttribute('aria-activedescendant');
    await page.keyboard.press('ArrowDown');
    await page.keyboard.press('Enter');
    await expect(page.getByRole('combobox', { name: 'Search or jump to…' })).toBeFocused();
});

test.describe('focus survives elements being removed', () => {
    test('a menu item that disappears hands focus to the next item', async ({ page }) => {
        await open(page, 'components');
        await page.getByRole('button', { name: 'Actions', exact: true }).click();
        await page.getByRole('menuitem', { name: /Back up now/ }).focus();
        await page.getByRole('menuitem', { name: /Back up now/ }).evaluate(el => el.remove());
        await expect(page.getByRole('menuitem', { name: /Open a shell/ })).toBeFocused();
    });

    test('a field removed from an open dialog keeps focus inside the dialog', async ({ page }) => {
        await open(page, 'components');
        await page.getByRole('button', { name: 'Open dialog' }).click();
        await page.locator('#demo-domain').evaluate(el => el.remove());
        await expect.poll(() => page.evaluate(() => !!document.activeElement.closest('#demo-dialog'))).toBe(true);
    });

    test('closing a dialog whose opener was removed puts focus on the main content, not the page', async ({ page }) => {
        await open(page, 'components');
        const opener = page.getByRole('button', { name: 'Open dialog' });
        await opener.click();
        await opener.evaluate(el => el.remove());
        await page.keyboard.press('Escape');
        await expect(page.locator('#main')).toBeFocused();
    });
});

test.describe('toasts', () => {
    test.beforeEach(async ({ page }) => {
        await page.clock.install();
        await open(page, 'states');
    });
    const toastIn = page => page.locator('#toasts [data-toast]');
    // locator.hover() waits for animation frames, which the fake clock holds; move the real pointer instead.
    const hover = async (page, locator) => { const b = await locator.boundingBox(); await page.mouse.move(b.x + b.width / 2, b.y + b.height / 2); };

    test('stay while hovered or focused, and leave on one timer once neither', async ({ page }) => {
        await page.getByRole('button', { name: 'Show a success toast' }).click();
        const toast = toastIn(page);
        await expect(toast).toHaveCount(1);
        await page.clock.runFor(2000);
        await hover(page, toast);
        await page.clock.runFor(20000);
        await expect(toast).toHaveCount(1);
        // Focus it, then move the pointer away: still held by focus.
        await toast.getByRole('button', { name: 'Dismiss notification' }).focus();
        await page.mouse.move(0, 0);
        await page.clock.runFor(20000);
        await expect(toast).toHaveCount(1);
        // Hover again and leave again while focused: no second timer starts.
        await hover(page, toast);
        await page.mouse.move(0, 0);
        await page.clock.runFor(20000);
        await expect(toast).toHaveCount(1);
        // Released: about 4 seconds remain of the 6.
        await page.locator('#main').evaluate(el => { el.setAttribute('tabindex', '-1'); el.focus(); });
        await page.clock.runFor(3500);
        await expect(toast).toHaveCount(1);
        await page.clock.runFor(1000);
        await expect(toast).toHaveCount(0);
    });

    test('errors stay until dismissed, are announced assertively, and focus moves on when one is dismissed', async ({ page }) => {
        await page.getByRole('button', { name: 'Show an error toast' }).click();
        const toast = toastIn(page);
        await page.clock.runFor(120000);
        await expect(toast).toHaveCount(1);
        await expect(page.locator('[data-lifna-live="assertive"]')).toContainText('Backup failed');
        await toast.getByRole('button', { name: 'Dismiss notification' }).focus();
        await page.keyboard.press('Enter');
        await expect(toast).toHaveCount(0);
        await expect(page.locator('#main')).toBeFocused();
    });

    test('success messages are announced politely, and page examples are not announced at all', async ({ page }) => {
        // Both regions exist from page load (VoiceOver ignores regions created at the moment they speak), and stay empty.
        await expect(page.locator('[data-lifna-live]')).toHaveCount(2);
        await expect(page.locator('[data-lifna-live="polite"]')).toHaveText('');
        await expect(page.locator('[data-lifna-live="assertive"]')).toHaveText('');
        await page.getByRole('button', { name: 'Show a success toast' }).click();
        await page.clock.runFor(200);
        await expect(page.locator('[data-lifna-live="polite"]')).toContainText('Backup started');
    });
});

// The shared script must only act on markup this package rendered. These stand in for an app's own widgets.
test.describe('the shared script leaves other code alone', () => {
    test.beforeEach(async ({ page }) => {
        await open(page, 'components');
        await page.evaluate(() => {
            document.getElementById('main').insertAdjacentHTML('beforeend', `
                <button type="button" id="app-open">Open app dialog</button>
                <dialog id="app-dialog"><button type="button" id="app-inside">Inside</button></dialog>
                <div role="menu" id="app-menu"><button role="menuitem" aria-disabled="true" id="app-item">App item</button></div>
                <input id="app-search" aria-label="App search">`);
            window.appEvents = [];
            document.getElementById('app-open').addEventListener('click', () => document.getElementById('app-dialog').showModal());
            document.getElementById('app-item').addEventListener('click', () => window.appEvents.push('item'));
            document.getElementById('app-search').addEventListener('keydown', e => {
                if (e.key.toLowerCase() === 'k' && (e.metaKey || e.ctrlKey)) { e.preventDefault(); window.appEvents.push('shortcut'); }
            });
        });
    });

    test("an app's own dialog is not closed from its backdrop or refocused on close", async ({ page }) => {
        await page.locator('#app-open').click();
        await page.mouse.click(5, 5);
        await expect(page.locator('#app-dialog')).toHaveAttribute('open', '');
        await page.evaluate(() => document.getElementById('app-dialog').close());
        await expect(page.locator('#main')).not.toBeFocused();
        await expect(page.locator('#app-open')).toBeFocused();
    });

    test("an app's own menu item still gets its click, even when it marks itself disabled", async ({ page }) => {
        await page.locator('#app-item').click({ force: true });
        expect(await page.evaluate(() => window.appEvents)).toEqual(['item']);
    });

    test('a shortcut the app handled first does not open the palette', async ({ page }) => {
        await page.locator('#app-search').focus();
        await page.keyboard.press('Control+k');
        expect(await page.evaluate(() => window.appEvents)).toEqual(['shortcut']);
        await expect(page.locator('dialog[data-lifna-command]')).not.toHaveAttribute('open', '');
    });
});

test('a function the app already called openConfirmModal is not replaced', async ({ page }) => {
    await page.addInitScript(() => { window.openConfirmModal = function appOwn() { return 'app'; }; });
    await open(page, 'components');
    expect(await page.evaluate(() => window.openConfirmModal.name)).toBe('appOwn');
});

test.describe('searchable select', () => {
    test('filters as you type, moves with arrows and chooses with Enter', async ({ page }) => {
        await open(page, 'menus');
        const input = page.locator('#cb-none-input');
        await page.evaluate(() => document.querySelector('#cb-region-listbox').hidden = true);
        const field = page.locator('#cb-region-input');
        await field.fill('hel');
        await expect(page.locator('#cb-region-listbox')).toBeVisible();
        await expect(field).toHaveAttribute('aria-expanded', 'true');
        await expect(page.getByRole('option', { name: /Helsinki/ })).toBeVisible();
        await expect(page.getByRole('option', { name: /Nuremberg/ })).toBeHidden();
        const activeId = await field.getAttribute('aria-activedescendant');
        await expect(page.locator(`[id="${activeId}"]`)).toHaveAttribute('data-value', 'hel1');
        await page.keyboard.press('Enter');
        await expect(field).toHaveValue('Helsinki');
        await expect(field).toHaveAttribute('aria-expanded', 'false');
        await expect(page.locator('[data-lifna-combobox]:has(#cb-region-input) input[type=hidden][name=region]')).toHaveValue('hel1');
        await expect(input).toBeVisible();
    });

    test('Escape closes without changing the choice, and disabled options are skipped', async ({ page }) => {
        await open(page, 'menus');
        await page.evaluate(() => document.querySelector('#cb-region-listbox').hidden = true);
        const field = page.locator('#cb-region-input');
        await field.fill('hill');
        await expect(field).not.toHaveAttribute('aria-activedescendant', /.+/);
        await page.keyboard.press('Enter');
        await page.keyboard.press('Escape');
        await expect(field).toHaveValue('Falkenstein');
        await expect(page.locator('[data-lifna-combobox]:has(#cb-region-input) input[type=hidden]')).toHaveValue('fsn1');
    });

    test('multiple selection keeps the list open and posts every value', async ({ page }) => {
        await open(page, 'menus');
        const field = page.locator('#cb-people-input');
        await field.focus();
        await page.getByRole('option', { name: /Sam Reyes/ }).click();
        await expect(page.locator('#cb-people-listbox')).toBeVisible();
        await expect(page.locator('#cb-people-summary')).toHaveText('Ada Okafor, Sam Reyes, Priya Nair');
        await expect(field).toHaveAttribute('placeholder', '3 selected');
        expect(await page.locator('[data-lifna-combobox]:has(#cb-people-input) input[type=hidden][name="notify[]"]').evaluateAll(n => n.map(i => i.value))).toEqual(['ada', 'sam', 'priya']);
        await expect(field).toBeFocused();
    });
});

test('a checkbox menu item toggles in place and keeps the menu open', async ({ page }) => {
    await open(page, 'menus');
    const branch = page.getByRole('menuitemcheckbox', { name: 'Branch' });
    await branch.click();
    await expect(branch).toHaveAttribute('aria-checked', 'true');
    await expect(page.locator('#mn-columns-menu')).toBeVisible();
    const id = page.getByRole('menuitemcheckbox', { name: /ID/ });
    await id.click({ force: true });
    await expect(id).toHaveAttribute('aria-checked', 'true');
});

test('a menu near the bottom of the screen opens upwards', async ({ page }) => {
    await open(page, 'components', { height: 500 });
    await page.evaluate(() => {
        const w = document.getElementById('demo-menu-button').parentElement;
        w.style.position = 'fixed'; w.style.bottom = '8px'; w.style.left = '300px';
    });
    await page.locator('#demo-menu-button').click();
    await expect(page.locator('#demo-menu-menu')).toHaveAttribute('data-side', 'top');
    const box = await page.locator('#demo-menu-menu').boundingBox();
    expect(box.y).toBeGreaterThanOrEqual(0);
});

test.describe('release refinements', () => {
    test('Escape closes only the uppermost overlay, including layers other code registers', async ({ page }) => {
        await open(page, 'components');
        await page.evaluate(() => {
            const el = document.createElement('div');
            el.id = 'custom-layer';
            document.body.appendChild(el);
            window.lifnaOverlays.push(el, () => { el.dataset.closed = '1'; window.lifnaOverlays.remove(el); });
        });
        await page.keyboard.press('Control+k');
        await expect(page.locator('dialog[data-lifna-command]')).toHaveAttribute('open', '');
        await page.keyboard.press('Escape');
        await expect(page.locator('dialog[data-lifna-command]')).not.toHaveAttribute('open', '');
        await expect(page.locator('#custom-layer')).not.toHaveAttribute('data-closed', '1');
        await page.keyboard.press('Escape');
        await expect(page.locator('#custom-layer')).toHaveAttribute('data-closed', '1');
    });

    test('choosing a palette item closes the palette; actions dispatch lifna:command', async ({ page }) => {
        await open(page, 'components');
        await page.keyboard.press('Control+k');
        await page.keyboard.type('dark theme');
        await page.keyboard.press('Enter');
        await expect(page.locator('dialog[data-lifna-command]')).not.toHaveAttribute('open', '');
        await expect(page.locator('html')).toHaveAttribute('data-theme', 'dark');
        await page.keyboard.press('Control+k');
        await expect(page.locator('dialog[data-lifna-command] [role="combobox"]')).toHaveValue('');
        await page.getByRole('option', { name: 'Brand' }).click();
        await expect(page.locator('dialog[data-lifna-command]')).not.toHaveAttribute('open', '');
        await expect(page).toHaveURL(/#brand$/);
    });

    test('a menu inside a clipping container floats over it and stays in the viewport', async ({ page }) => {
        await open(page, 'components', { width: 390, height: 700 });
        await page.evaluate(() => {
            const w = document.getElementById('demo-menu-button').parentElement;
            const box = document.createElement('div');
            box.style.cssText = 'overflow:hidden;height:48px;position:relative';
            w.parentElement.insertBefore(box, w);
            box.appendChild(w);
            w.style.marginLeft = '260px';
        });
        await page.locator('#demo-menu-button').click();
        const menu = page.locator('#demo-menu-menu');
        await expect(menu).toBeVisible();
        const box = await menu.boundingBox();
        expect(box.x).toBeGreaterThanOrEqual(8);
        expect(box.x + box.width).toBeLessThanOrEqual(390 - 8 + 0.5);
        expect(box.height).toBeGreaterThan(100);
        // The first item is really on top, not clipped: a click there reaches it.
        const first = menu.locator('[role^="menuitem"]').first();
        const fb = await first.boundingBox();
        expect(await page.evaluate(([x, y]) => !!document.elementFromPoint(x, y).closest('#demo-menu-menu'), [fb.x + 10, fb.y + fb.height / 2])).toBe(true);
    });

    test('clearing a searchable select clears what it posts, and a form reset restores everything', async ({ page }) => {
        await open(page, 'menus');
        await page.evaluate(() => {
            const root = document.querySelector('[data-lifna-combobox]:has(#cb-region-input)');
            document.querySelector('#cb-region-listbox').hidden = true;
            // The docs render some menus open; a real page has at most the one people opened.
            document.querySelectorAll('[data-lifna-menu-button][aria-expanded="true"]').forEach(b => b.setAttribute('aria-expanded', 'false'));
            const form = document.createElement('form');
            form.id = 'cb-form';
            root.parentElement.insertBefore(form, root);
            form.appendChild(root);
            const reset = document.createElement('button');
            reset.type = 'reset'; reset.id = 'cb-reset'; reset.textContent = 'Reset';
            form.appendChild(reset);
        });
        const field = page.locator('#cb-region-input');
        const posted = () => page.evaluate(() => new FormData(document.getElementById('cb-form')).getAll('region'));
        await expect.poll(posted).toEqual(['fsn1']);
        await field.focus();
        await page.keyboard.press('Escape');
        await expect(field).toHaveValue('');
        await expect.poll(posted).toEqual([]);
        await field.fill('hel');
        await page.keyboard.press('Enter');
        await expect.poll(posted).toEqual(['hel1']);
        await page.locator('#cb-reset').click();
        await expect(field).toHaveValue('Falkenstein');
        await expect.poll(posted).toEqual(['fsn1']);
        await expect(page.locator('#cb-region-listbox [aria-selected="true"]')).toHaveAttribute('data-value', 'fsn1');
    });
});
