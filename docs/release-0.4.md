# Release notes: v0.4.0

v0.4.0 adds push notifications and the number on an installed app's icon, shared by every Lifna product. Nothing is removed or renamed, and a product that doesn't use them needs no changes.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.4.0"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.4.0"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild. This includes everything in [v0.3.2](release-0.3.2.md).

## Added

- **`@lifnaio/ui/notifications`**: finds out what the browser can do, asks for permission from a button, registers the device and keeps the app icon in step with the server.
- **`Lifnaio\LifnaUi\ServiceWorker`**: the service worker that shows notifications and opens them. It caches nothing.
- **`<x-lifna::notification-sync>`**, **`<x-lifna::push-device>`**, **`<x-lifna::device-list>`**, **`<x-lifna::preference-grid>`** and **`<x-lifna::install-steps>`** for the settings page.
- **`brand/app/{product}-badge-96.png`**: the one-colour icon Android shows in its status bar.

[Push notifications and app icon badges](notifications.md) has the set-up, the contract with the server and the decisions behind it.
