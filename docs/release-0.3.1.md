# Release notes: v0.3.1

v0.3.1 is a small patch for products that put their navigation in a sidebar. Nothing is removed or renamed, and every existing property behaves as before.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.3.1"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.3.1"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild the CSS.

## Changed

- **`health-summary`** takes `columns` (2, 3 or 4 cells per row from 64em). Left out, it picks two columns for two or four items and three otherwise, so a four-item summary no longer leaves two empty cells on wide screens. Filler cells are still added when a row cannot be filled, so no divider colour shows through.
- **Drawers**: below 64em, every button and link block in a drawer (nav items, switchers, search, theme choices, the close button) is at least 44px tall (WCAG 2.5.5 target size). Desktop sidebars keep their compact sizes.

## Tests

`tests/Feature/ReleaseRefinementsTest.php` covers the column choice and the fillers. `tests/browser/navigation.spec.mjs` opens a sidebar drawer at 390px and checks every control in it is at least 44px tall, and that the desktop sidebar is unchanged.
