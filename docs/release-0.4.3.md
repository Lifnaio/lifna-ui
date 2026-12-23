# Release notes: v0.4.3

v0.4.3 stops a focus outline appearing around whole tables. Nothing is removed or renamed.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.4.3"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.4.3"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild.

## Fixed

- **`table`** could be focused even when all of it was in view, so clicking in a table and then pressing any key drew an outline around it. It is now a keyboard stop only while it is wide enough to scroll.
