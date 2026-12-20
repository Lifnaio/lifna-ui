# Accessibility in lifna-ui

Target: WCAG 2.2 level AA. The components handle what they can, so apps get it by default. Passing the automated checks below is not proof of compliance: it means no known failures in what the tools can see. Each app still needs its own review with real assistive technology.

Last assessed: 20 December 2026, v0.3.0 candidate (lifna-ui PR 10), for the conversation components; 19 December 2026, v0.2.0 candidate (lifna-ui PR 6), for everything else.

## What the components do for you

| Area | Built in |
| --- | --- |
| Contrast (1.4.3, 1.4.11) | Every text pairing used by a component reaches 4.5:1 and every boundary or graphic that identifies a control or a state reaches 3:1, in both themes. `npm test` computes each pairing from `tokens.json`, so a token change that breaks one fails CI. Filled buttons use `-solid` with `-on`, never white chosen by hand. Hover and pressed states have their own tokens instead of opacity, and a browser test measures every interactive element's rendered text in its default, hover, pressed and focused states |
| Not colour alone (1.4.1) | Badges, alerts, meters, timeline steps and approvals say their state in words. Links are underlined. Chart series differ by dash or stacking order as well as colour; warnings carry "!" |
| Keyboard (2.1.1, 2.1.2) | Menus follow the WAI-ARIA menu button pattern (arrows, Home/End, type-ahead, Escape, Tab closes). Disabled items are skipped and can't be activated by mouse, keyboard, script or synthetic events, even when the app has its own handler on them. A menu that is empty or only has disabled items still opens, takes focus, says so and closes from the keyboard. Dialogs and drawers are native modal `<dialog>`s: focus moves in, Tab wraps inside the top dialog, Escape closes one layer at a time, and focus returns to the opener, or to the dialog underneath, or to `<main>` if the opener is gone. If the focused element is removed from a menu or dialog, focus moves to a neighbour instead of dropping to the page. Confirmations start on Cancel. The command palette is a combobox. Charts read point by point with the arrow keys. Tooltips show on focus and Escape hides them. No traps |
| Focus visible and not obscured (2.4.7, 2.4.11) | A 2px accent ring with offset on every control, 3:1 against both themes. `scroll-margin` keeps a focused element clear of sticky headers and footers |
| Bypass blocks (2.4.1) | `<x-lifna::app-shell>` renders a "Skip to content" link to its `<main>`; `.lifna-skip-link` styles your own |
| Navigation (1.3.1, 2.4.3, 4.1.2) | Shells use `header`, labelled `nav` and `main` landmarks. Phone drawers are disclosure buttons (`aria-expanded`, `aria-controls`) that move focus in, make the rest of the page inert, wrap Tab, and return focus on Escape. A collapsed sidebar keeps every label as the accessible name and shows it as a dismissible tooltip on hover and focus |
| Names, roles, values (4.1.2) | Icon-only buttons require `label`. Toggle buttons expose `aria-pressed`, toggles are `role="switch"`, menus `menu`/`menuitem`, meters `meter`, progress `progressbar`, the current nav item and breadcrumb `aria-current` |
| Labels and errors (1.3.1, 3.3.1, 3.3.2) | `hint` and `error` on fields render the text and link it with `aria-describedby`; errors set `aria-invalid` and carry an icon and words. Required and optional are said in text |
| Structure (1.3.1, 2.4.6) | Landmarks, breadcrumbs as an ordered list, tables with captions and column headers, headings with a `level` prop so they fit any page outline |
| Status messages (4.1.3), timing (2.2.1) | Toasts are announced through live regions that already exist (polite for success, assertive for errors), which screen readers pick up more reliably than a newly inserted `role="status"`. Success toasts leave after six seconds on one timer that pauses while hovered, focused or the tab is hidden; errors stay until dismissed. Dismissing a focused toast moves focus to the next one or to `<main>` |
| Target size (2.5.8) | Everything you can press is at least 24×24px; fields are 40px tall on phones |
| Reflow and zoom (1.4.4, 1.4.10) | No sideways scrolling at 320px (400% zoom). Breakpoints are in `em`, so doubling the browser's text size steps the layout down instead of overflowing. Font sizes are in rem. Tables can turn into labelled lists on phones. Page titles wrap; actions move under the title rather than crush it |
| Text spacing (1.4.12) | Content survives the WCAG text-spacing overrides without clipping |
| Motion (2.3.3, 2.2.2) | Pulses, spinners and the indeterminate bar are `motion-safe`; `prefers-reduced-motion` turns animation and smooth scrolling off |
| Forced colours | Controls keep a transparent border so they stay outlined; status dots, the nav rail and toggles map to system colours |
| Themes | Light, dark or system, remembered per browser, applied before first paint, and following the OS live in system mode |

