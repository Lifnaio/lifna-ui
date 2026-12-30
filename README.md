# lifna-ui

Lifna's design system: design tokens, a Tailwind 3 preset, and Blade components. Lifna is the first app to use it.

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="docs/screenshots/overview-dark.png">
  <img alt="An environment overview built with lifna-ui: sidebar navigation, page header, tabs, headline figures and traffic charts" src="docs/screenshots/overview-light.png">
</picture>

New here? **[The UI guide](docs/guide.md)** shows the screens, the layouts and how to build a page, with screenshots in both themes.

| Part | Package | Path |
| --- | --- | --- |
| Tokens (single source of truth) | npm `@lifnaio/ui` | `tokens/tokens.json` |
| CSS variables (`--lifna-*`) | npm | `css/tokens.css` (generated), `css/lifna-ui.css` |
| Tailwind preset | npm | `tailwind/preset.cjs` |
| Blade components (`<x-lifna::…>`) | Composer `lifnaio/lifna-ui` (rendering), npm (Tailwind scanning) | `resources/views/components/{layer}` and `resources/views/brand` |

## Install in a Laravel app

```bash
composer config repositories.lifna-ui vcs https://github.com/Lifnaio/lifna-ui
composer require lifnaio/lifna-ui:0.3.0
npm install --save-dev github:Lifnaio/lifna-ui#v0.3.0
```

Pin an exact tag in both. Don't track `main`: it can hold work between releases. Composer reads the git tag and npm installs the same tag, so both resolve the same release. What changed in this one is in [docs/release-0.3.md](docs/release-0.3.md). Upgrading from v0.1 or `dev-main`? Read [docs/migration-0.2.md](docs/migration-0.2.md) first.

`tailwind.config.js`:

```js
import lifnaPreset from '@lifnaio/ui/tailwind/preset';

export default {
    presets: [lifnaPreset],
    content: [
        './resources/views/**/*.blade.php',
        // Tailwind only generates classes it can see, so scan the package's components too.
        // The npm copy is used so a CSS build doesn't need `composer install` first.
        './node_modules/@lifnaio/ui/resources/views/**/*.blade.php',
    ],
};
```

`resources/css/app.css`:

```css
@import '@lifnaio/ui/css/lifna-ui.css';

@tailwind base;
@tailwind components;
@tailwind utilities;
```

In the layout `<head>`, put the theme script first so a dark page never flashes white:

```blade
<x-lifna::theme-script />
```

The interactive components (menus, dialogs, tooltips, the command palette, toasts, copy buttons, keyboard-readable charts) share one small script, `<x-lifna::behaviours />`. Each of them includes it, and it prints once per page. It and the theme scripts carry Laravel's CSP nonce when you set one with `Vite::useCspNonce()`.

Publish the product icons for favicons and app manifests with `php artisan vendor:publish --tag=lifna-brand` (writes `public/vendor/lifna-ui/brand/`: SVG and 32px PNG favicons, one-colour SVGs, and 180, 192 and 512px app icons for `apple-touch-icon` and web app manifests).

Bundle the fonts instead of loading them from a CDN (`npm i @fontsource-variable/inter @fontsource-variable/jetbrains-mono`, then import both in `app.js`). Icons are Lucide names through Iconify (`<iconify-icon icon="lucide:plus">`).

## Identity

Lifna's look is **ink and signal**: a monochrome product where colour always means something. `docs/identity.md` has the full rules; in short:

- Neutrals carry the interface. Primary actions are ink (`bg-fg text-fg-inverse`), not colour.
- Lifna violet (`accent`) marks focus, the current place (the nav rail), selection and work in progress. Status colours appear only for status, and always with a word.
- Each product has a violet tile with a white symbol: layers for Cloud, sparkle for Pilot, lightning for Energy. Beside it, a lowercase `lifna` wordmark and the product name.
- Inter for people, JetBrains Mono (`font-mono`) only for values someone copies or compares: commits, hosts, regions, durations and metrics.
- Hairlines separate; shadows are kept for what floats. 6px controls, 10px panels.
- WCAG 2.2 AA is built in: contrast, keyboard, focus, labels and target sizes are the components' job, not each app's. See [docs/accessibility.md](docs/accessibility.md).

