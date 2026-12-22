# Release notes: v0.3.2

v0.3.2 shows four more logos in `<x-lifna::brand-logo>` and fixes the log viewer on narrow screens. Nothing is removed or renamed.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.3.2"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.3.2"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild the CSS.

## Changed

- **`brand-logo`** draws the DigitalOcean, AWS and Google Cloud marks instead of a two-letter monogram. Their published terms ask for permission before the logo is used, and that permission isn't recorded yet. [Brand logos](brand-logos.md) says who to ask, and how to go back to a monogram.
- **`brand-logo`** draws GitLab's own logo instead of the letters GL. GitLab's terms say such requests will generally be refused, so this is Lifna's decision and not a permission: read "GitLab" in [Brand logos](brand-logos.md) before releasing.
- **`log-viewer`** wraps its header buttons on narrow screens, so Download is no longer cut off at 320px. An app that added its own rule for this can drop it.
