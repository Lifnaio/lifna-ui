<div class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="Patterns" subtitle="Reusable compositions shown with neutral data from a retail business, to prove they carry no product knowledge. The Cloud and Pilot scenarios use the same components." />

    <nav aria-label="Patterns on this page" class="mb-8 flex flex-wrap gap-x-4 gap-y-1 text-sm">
        @foreach (['Resource tree', 'Health summary', 'Task list with custom states', 'Approval panel', 'Conversation', 'Multi-step journey', 'Settings page'] as $c)
            <a href="#ex-{{ \Illuminate\Support\Str::slug($c) }}" class="text-fg-muted underline decoration-line-control underline-offset-4 hover:text-fg hover:decoration-current">{{ $c }}</a>
        @endforeach
    </nav>

    <x-sc::example title="Resource tree" description="Any three-level inventory: here regions hold stores, each store has checkouts, and the checkouts share a payment terminal and Wi-Fi. Every list label comes from the data, so a screen reader hears 'Checkouts', not a word the component chose." :pad="false">
        <div class="p-4">
            <x-lifna::resource-tree :level="3" :groups="[[
                'name' => 'North region', 'icon' => 'lucide:map-pin', 'tag' => '14 stores', 'status' => 'warning', 'state' => '1 store offline',
                'meta' => ['Leeds, York, Newcastle'], 'metrics' => [['label' => 'Sales vs target', 'value' => 82], ['label' => 'Stock', 'value' => 64], ['label' => 'Staffing', 'value' => 93]],
                'itemsLabel' => 'Stores in the North region',
                'items' => [
                    [
                        'name' => 'Leeds Briggate', 'detail' => 'STORE-0412', 'href' => '#ex-resource-tree',
                        'childrenLabel' => 'Checkouts', 'children' => [
                            ['name' => 'Till 1', 'status' => 'success', 'state' => 'Open', 'meta' => ['Ada']],
                            ['name' => 'Till 2', 'status' => 'success', 'state' => 'Open', 'meta' => ['Sam']],
                            ['name' => 'Self-checkout', 'status' => 'danger', 'state' => 'Out of order'],
                        ],
                        'resourcesLabel' => 'Shared by these checkouts', 'resources' => [
                            ['name' => 'Card terminal', 'icon' => 'lucide:credit-card', 'meta' => 'v4.2', 'status' => 'success', 'state' => 'Online'],
                            ['name' => 'Store Wi-Fi', 'icon' => 'lucide:wifi', 'meta' => '38 devices', 'status' => 'success', 'state' => 'Online'],
                        ],
                    ],
                    [
                        'name' => 'York Coney Street', 'detail' => 'STORE-0419',
                        'childrenLabel' => 'Checkouts', 'children' => [['name' => 'Till 1', 'status' => 'neutral', 'state' => 'Closed']],
                        'resourcesLabel' => 'Shared by these checkouts', 'resources' => [['name' => 'Card terminal', 'icon' => 'lucide:credit-card', 'status' => 'danger', 'state' => 'Offline']],
                    ],
                ],
            ]]" />
        </div>
        <x-slot:code>@verbatim<x-lifna::resource-tree :groups="[[
    'name' => 'North region', 'icon' => 'lucide:map-pin', 'status' => 'warning', 'state' => '1 store offline',
    'metrics' => [['label' => 'Sales vs target', 'value' => 82]],
    'itemsLabel' => 'Stores in the North region',
    'items' => [[
        'name' => 'Leeds Briggate', 'detail' => 'STORE-0412',
        'childrenLabel' => 'Checkouts', 'children' => [['name' => 'Till 1', 'status' => 'success', 'state' => 'Open']],
        'resourcesLabel' => 'Shared by these checkouts', 'resources' => [['name' => 'Card terminal', 'icon' => 'lucide:credit-card', 'status' => 'success', 'state' => 'Online']],
    ]],
]]" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Health summary" description="What someone depends on, each with its state in words; anything that needs attention is listed first with its note. The wording and which statuses count are props." :pad="false">
        <div class="p-4">
            <x-lifna::health-summary title="Online shop" :level="3" attention-label=":count to check" review-label="Open" :items="[
                ['name' => 'Checkout', 'icon' => 'lucide:shopping-cart', 'status' => 'success', 'state' => 'Working', 'detail' => '1.2 s p95'],
                ['name' => 'Payments', 'icon' => 'lucide:credit-card', 'status' => 'success', 'state' => 'Working', 'detail' => '99.98%'],
                ['name' => 'Order emails', 'icon' => 'lucide:mail', 'status' => 'warning', 'state' => 'Delayed', 'detail' => '14 queued', 'note' => 'Emails are going out about 10 minutes late.', 'href' => '#ex-health-summary'],
                ['name' => 'Product search', 'icon' => 'lucide:search', 'status' => 'success', 'state' => 'Working'],
                ['name' => 'Stock sync', 'icon' => 'lucide:refresh-cw', 'status' => 'running', 'state' => 'Syncing'],
                ['name' => 'Reviews', 'icon' => 'lucide:star', 'status' => 'neutral', 'state' => 'Paused'],
            ]" />
        </div>
        <x-slot:code>@verbatim<x-lifna::health-summary title="Online shop" attention-label=":count to check" :items="[
    ['name' => 'Payments', 'icon' => 'lucide:credit-card', 'status' => 'success', 'state' => 'Working'],
    ['name' => 'Order emails', 'icon' => 'lucide:mail', 'status' => 'warning', 'state' => 'Delayed',
     'note' => 'Emails are going out about 10 minutes late.', 'href' => route('emails')],
]" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Entity card" description="One thing a person owns, as a card they can open: a name, an identifier, a few independent facts, and what needs them. The title link covers the whole card, so the card is one tab stop, and any action in a slot sits above it.">
        <div class="grid gap-4 p-4 lg:grid-cols-2">
            <x-lifna::entity-card title="Leeds Briggate" href="#ex-entity-card" id="ex-card-leeds" meta="STORE-0412" description="Flagship · Open until 20:00" initials="LB" link-hint="open store">
                <x-slot:facts>
                    <div class="flex items-center gap-1.5">
                        <dt class="sr-only">Tills</dt>
                        <dd class="flex items-center gap-1.5 text-fg"><x-lifna::status-dot tone="success" label="Working" />All tills working</dd>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <dt class="sr-only">Last delivery</dt>
                        <dd class="text-fg-muted">Delivery 2 hours ago</dd>
                    </div>
                </x-slot:facts>
            </x-lifna::entity-card>
            <x-lifna::entity-card title="York Coppergate" href="#ex-entity-card" id="ex-card-york" meta="STORE-0388" description="Standard · Open until 18:00" icon="lucide:store" link-hint="open store">
                <x-slot:facts>
                    <div class="flex items-center gap-1.5">
                        <dt class="sr-only">Tills</dt>
                        <dd class="flex items-center gap-1.5 text-fg"><x-lifna::status-dot tone="warning" label="Needs attention" />1 till offline</dd>
                    </div>
                </x-slot:facts>
                <x-slot:attention>
                    <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 py-3">
                        <p class="min-w-0 flex-1 basis-56 text-sm text-fg">Till 3 has been offline since 09:40.</p>
                        <x-lifna::button variant="secondary" size="sm" href="#ex-entity-card">Check till 3</x-lifna::button>
                    </div>
                </x-slot:attention>
            </x-lifna::entity-card>
        </div>
        <x-slot:code>@verbatim<x-lifna::entity-card title="York Coppergate" :href="route('stores.show', $store)" meta="STORE-0388"
    description="Standard · Open until 18:00" icon="lucide:store" link-hint="open store">
    <x-slot:facts>
        <div><dt class="sr-only">Tills</dt><dd>1 till offline</dd></div>
    </x-slot:facts>
    <x-slot:attention>
        <p>Till 3 has been offline since 09:40.</p>
        <x-lifna::button variant="secondary" size="sm" :href="route('tills.show', $till)">Check till 3</x-lifna::button>
    </x-slot:attention>
