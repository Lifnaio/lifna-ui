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
    let server, origin, state, calls, config, body;

    test.beforeEach(async () => {
        calls = [];
        body = '';
        state = { badge: { stream: 'a', version: 1, count: 3 }, device: null };
        config = { state: '/state', devices: '/devices', test: '/test', worker: '/service-worker.js', key: KEY, registered: true, token: 't' };
        server = createServer((request, response) => {
            const send = (type, text) => response.writeHead(200, { 'Content-Type': type, 'Cache-Control': 'no-store' }).end(text);
            const path = new URL(request.url, 'http://x').pathname;
            if (path.startsWith('/js/')) return send('text/javascript', readFileSync(root + path.slice(1)));
            if (path === '/service-worker.js') return send('text/javascript', worker);
            if (['/state', '/devices', '/test'].includes(path)) {
                let data = '';
                request.on('data', (chunk) => { data += chunk; });
                return request.on('end', () => {
                    calls.push({ method: request.method, path, body: data && JSON.parse(data), token: request.headers['x-csrf-token'] });
                    send('application/json', JSON.stringify(path === '/state' ? state : { message: 'Sent.' }));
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

        test('a push shows its notification and updates the icon, and a late one doesn\'t undo a newer count', async ({ page, context }) => {
            await allow(context);
            await page.goto(origin);
            const [service] = await Promise.all([context.waitForEvent('serviceworker'), page.evaluate(() => navigator.serviceWorker.register('/service-worker.js').then(() => navigator.serviceWorker.ready).then(() => true))]);
            await service.evaluate(() => {
                self.icon = [];
                self.shown = [];
                self.registration.showNotification = async (title, options) => { self.shown.push({ title, body: options.body, tag: options.tag, url: options.data.url }); };
                Object.defineProperty(navigator, 'setAppBadge', { value: async (count) => { self.icon.push(count); } });
                Object.defineProperty(navigator, 'clearAppBadge', { value: async () => { self.icon.push(0); } });
            });

            const session = await context.newCDPSession(page);
            const versions = [];
            session.on('ServiceWorker.workerRegistrationUpdated', ({ registrations }) => versions.push(...registrations));
            await session.send('ServiceWorker.enable');
            await expect.poll(() => versions.length).toBeGreaterThan(0);
            const push = (data) => session.send('ServiceWorker.deliverPushMessage', { origin, registrationId: versions[0].registrationId, data });
            const shown = () => service.evaluate(() => self.shown);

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
