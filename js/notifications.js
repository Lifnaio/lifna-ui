/*
 * Push notifications and the app icon's number, for any Lifna product.
 *
 *     import { initNotifications } from '@lifnaio/ui/notifications';
 *     initNotifications();
 *
 * It reads its addresses from <x-lifna::notification-sync> and runs <x-lifna::push-device> when the page has one.
 * The server's half of the contract is in docs/notifications.md.
 */
import { applyBadge, badgeEpoch, clearBadge } from './badge.js';

const EVERY = 5000; // at most one sync in this many milliseconds, however often the window gains focus

const installed = () => navigator.standalone === true || matchMedia('(display-mode: standalone)').matches;

/**
 * What this browser can do, found by asking for the features themselves.
 *
 * @returns {'ready'|'on'|'blocked'|'install'|'unsupported'} `on` means allowed; whether this device is registered is the server's to say
 */
export function pushSupport() {
    if (!('serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window)) {
        // Only iPhone and iPad have navigator.standalone, and they offer push only to apps on the Home Screen.
        return navigator.standalone === false ? 'install' : 'unsupported';
    }

    return { granted: 'on', denied: 'blocked' }[Notification.permission] ?? 'ready';
}

const keyBytes = (key) => Uint8Array.from(atob(key.replace(/-/g, '+').replace(/_/g, '/')), (character) => character.charCodeAt(0));

const sameKey = (subscription, key) => {
    const used = subscription.options?.applicationServerKey;
    if (!used) return true;
    const [a, b] = [new Uint8Array(used), keyBytes(key)];

    return a.length === b.length && a.every((byte, index) => byte === b[index]);
};

const fingerprint = async (endpoint) => [...new Uint8Array(await crypto.subtle.digest('SHA-256', new TextEncoder().encode(endpoint)))]
    .map((byte) => byte.toString(16).padStart(2, '0')).join('');

const registration = async () => 'serviceWorker' in navigator ? navigator.serviceWorker.getRegistration('/') : undefined;

const subscription = async () => (await registration())?.pushManager?.getSubscription() ?? null;

const closeShown = async (which = () => true) => {
    for (const shown of await (await registration())?.getNotifications?.() ?? []) if (which(shown)) shown.close();
};

/**
 * Ends this browser's claim to be anyone's: signed out, or signed in as someone who has no device here. Takes away what
 * is already on screen too, because it was written for whoever was here before.
 */
async function release(options) {
    const outcome = await clearBadge(options);
    if (outcome === 'moved') return;

    await closeShown();
    // The record still names them and can't be changed, so the only safe push is none. Signing in registers again.
    if (outcome === 'unknown') await (await subscription())?.unsubscribe();
}

export function createNotifications(config) {
    const request = async (method, url, body) => {
        const response = await fetch(url, {
            method,
            credentials: 'same-origin',
            // Without it a browser may hold this back until another tab's same question is answered.
            cache: 'no-store',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': config.token, 'X-Requested-With': 'XMLHttpRequest' },
            body: body && JSON.stringify(body),
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) throw Object.assign(new Error(data.message ?? ''), { status: response.status });

        return data;
    };

    /** Subscribes this browser and tells the server. Permission has to be granted already. */
    const register = async () => {
        await navigator.serviceWorker.register(config.worker, { scope: '/', updateViaCache: 'none' });
        const worker = await navigator.serviceWorker.ready;
        let current = await worker.pushManager.getSubscription();

        // The operator changed the VAPID key, so the push service would refuse anything sent to the old subscription.
        if (current && !sameKey(current, config.key)) {
            await current.unsubscribe();
            current = null;
        }

        current ??= await worker.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: keyBytes(config.key) });

        // An iPad calls itself a Mac, so the server needs the touch screen to name it properly in the list of devices.
        return request('POST', config.devices, { ...current.toJSON(), touch: navigator.maxTouchPoints > 1 });
    };

    let last = 0;
    let checked = false;

    /**
     * The server's answer, once it is certain to be about whoever is signed in now. Someone may sign out or in, in
     * another tab, while the question is on its way; then it is asked again.
     */
    const ask = async (tries = 3) => {
        const since = await badgeEpoch();
        let state;
        try {
            state = await request('GET', config.state);
            // Sent on to a sign-in page instead of being refused: the same news.
            if (!state.badge) throw Object.assign(new Error('No count in the answer'), { status: 401 });
        } catch (error) {
            if (error.status === 401) await release({ since }); // signed out in another tab, or the session ran out
            throw error;
        }

        if (await applyBadge(state.badge, { authoritative: true, since }) !== 'moved') return state;

        return tries > 1 ? ask(tries - 1) : null;
    };

    const sync = async ({ now = false } = {}) => {
        if (!now && Date.now() - last < EVERY) return;
        last = Date.now();

        const state = await ask();
        if (!state) return;

        // Dealt with, here or on another device, so nothing is left in the notification list saying otherwise.
        await closeShown((shown) => state.badge.count === 0 || (shown.data?.stream && shown.data.stream !== state.badge.stream));

        if (!checked && state.device && 'PushManager' in window) {
            checked = true;
            await repair(state.device);
        }
    };

    /** Keeps the server's record of this device true when the browser changed it without telling anyone. */
    const repair = async (device) => {
        if (Notification.permission !== 'granted') {
            // Turned off in the device's own settings. Asking again is only ever done from a button.
            return request('DELETE', config.devices);
        }

        const current = await subscription();
        if (!current || device.expired || !sameKey(current, config.key) || await fingerprint(current.endpoint) !== device.endpoint) {
            if (current && device.expired) await current.unsubscribe();
            await register();
        }
    };

    return {
        sync,
        /** Call it straight from a click: Safari refuses to ask once anything has been awaited. */
        async enable() {
            const permission = await Notification.requestPermission();
            if (permission !== 'granted') return pushSupport();
            await register();
            await sync({ now: true });

            return 'on';
        },
        async disable() {
            await request('DELETE', config.devices);
            await (await subscription())?.unsubscribe();
        },
        test: () => request('POST', config.test),
    };
}

