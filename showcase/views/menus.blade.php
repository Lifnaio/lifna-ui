@php
    $regions = [
        ['value' => 'fsn1', 'label' => 'Falkenstein', 'description' => 'Germany', 'group' => 'Europe', 'status' => 'success', 'statusLabel' => 'Available'],
        ['value' => 'nbg1', 'label' => 'Nuremberg', 'description' => 'Germany', 'group' => 'Europe', 'status' => 'success', 'statusLabel' => 'Available'],
        ['value' => 'hel1', 'label' => 'Helsinki', 'description' => 'Finland', 'group' => 'Europe', 'status' => 'warning', 'statusLabel' => 'Limited capacity'],
        ['value' => 'ash', 'label' => 'Ashburn, Virginia', 'description' => 'United States', 'group' => 'North America', 'status' => 'success', 'statusLabel' => 'Available'],
        ['value' => 'hil', 'label' => 'Hillsboro, Oregon', 'description' => 'United States', 'group' => 'North America', 'status' => 'danger', 'statusLabel' => 'Unavailable', 'disabled' => true],
        ['value' => 'sin', 'label' => 'Singapore', 'description' => 'Singapore', 'group' => 'Asia Pacific', 'status' => 'success', 'statusLabel' => 'Available'],
    ];
    $people = [
        ['value' => 'ada', 'label' => 'Ada Okafor', 'description' => 'Owner'],
        ['value' => 'sam', 'label' => 'Sam Reyes', 'description' => 'Developer'],
        ['value' => 'priya', 'label' => 'Priya Nair', 'description' => 'Developer'],
        ['value' => 'jordan', 'label' => 'Jordan Lee', 'description' => 'Billing'],
        ['value' => 'mei', 'label' => 'Mei Tanaka', 'description' => 'Read only'],
    ];
@endphp
<div class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="Menus and selection" subtitle="Menus shown open, so their spacing, widths and states can be reviewed. Everything here works with the keyboard: open with Enter, Space or the arrow keys, move with arrows, type a letter to jump, Escape closes and returns focus." />

    <nav aria-label="Examples on this page" class="mb-8 flex flex-wrap gap-x-4 gap-y-1 text-sm">
        @foreach (['Native select', 'Action menu', 'Grouped options with status', 'Multiple selection in a menu', 'Switchers', 'Loading and empty', 'Long lists', 'Searchable select', 'Searchable multiple selection', 'Choosing the right control'] as $c)
            <a href="#ex-{{ \Illuminate\Support\Str::slug($c) }}" class="text-fg-muted underline decoration-line-control underline-offset-4 hover:text-fg hover:decoration-current">{{ $c }}</a>
        @endforeach
    </nav>

    <x-sc::example title="Native select" description="The first choice for a short, fixed list: the platform's own picker is the most reliable on phones and with assistive technology. Groups use optgroup; errors and hints are wired automatically.">
        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <x-lifna::label for="ns-php">PHP version</x-lifna::label>
                <x-lifna::select id="ns-php" hint="8.3 is recommended.">
                    <optgroup label="Supported"><option>8.4</option><option selected>8.3</option><option>8.2</option></optgroup>
                    <optgroup label="End of life"><option disabled>8.1 (end of life)</option></optgroup>
                </x-lifna::select>
            </div>
            <div>
                <x-lifna::label for="ns-plan">Plan</x-lifna::label>
                <x-lifna::select id="ns-plan" error="Choose a plan to continue."><option value="">Choose…</option><option>Starter</option><option>Team</option></x-lifna::select>
            </div>
            <div>
                <x-lifna::label for="ns-off">Region</x-lifna::label>
                <x-lifna::select id="ns-off" disabled><option>Falkenstein</option></x-lifna::select>
            </div>
        </div>
        <x-slot:code>@verbatim<x-lifna::label for="php">PHP version</x-lifna::label>
<x-lifna::select id="php" hint="8.3 is recommended.">
    <optgroup label="Supported"><option>8.4</option><option selected>8.3</option></optgroup>