Open the showcase to see it all, in both themes: `npm run build:showcase` (needs `composer install`), then open `showcase/dist/index.html`. [docs/guide.md](docs/guide.md) walks through it with screenshots.

## Tokens and themes

Change `tokens/tokens.json`, then run `npm run build:tokens` to regenerate `css/tokens.css`. Every theme colour is a CSS variable, so the same class works in light and dark. The theme follows `data-theme="light|dark"` on `<html>` (set by `<x-lifna::theme-script>`), falling back to the OS setting. Use `dark:` only for the rare case a token can't cover.

| Tailwind | Use |
| --- | --- |
| `bg-canvas`, `bg-surface`, `bg-subtle` | Page, panels, hover and sunken areas |
| `bg-sidebar` | The app sidebar's own neutral grey, a step away from the page in both themes (`app-sidebar` uses it) |
| `border-line` (default border), `border-line-strong` | Hairlines that separate (decorative, no contrast minimum) |
| `border-line-control` | Borders that identify a control (fields, checkboxes, toggle tracks): 3:1 on canvas and surface |
| `text-fg`, `text-fg-muted`, `text-fg-subtle`, `text-fg-inverse` | Primary, secondary and placeholder/meta text (all 4.5:1); text on ink |
| `accent`, `success`, `warning`, `danger`, `info` | Each has `DEFAULT` (dots, rings, chart marks: 3:1), `-fg` (text: 4.5:1), `-soft` (tint), `-line` (border), `-solid` (filled button) and `-on` (text on `-solid`: 4.5:1) |
| `bg-brand`, `text-brand-on` | The product icon tile and its symbol |
| `hover:bg-{tone}-solid-hover`, `active:bg-{tone}-solid-active`, `active:bg-{tone}-soft-active`, `hover:bg-ink-hover`, `active:bg-ink-active`, `active:bg-subtle-active` | Interaction states. Solid tokens, never opacity, so text on them keeps 4.5:1 in every state |
| `rounded-control` 6px, `rounded-card` 10px | Controls; panels |
| `shadow-surface`, `shadow-overlay` | Panels; menus, toasts, dialogs |
| `font-mono` | Values people copy or compare: hashes, hosts, durations, metrics |

The v0.1 names still work: `primary` is the accent, `muted` is `fg-muted`, `purple-*` is unchanged.

## Components

Files are grouped by layer under `resources/views/components/`, but every tag stays flat (`<x-lifna::button>`, never `<x-lifna::primitives.button>`), so moving a file between layers never breaks an app.

| Layer | What | Examples |
| --- | --- | --- |
| `foundations` | Page-level plumbing (tokens and fonts live in `css/` and `tokens/`) | `theme-script`, `behaviours` |
| `primitives` | One control or mark | `button`, `input`, `badge`, `checkbox`, `link`, `product-icon` |
| `components` | Self-contained widgets built from primitives | `dialog`, `dropdown`, `table`, `chart`, `toast`, `command-palette`, `logo`, `product-switcher` |
| `patterns` | Recurring compositions that take generic data | `resource-tree`, `health-summary`, `entity-card`, `task-item`, `timeline`, `message`, `approval-panel`, `settings-section` |
| `layouts` | Shells and navigation | `nav-item`, `page-header`, `side-panel` |

None of them know about any product. Lifna's own logo, product icons and switcher are a separate, opt-in namespace:

| Brand component | Key props |
| --- | --- |
| `<x-lifna-brand::logo>` | `product` cloud, pilot, energy (or none) · `layout`, `size`, `icon`, `wordmark` |
| `<x-lifna-brand::product-icon>` | `product`, `size`, `standalone` |
| `<x-lifna-brand::product-switcher>` | `current`, `products` `[['product', 'href', 'description']]` |

An app that wants bare tag names (`<x-button>`) registers every layer itself: `foreach (\Lifnaio\LifnaUi\LifnaUiServiceProvider::componentPaths() as $path) Blade::anonymousComponentPath($path);`

