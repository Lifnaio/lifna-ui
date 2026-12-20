# Conversation components

Three components for screens where a person and a system talk to each other: `composer` to write a message, `activity-summary` to fold finished work to one line, and `steps` to show a short fixed sequence. They are generic: every label, action and piece of data comes from the app, and nothing in them knows about a product.

They arrived in v0.3.0. The showcase has a live example of each under Patterns (Composer, Composer states, Activity summary) and Components (Steps), and the generated API reference lists every property with its default.

| | Light | Dark |
| --- | --- | --- |
| Composer | ![Composer, light](screenshots/composer-light.png) | ![Composer, dark](screenshots/composer-dark.png) |
| Composer states | ![Composer states, light](screenshots/composer-states-light.png) | ![Composer states, dark](screenshots/composer-states-dark.png) |
| Activity summary and steps on a phone | ![Activity summary on a phone, light](screenshots/activity-summary-phone-light.png) | ![Steps on a phone, dark](screenshots/steps-phone-dark.png) |

Desktop and phone screenshots of all four examples, in both themes, are in `docs/screenshots/` (`composer`, `composer-states`, `activity-summary` and `steps`, each with a `-phone` variant).

## Composer

```blade
<x-lifna::composer :action="route('messages.store', $thread)" label="Reply to Jordan" placeholder="Write a reply…"
    hint="Ctrl+Enter to send" :error="$errors->first('body')" :focus="$errors->has('body')" :busy="$thread->replying">
    <x-slot:attachments>…chips for files already chosen…</x-slot:attachments>
    <x-slot:tools>…an attach button, a select…</x-slot:tools>
    <x-slot:actions>…a secondary submit, such as Save draft…</x-slot:actions>
    <x-slot:stop><x-lifna::button variant="secondary" size="sm" icon="lucide:square" formaction="{{ route('replies.stop', $thread) }}">Stop</x-lifna::button></x-slot:stop>
</x-lifna::composer>
```

It renders one `<form>`. Extra attributes go on the form, so `enctype="multipart/form-data"`, `wire:submit` or a `data-` hook work as usual.

### Properties

| Property | Default | What it does |
| --- | --- | --- |
| `action` | required | Where the form is sent. |
| `method` | `POST` | `GET` sends without a CSRF token; `PUT`, `PATCH` and `DELETE` are spoofed. |
| `id` | `composer`, then `composer-2`, `composer-3`… | The form's id. The text box is `{id}-{name}`, the hint `{id}-hint`, the error `{id}-error`. Leave it out and each composer on the page gets the next number; pass one when other markup needs to point at it. |
| `name` | `body` | The text box's field name. |
| `label` | `Message` | The text box's accessible name. The placeholder is not a label. |
| `placeholder` | `Write a message…` | |
| `value` | empty | Text to start with, such as `old('body')`. |
| `submit`, `submitIcon` | `Send`, `lucide:arrow-up` | The send button's words and icon. |
| `maxlength` | none | |
| `hint` | none | One quiet line in the bar. Shown from the `lg` breakpoint, always read as the text box's description. |
| `error` | none | A message under the text. Marks the box invalid and is announced. |
| `disabled` | `false` | Nothing can be typed or sent, for example in a closed conversation. |
| `busy` | `false` | A reply is on its way. See States. |
| `busyLabel` | `a reply is on its way` | Added to Send's name for assistive technology while busy with no `stop` slot. |
| `focus` | `false` | Puts the caret in the text box when the page loads. Use it when the page comes back with an error. |

### Slots

| Slot | Where | Use it for |
| --- | --- | --- |
| `attachments` | Under the text, above the bar | Chips for chosen files. Hidden while empty. |
| `tools` | Left of the bar | An attach button, a select, toggles. They wrap on to more rows on a narrow screen. |
| `actions` | Right of the bar, before Send | A second submit button. |
| `stop` | In place of Send while `busy` | A control that stops the reply. Anything inside it may still submit the form while busy. |

### States

| State | How | What the person gets |
| --- | --- | --- |
| Idle | | Type, then Send or Ctrl+Enter (Cmd+Enter on a Mac). Enter alone is a new line, so phone keyboards behave as expected. |
| Error | `error` | The message is shown under the text, the box is `aria-invalid`, and the error is read before the hint. |
| Busy, with a stop control | `busy` and a `stop` slot | Send is replaced by the stop control. The text box stays usable so the next message can be written, but only the stop control can submit. |
| Busy, nothing to stop | `busy` | Send stays where it is, switched off, so the bar doesn't jump. |
| Sending | automatic | After a submit, further presses are ignored until the page answers. An app that sends without leaving the page (fetch, Livewire) should cancel the submit event, which leaves this state to the app, or dispatch `lifna:composer-ready` on the form when it is ready for the next message. |
| Disabled | `disabled` | The text box and Send are disabled. Say why in the placeholder or beside the composer. |

### Growing with the text

