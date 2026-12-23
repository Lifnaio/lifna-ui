/*
 * The number on the installed app's icon, and whose browser this is. Shared by the page (js/notifications.js) and the
 * service worker (src/ServiceWorker.php puts this file at the top of it), so both follow the same rules.
 *
 * The server owns the count. It sends { stream, version, count }: the version goes up each time the count changes,
 * and the stream names one person's run of versions. IndexedDB, which the page and the worker share, keeps the newest
 * of both, plus an `epoch` that goes up whenever the person changes or signs out.
 *
 * It fails closed. Where that record is missing or can't be read, nobody can say who is signed in here, so a push is
 * for someone else as far as this file knows and the icon shows no number.
 */
const DATABASE = 'lifna-notifications';
const PATIENCE = 1000; // storage that hasn't answered by now is treated as broken

function store(mode, work) {
    return new Promise((resolve, reject) => {
        let transaction;
        let over = false;
        const fail = (error) => {
            over = true;
            clearTimeout(timer);
            reject(error ?? new Error('Storage is unavailable'));
        };
        const timer = setTimeout(() => {
            fail();
            // Whatever it was about to write is out of date by the time anyone looks.
            try { transaction?.abort(); } catch { /* it had just finished */ }
        }, PATIENCE);
        const open = indexedDB.open(DATABASE, 1);
        open.onupgradeneeded = () => open.result.createObjectStore('state');
        open.onerror = () => fail(open.error);
        open.onsuccess = () => {
            const db = open.result;
            if (over) return db.close();
            try {
                let result;
                transaction = db.transaction('state', mode);
                transaction.oncomplete = () => { db.close(); clearTimeout(timer); resolve(result); };
                transaction.onerror = transaction.onabort = () => { db.close(); fail(transaction.error); };
                work(transaction.objectStore('state'), (value) => { result = value; });
            } catch (error) {
                db.close();
                fail(error);
            }
        };
    });
}

const read = () => store('readonly', (state, done) => {
    const reading = state.get('badge');
    reading.onsuccess = () => done(reading.result);
});

/** Which change of person this browser is on. Taken before asking the server, and handed back with its answer. */
export const badgeEpoch = () => read().then((last) => last?.epoch ?? 0, () => null);

/** Whether this browser was last signed in as the person a push is for. Anything short of a clear yes is a no. */
export const isCurrent = (stream) => read().then((last) => Boolean(stream) && last?.stream === stream, () => false);

/**
 * Reads the last count and replaces it in one transaction, so the page and the worker can't both think theirs is newer.
 *
 * A signed-in page is `authoritative`: it may start a new stream. A push may not, because it could have been sent to
 * the person who used this browser before. Nor may a page whose question was asked before someone else took over,
 * which is what `since` shows.
 */
function accept(next, { authoritative, since }) {
    return store('readwrite', (state, done) => {
        const reading = state.get('badge');
        reading.onsuccess = () => {
            const last = reading.result;
            const epoch = last?.epoch ?? 0;
            const same = Boolean(next.stream) && last?.stream === next.stream;
            if (!same && !authoritative) return done('other');
            if (!same && since !== undefined && since !== epoch) return done('moved');
            if (same && next.version < last.version) return done('stale');
            state.put({ stream: next.stream, version: next.version, epoch: same ? epoch : epoch + 1 }, 'badge');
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

/**
 * `applied` and `stale` mean the count is for the person signed in here. `other` means it isn't, `moved` that somebody
 * else took over since the question was asked, and `unknown` that storage couldn't say.
 *
 * @returns {Promise<'applied'|'stale'|'other'|'moved'|'unknown'>}
 */
export async function applyBadge(next, { authoritative = false, since, icon = true } = {}) {
    const apply = async () => {
        const outcome = await accept(next, { authoritative, since }).catch(() => 'unknown');
        if (icon && outcome === 'applied') await show(next.count);
        // Without a record the next push or page couldn't tell whether this number is still right, or whose it is.
        if (icon && outcome === 'unknown' && authoritative) await show(0);

        return outcome;
    };

    // One at a time across pages and the worker, so icons change in the order the versions were accepted.
    return navigator.locks ? navigator.locks.request('lifna-badge', apply) : apply();
}

/** Nobody is signed in: nothing is outstanding here, and a push still on its way must not say who it was for. */
export function clearBadge(options = {}) {
    return applyBadge({ stream: null, version: 0, count: 0 }, { ...options, authoritative: true });
}