## What apps still have to do

- Give every page a unique `<title>`, one `<h1>`, a `<main id="main">` and a skip link to it.
- Pass a real `label` to icon-only buttons and an `id` to fields that have a hint or error.
- Write link and button text that makes sense on its own ("View logs for Production", not "Click here").
- Announce results of actions you perform without a page load (`window.lifnaAnnounce('Saved')` or a toast).
- Describe what a chart shows in its `description` when the trend matters; the data table gives the numbers, not the meaning.
- Keep content you add between components on the tokens; don't use raw palette classes.
- Test real flows with a screen reader before release.

## How it is tested

| Check | Tool | Where |
| --- | --- | --- |
| Contrast of every token pairing, token roles, no raw palette classes or px font sizes in components | Node test runner | `tests/js/tokens.test.mjs` |
| Every token pairing including hover, pressed and soft-pressed states | Node test runner | `tests/js/tokens.test.mjs` |
| Rendered markup and ARIA wiring for every component | Pest + Testbench | `tests/Feature/` (80 tests) |
| Rendered contrast of every interactive element in default, hover, pressed and focused states, both themes | Playwright (Chromium DevTools protocol) | `tests/browser/states.spec.mjs` |
| Disabled menu items (mouse, keyboard, script, app handlers), empty and all-disabled menus, nested dialogs, palette over a dialog, palette with no results, focus recovery after removal, toast timing and announcements | Playwright | `tests/browser/interaction.spec.mjs` |
| axe-core (WCAG 2.0–2.2 A/AA and best practice) on every showcase view in light and dark, at phone width, and with menus, dialogs and the palette open | Playwright + axe-core 4.14 | `tests/browser/a11y.spec.mjs` |
| Keyboard: skip link, menus, dialog focus trap and return, confirm starts on Cancel, palette, mobile drawer, chart arrows, tooltips, visible focus on every control | Playwright | `tests/browser/keyboard.spec.mjs` |
| App shells: axe on every layout preview in both themes and with its drawer open, skip link, one current page per nav, drawer focus and inert background, collapse state, tooltips and persistence, 320px reflow, 24px targets | Playwright + axe-core | `tests/browser/navigation.spec.mjs` |
| No overflow at 320, 390 and 768px; text spacing; 200% zoom; 200% browser text size; 24px targets; reduced motion; theme follow, persist and no flash | Playwright | `tests/browser/layout.spec.mjs` |
| Composer, activity summary and steps: growing text box and its fallback, keyboard sending, busy and stop, sending once, errors, disabled, unique ids, attachments, tab order and focus marks, touch, 320px and 390px, large text, reduced motion, every state, axe in both themes | Playwright + axe-core | `tests/browser/conversation.spec.mjs` |
| Visual regression of six representative pages, and of the four conversation examples at 1280px and 390px, in both themes | Playwright screenshots | `tests/browser/visual.spec.mjs` |

CI runs the axe, keyboard, layout and interaction suites in Chromium, Firefox and WebKit. The state-contrast test and visual comparison run in Chromium. A VoiceOver smoke test (`tests/browser/voiceover.spec.mjs`, Guidepup) runs on a macOS runner in a separate workflow and prints what VoiceOver said.

## Manual assessment, 18 December 2026

Done with Playwright 1.63's headless Chromium on Linux, using the showcase.

| Check | Result |
| --- | --- |
| Keyboard-only walkthrough: skip link, command palette, settings form, menu, dialog, chart, theme | Pass. Recorded in `keyboard-walkthrough.mp4` |
| Focus order follows the visual order on overview, settings, Pilot and components | Pass |
| 400% zoom (320px viewport), every view | Pass, no horizontal scrolling. Wide tables and code scroll inside their own region, which 1.4.10 allows |
| Browser text size at 200% (default font 32px) | Pass after fixes made during this review: breakpoints moved to `em`, the page header lets actions wrap, px font sizes became rem, and the Pilot composer stops being sticky on short viewports |
| Text-spacing overrides | Pass |
| Forced colours (Windows high-contrast emulation) | Pass for controls, focus, status dots and text. Chart legend swatches all become the text colour, so series are told apart by legend order, dashes and position rather than swatch |
| Reduced motion | Pass: nothing spins, pulses or slides |
| Light and dark side by side for every component | Reviewed in the showcase compare mode. No pairing below the targets |
| Long content (long project names, branches, commit messages) | Wraps without overflow in headers, tables, task lists and the pod map |