Every component renders semantic HTML, works with the keyboard and has a visible focus ring. The showcase shows each in both themes with its Blade usage.

**Actions and navigation**

| Component | Key props |
| --- | --- |
| `<x-lifna::button>` | `variant` primary (ink), secondary, ghost, accent, danger, warning · `size` sm, md, lg · `icon`, `iconRight`, `href`, `type` · `label` (required for icon-only; becomes the accessible name) · `pressed` (toggle button) · `loading`, `loadingLabel` |
| `<x-lifna::link>` | Underlined, so it doesn't rely on colour · `href`, `external` (new tab, and says so), `subtle` (ink) |
| `<x-lifna::dropdown>`, `-item`, `-separator` | Menu button (WAI-ARIA pattern: arrows, Home/End, type-ahead, Escape returns focus) · `id`, `label` or `ariaLabel`, `icon`, `align`, `variant` · item `href`, `icon`, `danger`, `disabled`, `checked`, `meta` |
| `<x-lifna::command-palette>` | ⌘K/Ctrl K combobox · `items` `[['label', 'href', 'group', 'icon', 'hint', 'shortcut']]`, `placeholder`, `label`, `resultLabel`/`resultsLabel` (`:count`), `moveHint`, `openHint`, `shortcut` (false if the app owns ⌘K). Open with `data-lifna-open="lifna-command"` |
| `<x-lifna::page-header>` | `title`, `subtitle`, `icon`, `breadcrumbs` (an `<ol>`; the last crumb can be a dropdown with `items`) · `meta`, `actions` slots |
| `<x-lifna::tabs>`, `<x-lifna::tab>` | Section tabs; scroll sideways on phones and keep the active one in view · `href`, `active`, `icon`, `count`, `countLabel` |
| `<x-lifna::nav-section>`, `<x-lifna::nav-item>` | Sidebar navigation; the active item gets the accent rail · `title` · `href`, `icon`, `active`, `count`, `countLabel`, `shortcut` |
| `<x-lifna::logo>` | Any brand · `wordmark`, `product`, `label`, `icon` or `symbol` (or a `mark` slot), `layout` horizontal, stacked, `size` sm, md, lg |
| `<x-lifna::product-icon>` | Brand tile with a white symbol · `label`, `icon` (Iconify) or `symbol` (SVG on a 24 grid), `size` xs–xl or pixels, `standalone`, `key` |
| `<x-lifna::product-switcher>` | `items` `[['name', 'href', 'icon' or 'symbol', 'description', 'current']]`, `wordmark`, `switchLabel` · `trigger` slot |
| `<x-lifna::kbd>` | Keyboard shortcut |

**App shells and navigation** ([docs/navigation.md](docs/navigation.md))

| Component | Key props |
| --- | --- |
| `<x-lifna::app-shell>` | Skip link and `<main>`; the layout comes from the slots you fill (`header`, `sidebar`, `aside`): top navigation, sidebar or hybrid · `mainId`, `skipLabel` |
| `<x-lifna::app-header>` | Sticky top bar · `start`, default, `end` slots · `mobileOnly` for a sidebar layout's phone bar |
| `<x-lifna::top-nav>` | Holds `nav-item`s in a row with the rail underneath; becomes the phone drawer · `id`, `label` · `drawerFooter` slot |
| `<x-lifna::app-sidebar>` | Persistent, collapsible to an icon rail, and a drawer on phones · `id`, `label`, `title`, `width`, `collapsible`, `collapsed`, `persist`, `mobile` · `header`, `footer` slots |
| `<x-lifna::nav-toggle>` | `for`, `action` drawer or collapse, `label` |
| `<x-lifna::breadcrumbs>` | `items` (a crumb with `items` becomes a switcher) |
| `<x-lifna::workspace-switcher>` | `current`, `workspaces` `[['name', 'href', 'description', 'current']]`, `kind`, `variant` field or inline, `groupLabel`, `width`, `loading` · `header` slot, slot for actions |
| `<x-lifna::command-trigger>` | `for`, `label`, `variant` field or icon |

**Forms**