</x-lifna::select>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Action menu" description="Icons are optional and muted; shortcuts sit right in mono. Destructive actions come last, after a separator, in red with a red wash when focused. A disabled item can't be activated by mouse, keyboard or script. The right-hand menu prefers the right edge and flips when there's no room.">
        <div class="flex min-h-[19rem] flex-wrap items-start justify-between gap-6">
            <x-lifna::dropdown id="mn-actions" label="Actions" :open="true">
                <x-lifna::dropdown-item icon="lucide:rocket" meta="D">Deploy</x-lifna::dropdown-item>
                <x-lifna::dropdown-item icon="lucide:archive" meta="B">Back up now</x-lifna::dropdown-item>
                <x-lifna::dropdown-item icon="lucide:terminal" description="Opens in a new tab">Open a shell</x-lifna::dropdown-item>
                <x-lifna::dropdown-item icon="lucide:refresh-cw" :disabled="true" description="A deploy is already running">Redeploy</x-lifna::dropdown-item>
                <x-lifna::dropdown-separator />
                <x-lifna::dropdown-item icon="lucide:trash-2" :danger="true">Delete environment…</x-lifna::dropdown-item>
            </x-lifna::dropdown>
            <x-lifna::dropdown id="mn-context" variant="ghost" icon="lucide:ellipsis" aria-label="More for storefront" align="right" width="sm" :open="true">
                <x-lifna::dropdown-item icon="lucide:copy">Copy ID</x-lifna::dropdown-item>
                <x-lifna::dropdown-item icon="lucide:pencil">Rename</x-lifna::dropdown-item>
                <x-lifna::dropdown-item icon="lucide:external-link" href="#ex-action-menu">Open in new tab</x-lifna::dropdown-item>
                <x-lifna::dropdown-separator />
                <x-lifna::dropdown-item icon="lucide:archive-x" :danger="true">Archive</x-lifna::dropdown-item>
            </x-lifna::dropdown>
        </div>
        <x-slot:code>@verbatim<x-lifna::dropdown id="actions" label="Actions">
    <x-lifna::dropdown-item icon="lucide:rocket" meta="D">Deploy</x-lifna::dropdown-item>
    <x-lifna::dropdown-item icon="lucide:refresh-cw" :disabled="true" description="A deploy is already running">Redeploy</x-lifna::dropdown-item>
    <x-lifna::dropdown-separator />
    <x-lifna::dropdown-item icon="lucide:trash-2" :danger="true">Delete environment…</x-lifna::dropdown-item>
</x-lifna::dropdown>
<x-lifna::dropdown id="row-1" variant="ghost" icon="lucide:ellipsis" aria-label="More for storefront" align="right" width="sm">…</x-lifna::dropdown>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Grouped options with status" description="Groups are labelled for screen readers. A status is a dot and a word, never colour alone; the current choice is ticked.">
        <div class="min-h-[21rem]">
            <x-lifna::dropdown id="mn-env" label="Production" width="lg" :open="true">
                <x-lifna::dropdown-group label="Long-lived">
                    <x-lifna::dropdown-item :checked="true" status="success" status-label="Live">Production</x-lifna::dropdown-item>
                    <x-lifna::dropdown-item :checked="false" status="success" status-label="Live">Staging</x-lifna::dropdown-item>
                </x-lifna::dropdown-group>
                <x-lifna::dropdown-group label="Previews">
                    <x-lifna::dropdown-item :checked="false" status="running" status-label="Building" description="feature/search-facets">Preview #48</x-lifna::dropdown-item>
                    <x-lifna::dropdown-item :checked="false" status="danger" status-label="Failed" description="fix/checkout-rounding">Preview #47</x-lifna::dropdown-item>
                    <x-lifna::dropdown-item :checked="false" status="pending" status-label="Queued" :disabled="true">Preview #49</x-lifna::dropdown-item>
                </x-lifna::dropdown-group>
            </x-lifna::dropdown>
        </div>
        <x-slot:code>@verbatim<x-lifna::dropdown id="env" label="Production" width="lg">
    <x-lifna::dropdown-group label="Long-lived">
        <x-lifna::dropdown-item :checked="true" status="success" status-label="Live">Production</x-lifna::dropdown-item>
    </x-lifna::dropdown-group>
    <x-lifna::dropdown-group label="Previews">
        <x-lifna::dropdown-item :checked="false" status="running" status-label="Building" description="feature/search-facets">Preview #48</x-lifna::dropdown-item>
    </x-lifna::dropdown-group>
