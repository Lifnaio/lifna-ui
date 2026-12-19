# Upgrading to v0.2.0

v0.2.0 brings the "ink and signal" identity, product branding and accessible-by-default components. Most apps upgrade by bumping the version and rebuilding CSS. The list below covers what can change how a page looks or behaves.

## 1. Pin the release

Apps used to track `main` (`dev-main`, `github:Lifnaio/lifna-ui#main`) or an old commit. Pin the tag in both package managers so design work in progress never lands unannounced:

```json
// composer.json
"lifnaio/lifna-ui": "0.2.0"
```

```json
// package.json
"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.2.0"
```

Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild your CSS. Future upgrades work the same way: bump both pins together.

## 2. Breaking changes

| Was | Now | What to do |
| --- | --- | --- |
| `<x-lifna::topology>` | Removed | Use `<x-lifna::health-summary>` for a flat health list or `<x-lifna::resource-tree>` for nested resources. Both take generic data and labels |
| `<x-lifna::logo product="Pilot">` drew an ink L with a violet dot | Lifna's logo is `<x-lifna-brand::logo product="pilot">`: the product tile and the lowercase wordmark. `<x-lifna::logo>` is now generic (`wordmark`, `product`, `icon`/`symbol`) | Switch Lifna logos, product icons and switchers to `x-lifna-brand::`. Display names such as `"Pilot"` and `"Lifna Cloud"` still work. Remove any custom dot or L mark |
| Components in one flat folder | Grouped into layer folders (`primitives`, `components`, `patterns`, `layouts`, `foundations`); tags unchanged | Nothing, unless the app registers the folder itself for bare names (`<x-button>`): register `LifnaUiServiceProvider::componentPaths()` instead |
| `<x-lifna::confirm-modal>` was a `div` overlay | A native `<dialog role="alertdialog">` that starts on Cancel | `openConfirmModal(id)` still works. Remove any CSS or JS that toggled `hidden` on the old overlay |
| `<x-lifna::toast>` used an inline `onclick` | Dismiss is handled by the shared behaviours script | Nothing, unless you copied its markup: use `data-toast-dismiss` |
| `<x-lifna::page-header>` breadcrumb dropdown had its own inline script | Uses `<x-lifna::dropdown>` | Nothing; under a strict CSP this now works without `unsafe-inline` |
| `danger` and `accent` buttons were white on `bg-danger`/`bg-accent` (failed contrast in dark) | `bg-{tone}-solid text-{tone}-on` | If you styled filled buttons by hand, use the `-solid`/`-on` pair |
| `fg-muted` and `fg-subtle` | Darker in light, lighter in dark, so both reach 4.5:1 | Nothing. Secondary text and placeholders will look slightly stronger |
| Field borders used `line-strong` | `line-control` (3:1) | Hand-written fields: use `border-line-control` |
| Chart tones `grey` and `faint` | `grey` is `fg-muted`, `faint` is `line-control`, so both reach 3:1 | Nothing; faint bars are a little darker |
| Nav group labels were 11px mono caps | 12px medium Inter | Nothing |
| Inputs were 32px everywhere | 40px with 16px text below `sm`, 32px above | Check dense phone layouts |
| Card and empty-state headings were fixed `h3` | Same default, now with a `level` prop | Set `level` where the page outline needs it |
| The nav item's accent rail rendered only when active | Always rendered, hidden when inactive | Only matters if your tests look for `bg-accent` |
| Toasts auto-dismissed after 5 seconds, errors included, and carried `role="status"`/`role="alert"` | Success, warning and info leave after 6 seconds; errors stay until dismissed. Announced through persistent live regions instead of a role on the toast | Pass `autoDismissMs` to override. Tests that look for `role="alert"` on a toast should look for `data-tone="error"` |
| Disabled `dropdown-item` was `aria-disabled` only | Also a native `disabled` button, and any `aria-disabled` menu item ignores clicks, synthetic events and Enter/Space | Nothing, unless you relied on disabled items still firing your handlers |
| `<x-lifna::health-summary>` said "Everything is working" whenever nothing was flagged | Healthy only when every item's status is in `healthy` (default `['success']`). Otherwise it says it is waiting (`pendingLabel`) or, with no items, that the status is unknown (`unknownLabel`). Pass `summary` to give your own verdict | Give every item an explicit `status`, or pass `summary` |
| Menus and combobox lists were positioned with CSS inside their wrapper | Opened by people, they float in `position: fixed` against the trigger (inline styles while open), so clipping containers never cut them off | Nothing, unless your CSS or tests position menus by hand |
| Product switchers defaulted to `id="product-switcher"` | Generated ids when `id` is omitted, so two switchers can share a page | Pass `id` if your tests target it |
| Combobox option ids were slugs of their values | `{id}-opt-{group}-{index}` | Target options by `data-value` instead |
| Command palette items were always links, and the empty message mentioned projects and tasks | Items without `href` are buttons that dispatch `lifna:command` (`detail.action`); choosing any item closes the palette unless it sets `keepOpen`. `emptyLabel` and `listLabel` props | Listen for `lifna:command` for actions |
| Hover and pressed states faded filled buttons with opacity | Interaction tokens (`-solid-hover`, `-solid-active`, `ink-hover`…) | Hand-styled filled controls should use them too |