The box is one line when empty and grows to 40% of the viewport height, then scrolls.

1. Browsers with CSS `field-sizing: content` do this in CSS alone.
2. In other browsers the shared behaviours script (rendered once per page by `<x-lifna::behaviours />`, which the composer includes) sets the height from the content on every input, on resize and when a composer is added to the page.
3. With neither, the box is three lines tall and scrolls.

### Accessibility

- The text box has a real label (visually hidden), and its hint and error are tied to it with `aria-describedby`.
- The focus ring is drawn around the whole box while the caret is in the text; tools and buttons show their own ring.
- Tab order follows reading order: text, attachments, tools, actions, Send.
- `aria-busy` is set on the form while busy. Announce the reply itself from the conversation (a polite live region, or `window.lifnaAnnounce()`), not from the composer.
- Icon-only tools need a name: `<x-lifna::button icon="…" label="Attach files" />`.
- Send keeps its name in every state, so speech-input users can always say "click Send".

## Activity summary

```blade
<x-lifna::activity-summary title="Read 12 files" meta="8s" tone="success">…what was read…</x-lifna::activity-summary>
<x-lifna::activity-summary title="Could not reach the payment provider" tone="danger" status="Timed out" :open="true">…</x-lifna::activity-summary>
```

A native `<details>`: it opens with a click, Enter or Space and needs no JavaScript. Rows stack with a divider between them.

| Property | Default | What it does |
| --- | --- | --- |
| `title` | required | What happened, in a few words. Long titles wrap. |
| `meta` | none | A quiet detail after the title: a duration, a count. |
| `tone` | `neutral` | `neutral`, `success`, `warning`, `danger` or `running`. Sets the mark and the default status words. |
| `status` | by tone | The status in words: "Done", "Needs attention", "Failed", "In progress". Neutral rows have none. |
| `showStatus` | `true` for `warning` and `danger` | Whether the status words are visible. They are always there for assistive technology. |
| `icon` | none | An Iconify name to use instead of the tone's mark. |
| `open` | `false` | Start open. Use it for the row that needs attention. |

The default slot is the detail shown when the row is open.

| Tone | Mark | Words | Shown |
| --- | --- | --- | --- |
| `neutral` | Dot | none | |
| `success` | Tick | Done | To assistive technology |
| `running` | Turning circle | In progress | To assistive technology |
| `warning` | Triangle | Needs attention | Always |
| `danger` | Crossed circle | Failed | Always |

Accessibility: every tone has its own shape as well as its own colour, and every status is in the row's text, so nothing depends on colour (WCAG 1.4.1). The turning circle and the chevron stop moving under `prefers-reduced-motion`. Rows are at least 44px tall on touch screens.

## Steps

```blade
<x-lifna::steps :steps="['Order', 'Payment', 'Packing', 'Delivery']" :current="1" label="Order progress" />
<x-lifna::steps :steps="$steps" :current="2" :failed="true" />
<x-lifna::steps :steps="$steps" :current="count($steps)" />
```

| Property | Default | What it does |
| --- | --- | --- |
| `steps` | required | The labels, in order. Keep it to a handful: this is for a fixed lifecycle, not a history. |
| `current` | `0` | Index of the step under way. Pass `count($steps)` when every step is done. |
| `failed` | `false` | The current step failed and the sequence has stopped there. |
| `label` | `Progress` | What the sequence is, for the spoken summary. |
| `labels` | `true` | `false` draws the bar alone for tight spaces. The labels stay for assistive technology. |

| State | Segment | Label | Spoken |
| --- | --- | --- | --- |
| Done | Solid | Tick, muted | "Order (done)" |
| Current | Taller, accent | Bold | "Payment (current)", `aria-current="step"` |
| Failed | Taller, dashed | Cross, bold, danger | "Packing (failed)", `aria-current="step"` |
| Upcoming | Outline | Muted | "Delivery" |

The list's accessible name gives the position in one sentence: "Order progress. Step 2 of 4: Payment", "Step 3 of 4 failed: Packing" or "All 4 steps done". Labels wrap in full, and a long single word breaks, so nothing is cut short. There is no animation.

## How they are tested

- `tests/Feature/ConversationComponentsTest.php` checks the rendered markup of every state.
- `tests/browser/conversation.spec.mjs` runs in Chromium, Firefox and WebKit: growing and shrinking (and the fallback with `field-sizing` switched off), Enter and Ctrl+Enter, busy and stop, sending once, errors, disabled, unique ids, attaching and removing files, tab order and focus marks, 320px and 390px widths, large text, touch, reduced motion, every state of the summary and the steps, and axe in both themes at desktop and phone width.
- `tests/browser/visual.spec.mjs` compares each example with an approved screenshot at 1280px and 390px in both themes.
- `tests/browser/voiceover.spec.mjs` records what VoiceOver says for a composer error, a failed activity and the steps, on macOS in CI.