/** Moves <x-lifna::push-device> between its states. Every state is in the markup already; this shows one of them. */
function initDevice(root, notifications) {
    const message = root.querySelector('[data-push-message]');
    const say = (text, failed = false) => {
        message.textContent = text;
        message.hidden = text === '';
        message.toggleAttribute('data-failed', failed);
    };
    const show = (state) => {
        root.dataset.state = state;
        root.querySelectorAll('[data-push-state]').forEach((part) => { part.hidden = !part.dataset.pushState.split(' ').includes(state); });
    };
    const registered = root.hasAttribute('data-registered');
    const support = pushSupport();
    show(support === 'on' ? (registered ? 'on' : 'ready') : support);

    root.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-push-action]');
        if (!button || button.getAttribute('aria-disabled') === 'true') return;

        button.setAttribute('aria-disabled', 'true');
        say('');
        try {
            const action = button.dataset.pushAction;
            if (action === 'test') {
                say((await notifications.test()).message);
            } else {
                const state = action === 'enable' ? await notifications.enable() : (await notifications.disable(), 'ready');
                // The list of devices is the server's, so the page is loaded again rather than patched.
                if (state === 'on' || action === 'disable') return location.reload();
                show(state);
                if (state === 'ready') say(root.dataset.dismissed);
            }
        } catch (error) {
            say(error.message || root.dataset.failed, true);
        }
        button.removeAttribute('aria-disabled');
    });
}

export function initNotifications() {
    const element = document.querySelector('script[data-lifna-notifications]');
    if (!element) return null;

    const config = JSON.parse(element.textContent);

    if (!config.state) {
        release().catch(() => {});

        return null;
    }

    const notifications = createNotifications(config);
    const quietly = (options) => notifications.sync(options).catch(() => {}); // offline, or signed out elsewhere
    const device = document.querySelector('[data-lifna-push]');
    if (device) initDevice(device, notifications);

    // An ordinary browser tab has no icon to number, so it never asks the server for one.
    if (installed() || config.registered) {
        quietly();
        document.addEventListener('visibilitychange', () => document.visibilityState === 'visible' && quietly());
        window.addEventListener('focus', () => quietly());
        window.addEventListener('pageshow', (event) => event.persisted && quietly({ now: true }));
        window.addEventListener('online', () => quietly());
        navigator.serviceWorker?.addEventListener('message', (event) => event.data?.type === 'lifna:notified' && quietly({ now: true }));
        if (config.every) setInterval(() => document.visibilityState === 'visible' && quietly(), config.every * 1000);
    } else {
        // This person has no device here, so a push that still arrives was for someone else. The installed app may be
        // open beside this tab and keeps its own number, so the icon is left to it.
        release({ icon: false }).catch(() => {});
    }

    return notifications;
}
