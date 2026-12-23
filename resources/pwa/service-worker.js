/*
 * Shows push notifications and opens what they are about. It handles no fetches and caches nothing, so signed-in
 * pages never end up on disk. `CONFIG` and `applyBadge` come from the lines ServiceWorker::script() puts above.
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

async function receive(event) {
    let message = {};
    try {
        message = event.data?.json() ?? {};
    } catch {
        // Something else sent it, or it was cut short. It still has to be shown, so it gets the plain notification.
    }

    // Safari withdraws permission from an app that receives a push and shows nothing, so storage may never hold this up.
    const outcome = message.badge ? await soon(applyBadge(message.badge).catch(() => 'late'), 1500) : 'late';
    const known = message.title && outcome !== 'other';

    await self.registration.showNotification(known ? message.title : CONFIG.name, {
        body: known ? message.body : CONFIG.fallback,
        icon: CONFIG.icon,
        badge: CONFIG.badge,
        // The same tag replaces the earlier notification about the same thing, instead of adding to the pile.
        tag: known ? message.tag : 'lifna',
        renotify: true,
        data: { url: known ? message.url : CONFIG.home },
    });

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