</x-lifna::dropdown>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Multiple selection in a menu" description="Checkbox items toggle in place and keep the menu open, so several can be chosen in a row. Use this for view options such as visible columns; for form values use the searchable multiple select below.">
        <div class="min-h-[15rem]">
            <x-lifna::dropdown id="mn-columns" label="Columns" icon="lucide:columns-3" width="sm" :open="true">
                <x-lifna::dropdown-item :multiple="true" :checked="true">Name</x-lifna::dropdown-item>
                <x-lifna::dropdown-item :multiple="true" :checked="true">Status</x-lifna::dropdown-item>
                <x-lifna::dropdown-item :multiple="true" :checked="false">Branch</x-lifna::dropdown-item>
                <x-lifna::dropdown-item :multiple="true" :checked="true">Last deploy</x-lifna::dropdown-item>
                <x-lifna::dropdown-item :multiple="true" :checked="true" :disabled="true" description="Always shown">ID</x-lifna::dropdown-item>
            </x-lifna::dropdown>
        </div>
        <x-slot:code>@verbatim<x-lifna::dropdown id="columns" label="Columns" icon="lucide:columns-3" width="sm">
    <x-lifna::dropdown-item :multiple="true" :checked="true">Name</x-lifna::dropdown-item>
    <x-lifna::dropdown-item :multiple="true" :checked="false">Branch</x-lifna::dropdown-item>