</x-lifna::entity-card>@endverbatim</x-slot:code>
    </x-sc::example>

    @php $ticketStates = ['new' => ['label' => 'New', 'tone' => 'info'], 'waiting' => ['label' => 'Waiting on customer', 'tone' => 'pending'], 'blocked' => ['label' => 'Blocked by supplier', 'tone' => 'danger'], 'solved' => ['label' => 'Solved', 'tone' => 'success']]; @endphp
    <x-sc::example title="Task list with custom states" description="The app names its own states and their tones; groups are native disclosures. Long titles wrap, references stay copyable in mono. Shown at a sidebar's width.">
        <div class="max-w-sm space-y-2">
            <x-lifna::task-group title="Assigned to me" :count="3">
                <x-lifna::task-item href="#ex-task-list-with-custom-states" title="Refund for a damaged parcel that arrived two weeks after the promised delivery date" status="new" :states="$ticketStates" meta="SUP-2210" time="3m" :unread="true" :active="true" />
                <x-lifna::task-item href="#ex-task-list-with-custom-states" title="Change delivery address" status="waiting" :states="$ticketStates" meta="SUP-2198" time="1h" />
                <x-lifna::task-item href="#ex-task-list-with-custom-states" title="Missing gift card balance" status="blocked" :states="$ticketStates" meta="SUP-2175" time="2d" />
            </x-lifna::task-group>
            <x-lifna::task-group title="Solved this week" :count="1" :open="false">
                <x-lifna::task-item href="#ex-task-list-with-custom-states" title="Wrong size sent" status="solved" :states="$ticketStates" meta="SUP-2150" time="4d" />
            </x-lifna::task-group>
        </div>
        <x-slot:code>@verbatim@php $states = ['waiting' => ['label' => 'Waiting on customer', 'tone' => 'pending'], 'blocked' => ['label' => 'Blocked by supplier', 'tone' => 'danger']]; @endphp
