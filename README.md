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

In the layout `<head>`, load Inter and Iconify:

```html
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js" defer></script>
```

## Tokens

Change `tokens/tokens.json`, then run `npm run build:tokens` to regenerate `css/tokens.css`. The preset reads the JSON directly.

| Token | Value | Tailwind |
| --- | --- | --- |
| Primary | `#6d28d9`, hover `#5b21b6`, soft `#f3e8ff` | `bg-primary`, `bg-primary-hover`, `bg-primary-soft`, and `purple-700` |
| Canvas | `#fafafa` | `bg-canvas` |
| Surface | `#ffffff` | `bg-surface` |
| Text / muted | `#09090b` / `#71717a` | `text-muted` |
| Neutrals | `color.neutral` (zinc greys) | `slate-*`, which the preset maps to the neutral greys (`gray-*` too) |
| Radius | 10px cards, 6px controls | `rounded-card` (also `rounded-xl`), `rounded-control` (also `rounded-lg`); `rounded-2xl` is 12px |
| Shadow | `0 1px 2px rgb(0 0 0 / 4%)` | `shadow-surface` (also `shadow-sm`) |
| Font | Inter, JetBrains Mono for code | `font-sans`, `font-mono` |
| Small text | `text-sm` is 13px / 20px | `text-sm` |

## Components

| Component | Key props |
| --- | --- |
| `<x-lifna::button>` | `variant` primary, secondary, ghost, danger, warning · `size` sm, md, lg · `icon`, `iconRight`, `href`, `loading`, `type` |
| `<x-lifna::badge>` | `tone` neutral, success, warning, danger, info, purple · `icon`, `pulse` |
| `<x-lifna::card>` | `title`, `subtitle`, `padding`, `tone` default, accent, warning, danger, success · `actions` slot |
| `<x-lifna::status-dot>` | `tone` neutral, success, warning, danger, running, info, purple · `size`, `pulse` |
| `<x-lifna::page-header>` | `title`, `subtitle`, `icon`, `breadcrumbs` (with optional dropdown `items`) · `meta`, `actions` slots |
| `<x-lifna::empty-state>` | `icon`, `title`, `description` · `action` slot |
| `<x-lifna::alert>` | `tone` warning, danger, success, info, neutral · `title`, `icon` · `actions` slot |
| `<x-lifna::toast>` | `tone` success, error, warning, info · `icon`, `autoDismissMs`, `dismissible` |
| `<x-lifna::confirm-modal>` | `id`, `action`, `method`, `title`, `message`, `confirmLabel`, `confirmTone` · `extra`, `form` slots. Open with `openConfirmModal(id)` |
| `<x-lifna::chart>` | `type` line, bar (stacked) · `series` `[['label', 'values', 'tone']]` with tones purple, blue, emerald, sky, amber, red, slate, dark · `labels`, `title`, `value`, `stats` `[['label', 'value']]`, `totals`, `max`, `format` closure, `height`, `description`, `wide` (spans a panel's full width). Plain SVG, no chart library |
| `<x-lifna::chart-panel>` | Joins charts into one bordered card with dividers · `title`, `subtitle`, `icon`, `columns` 1, 2, 3 · `actions`, `footer` slots. |
| `<x-lifna::usage-meter>` | `label`, `used`, `quota`, `unit`, `decimals`, `segments` |
| `<x-lifna::label>`, `<x-lifna::input>`, `<x-lifna::field-error>` | `for` · `invalid` · `messages` |

Icons are Lucide names through Iconify: `icon="lucide:plus"`.

## Changing the design

A change to a shared component or token is made here first, released as a tag, and pulled into each app by bumping the version. Don't restyle a copy inside an app.

## Development

```bash
composer install && composer test   # Blade component tests (Pest + Testbench)
npm install && npm test             # token and preset tests
```
