# lifna-ui

Lifna's design system: design tokens, a Tailwind 3 preset, and Blade components. Lifna is the first app to use it.

| Part | Package | Path |
| --- | --- | --- |
| Tokens (single source of truth) | npm `@lifnaio/ui` | `tokens/tokens.json` |
| CSS variables (`--lifna-*`) | npm | `css/tokens.css` (generated), `css/lifna-ui.css` |
| Tailwind preset | npm | `tailwind/preset.cjs` |
| Blade components (`<x-lifna::…>`) | Composer `lifnaio/lifna-ui` (rendering), npm (Tailwind scanning) | `resources/views/components` |

## Install in a Laravel app

```bash
composer config repositories.lifna-ui vcs https://github.com/Lifnaio/lifna-ui
composer require lifnaio/lifna-ui:^0.2
npm install --save-dev github:Lifnaio/lifna-ui#v0.2.0
```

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

Bundle the fonts instead of loading them from a CDN (`npm i @fontsource-variable/inter @fontsource-variable/jetbrains-mono`, then import both in `app.js`). Icons are Lucide names through Iconify (`<iconify-icon icon="lucide:plus">`).

## Identity

Lifna's look is **ink and signal**: a monochrome product where colour always means something. `docs/identity.md` has the full rules; in short:

- Eight neutrals carry the interface. Primary actions are ink (`bg-fg text-fg-inverse`), not colour.
- Lifna violet (`accent`) marks focus, the current place (the nav rail), selection and work in progress. Status colours appear only for status.
- Inter for people, JetBrains Mono (`font-mono`) for machine facts: commits, hosts, regions, durations and metrics.
- Hairlines separate; shadows are kept for what floats. 6px controls, 10px panels.

Open the showcase to see it all, in both themes: `npm run build:showcase` (needs `composer install`), then open `showcase/dist/index.html`.

## Tokens and themes

Change `tokens/tokens.json`, then run `npm run build:tokens` to regenerate `css/tokens.css`. Every theme colour is a CSS variable, so the same class works in light and dark. The theme follows `data-theme="light|dark"` on `<html>` (set by `<x-lifna::theme-script>`), falling back to the OS setting. Use `dark:` only for the rare case a token can't cover.

| Tailwind | Use |
| --- | --- |
| `bg-canvas`, `bg-surface`, `bg-subtle` | Page, panels, hover and sunken areas |
| `border-line` (default border), `border-line-strong` | Hairlines; control borders |
| `text-fg`, `text-fg-muted`, `text-fg-subtle`, `text-fg-inverse` | Primary, secondary and meta text; text on ink |
| `accent`, `success`, `warning`, `danger`, `info` | Each has `DEFAULT` (solid), `-fg` (text), `-soft` (tint) and `-line` (border) |
| `rounded-control` 6px, `rounded-card` 10px | Controls; panels |
| `shadow-surface`, `shadow-overlay` | Panels; menus, toasts, dialogs |
| `font-mono`, `text-2xs` (11px) | Machine facts; group labels and meta |

The v0.1 names still work: `primary` is the accent, `muted` is `fg-muted`, `purple-*` is unchanged.

## Components

| Component | Key props |
| --- | --- |
| `<x-lifna::button>` | `variant` primary (ink), secondary, ghost, accent, danger, warning · `size` sm, md, lg · `icon`, `iconRight`, `href`, `loading`, `type` |
| `<x-lifna::badge>` | `tone` neutral, success, warning, danger, info, accent (`purple` alias) · `icon`, `pulse` |
| `<x-lifna::card>` | `title`, `subtitle`, `padding`, `tone` default, accent, warning, danger, success · `actions` slot. Use only for real objects; prefer hairlines for grouping |
| `<x-lifna::status-dot>` | `tone` neutral, success, warning, danger, running, info, pending (hollow ring) · `size`, `pulse`, `label` |
| `<x-lifna::page-header>` | `title`, `subtitle`, `icon`, `breadcrumbs` (with optional dropdown `items`) · `meta`, `actions` slots |
| `<x-lifna::tabs>`, `<x-lifna::tab>` | Section tabs underlined in ink · `href`, `active`, `icon`, `count` |
| `<x-lifna::nav-section>`, `<x-lifna::nav-item>` | Sidebar navigation; the active item gets the accent rail · `title` · `href`, `icon`, `active`, `count`, `shortcut` |
| `<x-lifna::logo>` | `wordmark`, `size` sm, md, lg, `product` (e.g. Pilot) |
| `<x-lifna::settings-section>`, `<x-lifna::settings-row>` | Description left, controls right, Save in the `footer` slot saves just that group · `title`, `description`, `danger` · `label`, `description`, `for`, `stacked` |
| `<x-lifna::toggle>`, `<x-lifna::select>`, `<x-lifna::textarea>` | Form controls matching `input` · `label` · `invalid` · `invalid`, `mono` |
| `<x-lifna::label>`, `<x-lifna::input>`, `<x-lifna::field-error>` | `for` · `invalid` · `messages` |
| `<x-lifna::stats>` | One strip of headline figures · `items` `[['label', 'value', 'delta', 'trend' up/down, 'good', 'hint']]` |
| `<x-lifna::topology>` | Infrastructure as tiers left to right · `tiers` `[['label', 'nodes' => [['name', 'icon', 'meta', 'status', 'href']]]]` |
| `<x-lifna::chart>` | `type` line, bar (stacked) · `series` `[['label', 'values', 'tone']]` with tones ink, accent, grey, faint, info, success, warning, danger (v0.1 names still map) · `labels`, `title`, `value`, `stats`, `totals`, `max`, `format`, `height`, `description`, `wide`. Plain SVG |
| `<x-lifna::chart-panel>` | Joins charts into one bordered panel · `title`, `subtitle`, `icon`, `columns` 1, 2, 3 · `actions`, `footer` slots |
| `<x-lifna::usage-meter>` | `label`, `used`, `quota`, `unit`, `decimals`, `segments` |
| `<x-lifna::empty-state>` | `icon`, `title`, `description` · `action` slot |
| `<x-lifna::skeleton>` | Loading placeholder sized with classes · `label` |
| `<x-lifna::alert>` | `tone` warning, danger, success, info, neutral · `title`, `icon` · `actions` slot |
| `<x-lifna::toast>` | `tone` success, error, warning, info · `icon`, `autoDismissMs`, `dismissible` |
| `<x-lifna::confirm-modal>` | `id`, `action`, `method`, `title`, `message`, `confirmLabel`, `confirmTone` · `extra`, `form` slots. Open with `openConfirmModal(id)` |
| `<x-lifna::theme-script>`, `<x-lifna::theme-toggle>` | Light, dark or system theme, remembered per browser |
| `<x-lifna::kbd>` | Keyboard shortcut |

## Changing the design

A change to a shared component or token is made here first, released as a tag, and pulled into each app by bumping the version. Don't restyle a copy inside an app.

## Development

```bash
composer install && composer test   # Blade component tests (Pest + Testbench)
npm install && npm test             # token and preset tests
```
