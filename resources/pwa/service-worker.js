/*
 * Shows push notifications and opens what they are about. It handles no fetches and caches nothing, so signed-in
 * pages never end up on disk. `CONFIG`, `applyBadge` and `isCurrent` come from the lines ServiceWorker::script() puts above.
 */
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) => event.waitUntil(self.clients.claim()));

const soon = (work, ms) => Promise.race([work, new Promise((resolve) => setTimeout(() => resolve('late'), ms))]);

const sameOrigin = (address) => {
    try {
        const url = new URL(address, self.location.origin);

        return url.origin === self.location.origin ? url.href : null;
    } catch {
        return null;
    }
};

const windows = () => self.clients.matchAll({ type: 'window', includeUncontrolled: true });

const notify = (title, options) => self.registration.showNotification(title, {
    icon: CONFIG.icon,
    badge: CONFIG.badge,
    // The same tag replaces the earlier notification about the same thing, instead of adding to the pile.
    renotify: true,
    ...options,
});

/** Says nothing about what the push was for. */
const plain = () => notify(CONFIG.name, { body: CONFIG.fallback, tag: 'lifna', data: { url: CONFIG.home } });

async function receive(event) {
    let message = {};
    try {
        message = event.data?.json() ?? {};
    } catch {
        // Something else sent it, or it was cut short. It still has to be shown, so it gets the plain notification.
    }

    // Details are shown only once this browser's record says the push is for the person signed in here. No record, an
    // unreadable one or a slow one is not a yes. Something is always shown, and soon: Safari withdraws permission from
    // an app that receives a push and stays silent.
    const stream = message.badge?.stream;
    const outcome = stream ? await soon(applyBadge(message.badge).catch(() => 'unknown'), 2000) : 'unknown';
    const known = Boolean(message.title) && ['applied', 'stale'].includes(outcome);

    if (!known) {
        await plain();
    } else {
        await notify(message.title, { body: message.body, tag: message.tag, data: { url: message.url, stream } });

        // Somebody may have signed out between the check and the notification.
        if (await soon(isCurrent(stream), 2000) !== true) {
            for (const shown of await self.registration.getNotifications({ tag: message.tag })) shown.close();
            await plain();
        }
    }

    for (const page of await windows()) page.postMessage({ type: 'lifna:notified' });
}

async function open(address) {
    const url = sameOrigin(address) ?? new URL(CONFIG.home, self.location.origin).href;
    const path = new URL(url).pathname;
    const already = (await windows()).find((page) => new URL(page.url).pathname === path);

    if (already) {
        already.postMessage({ type: 'lifna:notified' });

        return already.focus();
    }

    // A window showing something else is left alone: it may hold a half-written message.
    return self.clients.openWindow(url);
}

self.addEventListener('push', (event) => event.waitUntil(receive(event)));
self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    event.waitUntil(open(event.notification.data?.url));
});