## 3. New and worth adopting

- **Tokens:** every tone gains `-solid`, `-solid-hover`, `-solid-active`, `-soft-active` and `-on`; there is `line-control`, `subtle-active`, `ink-hover`, `ink-active`, `brand` and `on-brand`. The v0.1 aliases (`primary`, `muted`, `purple-*`) still work.
- **Form wiring:** give `input`, `select` and `textarea` an `id` and pass `hint` or `error`. They render the messages and wire `aria-describedby` and `aria-invalid`.
- **New components:** dialog and drawer, dropdown, tooltip, command palette, checkbox, radio, toggle, link, progress, table, code block, product icon, product switcher, health summary, resource tree, and work and conversation components (task group and item, message, timeline, approval panel, side panel, search input).
- **Layout helpers:** `.lifna-skip-link` for the skip link, `.lifna-stack` for tables that become lists on phones (via `<x-lifna::table>`).
- **Brand files:** `php artisan vendor:publish --tag=lifna-brand` for favicons.
- **CSP:** the theme and behaviours scripts read `Vite::cspNonce()`.
- **Overlays:** `window.lifnaOverlays.push(el, close)` and `.remove(el)` put your own overlay on the same stack as the package's dialogs, so Escape closes whichever is on top first. Order: an open listbox, a visible tooltip, an open menu, then the top dialog or registered layer.
- **Ids:** `\Lifnaio\LifnaUi\Id::make('prefix')` gives ids that stay unique within a page and across Livewire fragment re-renders.
- **Searchable select:** `<x-lifna::combobox>` posts hidden inputs (`name` or `name[]`) that always match what it shows. Escape on a closed field clears the choice, a form reset restores the rendered value, and `lifna:change` reports the values.

## 4. Raw palette classes in apps

Dark mode only works where a page uses tokens. Counts of raw Tailwind palette classes (`bg-slate-100`, `text-purple-700` and so on) in `resources/` and `app/` on each app's `main`, measured on 18 December 2026:

| App | Occurrences | Files | Mostly |
| --- | --- | --- | --- |
| Lifna Core | 4,288 | 137 | slate 2,773, purple 884, red 260, amber 155 |
| Lifna Pilot | 1,583 | 102 | slate 1,036, purple 390 |

Pilot's migration (lifna-pilot PR 162) removes them and adds a test that fails on any raw palette class.

Core pins v0.1 commits (Composer `2286692`, npm `00b81bf`), imports `tokens.css` and the preset, and uses lifna-ui's components under their bare names (`<x-button>`, about 700 tags, mostly button, card and badge). Bumping it to v0.2.0 restyles those components; the raw-class views around them stay as they are until they move onto tokens, which is Core's own migration (lifna-core `docs/lifna-ui-migration.md`). Map them like this:

| Raw | Token |
| --- | --- |
| `bg-white` | `bg-surface` |
| `bg-slate-50` / `bg-gray-50` | `bg-canvas` or `bg-subtle` |
| `border-slate-200` | `border-line` |
| `border-slate-300` on fields | `border-line-control` |
| `text-slate-900` / `-700` / `-500` / `-400` | `text-fg` / `text-fg-muted` / `text-fg-muted` / `text-fg-subtle` |
| `bg-purple-700 text-white` (buttons) | `<x-lifna::button>` (ink) or `variant="accent"` |
| `text-purple-700` (links) | `<x-lifna::link>` |
| `bg-red-50 text-red-700` | `bg-danger-soft text-danger-fg` (same for success, warning, info) |

## 5. Checking an upgrade

1. Rebuild CSS and load a few pages in light and dark.
2. Run your test suite. Tests that assert v0.1 class names (`fill-slate-300`, `bg-accent` on idle nav items) need updating.
3. Tab through one page: the skip link, menus and dialogs should all work without a mouse.

## 6. Rollout order for Lifna's own apps

1. **Pin every app to what it runs today, before PR 6 merges.** Pilot tracked `main`, so lifna-pilot PR 163 pins it to `f938abb` (v0.1, the current `main`). Core already pins v0.1 commits.
2. Merge lifna-ui PR 6, then tag `v0.2.0` on the merge commit.
3. Pilot: PR 162 switches to Composer `0.2.0` and npm `github:Lifnaio/lifna-ui#v0.2.0`, regenerates both lockfiles and runs the full suite.
4. Core: a separate PR (lifna-core PR 92) bumps to the same pins and keeps the page in the light theme (`data-theme="light"` on `<html>`) until its views are migrated. Its shared components change look at once, so compare screenshots of the main pages before merging. Views then move onto tokens area by area, with dark mode turned on last.
