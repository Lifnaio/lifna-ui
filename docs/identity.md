# Lifna visual identity: ink and signal

Lifna is a developer platform people trust with production. The interface should feel calm, exact and engineered: a mature tool, not a dashboard template. Every rule below exists to make the product easier to use.

## 1. Ink carries the interface

- Neutrals (`canvas`, `surface`, `subtle`, `sidebar`, `line`, `line-strong`, `line-control`, `fg-subtle`, `fg-muted`, `fg`) do almost all the work. `line` and `line-strong` only separate; `line-control` outlines things you can operate and meets 3:1.
- The primary action on a screen is ink: `<x-lifna::button>` with no variant. There is one per view, usually top right. Everything else is secondary or ghost.
- No gradients, glows, dot grids or decorative colour.

## 2. Colour is a signal, so it always means something

| Colour | Means | Never use it for |
| --- | --- | --- |
| Accent (Lifna violet) | Focus, where you are (the nav rail), selection, work in progress | Primary buttons, headings, decoration |
| Success | Healthy, live, done | "Positive" marketing emphasis |
| Warning | Needs attention soon | Highlighting |
| Danger | Failed, destructive | Required fields without an error |
| Info | A neutral notice | Links |

Status is never colour alone: pair it with a word (badges, alerts, meters) or a shape (pending is a hollow ring, warnings carry "!", later chart lines are dashed). Links are underlined.

Each tone has a role per use: `DEFAULT` for dots, rings and chart marks (3:1), `-fg` for text (4.5:1), `-soft` and `-line` for tints, and `-solid` with `-on` for filled buttons (4.5:1). Never put white on a tone by hand: use its `-on`. Hover and pressed states have their own tokens (`-solid-hover`, `-solid-active`, `-soft-active`, `ink-hover`, `ink-active`, `subtle-active`); never fade a filled control with opacity, which lets the surface through and can drop its text below 4.5:1.

## 3. Two voices of type

- **Inter** for people: labels, explanations, headings. Its alternate glyphs (`cv02 cv03 cv04 cv11`) are on by default.
- **JetBrains Mono** only for values someone copies or compares: commit hashes, branches, hosts, regions, durations, sizes and metrics. Not for labels, group headings or prose. Ligatures are off so `->` stays two characters. Numbers are tabular.
- Scale: page title 20px semibold, section heading 14px semibold, body 14px, meta 12px. Group labels are 12px medium Inter. No headings larger than 20px inside the app; page titles wrap rather than truncate.

## 4. Hairlines before boxes

- Group with spacing and 1px `line` rules first. Reach for a panel only when something is an object (a deployment, a service, a settings group with its own Save).
- Related figures share one panel divided by hairlines (`<x-lifna::stats>`, `<x-lifna::chart-panel>`), never a row of separate cards.
- Shadows: `shadow-surface` is barely there; `shadow-overlay` is for what floats (menus, toasts, dialogs).
- Radius: 6px controls, 10px panels.

## 5. Spacing and density

- A 4px grid. Controls are 32px tall from `sm` up and 40px with 16px text on phones (28px small, 40px large); nav rows are at least 36px. Nothing you can press is under 24×24px.
- Pages are 24–32px from the edge, sections 24–32px apart. Dense data, generous structure.
- Align to one left edge per column; right-align numbers.

## 6. Navigation that knows where you are

- Sidebar: global items, then the current project's items under its name, then less-used items. The active item gets the accent rail.
- Page header: breadcrumbs (the last crumb can switch environment), title, the facts that matter in mono, then actions.
- Tabs underline in ink for sections within one object.
- Products choose their own layout per area (top navigation, sidebar or hybrid) from the same parts, so every pattern shares its tokens, type, spacing, rail, focus ring and keyboard behaviour. In a top nav the rail sits under the current item. See [navigation.md](navigation.md).

## 7. Settings

Each group is a `<x-lifna::settings-section>`: what it does on the left, controls on the right, and a footer whose Save saves exactly that group. Destructive settings go last in a `danger` section and confirm with `<x-lifna::confirm-modal>`.

## 8. Infrastructure and charts

- Infrastructure views stay plain: `<x-lifna::health-summary>` is one compact list of the things someone depends on, each with its state in words; `<x-lifna::resource-tree>` draws a nested inventory as nested lists, with usage as thin bars. The app supplies every name and label, so neither knows what a server, site or environment is.
- Charts are quiet: soft ink or grey series, rounded bars, thin lines, a max and zero on the axis with units, two faint level lines and one baseline. No vertical gridlines and no box around the plot. Colour goes to the one series that matters or to errors. Titles say the unit ("Response time, milliseconds"), totals in the legend add up to the headline, series differ by more than colour (dashes, stacking order, legend order), and every chart has a data table for screen readers and can be read point by point with the arrow keys.

## 9. States are designed, not defaulted

- **Loading:** skeletons sized like the content they replace, plus a line saying what is happening for anything over a second.
- **Empty:** say what will appear here, why it is empty, and offer the next step (`<x-lifna::empty-state>`).
- **Success:** a toast for things that happened elsewhere; inline confirmation for things on screen.
- **Error:** say what failed, where, and what to do next, with the action right there (`<x-lifna::alert>` with an `actions` slot).

## 10. Light and dark are equals

Both themes come from the same tokens, and every pairing the components use is checked in both (`npm test`). Design and review every screen in both; the showcase can render any example in light and dark side by side.

## 11. Product branding

- Each product has an icon: a violet (`brand`, #6d28d9) rounded tile with a white Lucide symbol. Layers for **Cloud**, sparkle for **Pilot**, lightning for **Energy**. The tile is 32 units with a 7-unit radius; the symbol is drawn at 80% with a 2-unit stroke.
- Beside it sits the lowercase **lifna** wordmark in Inter semibold, then the product name in the regular weight and the neutral text colour. No decorative dot, no generic L.
- Lifna's apps use `<x-lifna-brand::logo product="pilot">` (horizontal or `layout="stacked"`), `<x-lifna-brand::product-icon>` alone, and `<x-lifna-brand::product-switcher>` to move between products. They wrap the generic `<x-lifna::logo>`, `product-icon` and `product-switcher`, which take any wordmark, name and symbol and carry no Lifna branding. `tone="mono"` (ink tile that inverts with the theme) and `tone="outline"` (one colour, follows the text colour) cover print, embossing, photographs and brand-purple backgrounds. Clear space is half the tile's height; minimum tile size is 16px for favicons, 20px in interfaces, 30px for the stacked logo. `npm run build:brand` regenerates `brand/{product}.svg`, `-mono.svg` and `-32.png` (favicons) and `brand/app/{product}.svg`, `-180.png`, `-192.png`, `-512.png` (full-bleed app icons with the symbol inside the maskable safe zone) from the components.
- The Lifna company logo is a separate decision and isn't defined here.

## 12. Accessible by default

WCAG 2.2 AA is part of the identity, not a later pass. [accessibility.md](accessibility.md) lists what the components handle and what each app still has to do.