| Component | Key props |
| --- | --- |
| `<x-lifna::label>` | `for`, `optional`, `required` |
| `<x-lifna::input>`, `<x-lifna::select>`, `<x-lifna::textarea>` | `hint` and `error` render the messages and wire `aria-describedby`/`aria-invalid` from the field's `id` · `invalid` · textarea `mono`. 40px tall with 16px text on phones (no iOS zoom), 32px from `sm` |
| `<x-lifna::checkbox>`, `<x-lifna::radio>`, `<x-lifna::toggle>` | Real inputs with labels · `label`, `description`. Toggle is `role="switch"` |
| `<x-lifna::field-error>` | `messages`, `id` |
| `<x-lifna::search-input>` | `label`, `shortcut` |
| `<x-lifna::settings-section>`, `<x-lifna::settings-row>` | Description left, controls right, Save in the `footer` slot saves just that group · `title`, `description`, `danger` · `label`, `description`, `for`, `stacked` |

**Notifications** ([docs/notifications.md](docs/notifications.md))

| Component | Key props |
| --- | --- |
| `<x-lifna::notification-sync>` | Tells `@lifnaio/ui/notifications` where the server is, once per page · `state`, `devices`, `test`, `worker`, `publicKey`, `registered`, `every`. With no `state` (signed out) it clears the number on the app icon |
| `<x-lifna::push-device>` | Push on this device: turn on, test, turn off, blocked, not supported, or how to install on iPhone · `app`, `device`, `registered` |
| `<x-lifna::device-list>` | Registered devices, each with Remove · `devices` `[['name', 'detail', 'current', 'icon', 'action']]`, `removeLabel` |
| `<x-lifna::preference-grid>` | One line for each kind of news, a switch for each way it arrives · `columns`, `rows` `[['label', 'description', 'fields' => [column => ['name', 'checked']]]]` |
| `<x-lifna::install-steps>` | Add to Home Screen, in three steps · `app` |

**Data and infrastructure**