## Conversation components, 20 December 2026

Checked with Playwright 1.63 in Chromium, Firefox 155 and WebKit on Linux, using the showcase examples. See [conversation.md](conversation.md) for what each component does for accessibility.

| Check | Result |
| --- | --- |
| Keyboard: type, new line, Ctrl+Enter, tab through tools to Send, remove an attachment, stop a reply | Pass in all three browsers. Focus returns to the text box after an attachment is added or removed and after Stop |
| Focus visibility | Pass. The whole composer carries the ring while the caret is in the text; each tool, Send and each summary row show their own |
| Growing text box | Pass. CSS `field-sizing` where supported, the script elsewhere (tested with `field-sizing` switched off), three scrolling lines with neither |
| Status without colour | Pass. Each activity tone has its own mark and words; each step state has its own segment shape and label mark |
| Narrow screens (320px and 390px) | Pass, no horizontal overflow. The composer's bar wraps and a long activity title moves its status underneath |
| Large text (root font size 200% at 320px, equal to 400% zoom) | Pass for the three components, after the activity summary's words were allowed to wrap as a group |
| Touch | Pass with touch emulation: tapping focuses the text box, sends, and opens a summary. Not tried on a device |
| Reduced motion | Pass: the running mark stops turning and the chevron no longer animates |
| Contrast | Pass: axe in both themes at 1280px and 390px with every summary open |
| Screen reader | VoiceOver tests added for a composer error, a failed activity and the steps. They run on macOS in CI and have not been run anywhere else |

## Living alongside other code

The shared script (`behaviours.blade.php`) only acts on markup this package rendered: dialogs with `data-lifna-dialog`, menus with `data-lifna-menu`, items with `data-lifna-item`, and the palette with `data-lifna-command`, and composers with `data-lifna-composer`. An app's own `<dialog>`, `role="menu"` widget or third-party component is never closed, refocused, wrapped or blocked by it. A key the app has already handled (`event.preventDefault()`) is left alone, so an app that owns ⌘K wins, and `:shortcut="false"` turns the palette's shortcut off entirely. The script defines `lifnaOpenDialog`, `lifnaAnnounce` and `lifnaOverlays` (one Escape stack for dialogs, drawers and anything an app registers), and keeps the v0.1 name `openConfirmModal` only when the app hasn't defined its own. `tests/browser/interaction.spec.mjs` checks each of these.

## Not verified, and known limitations

- **Screen readers.** VoiceOver on macOS is covered by a smoke test (`tests/browser/voiceover.spec.mjs`, run by `.github/workflows/voiceover.yml` on a macOS 15 runner through Guidepup, in Playwright's WebKit). It checks the skip link, a menu button and its items ("menu pop-up button", "menu item"), a dialog's name and first field, an error toast announced without moving focus, chart points read with the arrow keys, and the command palette's field and result count. It found one real bug: the live region was created on first use, and VoiceOver ignored it, so both regions now exist from page load. The palette check needed one retry on the first passing run, so treat it as slightly timing-sensitive. The test asserts on phrases, not full output, and can't judge whether the speech is pleasant or well ordered. VoiceOver on iOS, NVDA, JAWS and TalkBack have not been tried; iOS VoiceOver can't be automated and needs a person with a device.
- **Browsers.** Every automated suite except the visual and rendered-contrast ones runs in Chromium, Firefox and WebKit in CI, and all pass. Playwright's WebKit is close to Safari but is not Safari itself, so a check in real Safari (macOS and iOS) is still worth doing before a major release. The rendered-contrast test needs Chrome DevTools Protocol and runs in Chromium only; the colours are the same tokens in every engine.
- **Touch and mobile screen readers.** Phone layouts were checked by viewport size, not on devices.
- **Voice control and switch access** have not been tried.
- **Charts** are SVG drawn with CSS fills. In forced-colours mode the bars keep their theme colours rather than system colours. The data table and keyboard reading remain the accessible route.
- **Cognitive accessibility** (plain language, consistent help) depends on each app's copy, which this package doesn't control.
- **Visual baselines** were generated on Linux. Font rendering on other systems can differ slightly, so run `npx playwright test visual` in CI (Linux) rather than on a laptop.
