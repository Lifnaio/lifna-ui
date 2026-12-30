# Release notes: v0.4.5

v0.4.5 fixes menus opened from the sidebar. Nothing is removed or renamed.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.4.5"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.4.5"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild.

## Fixed

- **`app-sidebar`** now sits above the page from 64em up, so a menu opened from it covers what is behind it. Timeline steps and other positioned content used to show through the menu. It stays below the app header, dialogs and toasts.
- **`dropdown`** can be up to 32rem tall (was 24rem) before it scrolls, so a longer account menu no longer cuts off its last line. It is still limited to the height of the window.
