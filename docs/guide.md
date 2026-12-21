# A guide to the Lifna UI

This guide shows what lifna-ui looks like and walks through building screens with it. It is the practical companion to the rules in [identity.md](identity.md) (how it should look), [navigation.md](navigation.md) (shells and navigation) and [accessibility.md](accessibility.md) (what the components handle for you). The README has the full component and prop reference.

Every screenshot here comes from the showcase and shows the theme your GitHub is set to. Both themes are in [screenshots/](screenshots/), and `npm run screenshots` regenerates them (see [Updating the screenshots](#updating-the-screenshots)).

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="screenshots/overview-dark.png">
  <img alt="An environment overview: sidebar navigation, page header with breadcrumbs, status and a Deploy button, tabs, a strip of headline figures and a panel of traffic charts" src="screenshots/overview-light.png">
</picture>

## 1. The look in one minute

Lifna's look is **ink and signal**. Read the screenshot above with these rules in mind:

- **Ink carries the interface.** Neutrals do almost all the work. The one primary action on a screen (Deploy) is an ink button, not a coloured one.
- **Colour is a signal.** Violet marks focus, where you are (the rail beside "Project overview") and work in progress. Green, amber and red appear only for status, and always with a word ("Healthy").
- **Two voices of type.** Inter for people; JetBrains Mono only for values someone copies or compares (`main`, the host, `8.14M`, `174 ms`).
- **Hairlines before boxes.** The four headline figures share one panel divided by hairlines instead of four cards. Panels are for real objects.
- **Light and dark are equals.** Every screen is designed and tested in both.

## 2. A tour of the screens

The showcase holds example screens built only from lifna-ui components. They show how the parts combine; none of their content lives in the package.

| | |
| --- | --- |
| **Servers.** A health summary (attention first, every state in words) and a resource tree with usage bars. | <picture><source media="(prefers-color-scheme: dark)" srcset="screenshots/servers-dark.png"><img alt="Servers screen with a health summary and a nested resource tree" src="screenshots/servers-light.png"></picture> |
| **Settings.** Each group explains itself on the left, holds its controls on the right, and saves on its own. Destructive settings go last. | <picture><source media="(prefers-color-scheme: dark)" srcset="screenshots/project-settings-dark.png"><img alt="Project settings with General and Build and deploy sections" src="screenshots/project-settings-light.png"></picture> |
| **Task workspace.** Task lists, a conversation, a code block and an approval panel that belongs to one revision. | <picture><source media="(prefers-color-scheme: dark)" srcset="screenshots/pilot-dark.png"><img alt="Task workspace with a grouped task list, a conversation and an approval panel" src="screenshots/pilot-light.png"></picture> |
| **On a phone.** The sidebar becomes a drawer, secondary actions fold into a menu so the primary stays in reach, and figures stack. | <picture><source media="(prefers-color-scheme: dark)" srcset="screenshots/overview-phone-dark.png"><img alt="The environment overview on a 390px phone" src="screenshots/overview-phone-light.png" width="260"></picture> |

## 3. Choose a layout

The shell has no layout mode: the slots you fill decide it, and each area of a product can choose its own. Pick by how people move around that area.

| Layout | Use it when | Preview |
| --- | --- | --- |
| **Top navigation**: fill `header` with a `top-nav` | Few top-level areas, wide content, work inside one object at a time (its sections become tabs) | <picture><source media="(prefers-color-scheme: dark)" srcset="screenshots/layout-top-nav-dark.png"><img alt="Top navigation layout" src="screenshots/layout-top-nav-light.png"></picture> |
| **Sidebar**: fill `sidebar` with an `app-sidebar` | Many destinations. It collapses to an icon rail when it is only a way around | <picture><source media="(prefers-color-scheme: dark)" srcset="screenshots/layout-sidebar-dark.png"><img alt="Collapsible sidebar layout" src="screenshots/layout-sidebar-light.png"></picture> |
| **Persistent sidebar** | The list is the work, such as tasks you switch between all day | <picture><source media="(prefers-color-scheme: dark)" srcset="screenshots/layout-task-sidebar-dark.png"><img alt="Persistent task sidebar layout" src="screenshots/layout-task-sidebar-light.png"></picture> |
| **Hybrid**: fill both | Global areas on top, a contextual sidebar for the area you are in: settings, administration | <picture><source media="(prefers-color-scheme: dark)" srcset="screenshots/layout-hybrid-dark.png"><img alt="Hybrid layout with top navigation and a settings sidebar" src="screenshots/layout-hybrid-light.png"></picture> |
| **Master-detail**: `split-view` inside any shell | A list beside the open item, one pane at a time on phones | <picture><source media="(prefers-color-scheme: dark)" srcset="screenshots/layout-master-detail-dark.png"><img alt="Master-detail layout with a list, the open item and a context panel" src="screenshots/layout-master-detail-light.png"></picture> |

These previews are alternatives for review, not decisions for any product. Routes, permissions and the list of items always come from the app: lifna-ui never knows a product's structure.

A hybrid shell, with the app passing its own items:

```blade
<x-lifna::app-shell>
    <x-slot:header>
        <x-lifna::app-header>
            <x-slot:start>
                <x-lifna::nav-toggle for="top-nav" />
                <x-lifna::logo wordmark="acme" />
            </x-slot:start>
            <x-lifna::top-nav id="top-nav">
                @foreach ($areas as $area)
                    <x-lifna::nav-item :href="$area->url" :icon="$area->icon" :active="$area->current">{{ $area->name }}</x-lifna::nav-item>
                @endforeach
            </x-lifna::top-nav>
            <x-slot:end>
                <x-lifna::command-trigger variant="icon" />
            </x-slot:end>
        </x-lifna::app-header>
    </x-slot:header>
    <x-slot:sidebar>
        <x-lifna::app-sidebar id="settings-nav" label="Settings" title="Team settings" width="sm">
            <x-lifna::nav-section title="Team">
                <x-lifna::nav-item href="{{ route('settings.general') }}" icon="lucide:sliders-horizontal" :active="request()->routeIs('settings.general')">General</x-lifna::nav-item>
            </x-lifna::nav-section>
        </x-lifna::app-sidebar>
    </x-slot:sidebar>

    {{-- The page --}}
</x-lifna::app-shell>
```

## 4. Build a page

Most pages follow the same order from the top: page header, tabs if the object has sections, then content grouped by hairlines and spacing.

```blade
<div class="mx-auto max-w-6xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="{{ $environment->name }}" :breadcrumbs="[
        ['label' => $team->name, 'url' => route('teams.show', $team)],
        ['label' => 'Projects', 'url' => route('projects.index')],
        ['label' => $environment->label],
    ]">
        <x-slot:meta>
            <span class="flex items-center gap-1.5"><x-lifna::status-dot tone="success" label="Healthy" />Healthy</span>
            <span class="font-mono text-xs">{{ $environment->branch }}</span>
        </x-slot:meta>
        <x-slot:actions>
            <x-lifna::button variant="secondary" icon="lucide:archive">Back up</x-lifna::button>
            <x-lifna::button icon="lucide:rocket">Deploy</x-lifna::button>
        </x-slot:actions>
    </x-lifna::page-header>

    <x-lifna::tabs label="Environment" class="mb-6">
        <x-lifna::tab href="#" :active="true">Overview</x-lifna::tab>
        <x-lifna::tab href="#" count="148" countLabel="148 deployments">Deployments</x-lifna::tab>
    </x-lifna::tabs>

    <x-lifna::stats :items="[
        ['label' => 'Requests · 24h', 'value' => '8.14M', 'delta' => '6.1%', 'trend' => 'up'],
        ['label' => 'p95 response', 'value' => '174 ms'],
    ]" />
</div>
```

Checks before you call a page done:

1. **One primary action**, usually top right: a `<x-lifna::button>` with no variant. Everything else is `secondary` or `ghost`.
2. **The facts that matter** sit in the header's `meta` slot, in mono when they are values.
3. **No raw colours.** Use token classes (`bg-surface`, `text-fg-muted`, `border-line`, `text-danger-fg`) so the page works in both themes. Reach for `dark:` only when no token covers the case.
4. **Headings stay small.** Page title 20px, section headings 14px semibold. No hero headings inside the app.
5. **Look at it in both themes and on a phone.**

## 5. Components and patterns

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="screenshots/components-dark.png">
  <img alt="The Components page of the showcase: buttons in light and dark side by side, then form fields" src="screenshots/components-light.png">
</picture>

Components are grouped in layers, but every tag is flat (`<x-lifna::button>`):

| Layer | Reach for it when | Examples |
| --- | --- | --- |
| Primitives | You need one control or mark | `button`, `input`, `badge`, `checkbox`, `link`, `steps` |
| Components | You need a self-contained widget | `dialog`, `dropdown`, `table`, `chart`, `toast`, `command-palette` |
| Patterns | A recurring composition fits your data | `health-summary`, `resource-tree`, `task-item`, `timeline`, `approval-panel`, `settings-section`, `disclosure`, `composer`, `activity-summary` |
| Layouts | You are building the shell or navigation | `app-shell`, `app-sidebar`, `top-nav`, `page-header`, `split-view` |

Patterns take generic data and every label from the app, so the same `resource-tree` can draw servers, sites or anything else with three levels.

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="screenshots/patterns-dark.png">
  <img alt="The Patterns page of the showcase" src="screenshots/patterns-light.png">
</picture>

Some choices that come up often:

| If you want | Use | Not |
| --- | --- | --- |
| A status | `badge` or `status-dot` with a word | A coloured word or dot on its own |
| A notice on the page | `alert` with an `actions` slot | A toast, which disappears |
| To confirm something happened elsewhere | `toast` | An alert that stays forever |
| To confirm a destructive action | `confirm-modal` (starts on Cancel) | A plain `dialog` |
| A group of figures | `stats` or `chart-panel` | A row of separate cards |
| Settings that save together | `settings-section` with Save in its `footer` | One Save for the whole page |
| A menu of actions | `dropdown` | A custom popover |
| A box to write a message in | `composer`, with attachments and choices in its `tools` slot | A textarea with a separate Send button |
| Finished activity in a conversation | `activity-summary`, folded to one line | A card for every step |
| A long page of settings or details that should read at a glance | `disclosure`, each folded to a title and a one-line summary, blockers passed `open` | Every section expanded, or a home-made `<details>` |
| A short fixed sequence (a lifecycle, a setup) | `steps` | A row of badges |

The three conversation components have their own page, with every property, slot and state: [conversation.md](conversation.md). Sign-in, registration and two-factor pages use `auth-shell` and its parts: [auth.md](auth.md).

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="screenshots/composer-states-dark.png">
  <img alt="A composer in four states: with an error, busy with Send switched off, busy with a Stop button, and disabled" src="screenshots/composer-states-light.png">
</picture>

### Cards stay neutral

A card is a container, so it keeps the standard border and background in both themes. Put the meaning on something inside it: a `badge`, a `status-dot` with a word, an icon, or an `alert` when the reader has to act. A plan waiting for approval, a failed check and a finished step are all the same neutral card with a different badge.

Reserve a tinted surface for an `alert`, which exists to interrupt. `card` and `approval-panel` still accept a `tone` for apps that already use it, but new screens should leave it unset.

## 6. Forms and settings

Labels sit above fields. Pass `hint` and `error` with an `id` and the field wires `aria-describedby` and `aria-invalid` itself; errors carry an icon and words, not just red.

```blade
<x-lifna::settings-section title="General" description="How this project is named and where it runs.">
    <x-lifna::settings-row label="Project name" for="name" :stacked="true">
        <x-lifna::input id="name" name="name" :value="$project->name" hint="Lowercase letters and hyphens." :error="$errors->first('name')" />
    </x-lifna::settings-row>
    <x-lifna::settings-row label="Require approval" description="A person approves each production deployment." for="approval">
        <x-lifna::toggle id="approval" name="approval" :checked="$project->requires_approval" />
    </x-lifna::settings-row>
    <x-slot:footer>
        <x-lifna::button type="submit">Save</x-lifna::button>
    </x-slot:footer>
</x-lifna::settings-section>
```

## 7. Design every state

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="screenshots/states-dark.png">
  <img alt="The States page of the showcase: loading, empty, success and error examples" src="screenshots/states-light.png">
</picture>

- **Loading:** `skeleton` sized like the content it replaces, plus a line saying what is happening for anything over a second.
- **Empty:** `empty-state` says what will appear, why it is empty, and offers the next step in its `action` slot.
- **Success:** a `toast` for things that happened elsewhere; inline confirmation for things on screen.
- **Error:** `alert` that says what failed, where, and what to do next, with the action right there.

## 8. Tokens, type and brand

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="screenshots/foundations-dark.png">
  <img alt="The Foundations page of the showcase: colour tokens and type scale" src="screenshots/foundations-light.png">
</picture>

Every colour is a CSS variable, so one class works in both themes. Change a token in `tokens/tokens.json` and run `npm run build:tokens`; `npm test` then checks every contrast pairing in both themes. The token table in the README lists each role.

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="screenshots/brand-dark.png">
  <img alt="The Brand page of the showcase: product icons and logos" src="screenshots/brand-light.png">
</picture>

Third-party services (GitHub, GitLab, Bitbucket, Jira, Atlassian, Anthropic, Claude, Google, Laravel, Stripe, Drupal), infrastructure providers (Hetzner, DigitalOcean, Google Cloud as `googlecloud`, Cloudflare, bunny.net as `bunny`) and services (Redis, Meilisearch, RabbitMQ, Resend, New Relic as `newrelic`) use `<x-lifna::brand-logo brand="github" />`: the official mark, bundled in `src/BrandLogos.php` from Simple Icons (CC0) with a link to each brand's guidelines, so nothing is fetched at run time. Every mark sits in the same square (`size` xs to xl), in the brand's colour with its own lighter tint in dark mode, or in the surrounding text colour where the brand asks for black and white (so it reads inside a primary button too); `mono` forces one colour. It is decorative unless you pass `label`. Keep what surrounds it neutral and don't use brand marks in navigation. A service with no bundled mark gets a neutral monogram, never an invented logo. `provider-button` uses these marks.

Lifna's own logo, product icons and product switcher live in the opt-in `<x-lifna-brand::…>` namespace. The generic `<x-lifna::logo>`, `product-icon` and `product-switcher` take any wordmark and symbol, so another product can use lifna-ui without Lifna's branding.

## 9. Accessibility is built in

The components handle contrast, keyboard use, focus rings, labels, target sizes, reduced motion and forced colours. Apps still have to:

- give every page a unique `<title>`, one `<h1>` and a `<main>` (the `app-shell` adds the skip link);
- give icon-only buttons a `label`;
- give fields an `id` so hints and errors are linked;
- say state in words, never colour alone;
- test with a keyboard and a screen reader.

[accessibility.md](accessibility.md) has the full list.

## Updating the screenshots

After a visual change, rebuild the showcase and recapture:

```bash
npm run build:showcase
npm run screenshots   # writes docs/screenshots/*-light.png and *-dark.png
```

The list of captures is in `scripts/capture-screenshots.mjs`. They are 1440×900 at 2× (the phone shot is 390×844), so they stay sharp on high-density screens. Screenshots for this guide are not the visual regression baselines: those live in `tests/browser/__screenshots__` and are updated with `npx playwright test visual --update-snapshots`.
