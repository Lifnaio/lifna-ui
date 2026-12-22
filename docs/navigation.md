# Navigation and app shells

lifna-ui gives every Lifna product the same parts for moving around an app: a shell, a header, sidebars, a top nav, tabs, breadcrumbs, switchers, a command palette and a phone drawer. It does not decide which of them a product uses, what its routes are, or who may see what. Those stay in the app.

## The three layouts

The shell has no layout mode. Its layout comes from the slots you fill:

| Layout | Fill | Fits |
| --- | --- | --- |
| Top navigation | `header` with an `<x-lifna::top-nav>` | Few top-level areas, wide content, work inside one object at a time (its sections become tabs) |
| Sidebar | `sidebar` with an `<x-lifna::app-sidebar>`, plus a `mobile-only` header for phones | Many destinations, or a list you switch between all day. Persistent when the list is the work, collapsible when it is only a way around |
| Hybrid | Both | Global areas on top, a contextual sidebar for the area you are in: settings, administration, a task list |

A product can use different layouts in different areas (Cloud's settings can be hybrid while the rest is top navigation) because each page picks its own slots.

The showcase has full-page previews of each: Cloud A (top navigation), Cloud B (collapsible sidebar), Settings (hybrid), Pilot A (persistent task sidebar) and Pilot B (hybrid with a collapsible task list), plus a master-detail preview with a context panel. They are alternatives for review, not final decisions for either product.

## Components

| Component | What it does | Key props and slots |
| --- | --- | --- |
| `<x-lifna::app-shell>` | Skip link, a `<main>` landmark, and the header, sidebar and aside slots | `mainId` (default `main`), `skipLabel` · `header`, `sidebar`, `aside` slots |
| `<x-lifna::app-header>` | The sticky top bar | `mobileOnly` · `start`, default and `end` slots |
| `<x-lifna::top-nav>` | Horizontal navigation in the header; the same element is the phone drawer | `id`, `label` · `drawerFooter` slot |
| `<x-lifna::app-sidebar>` | A sidebar with a labelled `<nav>`: persistent, collapsible to an icon rail, and a drawer on phones | `id`, `label`, `title`, `width` sm/md/lg, `collapsible`, `collapsed`, `persist`, `mobile` drawer/inline/hidden · `header`, `footer` slots |
| `<x-lifna::nav-toggle>` | Opens a drawer, or collapses a sidebar | `for`, `action` drawer/collapse, `label`; text in the slot makes a labelled button |
| `<x-lifna::nav-item>`, `<x-lifna::nav-section>` | Links with the accent rail, grouped under a heading. The same items work in a sidebar, a top nav and a drawer | `href`, `icon`, `active`, `count`, `countLabel` |
| `<x-lifna::breadcrumbs>` | An ordered trail; a crumb with `items` becomes a switcher. `page-header` uses it | `items` |
| `<x-lifna::workspace-switcher>` | Which team, organisation, project or repository you are in | `current`, `workspaces` (name, href, description, current), `kind`, `variant` field/inline, `groupLabel`, `width`, `loading` · `header` slot, default slot for actions such as Create a team. Composes dropdown, so it flips and scrolls like any menu |
| `<x-lifna::product-switcher>` | Moves between products; Lifna's own apps use `<x-lifna-brand::product-switcher>` | `items` (name, href, icon or symbol, description, current), `wordmark`, `switchLabel` |
| `<x-lifna::field-trigger>` | The shared look of the switcher and the search box: 36px high (44px in a phone drawer), one neutral border, no shadow, the same hover, focus and open states. Use it for any other control in that stack rather than styling a button | `muted` · `leading`, `trailing`, `after` slots |
| `<x-lifna::command-trigger>`, `<x-lifna::command-palette>` | ⌘K or Ctrl+K search and jump | `for`, `variant` field/icon · `items` |
| `<x-lifna::tabs>`, `<x-lifna::tab>` | Sections of one object | `label` · `href`, `active`, `count` |
| `<x-lifna::split-view>` | Master-detail: a list beside the open item; one pane at a time below 64em, chosen by the app | `listLabel`, `listWidth`, `detail`, `backHref`, `backLabel` · `list`, `empty` slots |
| `<x-lifna::side-panel>` | A contextual panel with any content; with `drawer` it is a sticky column from 64em and a right-hand drawer below | `title`, `id`, `drawer`, `width` · `actions` slot |

## What stays in the app

- **Routes and structure.** Pass `href` and `active` from your router: `:active="request()->routeIs('environments.*')"`. Build the list of items in the app (a view composer or a navigation class) so lifna-ui never needs to know a product's areas.
- **Permissions.** Leave out items the user can't use before rendering them. The command palette and switchers only show what you pass.
- **The collapse preference, if it should follow the user.** `persist="cloud.sidebar"` remembers it per browser. To keep it on the account instead, pass `:collapsed="$user->prefers_collapsed_sidebar"` and save changes from the `lifna:sidebar` event, whose `detail` is `{ id, collapsed }`.

## Your own markup inside a sidebar

The shared components already adapt to a collapsed rail. For anything else:

- `data-sidebar-label`: visually hidden when collapsed, kept for screen readers, and shown as the tooltip of the link or button it is in.
- `data-sidebar-hide`: dropped when collapsed (counts, secondary text, controls that don't fit).

## Behaviour

All of this lives in `<x-lifna::behaviours>`, which the components include once per page, with the app's CSP nonce.

- **Drawer** (below 64em): the toggle has `aria-expanded` and `aria-controls`. Opening moves focus to the current item (or the first), makes the rest of the page `inert`, locks scrolling and wraps Tab inside. Escape, the close button and the backdrop close it and return focus to the toggle. Following a link closes it. Widening past 64em closes it. Inside a drawer every button and link block is at least 44px tall, so it works by touch, while the same items stay compact in a desktop sidebar.
- **Collapse** (64em and up): the toggle's name flips between Collapse and Expand sidebar and its `aria-expanded` follows. Labels become tooltips on hover and keyboard focus, which stay while hovered and close with Escape (WCAG 1.4.13).
- **Livewire and other re-renders:** a morph that drops the drawer's `data-open`, removes or replaces the drawer, or re-renders the page behind it is reconciled on the next DOM change. A drawer that is gone or closed releases the page: scroll unlocks, the backdrop and every `inert` it set are removed, and focus moves to the toggle (or `main`) when it was inside. A drawer that is still open gets its backdrop and `inert` siblings back. A morph that resets a sidebar's `data-collapsed` gets the browser's remembered choice put back. Nothing needs `wire:ignore`. `tests/browser/livewire.spec.mjs` drives this with Alpine's morph, which Livewire 3 uses.
- **Current page:** the active nav item, tab and last breadcrumb carry `aria-current="page"`. The accent rail marks where you are in the app; tabs underline in ink.
- `window.lifnaOpenDrawer(id)`, `window.lifnaCloseDrawer(id, restoreFocus)` and `window.lifnaSetSidebar(id, collapsed)` are there for apps that need them.

## Adding a product

A new product needs no change here: choose a layout per area, fill the slots, and pass its own items, including its own entry in the product switcher. All of these components live in `resources/views/components/layouts/` and know nothing about any particular product.
