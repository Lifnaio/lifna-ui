# Release notes: v0.3.0

v0.3.0 adds three components for conversations and one rule for cards. Nothing is removed or renamed, and every existing component keeps its properties, so an app on v0.2.1 upgrades by changing the version in two places and rebuilding its CSS.

## Upgrade

`composer.json`:

```json
"lifnaio/lifna-ui": "0.3.0"
```

`package.json`:

```json
"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.3.0"
```

Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild. Both resolve the same commit: Composer reads the `v0.3.0` git tag, npm installs the same tag from GitHub, and `package.json` in that commit says `0.3.0`. Check with `composer show lifnaio/lifna-ui | grep versions` and `npm ls @lifnaio/ui`.

## New

- **`composer`** (pattern): one box for writing a message. The text grows as you type, attachments, tools and Send sit inside the same border, Ctrl+Enter sends, and a message can't be sent twice. See [conversation.md](conversation.md#composer).
- **`activity-summary`** (pattern): finished work folded to one line that opens for the detail. Each status has its own mark and words. See [conversation.md](conversation.md#activity-summary).
- **`steps`** (primitive): a short fixed sequence as segments, with done, current, failed and upcoming states. See [conversation.md](conversation.md#steps).
- **Shared behaviours** now also size a composer in browsers without CSS `field-sizing`, send it with Ctrl+Enter or Cmd+Enter, and ignore a second submit while one is on its way. They act only on `data-lifna-composer` forms.
- **Guide**: "Cards stay neutral". A card keeps the standard border and background; status goes on a badge, dot, icon or alert inside it. `card` and `approval-panel` still accept `tone`, so nothing changes for apps that use it.

## Changed

- **Hover styles apply only where a pointer can hover.** The Tailwind preset sets `future.hoverOnlyWhenSupported`, so `hover:` utilities are wrapped in `@media (hover: hover)`. On touch screens a tapped button no longer keeps its hover colour. This applies to an app's own `hover:` classes too, because the preset configures the app's Tailwind build. Nothing changes with a mouse. An app that relied on a tap leaving the hover style in place (a hover-only menu, say) should give that control a real open state.

## Not changed

- No component, property, slot, token or CSS variable was removed or renamed.
- The visual regression baselines for the existing pages are unchanged, apart from the Components page, which gained the Steps example.

## Releasing (for maintainers)

1. Merge the pull request once CI is green in Chromium, Firefox, WebKit and VoiceOver.
2. Tag the merge commit `v0.3.0` and push the tag. Composer needs nothing else, because it reads tags.
3. Confirm both package managers see it, in an app that has the repository configured: `composer show lifnaio/lifna-ui --all | grep 0.3.0`, then after `npm install --save-dev github:Lifnaio/lifna-ui#v0.3.0`, `npm ls @lifnaio/ui` prints `@lifnaio/ui@0.3.0`.
4. Apps then move to it in their own pull requests.
