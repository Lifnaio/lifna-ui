# Lifna visual identity: ink and signal

Lifna is a developer platform people trust with production. The interface should feel calm, exact and engineered: a mature tool, not a dashboard template. Every rule below exists to make the product easier to use.

## 1. Ink carries the interface

- Eight neutrals (`canvas`, `surface`, `subtle`, `line`, `line-strong`, `fg-subtle`, `fg-muted`, `fg`) do almost all the work.
- The primary action on a screen is ink: `<x-lifna::button>` with no variant. There is one per view, usually top right. Everything else is secondary or ghost.
- No gradients, glows or decorative colour. The one pattern allowed is the faint dot grid behind infrastructure maps, which says "this is a canvas you can explore".

## 2. Colour is a signal, so it always means something

| Colour | Means | Never use it for |
| --- | --- | --- |
| Accent (Lifna violet) | Focus, where you are (the nav rail), selection, work in progress | Primary buttons, headings, decoration |
| Success | Healthy, live, done | "Positive" marketing emphasis |
| Warning | Needs attention soon | Highlighting |
| Danger | Failed, destructive | Required fields without an error |
| Info | A neutral notice | Links |

Status is never colour alone: pair it with a word (badges) or a shape (pending is a hollow ring, running pulses).

## 3. Two voices of type

- **Inter** for people: labels, explanations, headings. Its alternate glyphs (`cv02 cv03 cv04 cv11`) are on by default.
- **JetBrains Mono** for machines: commit hashes, branches, hosts, regions, durations, sizes and every number someone might compare. Numbers are tabular.
- Scale: page title 20px semibold, section heading 14px semibold, body 14px, meta 12px, group labels 11px mono caps. No headings larger than 20px inside the app.

## 4. Hairlines before boxes

- Group with spacing and 1px `line` rules first. Reach for a panel only when something is an object (a deployment, a service, a settings group with its own Save).
- Related figures share one panel divided by hairlines (`<x-lifna::stats>`, `<x-lifna::chart-panel>`), never a row of separate cards.
- Shadows: `shadow-surface` is barely there; `shadow-overlay` is for what floats (menus, toasts, dialogs).
- Radius: 6px controls, 10px panels.

## 5. Spacing and density

- A 4px grid. Controls are 32px tall (28px small, 40px large); nav rows are 32px.
- Pages are 24–32px from the edge, sections 24–32px apart. Dense data, generous structure.
- Align to one left edge per column; right-align numbers.

## 6. Navigation that knows where you are

- Sidebar: global items, then the current project's items under its name, then less-used items. The active item gets the accent rail.
- Page header: breadcrumbs (the last crumb can switch environment), title, the facts that matter in mono, then actions.
- Tabs underline in ink for sections within one object.

## 7. Settings

Each group is a `<x-lifna::settings-section>`: what it does on the left, controls on the right, and a footer whose Save saves exactly that group. Destructive settings go last in a `danger` section and confirm with `<x-lifna::confirm-modal>`.

## 8. Infrastructure and charts

- Infrastructure reads left to right in the order a request travels (`<x-lifna::topology>`): edge, compute, data. Each node shows its name, one mono fact and a status dot.
- Charts are quiet: ink or grey series, thin lines, a max and zero on the axis, faint gridlines. Colour goes to the one series that matters or to errors (`danger`) and warnings.

## 9. States are designed, not defaulted

- **Loading:** skeletons sized like the content they replace, plus a line saying what is happening for anything over a second.
- **Empty:** say what will appear here, why it is empty, and offer the next step (`<x-lifna::empty-state>`).
- **Success:** a toast for things that happened elsewhere; inline confirmation for things on screen.
- **Error:** say what failed, where, and what to do next, with the action right there (`<x-lifna::alert>` with an `actions` slot).

## 10. Light and dark are equals

Both themes come from the same tokens and pass WCAG AA for body text (`npm test` checks it). Design and review every screen in both.

## The mark

An ink block with an L cut out and a single violet dot: the rule of the system, drawn small. Use `<x-lifna::logo>`; add `product="Pilot"` for products.
