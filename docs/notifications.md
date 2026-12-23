# Push notifications and app icon badges

One design for every Lifna product. lifna-ui has the parts that are the same everywhere: the browser code, the service worker and the settings components. Each product keeps its own rules about what needs attention, its own tables and its own sending. Pilot is the first to use it (`docs/notifications.md` in lifna-pilot); Lifna Cloud should follow the same contract.

| In lifna-ui | In each product |
| --- | --- |
| `js/notifications.js`: what the browser can do, asking for permission, registering the device, keeping the icon in step | What counts as needing attention, and for whom |
| `js/badge.js`: the version rule for the number on the icon | The count, its version and its stream |
| `ServiceWorker::script()`: showing a notification and opening it | The routes, the tables, the sending and the wording |
| `push-device`, `device-list`, `preference-grid`, `install-steps`, `notification-sync` | Which kinds of news there are and their defaults |

## Set up a product

1. Serve the worker from the root of the site, outside the `auth` group. A worker only controls addresses below its own, so it can't come from the build folder.

```php
Route::get('/service-worker.js', fn () => response(ServiceWorker::script([
    'name' => 'Lifna Cloud',
    'icon' => '/images/cloud-icon-192.png',
    'badge' => '/images/cloud-badge-96.png', // brand/app/cloud-badge-96.png: one colour, for Android
    'home' => '/dashboard',
]), 200, ServiceWorker::HEADERS));
```

2. In the signed-in layout: `<x-lifna::notification-sync :state="…" :devices="…" :test="…" :public-key="…" :registered="…" />`. In every signed-out layout: `<x-lifna::notification-sync />`, which clears the icon.
3. In the app's script: `import { initNotifications } from '@lifnaio/ui/notifications'; initNotifications();`
4. In the web app manifest: `id`, `display: standalone`, and 192 and 512px icons. If the app is already installed anywhere and its manifest has no `id`, set `id` to its current `start_url`. That is the identity browsers gave it, and any other value makes the next install a second app.

## The contract

Every push must carry `badge.stream`; without it the notification shows no details. The state address should answer `401` when nobody is signed in. An answer with no `badge`, such as a sign-in page it redirected to, counts as the same.

**State**, `GET state`:

```json
{
  "badge": { "stream": "01JFX…", "version": 41, "count": 3 },
  "device": { "expired": false, "endpoint": "sha256 of the endpoint, in hex" }
}
```

`device` is this browser's own registration, or `null`. The server knows which device is asking from an encrypted cookie set when it registered.

**Devices**: `POST devices` with `{ endpoint, keys: { p256dh, auth }, touch }` registers this browser. `touch` tells an iPad, which calls itself a Mac, from one. `DELETE devices` removes it. **Test**: `POST test` answers `{ message }`.

**A push** (encrypted JSON, under 3 KB):

```json
{
  "title": "Plan to review",
  "body": "A task in Acme is waiting for you.",
  "tag": "task-12",
  "url": "/projects/1/tasks/12",
  "badge": { "stream": "01JFX…", "version": 42, "count": 4 }
}
```

`url` must be on the same site; anything else opens `home`. `tag` names the thing it is about, so a later notification about it replaces the earlier one.

## Decisions

**The server owns the count.** It works the number out from the work itself each time, never by adding and taking away. Every product counts unique things (tasks, incidents), not events about them.

**Counts have a version and a stream.** Work out the count while holding a lock on the person's row, and raise `version` when it differs from the last one. The browser ignores a version below the newest it has seen, so messages can arrive in any order. `stream` is a random id for that person's row. It lets a browser tell one person's count from the next person's, and it changes if the row is ever recreated, so a restored database can't leave an icon stuck.

**Turning the number off sends 0**, as a new version, so every device clears.

**A push never brings someone else's news.** The browser keeps a record of whose stream it last signed in with. A push shows its details only when that record can be read and names the same stream. In every other case (another stream, no stream in the message, no record, storage that is missing, failing or slow) it says only "Open … to see what needs you" and leaves the icon alone.

**An answer about the last person never replaces the next one's.** The record has an `epoch` that goes up when the person changes or signs out. A page reads it before asking for the state, and if it has moved by the time the answer arrives, the page asks again. Several tabs can be open while someone signs out and someone else signs in.

**Signing out ends the claim.** Any signed-out page clears the record, the icon and the notifications still on screen. So does a `401` from the state address, and an ordinary tab of someone who has no device in this browser (which leaves the icon alone). If the record can't be changed, the browser unsubscribes instead, and signing in registers it again.

**No storage, no number.** Without a record nobody can say whether a number is still right or whose it is, so the icon shows none.

**Every push shows a notification.** Safari withdraws permission after a silent one, and Chrome shows its own text. So a push is sent only when there is news, never only to change the number. When something is dealt with on one device, the others catch up when they are next opened or next get a push.

**Subscriptions belong to a person and a browser.** The endpoint is unique: if someone else turns notifications on in the same browser, it moves to them. Signing out pauses it, and signing in again as the same person resumes it. A password change removes every other device. Blocking or erasing an account removes them all.

**Expired subscriptions** (404 or 410 from the push service) are marked, not deleted, for 30 days. If the browser is opened in that time and permission still stands, it registers again by itself.

**Endpoints are addresses the server will call**, supplied by a browser. Accept only `https` on the known push services (`fcm.googleapis.com`, `*.push.apple.com`, `*.notify.windows.com`, `*.push.services.mozilla.com`), check again before sending, and never follow redirects.

**Lock screens are public.** By default a notification says what is needed and in which team or organisation, not the name of the task, site or incident. People can choose to show names.

**Permission is asked for only from the Turn on button.** Nothing asks on page load, and there are no prompts elsewhere.

**No Apple Developer account and no native code.** Home Screen apps on iOS and iPadOS 16.4 and later use the same Web Push standard.

## VAPID keys

Each installation needs its own pair, set in the environment. The public key goes to browsers. The private key proves who is sending, so treat it like any other secret: never in the repository, a page, a log or the database.

| Variable | What |
| --- | --- |
| `VAPID_PUBLIC_KEY`, `VAPID_PRIVATE_KEY` | The pair |
| `VAPID_SUBJECT` | `https://` or `mailto:` address a push service can use to reach the operator |

Use a separate pair for each product and environment. With none set, push is off and the settings page says so. Changing the pair cuts off every registered device until its owner next opens the app, which registers it again.

## What each platform does

| | Push | Number on the icon |
| --- | --- | --- |
| iPhone and iPad, 16.4 and later | Only when added to the Home Screen | Yes, once notifications are allowed |
| Android, Chrome and Edge | Yes | No number: Android marks the icon while a notification is waiting |
| Windows and macOS, Chrome and Edge | Yes | Yes, when installed |
| macOS, Safari | Yes | Yes, when added to the Dock |
| Firefox | Yes | No |

The code asks for each feature rather than naming browsers, so a browser that gains one starts using it.
