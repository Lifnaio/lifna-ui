import { test, expect } from '@playwright/test';
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { createServer } from 'node:http';
import { fileURLToPath } from 'node:url';

// The real module and worker, served over http because neither runs from a file. The server's half is a stand-in.
const root = fileURLToPath(new URL('../../', import.meta.url));
const worker = execFileSync('php', ['-r', `require '${root}vendor/autoload.php';
    echo Lifnaio\\LifnaUi\\ServiceWorker::script(['name' => 'Lifna Pilot', 'icon' => '/icon.png', 'badge' => '/badge.png', 'home' => '/dashboard']);`], { encoding: 'utf8' });
const KEY = 'BEl62iUYgUivxIkv69yViEuiBIa-Ib9-SkvMeAtA3LFgDzkrxZJjSgSnfckjBJuBkr3qBUYIHBQFLXYp5Nksh8U';

const page = (config, body = '') => `<!doctype html><title>t</title>${body}
    <script type="application/json" data-lifna-notifications>${JSON.stringify(config)}</script>
    <script type="module">import * as api from '/js/notifications.js'; import * as badge from '/js/badge.js';
        window.badge = badge; window.notifications = api.initNotifications(); window.support = api.pushSupport();</script>`;

test.describe('notifications', () => {
    let server, origin, state, calls, config, body, status, gate;

    test.beforeEach(async () => {
        calls = [];
        body = '';
        status = 200;
        gate = null; // set to a promise to keep an answer on its way
        state = { badge: { stream: 'a', version: 1, count: 3 }, device: null };
        config = { state: '/state', devices: '/devices', test: '/test', worker: '/service-worker.js', key: KEY, registered: true, token: 't' };
        server = createServer((request, response) => {
            const send = (type, text, code = 200) => response.writeHead(code, { 'Content-Type': type, 'Cache-Control': 'no-store' }).end(text);
            const path = new URL(request.url, 'http://x').pathname;
            if (path.startsWith('/js/')) return send('text/javascript', readFileSync(root + path.slice(1)));
            if (path === '/service-worker.js') return send('text/javascript', worker);
            if (['/state', '/devices', '/test'].includes(path)) {
                let data = '';
                request.on('data', (chunk) => { data += chunk; });
                return request.on('end', async () => {
                    calls.push({ method: request.method, path, body: data && JSON.parse(data), token: request.headers['x-csrf-token'] });
                    // What the session was when the question arrived, however long the answer takes.
                    const [answer, code] = [JSON.stringify(path === '/state' ? state : { message: 'Sent.' }), path === '/state' ? status : 200];
                    if (path === '/state') await gate;
                    send('application/json', answer, code);
                });
            }
            send('text/html', page(config, body));
        });
        await new Promise((resolve) => server.listen(0, '127.0.0.1', resolve));
        origin = `http://localhost:${server.address().port}`;
    });
    test.afterEach(() => new Promise((resolve) => { server.closeAllConnections(); server.close(resolve); }));

    /** Records what the icon would show, on every page this context opens. */
    const recordIcon = (target) => target.addInitScript(() => {
        window.icon = [];
        navigator.setAppBadge = async (count) => { window.icon.push(count); };
        navigator.clearAppBadge = async () => { window.icon.push(0); };
    });

    test('shows the server\'s count, and an older answer never replaces a newer one', async ({ page }) => {
        await recordIcon(page);
        await page.goto(origin);
        await expect.poll(() => page.evaluate(() => window.icon)).toEqual([3]);

        const outcomes = await page.evaluate(async () => [
            await window.badge.applyBadge({ stream: 'a', version: 5, count: 7 }),
            await window.badge.applyBadge({ stream: 'a', version: 4, count: 9 }),
            await window.badge.applyBadge({ stream: 'b', version: 9, count: 1 }),
            await window.badge.applyBadge({ stream: 'b', version: 1, count: 0 }, { authoritative: true }),
        ]);
        expect(outcomes).toEqual(['applied', 'stale', 'other', 'applied']);
        expect(await page.evaluate(() => window.icon)).toEqual([3, 7, 0]);
    });

    test('updates arriving together finish on the newest version', async ({ page }) => {
        await recordIcon(page);
        await page.goto(origin);
        await expect.poll(() => page.evaluate(() => window.icon.length)).toBe(1);
        const last = await page.evaluate(async () => {
            await Promise.all([4, 12, 7, 9, 2, 11].map((version) => window.badge.applyBadge({ stream: 'a', version, count: version })));

            return window.icon.at(-1);
        });
        expect(last).toBe(12);
    });

    test('comes up to date when the app is opened again', async ({ page }) => {
        await recordIcon(page);
        await page.goto(origin);
        await expect.poll(() => page.evaluate(() => window.icon)).toEqual([3]);
        state.badge = { stream: 'a', version: 2, count: 0 };
        await page.evaluate(() => window.notifications.sync({ now: true }));
        expect(await page.evaluate(() => window.icon)).toEqual([3, 0]);
    });

    const current = (page) => page.evaluate(() => window.badge.isCurrent('a'));
    const signedOut = async (context) => {
        const [before, tab] = [config, await context.newPage()];
        await recordIcon(tab);
        config = {};
        await tab.goto(origin);
        await expect.poll(() => tab.evaluate(() => window.icon)).toEqual([0]);
        config = before;

        return tab;
    };

    test('an answer that was on its way when someone signed out doesn\'t bring them back', async ({ page, context }) => {
        await recordIcon(page);
        await page.goto(origin);
        await expect.poll(() => page.evaluate(() => window.icon)).toEqual([3]);

        let release;
        gate = new Promise((resolve) => { release = resolve; });
        calls = [];
        await page.evaluate(() => { window.syncing = window.notifications.sync({ now: true }).catch((error) => error.status); });
        await expect.poll(() => calls.length).toBe(1);
        await signedOut(context);
        status = 401;
        release();

        // Asked again, because the first answer was about whoever was signed in before.
        expect(await page.evaluate(() => window.syncing)).toBe(401);
        expect(calls.length).toBe(2);
        expect(await current(page)).toBe(false);
        expect(await page.evaluate(() => window.icon.at(-1))).toBe(0);
    });

    test('an answer about the last person doesn\'t replace the next one\'s', async ({ page, context }) => {
        await recordIcon(page);
        await page.goto(origin);
        await expect.poll(() => page.evaluate(() => window.icon)).toEqual([3]);

        let release;
        gate = new Promise((resolve) => { release = resolve; });
        calls = [];
        await page.evaluate(() => { window.syncing = window.notifications.sync({ now: true }); });
        await expect.poll(() => calls.length).toBe(1);
        await signedOut(context);
        gate = null;
        state = { badge: { stream: 'b', version: 1, count: 8 }, device: null };
        const next = await context.newPage();
        await recordIcon(next);
        await next.goto(origin);
        await expect.poll(() => next.evaluate(() => window.icon)).toEqual([8]);
        release();

        await page.evaluate(() => window.syncing);
        expect(await page.evaluate(() => window.icon)).toEqual([3, 8]);
        expect(await page.evaluate(() => window.badge.isCurrent('b'))).toBe(true);
    });

    test('a session that ended elsewhere clears this browser too', async ({ page }) => {
        await recordIcon(page);
        await page.goto(origin);
        await expect.poll(() => page.evaluate(() => window.icon)).toEqual([3]);
        status = 401;
        await page.evaluate(() => window.notifications.sync({ now: true }).catch(() => {}));
        expect(await page.evaluate(() => window.icon)).toEqual([3, 0]);
        expect(await current(page)).toBe(false);

        // A product that redirects to its sign-in page instead of answering 401.
        status = 200;
        await page.evaluate(() => window.notifications.sync({ now: true }));
        expect(await current(page)).toBe(true);
        state = {};
        await page.evaluate(() => window.notifications.sync({ now: true }).catch(() => {}));
        expect(await current(page)).toBe(false);
    });

    test('a tab of someone with no device here ends the last person\'s claim and leaves the icon alone', async ({ page, context }) => {
        await page.goto(origin);
        await expect.poll(() => current(page)).toBe(true);
        config.registered = false;
        const tab = await context.newPage();
        await recordIcon(tab);
        await tab.goto(origin);
        await expect.poll(() => current(tab)).toBe(false);
        expect(await tab.evaluate(() => window.icon)).toEqual([]);
    });

    for (const [name, broken] of [
        ['missing', () => Object.defineProperty(window, 'indexedDB', { value: undefined })],
        ['refusing', () => { IDBFactory.prototype.open = () => { throw new DOMException('No', 'SecurityError'); }; }],
        ['stuck', () => { IDBFactory.prototype.open = () => ({}); }],
        ['full', () => { IDBObjectStore.prototype.put = () => { throw new DOMException('Full', 'QuotaExceededError'); }; }],
    ]) {
        test(`shows no number, and claims to be nobody's, when storage is ${name}`, async ({ page }) => {
            await recordIcon(page);
            await page.addInitScript(broken);
            await page.goto(origin);
            await expect.poll(() => page.evaluate(() => window.icon)).toEqual([0]);
            expect(await current(page)).toBe(false);
            // It keeps working: nothing is left waiting on the storage.
            expect(await page.evaluate(() => window.badge.applyBadge({ stream: 'a', version: 2, count: 5 }))).toMatch(/^(unknown|other)$/);
            expect(await page.evaluate(() => window.icon)).toEqual([0]);
        });
    }

    test('signing out with storage that can\'t be written ends the subscription instead', async ({ page }) => {
        test.skip(!await page.evaluate(() => 'PushManager' in window), 'no push in this browser build');
        config = {};
        await page.addInitScript(() => {
            window.ended = 0;
            IDBObjectStore.prototype.put = () => { throw new DOMException('Full', 'QuotaExceededError'); };
            Object.defineProperty(navigator, 'serviceWorker', { value: { getRegistration: async () => ({
                getNotifications: async () => [{ close: () => { window.removed = true; } }],
                pushManager: { getSubscription: async () => ({ unsubscribe: async () => { window.ended++; } }) },
            }) } });
        });
        await page.goto(origin);
        await expect.poll(() => page.evaluate(() => [window.ended, window.removed])).toEqual([1, true]);
    });

    test('works without the Badging API, and clears the number when nobody is signed in', async ({ page }) => {
        await page.addInitScript(() => { delete Navigator.prototype.setAppBadge; delete Navigator.prototype.clearAppBadge; });
        const errors = [];
        page.on('pageerror', (error) => errors.push(error.message));
        await page.goto(origin);
        await expect.poll(() => calls.length).toBeGreaterThan(0);
        expect(errors).toEqual([]);

        const other = await page.context().newPage();
        await recordIcon(other);
        config = {};
        calls = [];
        await other.goto(origin);
        await expect.poll(() => other.evaluate(() => window.icon)).toEqual([0]);
        expect(calls).toEqual([]);
    });

    test('an ordinary tab with no registered device asks the server nothing', async ({ page }) => {
        config.registered = false;
        await page.goto(origin);
        await page.waitForFunction(() => window.notifications);
        await page.waitForTimeout(200);
        expect(calls).toEqual([]);
    });

    test('says what a browser can do from its features, and never asks for permission by itself', async ({ page }) => {
        await page.addInitScript(() => {
            window.asked = 0;
            delete window.PushManager;
            if ('Notification' in window) Notification.requestPermission = async () => { window.asked++; return 'default'; };
        });
        await page.goto(origin);
        await page.waitForFunction(() => window.support);
        expect(await page.evaluate(() => window.support)).toBe('unsupported');
        await page.addInitScript(() => Object.defineProperty(navigator, 'standalone', { value: false }));
        await page.reload();
        await page.waitForFunction(() => window.support);
        expect(await page.evaluate(() => [window.support, window.asked])).toEqual(['install', 0]);
    });

    test.describe('in Chromium', () => {
        test.skip(({ browserName }) => browserName !== 'chromium', 'delivering a push needs the DevTools protocol');

        // Headless Chromium refuses notifications whatever it is granted, so the answer is supplied.
        const allow = (context) => context.addInitScript(() => Object.defineProperty(Notification, 'permission', { configurable: true, get: () => 'granted' }) && (Notification.requestPermission = async () => 'granted'));
        /** There is no push service here, so the browser's own subscribe is replaced. */
        const fakeSubscribe = (page) => page.addInitScript(() => {
            let current = null;
            PushManager.prototype.getSubscription = async () => current;
            PushManager.prototype.subscribe = async (options) => (current = {
                endpoint: 'https://push.example/1', options, unsubscribe: async () => { current = null; },
                toJSON: () => ({ endpoint: 'https://push.example/1', keys: { p256dh: 'p', auth: 'a' } }),
            });
        });
        const device = (registered = false) => `<div data-lifna-push ${registered ? 'data-registered' : ''} data-failed="Failed." data-dismissed="Still off.">
            ${['ready', 'on', 'blocked', 'install', 'unsupported'].map((name) => `<div data-push-state="${name}" hidden>${name}</div>`).join('')}
            <button data-push-action="enable">On</button><button data-push-action="test">Test</button><button data-push-action="disable">Off</button>
            <p data-push-message hidden></p></div>`;

        test('turning it on registers the device; turning it off removes it', async ({ page, context }) => {
            await allow(context);
            await fakeSubscribe(page);
            config.registered = false;
            body = device();
            await page.goto(origin);
            await expect(page.locator('[data-push-state="ready"]')).toBeVisible();
            await Promise.all([page.waitForEvent('load'), page.getByRole('button', { name: 'On' }).click()]);
            expect(calls.find((call) => call.method === 'POST')).toMatchObject({ path: '/devices', token: 't', body: { endpoint: 'https://push.example/1', keys: { p256dh: 'p', auth: 'a' } } });

            body = device(true);
            await page.reload();
            await expect(page.locator('[data-push-state="on"]')).toBeVisible();
            await page.getByRole('button', { name: 'Test' }).click();
            await expect(page.locator('[data-push-message]')).toHaveText('Sent.');
            await Promise.all([page.waitForEvent('load'), page.getByRole('button', { name: 'Off' }).click()]);
            expect(calls.at(-1).method === 'DELETE' || calls.some((call) => call.method === 'DELETE')).toBe(true);
        });

        test('a refused request is explained and nothing is registered', async ({ page }) => {
            await page.addInitScript(() => {
                Object.defineProperty(Notification, 'permission', { get: () => window.answer ?? 'default' });
                Notification.requestPermission = async () => (window.answer = 'denied');
            });
            config.registered = false;
            body = device();
            await page.goto(origin);
            await page.getByRole('button', { name: 'On' }).click();
            await expect(page.locator('[data-push-state="blocked"]')).toBeVisible();
            expect(calls).toEqual([]);
        });

        test('repairs a device whose subscription expired, and removes one the person blocked', async ({ page, context }) => {
            await allow(context);
            await fakeSubscribe(page);
            state.device = { expired: true, endpoint: 'x' };
            await page.goto(origin);
            await expect.poll(() => calls.map((call) => call.method)).toEqual(['GET', 'POST']);

            const blocked = await context.newPage();
            await blocked.addInitScript(() => Object.defineProperty(Notification, 'permission', { get: () => 'denied' }));
            calls = [];
            await blocked.goto(origin);
            await expect.poll(() => calls.map((call) => call.method)).toEqual(['GET', 'DELETE']);
        });

        /** The real worker, with what it shows and the icon recorded. */
        const startWorker = async (page, context) => {
            await allow(context);
            await page.goto(origin);
            if (config.state) await expect.poll(() => current(page)).toBe(true);
            const [service] = await Promise.all([context.waitForEvent('serviceworker'), page.evaluate(() => navigator.serviceWorker.register('/service-worker.js').then(() => navigator.serviceWorker.ready).then(() => true))]);
            await service.evaluate(() => {
                self.icon = [];
                self.shown = [];
                self.open_ = [];
                self.registration.showNotification = async (title, options) => {
                    self.shown.push({ title, body: options.body, tag: options.tag, url: options.data.url });
                    self.open_ = self.open_.filter((shown) => shown.tag !== options.tag);
                    const shown = { title, tag: options.tag, data: options.data, close: () => { self.open_ = self.open_.filter((other) => other !== shown); } };
                    self.open_.push(shown);
                    await self.afterShow?.(title);
                };
                self.registration.getNotifications = async ({ tag } = {}) => self.open_.filter((shown) => !tag || shown.tag === tag);
                Object.defineProperty(navigator, 'setAppBadge', { value: async (count) => { self.icon.push(count); } });
                Object.defineProperty(navigator, 'clearAppBadge', { value: async () => { self.icon.push(0); } });
            });

            const session = await context.newCDPSession(page);
            const versions = [];
            session.on('ServiceWorker.workerRegistrationUpdated', ({ registrations }) => versions.push(...registrations));
            await session.send('ServiceWorker.enable');
            await expect.poll(() => versions.length).toBeGreaterThan(0);

            return {
                service,
                push: (data) => session.send('ServiceWorker.deliverPushMessage', { origin, registrationId: versions[0].registrationId, data: typeof data === 'string' ? data : JSON.stringify(data) }),
                shown: () => service.evaluate(() => self.shown),
                icon: () => service.evaluate(() => self.icon),
            };
        };
        const secret = (badge = { stream: 'a', version: 8, count: 4 }) => ({ title: 'Secret plan', body: 'Secret team', tag: 'task-1', url: '/secret', badge });
        const plain = { title: 'Lifna Pilot', body: 'Open Lifna Pilot to see what needs you.', tag: 'lifna', url: '/dashboard' };

        test('a push for someone who signed out says nothing about them and changes no number', async ({ page, context }) => {
            const { push, shown, icon } = await startWorker(page, context);
            await signedOut(context);
            await push(secret());
            await expect.poll(shown).toEqual([plain]);
            expect(await icon()).toEqual([]);
        });

        test('a push for the last person says nothing once someone else is signed in', async ({ page, context }) => {
            const { push, shown, icon } = await startWorker(page, context);
            await signedOut(context);
            state = { badge: { stream: 'b', version: 1, count: 1 }, device: null };
            const next = await context.newPage();
            await next.goto(origin);
            await expect.poll(() => next.evaluate(() => window.badge.isCurrent('b'))).toBe(true);
            await push(secret({ stream: 'a', version: 99, count: 40 }));
            await expect.poll(shown).toEqual([plain]);
            await push({ ...secret({ stream: 'b', version: 2, count: 2 }), title: 'Theirs' });
            await expect.poll(async () => (await shown()).at(-1).title).toBe('Theirs');
            expect(await icon()).toEqual([2]);
        });

        test('a push that doesn\'t say who it is for, or reaches a browser with no record, says nothing', async ({ page, context }) => {
            config = {};
            const { push, shown, service } = await startWorker(page, context);
            await push(secret(null));
            await push(secret({ stream: null, version: 1, count: 1 }));
            await expect.poll(shown).toEqual([plain, plain]);
            await service.evaluate(() => new Promise((resolve) => { indexedDB.deleteDatabase('lifna-notifications').onsuccess = resolve; }));
            await push(secret());
            await expect.poll(shown).toEqual([plain, plain, plain]);
        });

        for (const [name, broken] of [
            ['missing', () => Object.defineProperty(self, 'indexedDB', { value: undefined })],
            ['refusing', () => { IDBFactory.prototype.open = () => { throw new DOMException('No', 'SecurityError'); }; }],
            ['stuck', () => { IDBFactory.prototype.open = () => ({}); }],
            ['unreadable', () => { IDBObjectStore.prototype.get = () => { throw new DOMException('No', 'UnknownError'); }; }],
        ]) {
            test(`a push says nothing when storage is ${name}`, async ({ page, context }) => {
                const { push, shown, icon, service } = await startWorker(page, context);
                await service.evaluate(broken);
                await push(secret());
                await expect.poll(shown).toEqual([plain]);
                expect(await icon()).toEqual([]);
            });
        }

        test('a push shown as someone signs out is taken away again', async ({ page, context }) => {
            const { push, shown, service } = await startWorker(page, context);
            await service.evaluate(() => { self.afterShow = async (title) => { if (title === 'Secret plan') await clearBadge(); }; });
            await push(secret());
            await expect.poll(async () => (await shown()).length).toBe(2);
            expect(await service.evaluate(() => self.open_.map((shown) => shown.title))).toEqual(['Lifna Pilot']);
        });

        test('a push shows its notification and updates the icon, and a late one doesn\'t undo a newer count', async ({ page, context }) => {
            const { push, shown, service } = await startWorker(page, context);

            await push(JSON.stringify({ title: 'Plan to review', body: 'A task in Acme', tag: 'task-1', url: '/projects/1/tasks/1', badge: { stream: 'a', version: 8, count: 4 } }));
            await expect.poll(shown).toEqual([{ title: 'Plan to review', body: 'A task in Acme', tag: 'task-1', url: '/projects/1/tasks/1' }]);

            // Late: it is still shown, as browsers require, but the icon keeps the newer number.
            await push(JSON.stringify({ title: 'Questions to answer', body: 'A task in Acme', tag: 'task-2', url: '/x', badge: { stream: 'a', version: 7, count: 9 } }));
            await expect.poll(async () => (await shown()).length).toBe(2);
            expect(await service.evaluate(() => self.icon)).toEqual([4]);

            // For whoever used this browser before: shown without a word of what it was about.
            await push(JSON.stringify({ title: 'Secret plan', body: 'Secret', tag: 'task-3', url: '/secret', badge: { stream: 'b', version: 99, count: 50 } }));
            await expect.poll(async () => (await shown()).length).toBe(3);
            const text = JSON.stringify(await shown());
            expect(text).not.toContain('ecret');
            expect(text).toContain('Open Lifna Pilot to see what needs you.');
            await push('not json');
            await expect.poll(async () => (await shown()).length).toBe(4);
            expect(await service.evaluate(() => self.icon)).toEqual([4]);
        });
    });
});
