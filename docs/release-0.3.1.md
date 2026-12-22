# Release notes: v0.3.1

v0.3.1 is a small patch for products that put their navigation in a sidebar, so Cloud and Pilot share one sidebar look. Nothing is removed or renamed, and every existing property behaves as before.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.3.1"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.3.1"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild the CSS.

## Added

- **`sidebar` colour token** (`--lifna-sidebar`, Tailwind `bg-sidebar`): a neutral grey one step from the page, `#efeff1` in light and `#131316` in dark. `app-sidebar` now uses it instead of `bg-canvas`, so every product's sidebar has the same distinct surface with the existing border. Products that set their own sidebar background can drop it.

- **`<x-lifna::log-viewer>`**: one terminal for every log, dark in both themes on new `terminal` tokens (`bg-terminal`, `text-terminal-fg`, `-muted`, `-error`, `-warning`, `-success`, `border-terminal-line`). Source or filename, real line numbers, leading timestamps, severity colour plus a hidden word for errors and warnings, the first error marked with a bar, wrap and expand toggles, copy (lines only, no numbers) and download (the lines on the page, or an authorised `downloadUrl` for the full log). States: ready, loading, streaming (Live, polite announcements), empty and failed. Huge logs draw only their last `maxLines` (2,000 by default) and say so. `window.lifnaLog.append(id, text)` and `lifnaLog.set(id, text, state)` add output fetched or streamed later. Escaped text only; nothing in it makes a log public.

![Log viewer, light theme](screenshots/release-0.3.1/log-viewer-light.png)

- **`tabs` `select` prop**: below 40rem the row of links becomes a labelled dropdown of the same links (its label is the nav's `label`), so a long set of sections never runs off a phone screen. Built by the behaviours script from the links themselves; without JavaScript the scrolling row stays.

- **`log-viewer` `compact` prop**: the same dark terminal for a short command, such as a preview of what will run. Only the source and Copy show.
- **`choice-card` `meta` prop**: one mono line under the label, such as the command a preset runs.
- **`stats` items take `'mono' => false`** for a value in words rather than a number.

## Changed

- **`log-viewer`** reads a leading `[notice]` tag as ordinary output instead of a warning. A bare "Notice:" is still a warning.
- **Quieter warnings.** Warning-toned `alert`, `card`, `entity-card` attention panels and `health-summary` attention rows no longer use a yellow border or a tinted fill: they sit on the neutral surface and the warning icon or dot carries the tone (with its hidden word for screen readers, as before). Danger stays tinted so it still stands out.

- **`health-summary`** takes `columns` (2, 3 or 4 cells per row from 64em). Left out, it picks two columns for two or four items and three otherwise, so a four-item summary no longer leaves two empty cells on wide screens. Filler cells are still added when a row cannot be filled, so no divider colour shows through.
- **Drawers**: below 64em, every button and link block in a drawer (nav items, switchers, search, theme choices, the close button) is at least 44px tall (WCAG 2.5.5 target size). Desktop sidebars keep their compact sizes.
- **`chart`** keeps a `null` value as a gap: bars leave the slot empty, lines break around it, and the tip and screen reader table say the `missing` text (default "No data") instead of 0. Missing measurements no longer look like zero.

## Tests

`tests/Feature/LogViewerTest.php` covers parsing (timestamps, severity, first error), the line cap, states, escaping and the authorised download link; `tests/browser/interaction.spec.mjs` wraps, expands, copies and appends to a live log and checks it stays dark when the theme changes.

`tests/Feature/ReleaseRefinementsTest.php` covers the column choice, the fillers, the sidebar token and the quieter warnings. `tests/browser/navigation.spec.mjs` opens a sidebar drawer at 390px and checks every control in it is at least 44px tall, and that the desktop sidebar is unchanged.
