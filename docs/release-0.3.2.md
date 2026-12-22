# Release notes: v0.3.2

A small patch. Nothing is removed or renamed.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.3.2"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.3.2"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild the CSS.

## Changed

- **`brand-logo`** draws GitLab's own logo instead of the letters GL. GitLab's terms say such requests will generally be refused, so this is Lifna's decision and not a permission: read "GitLab" in `docs/brand-logos.md` before releasing.
- **`log-viewer`** wraps its header buttons on narrow screens, so Download is no longer cut off at 320px. An app that added its own rule for this can drop it.