<x-lifna::task-group title="Assigned to me" :count="2">
    <x-lifna::task-item :href="$url" title="Change delivery address" status="waiting" :states="$states" meta="SUP-2198" time="1h" />
</x-lifna::task-group>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Approval panel" description="It shows a decision the app has made or is waiting for, bound to whatever the app names; it never decides anything. Custom states add their own label, icon and tone.">
        <div class="grid gap-4 md:grid-cols-2">
            <x-lifna::approval-panel title="Expense report: client workshop" subject="EXP-2091" subject-label="For report" description="Over £1,000, so it needs a second approver." status="pending">
                Travel £640, venue £480, catering £120.
                <x-slot:actions>
                    <x-lifna::button size="sm" type="button">Approve</x-lifna::button>
                    <x-lifna::button size="sm" variant="secondary" type="button">Ask for changes</x-lifna::button>
                </x-slot:actions>
            </x-lifna::approval-panel>
            <x-lifna::approval-panel title="Supplier contract renewal" subject="CON-118" status="escalated" by="sent to Finance by Priya Nair today"
                :states="['escalated' => ['label' => 'Escalated', 'icon' => 'lucide:arrow-up-right', 'tone' => 'info']]" />
        </div>
        <x-slot:code>@verbatim<x-lifna::approval-panel title="Expense report" subject="EXP-2091" subject-label="For report"
    description="Over £1,000, so it needs a second approver." :status="$report->approvalStatus">
    <x-slot:actions>…</x-slot:actions>
</x-lifna::approval-panel>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Conversation" description="Turns are rows, not bubbles, so long text stays readable. An automated author gets an icon or any avatar through a slot.">
        <div class="max-w-2xl space-y-5">
            <x-lifna::message author="Jordan Lee" time="09:12">Can I return the jacket in store if I bought it online?</x-lifna::message>
            <x-lifna::message author="Help assistant" role="assistant" icon="lucide:bot" time="09:12">Yes. Bring the order email or the card you paid with to any store within 30 days. Online-only items are marked on the receipt.</x-lifna::message>
            <x-lifna::message author="System" role="system" time="09:13">Jordan was transferred to the stores team.</x-lifna::message>
        </div>
        <x-slot:code>@verbatim<x-lifna::message author="Jordan Lee" time="09:12">…</x-lifna::message>
<x-lifna::message author="Help assistant" role="assistant" icon="lucide:bot">…</x-lifna::message>
<x-lifna::message author="Sam"><x-slot:avatar><img src="{{ $sam->avatar }}" alt="" class="h-8 w-8 rounded-full"></x-slot:avatar>…</x-lifna::message>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Multi-step journey" description="An ordered list of steps; the current one is aria-current, and each status is spoken. Override the spoken word with label.">
        <x-lifna::timeline label="Opening a new store">
            <x-lifna::timeline-item title="Sign the lease" status="done" label="Signed" time="2 Dec" />
            <x-lifna::timeline-item title="Fit out the shop floor" status="done" time="16 Dec" />
            <x-lifna::timeline-item title="Hire and train staff" status="current" time="Now">Eight of twelve roles filled.</x-lifna::timeline-item>
            <x-lifna::timeline-item title="Health and safety inspection" status="pending" />
            <x-lifna::timeline-item title="Opening day" status="pending" :last="true" />
        </x-lifna::timeline>
        <x-slot:code>@verbatim<x-lifna::timeline label="Opening a new store">
    <x-lifna::timeline-item title="Sign the lease" status="done" label="Signed" time="2 Dec" />
    <x-lifna::timeline-item title="Hire and train staff" status="current">Eight of twelve roles filled.</x-lifna::timeline-item>
    <x-lifna::timeline-item title="Opening day" status="pending" :last="true" />
</x-lifna::timeline>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Settings page" description="What a group does on the left, its controls on the right. Composed from settings-section, settings-row and the form primitives.">
        <x-lifna::settings-section title="Store hours" description="Shown on the store page and in search results.">
            <x-lifna::card padding="p-0">
                <div class="divide-y divide-line">
                    <x-lifna::settings-row label="Open on public holidays" description="Uses Sunday hours." for="s-holidays">
                        <x-lifna::toggle id="s-holidays" :checked="true" aria-describedby="s-holidays-description" />
                    </x-lifna::settings-row>
                    <x-lifna::settings-row label="Late night shopping" for="s-late" :stacked="true">
                        <x-lifna::select id="s-late"><option>Thursday</option><option>Friday</option><option>None</option></x-lifna::select>
                    </x-lifna::settings-row>
                </div>
            </x-lifna::card>
        </x-lifna::settings-section>
        <x-slot:code>@verbatim<x-lifna::settings-section title="Store hours" description="Shown on the store page.">
    <x-lifna::card padding="p-0">
        <x-lifna::settings-row label="Open on public holidays" description="Uses Sunday hours." for="s-holidays">
            <x-lifna::toggle id="s-holidays" aria-describedby="s-holidays-description" />
        </x-lifna::settings-row>
    </x-lifna::card>
</x-lifna::settings-section>@endverbatim</x-slot:code>
    </x-sc::example>
</div>
