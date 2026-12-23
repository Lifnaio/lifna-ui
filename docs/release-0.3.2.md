# Release notes: v0.3.2

v0.3.2 makes the controls at the top of a sidebar match (the team, site or project switcher and the search box), shows GitLab's logo and fixes the log viewer on narrow screens. Nothing is removed or renamed.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.3.2"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.3.2"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild the CSS. Remove any product styles that set the border, height or shadow of these controls.

## Added

- **`<x-lifna::field-trigger>`**: a button that opens something and sits in a stack with others like it. `workspace-switcher` (field variant) and `command-trigger` (field variant) are now built on it.

## Changed

- **Same box**: both are 36px high on desktop and 44px in a phone drawer, with one `line-strong` border, the surface background, the same corner radius and padding, and no shadow. The search box was 32px high with a much darker border.
- **Same alignment**: the initials and the search icon share a 20px slot, so the text beside them starts at the same place, and the arrow and the shortcut end at the same edge.
- **Same states**: hover darkens the border, open adds the subtle background, and focus keeps the shared outline.
- **Search buttons say when the palette is open**: `aria-expanded` follows it, whether it was opened by the button or by the keyboard shortcut.
- **`brand-logo`** draws GitLab's own logo instead of the letters GL. GitLab's terms say such requests will generally be refused, so this is Lifna's decision and not a permission: read "GitLab" in [Brand logos](brand-logos.md) before releasing.
- **`log-viewer`** wraps its header buttons on narrow screens, so Download is no longer cut off at 320px. An app that added its own rule for this can drop it.

Lifna Cloud, before and after:

![Sidebar controls before and after, light](screenshots/release-0.3.2/sidebar-desktop-light.png)
