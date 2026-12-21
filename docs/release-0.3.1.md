# Release notes: v0.3.1

v0.3.1 is a small patch for products that put their navigation in a sidebar, so Cloud and Pilot share one sidebar look. Nothing is removed or renamed, and every existing property behaves as before.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.3.1"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.3.1"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild the CSS.

## Added

- **`sidebar` colour token** (`--lifna-sidebar`, Tailwind `bg-sidebar`): a neutral grey one step from the page, `#efeff1` in light and `#131316` in dark. `app-sidebar` now uses it instead of `bg-canvas`, so every product's sidebar has the same distinct surface with the existing border. Products that set their own sidebar background can drop it.

## Changed

- **Quieter warnings.** Warning-toned `alert`, `card`, `entity-card` attention panels and `health-summary` attention rows no longer use a yellow border or a tinted fill: they sit on the neutral surface and the warning icon or dot carries the tone (with its hidden word for screen readers, as before). Danger stays tinted so it still stands out.

- **`health-summary`** takes `columns` (2, 3 or 4 cells per row from 64em). Left out, it picks two columns for two or four items and three otherwise, so a four-item summary no longer leaves two empty cells on wide screens. Filler cells are still added when a row cannot be filled, so no divider colour shows through.
- **Drawers**: below 64em, every button and link block in a drawer (nav items, switchers, search, theme choices, the close button) is at least 44px tall (WCAG 2.5.5 target size). Desktop sidebars keep their compact sizes.

## Tests

`tests/Feature/ReleaseRefinementsTest.php` covers the column choice, the fillers, the sidebar token and the quieter warnings. `tests/browser/navigation.spec.mjs` opens a sidebar drawer at 390px and checks every control in it is at least 44px tall, and that the desktop sidebar is unchanged.