</x-lifna::dropdown>
{{-- Listen for clicks on [role=menuitemcheckbox] and read aria-checked. --}}@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Switchers" description="Product, workspace and account switchers are ordinary menus with a custom trigger. Larger tiles and a second line help people tell entries apart; the current one is ticked.">
        <div class="grid min-h-[17rem] items-start gap-x-10 gap-y-72 md:grid-cols-2 md:gap-y-6">
            <x-lifna::product-switcher id="mn-products" wordmark="acme" :open="true" :items="[
                ['name' => 'Billing', 'icon' => 'lucide:receipt', 'href' => '#ex-switchers', 'description' => 'Invoices and plans', 'current' => true],
                ['name' => 'Support', 'icon' => 'lucide:life-buoy', 'href' => '#ex-switchers', 'description' => 'Tickets and chat'],
                ['name' => 'Insights', 'icon' => 'lucide:chart-line', 'href' => '#ex-switchers', 'description' => 'Reports'],
            ]" />
            <x-lifna::dropdown id="mn-account" width="lg" :open="true">
                <x-slot:trigger>
                    <button type="button" id="mn-account-button" data-lifna-menu-button aria-haspopup="menu" aria-expanded="true" aria-controls="mn-account-menu"
                        class="flex min-h-9 items-center gap-2 rounded-control px-1.5 text-sm hover:bg-subtle">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-subtle text-2xs font-medium text-fg-muted" aria-hidden="true">AO</span>
                        <span class="font-medium text-fg">Ada Okafor</span>
                        <iconify-icon icon="lucide:chevrons-up-down" class="text-sm text-fg-muted" aria-hidden="true"></iconify-icon>
                        <span class="sr-only">, account menu</span>
                    </button>
                </x-slot:trigger>
                <x-slot:header>
                    <p class="px-2.5 py-1.5 text-xs text-fg-muted">Signed in as <span class="font-medium text-fg">ada@example.com</span></p>
                </x-slot:header>
                <x-lifna::dropdown-group label="Teams">
                    <x-lifna::dropdown-item :checked="true" description="Owner · 12 projects">Acme Studio</x-lifna::dropdown-item>
                    <x-lifna::dropdown-item :checked="false" description="Developer · 3 projects">Northwind Digital Agency Partners International</x-lifna::dropdown-item>
                </x-lifna::dropdown-group>
                <x-lifna::dropdown-separator />
                <x-lifna::dropdown-item icon="lucide:user">Profile</x-lifna::dropdown-item>
                <x-lifna::dropdown-item icon="lucide:log-out">Sign out</x-lifna::dropdown-item>
            </x-lifna::dropdown>
        </div>
        <x-slot:code>@verbatim<x-lifna::product-switcher wordmark="acme" :items="[
    ['name' => 'Billing', 'icon' => 'lucide:receipt', 'href' => '/billing', 'description' => 'Invoices and plans', 'current' => true],
    ['name' => 'Support', 'icon' => 'lucide:life-buoy', 'href' => '/support'],
]" />
{{-- Lifna's own: <x-lifna-brand::product-switcher current="cloud" :products="…" /> --}}@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Loading and empty" description="A loading menu says so in words and is marked busy; an empty one says why there's nothing to choose. Both still open, take focus and close with Escape.">
        <div class="grid min-h-[8rem] items-start gap-x-10 gap-y-20 sm:grid-cols-2">
            <x-lifna::dropdown id="mn-loading" label="Branches" :loading="true" loading-label="Loading branches…" :open="true" width="sm" />
            <x-lifna::dropdown id="mn-empty" label="Saved views" empty-label="No saved views yet" :open="true" width="sm" />
        </div>
        <x-slot:code>@verbatim<x-lifna::dropdown id="branches" label="Branches" :loading="$loading" loading-label="Loading branches…">…</x-lifna::dropdown>
<x-lifna::dropdown id="views" label="Saved views" empty-label="No saved views yet" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Long lists" description="Long labels wrap rather than being cut off. Past about ten items the menu scrolls inside itself, never past the bottom of the screen, and type-ahead jumps to an item by its first letter.">
        <div class="min-h-[25rem]">
            <x-lifna::dropdown id="mn-long" label="Move to project" width="md" :open="true">
                @foreach (['acme-storefront-eu-replatform-2027', 'acme-brand-site', 'acme-careers', 'acme-docs', 'acme-intranet', 'acme-investor-relations-and-annual-report-microsite', 'acme-marketing-landing-pages', 'acme-partner-portal', 'acme-press', 'acme-status', 'acme-support-centre', 'acme-wholesale'] as $p)
                    <x-lifna::dropdown-item>{{ $p }}</x-lifna::dropdown-item>
                @endforeach
            </x-lifna::dropdown>
        </div>
    </x-sc::example>

    <x-sc::example title="Searchable select" description="For long or unfamiliar lists: type to filter, arrows to move, Enter to choose, Escape to close. Options can carry a description, a status and be disabled; groups are labelled. It posts a normal form value.">
        <div class="grid min-h-[26rem] items-start gap-6 sm:grid-cols-2">
            <x-lifna::combobox id="cb-region" label="Region" name="region" :options="$regions" value="fsn1" hint="Where new environments are created." :open="true" />
            <x-lifna::combobox id="cb-none" label="Timezone" name="tz" :options="[]" empty-label="No timezones match" placeholder="Search timezones" />
        </div>
        <x-slot:code>@verbatim<x-lifna::combobox id="region" label="Region" name="region" :value="$region" :options="[
    ['value' => 'fsn1', 'label' => 'Falkenstein', 'description' => 'Germany', 'group' => 'Europe', 'status' => 'success', 'statusLabel' => 'Available'],
    ['value' => 'hil', 'label' => 'Hillsboro, Oregon', 'group' => 'North America', 'status' => 'danger', 'statusLabel' => 'Unavailable', 'disabled' => true],
]" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Searchable multiple selection" description="Several values from a long list. The list stays open while choosing; the field shows how many are selected and the names are listed underneath, so the choice is never hidden. Values post as name[].">
        <div class="grid min-h-[22rem] items-start gap-6 sm:grid-cols-2">
            <x-lifna::combobox id="cb-people" label="Notify" name="notify" :multiple="true" :options="$people" :value="['ada', 'priya']" placeholder="Search people" :open="true" />
            <x-lifna::combobox id="cb-loading" label="Reviewers" :multiple="true" :options="[]" :loading="true" loading-label="Loading people…" error="Choose at least one reviewer." />
        </div>
        <x-slot:code>@verbatim<x-lifna::combobox id="notify" label="Notify" name="notify" :multiple="true" :options="$people" :value="$selected" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Choosing the right control" description="Prefer the simplest control that fits.">
        <ul class="space-y-2 text-sm text-fg">
            <li><span class="font-medium">Native select</span> <span class="text-fg-muted">for up to about fifteen known options in a form.</span></li>
            <li><span class="font-medium">Radio buttons</span> <span class="text-fg-muted">for two to five options that should all be visible.</span></li>
            <li><span class="font-medium">Searchable select</span> <span class="text-fg-muted">for long lists, lists people search by name, or options that need a description or status.</span></li>
            <li><span class="font-medium">Checkboxes or searchable multiple select</span> <span class="text-fg-muted">for several values; checkboxes while the list is short.</span></li>
            <li><span class="font-medium">Menu</span> <span class="text-fg-muted">for actions and navigation, never for form values.</span></li>
        </ul>
    </x-sc::example>
</div>
