/*
 * The number on the installed app's icon. Shared by the page (js/notifications.js) and the service worker
 * (src/ServiceWorker.php puts this file at the top of it), so both follow the same rules.
 *
 * The server owns the count. It sends { stream, version, count }: the version goes up each time the count changes,
 * and the stream names one person's run of versions. The newest version seen is kept in IndexedDB, which the page and
 * the worker share, so a push that arrives late can't replace a newer count.
 */
const DATABASE = 'lifna-notifications';

function store(mode, work) {
    return new Promise((resolve, reject) => {
        const open = indexedDB.open(DATABASE, 1);
        open.onupgradeneeded = () => open.result.createObjectStore('state');
        open.onerror = () => reject(open.error);
        open.onsuccess = () => {
            const db = open.result;
            const transaction = db.transaction('state', mode);
            let result;
            work(transaction.objectStore('state'), (value) => { result = value; });
            transaction.oncomplete = () => { db.close(); resolve(result); };
            transaction.onerror = transaction.onabort = () => { db.close(); reject(transaction.error); };
        };
    });
}

/**
 * Reads the last count and replaces it in one transaction, so the page and the worker can't both think theirs is newer.
 *
 * A signed-in page is `authoritative`: it may start a new stream. A push may not, because it could have been sent to
 * the person who used this browser before.
 */
function accept(next, authoritative) {
    return store('readwrite', (state, done) => {
        const read = state.get('badge');
        read.onsuccess = () => {
            const last = read.result;
            if (last && last.stream !== next.stream && !authoritative) return done('other');
            if (last && last.stream === next.stream && next.version < last.version) return done('stale');
            state.put({ stream: next.stream, version: next.version }, 'badge');
            done('applied');
        };
    });
}

async function show(count) {
    // Feature detection only: Android and Firefox have no Badging API, and Android marks the icon by itself.
    if (!('setAppBadge' in navigator)) return;

    try {
        await (count > 0 ? navigator.setAppBadge(count) : navigator.clearAppBadge());
    } catch {
        // Not installed, or not allowed. The count is still right everywhere else.
    }
}

/** @returns {Promise<'applied'|'stale'|'other'>} */
export async function applyBadge(next, { authoritative = false } = {}) {
    const apply = async () => {
        const outcome = await accept(next, authoritative).catch(() => 'applied');
        if (outcome === 'applied') await show(next.count);

        return outcome;
    };

    // One at a time across pages and the worker, so icons change in the order the versions were accepted.
    return navigator.locks ? navigator.locks.request('lifna-badge', apply) : apply();
}

/** Nobody is signed in: nothing is outstanding here, and a push still on its way must not say who it was for. */
export function clearBadge() {
    return applyBadge({ stream: null, version: 0, count: 0 }, { authoritative: true });
}