| Component | Key props |
| --- | --- |
| `<x-lifna::table>` | `caption` (required), `visibleCaption`, `stack` (rows become labelled blocks below 640px; give cells `data-label`, and the main cell `data-primary`) |
| `<x-lifna::stats>` | One strip of headline figures · `items` `[['label', 'value', 'delta', 'trend' up/down, 'good', 'hint']]` |
| `<x-lifna::chart>` | `type` line, bar (stacked) · `series` `[['label', 'values', 'tone']]`, tones ink, accent, grey, faint, info, success, warning, danger · `labels`, `title`, `level`, `value`, `stats`, `totals`, `max`, `axis` (first, middle and last label under the plot), `missing` (what a `null` point says; null is a gap, never a zero), `empty` (said in the plot when every point is zero, such as "No errors"), `format`, `height`, `description`, `wide`. Arrow keys read it point by point; a hidden table carries the data; lines after the first are dashed |
| `<x-lifna::chart-panel>` | Joins charts into one bordered panel · `title`, `subtitle`, `icon`, `columns` · `actions`, `footer` slots |
| `<x-lifna::health-summary>` | Compact health list, attention first · `items` `[['name', 'icon', 'status', 'state', 'detail', 'note', 'href']]`, `title`, `attention` (statuses that count), `healthyLabel`, `attentionLabel` (`:count`), `reviewLabel`, `level` |
| `<x-lifna::entity-card>` | One owned thing as a card that opens it; the title link covers the card · `title`, `href`, `id`, `meta`, `description`, `initials`, `icon`, `level`, `linkHint`, `attentionTone` · slots `media`, `facts` (dt/dd pairs), default (extra sections), `attention` (what needs the person, with its action) |
| `<x-lifna::resource-tree>` | Any three-level inventory (groups → items → children, plus resources the children share), with status and usage bars · `groups` (see the component's header), `level`, `warnAt`, `dangerAt`. Every list label comes from the data |
| `<x-lifna::usage-meter>` | `role="meter"` with "Near limit"/"At limit" in words · `label`, `used`, `quota`, `unit`, `decimals`, `segments` |
| `<x-lifna::progress>` | `label`, `value` (none = indeterminate), `max`, `showValue`, `tone` |
| `<x-lifna::code-block>` | `filename`, `language`, `id`, `copy`, `maxHeight` |
| `<x-lifna::log-viewer>` | `log` (text or lines), `source`, `filename`, `state` (ready, loading, streaming, empty, failed), `emptyMessage`, `failedMessage`, `maxHeight`, `maxLines`, `wrap`, `lineNumbers`, `highlight` (first-error, errors, none), `copy`, `download`, `downloadUrl`, `expandable`, `id`. JS: `lifnaLog.append(id, text)`, `lifnaLog.set(id, text, state)` |

**Feedback and overlays**

| Component | Key props |
| --- | --- |
| `<x-lifna::badge>`, `<x-lifna::status-dot>` | `tone`, `icon`, `pulse` (motion-safe) · `label` |
| `<x-lifna::alert>` | `tone`, `title`, `icon`, `live` (announce it) · `actions` slot. Says its tone in words for screen readers |
| `<x-lifna::toast>`, `<x-lifna::toast-region>` | `tone`, `icon`, `autoDismissMs` (pauses on hover and focus), `dismissible` · region `label` |
| `<x-lifna::dialog>` | Native modal `<dialog>`: focus moves in, Tab wraps, Escape closes, focus returns · `id`, `title`, `description`, `size`, `drawer` · `footer` slot. Open with `data-lifna-open="id"` or `lifnaOpenDialog(id)` |
| `<x-lifna::confirm-modal>` | `alertdialog` that starts on Cancel · `id`, `action`, `method`, `title`, `message`, `confirmLabel`, `confirmTone` · `extra`, `form` slots. Open with `openConfirmModal(id)` |
| `<x-lifna::tooltip>` | Wrap one focusable element · `text`, `side`. Shows on hover and focus, Escape hides it |
| `<x-lifna::empty-state>`, `<x-lifna::skeleton>` | `icon`, `title`, `description`, `level` · `action` slot · skeleton `label` |
| `<x-lifna::card>` | `title`, `subtitle`, `level`, `padding`, `tone` · `actions` slot. Only for real objects |

**Work and conversation**

| Component | Key props |
| --- | --- |
| `<x-lifna::task-group>`, `<x-lifna::task-item>` | Collapsible group · `title`, `count`, `open` · item `href`, `title`, `status`, `state`, `states` (add or rename states: `['key' => ['label', 'tone']]`), `meta`, `time`, `active`, `unread` |
| `<x-lifna::message>` | `author`, `role` person, assistant, system, `time`, `initials`, `icon` · `avatar` slot for any image or brand mark |
| `<x-lifna::timeline>`, `<x-lifna::timeline-item>` | Ordered steps · `label` · `title`, `status` done, current, pending, failed, warning, skipped, `label` (spoken status), `time`, `last` |
| `<x-lifna::approval-panel>` | Shows a decision the app supplies; owns no approval logic · `title`, `status` pending, approved, changes, stale or your own via `states`, `by`, `subject`, `subjectLabel`, `description`, `level` · `actions` slot |
| `<x-lifna::side-panel>` | Contextual panel · `title`, `id` |
| `<x-lifna::theme-script>`, `<x-lifna::theme-toggle>` | Light, dark or system theme, remembered per browser, no flash, follows the OS live in system mode |

## Changing the design

A change to a shared component or token is made here first, released as a tag ([how](docs/releasing.md)), and pulled into each app by bumping the version. Don't restyle a copy inside an app.

## Development

```bash
composer install && composer test   # Blade component tests (Pest + Testbench)
npm install && npm test             # tokens: every contrast pairing, token roles, no raw palette classes
npm run build:showcase              # showcase/dist/index.html, one self-contained file
npm run test:browser                # axe-core, keyboard, focus, layout and visual regression on the showcase
npm run screenshots                 # docs/screenshots, used by the README and docs/guide.md
```

Browser tests use Playwright's Chromium (`npx playwright install chromium` once). Visual baselines live in `tests/browser/__screenshots__`; after an intended visual change, review the diff and run `npx playwright test visual --update-snapshots`.
