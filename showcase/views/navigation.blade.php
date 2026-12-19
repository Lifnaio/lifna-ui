@php
    $wire = 'rounded-[3px] bg-line-strong';
    $patterns = [
        [
            'title' => 'Top navigation',
            'icon' => 'lucide:panel-top',
            'when' => 'Few top-level areas, wide content, and work that happens inside one object at a time. Sections of that object become tabs.',
            'examples' => [['Cloud A', '#demo-cloud-top', 'Projects, sites and servers across the top; a project\'s sections as tabs']],
            'shape' => 'top',
        ],
        [
            'title' => 'Sidebar',
            'icon' => 'lucide:panel-left',
            'when' => 'Many destinations, or a list you switch between all day. Persistent when the list is the work (Pilot\'s tasks), collapsible to an icon rail when it is only a way around.',
            'examples' => [['Cloud B', '#demo-cloud-sidebar', 'Collapsible: global items, then the current project, then the team'], ['Pilot A', '#demo-pilot-sidebar', 'Persistent: tickets and conversations grouped by what they need from you']],
            'shape' => 'side',
        ],
        [
            'title' => 'Hybrid',
            'icon' => 'lucide:layout-dashboard',
            'when' => 'Global areas on top and a contextual sidebar for the area you are in: settings, administration, or a task list that belongs to one product area.',
            'examples' => [['Settings', '#demo-settings-hybrid', 'Team settings and administration in a contextual sidebar'], ['Pilot B', '#demo-pilot-hybrid', 'Product areas on top, the task list as a collapsible sidebar']],
            'shape' => 'hybrid',
        ],
    ];
@endphp
<div class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="Navigation and layouts" subtitle="Composable app shells and navigation. lifna-ui provides the parts and their behaviour; each product decides its own routes, permissions and structure." />

    <section aria-labelledby="layouts-title" class="mb-10">
        <h2 id="layouts-title" class="mb-1 text-sm font-semibold text-fg">Three primary layouts</h2>
        <p class="mb-4 max-w-2xl text-sm text-fg-muted">Each example opens full screen with real Cloud or Pilot content. Resize to a phone width to see the drawer, and switch the theme from the bar in the corner. These are alternatives for review, not final decisions for either product.</p>
        <ul class="grid gap-px overflow-hidden rounded-card border border-line bg-line md:grid-cols-3">
            @foreach ($patterns as $p)
                <li class="flex flex-col bg-surface p-5">
                    {{-- A wireframe of the shell, drawn with tokens so it follows the theme. --}}
                    <div class="mb-4 flex h-24 overflow-hidden rounded-control border border-line bg-canvas" aria-hidden="true">
                        @if ($p['shape'] !== 'top')
                            <div class="flex w-1/4 flex-col gap-1.5 border-r border-line p-2">
                                <span class="h-1.5 w-3/4 {{ $wire }}"></span><span class="h-1.5 w-full bg-accent/60 rounded-[3px]"></span><span class="h-1.5 w-2/3 {{ $wire }}"></span><span class="h-1.5 w-5/6 {{ $wire }}"></span>
                            </div>
                        @endif
                        <div class="flex flex-1 flex-col">
                            @if ($p['shape'] !== 'side')
                                <div class="flex h-5 items-center gap-1.5 border-b border-line px-2"><span class="h-1.5 w-4 bg-brand rounded-[3px]"></span><span class="h-1.5 w-5 bg-accent/60 rounded-[3px]"></span><span class="h-1.5 w-5 {{ $wire }}"></span><span class="h-1.5 w-5 {{ $wire }}"></span></div>
                            @endif
                            <div class="flex-1 space-y-1.5 p-2"><span class="block h-2 w-1/3 bg-fg/70 rounded-[3px]"></span><span class="block h-1.5 w-full {{ $wire }}"></span><span class="block h-1.5 w-5/6 {{ $wire }}"></span></div>
                        </div>
                    </div>
                    <h3 class="flex items-center gap-2 text-sm font-semibold text-fg"><iconify-icon icon="{{ $p['icon'] }}" class="text-fg-muted" aria-hidden="true"></iconify-icon>{{ $p['title'] }}</h3>
                    <p class="mt-1 text-sm text-fg-muted">{{ $p['when'] }}</p>
                    <ul class="mt-4 space-y-2 border-t border-line pt-3">
                        @foreach ($p['examples'] as [$name, $href, $desc])
                            <li>
                                <a href="{{ $href }}" class="group flex min-h-6 items-baseline gap-1 text-sm font-medium text-fg underline decoration-line-control underline-offset-4 hover:decoration-current">{{ $name }}<iconify-icon icon="lucide:arrow-right" class="self-center text-xs text-fg-muted" aria-hidden="true"></iconify-icon></a>
                                <span class="block text-xs text-fg-muted">{{ $desc }}</span>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ul>
    </section>

    <x-sc::example title="App shell" description="The shell is a frame with a skip link, a main landmark and three optional slots. Fill header for top navigation, sidebar for a sidebar, both for hybrid. Nothing about routes, permissions or a product's structure lives in it.">
        <div class="grid gap-2 text-xs text-fg-muted sm:grid-cols-3">
            <div class="rounded-control border border-line bg-surface p-3"><p class="font-medium text-fg">header</p><p>&lt;x-lifna::app-header&gt; with start, a top nav, and end</p></div>
            <div class="rounded-control border border-line bg-surface p-3"><p class="font-medium text-fg">sidebar</p><p>One or more &lt;x-lifna::app-sidebar&gt;</p></div>
            <div class="rounded-control border border-line bg-surface p-3"><p class="font-medium text-fg">aside</p><p>An optional panel on the right, e.g. &lt;x-lifna::side-panel&gt;</p></div>
        </div>
        <x-slot:code>@verbatim<x-lifna::app-shell>
    <x-slot:header>
        <x-lifna::app-header>
            <x-slot:start>
                <x-lifna::nav-toggle for="main-nav" />
                <x-lifna::product-switcher :items="$products" />
            </x-slot:start>
            <x-lifna::top-nav id="main-nav">
                @foreach ($navigation as $item) {{-- the app builds this, after its own permission checks --}}
                    <x-lifna::nav-item :href="$item->url" :icon="$item->icon" :active="$item->active">{{ $item->label }}</x-lifna::nav-item>
                @endforeach
            </x-lifna::top-nav>
            <x-slot:end><x-lifna::command-trigger /></x-slot:end>
        </x-lifna::app-header>
    </x-slot:header>
    <x-slot:sidebar>
        <x-lifna::app-sidebar id="settings-nav" label="Settings" title="Team settings">…</x-lifna::app-sidebar>
    </x-slot:sidebar>
    {{ $slot }}
</x-lifna::app-shell>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Sidebar, expanded and collapsed" description="The same markup in both states. Collapsed, labels stay in the accessibility tree and return as a tooltip on hover or keyboard focus; counts and secondary text drop out. The toggle reports its state with aria-expanded, and persist remembers the choice per browser. Below 64em the sidebar becomes a drawer.">
        <div class="flex flex-wrap items-start gap-6">
            @foreach ([false => 'nav-demo-open', true => 'nav-demo-rail'] as $collapsed => $id)
                <x-lifna::app-sidebar :id="$id" :label="$collapsed ? 'Example, collapsed' : 'Example, expanded'" :collapsible="true" :collapsed="(bool) $collapsed" mobile="inline"
                    class="!static !h-[21rem] rounded-card border border-line lg:border">
                    <x-slot:header>
                        <div class="flex items-center justify-between gap-2">
                            <x-lifna-brand::logo product="cloud" />
                            <x-lifna::nav-toggle :for="$id" action="collapse" />
                        </div>
                    </x-slot:header>
                    <x-lifna::nav-section>
                        <x-lifna::nav-item href="#navigation" icon="lucide:folder-kanban" :active="true">Projects</x-lifna::nav-item>
                        <x-lifna::nav-item href="#navigation" icon="lucide:globe">Sites</x-lifna::nav-item>
                        <x-lifna::nav-item href="#navigation" icon="lucide:server" count="3" countLabel="3 servers">Servers</x-lifna::nav-item>
                    </x-lifna::nav-section>
                    <x-lifna::nav-section title="acme-storefront" :id="$id.'-project'">
                        <x-lifna::nav-item href="#navigation" icon="lucide:layers">Environments</x-lifna::nav-item>
                        <x-lifna::nav-item href="#navigation" icon="lucide:archive">Backups</x-lifna::nav-item>
                    </x-lifna::nav-section>
                </x-lifna::app-sidebar>
            @endforeach
        </div>
        <x-slot:code>@verbatim<x-lifna::app-sidebar id="main-nav" :collapsible="true" :collapsed="$user->prefersCollapsedSidebar" persist="cloud.sidebar">
    <x-slot:header>
        <x-lifna::product-switcher :items="$products" />
        <x-lifna::nav-toggle for="main-nav" action="collapse" />
    </x-slot:header>
    <x-lifna::nav-section title="acme-storefront">
        <x-lifna::nav-item href="{{ route('environments', $project) }}" icon="lucide:layers" :active="request()->routeIs('environments')">Environments</x-lifna::nav-item>
    </x-lifna::nav-section>
    <x-slot:footer>…</x-slot:footer>
</x-lifna::app-sidebar>

{{-- To keep the preference on the server instead of per browser: --}}
<script>document.addEventListener('lifna:sidebar', e => fetch('/preferences/sidebar', { method: 'POST', body: JSON.stringify(e.detail) }));</script>

{{-- App markup inside a sidebar opts in with two attributes: --}}
<span data-sidebar-label>Shown as a tooltip when collapsed</span>
<span data-sidebar-hide>Dropped when collapsed</span>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Master-detail and context panels" description="A split view puts a list beside the item it opens; which item is open is the app's state, usually its URL, so it needs no script. Below 64em one pane shows at a time and the detail gets a Back link. A side panel in the shell's aside slot holds any context; with drawer it is a sticky column on wide screens and slides in from the right on small ones.">
        <p class="text-sm"><a href="#demo-cloud-split" class="font-medium text-fg underline decoration-line-control underline-offset-4 hover:decoration-current">Open the master-detail preview</a> <span class="text-fg-muted">(deployments, a failed build and its details)</span></p>
        <x-slot:code>@verbatim<x-lifna::app-shell>
    <x-lifna::split-view list-label="Deployments" :detail="$deployment !== null" :back-href="route('deployments.index', $project)">
        <x-slot:list>
            @foreach ($deployments as $d)
                <a href="{{ route('deployments.show', $d) }}" @if ($d->is($deployment)) aria-current="page" @endif>…</a>
            @endforeach
        </x-slot:list>
        <x-slot:empty><x-lifna::empty-state title="Choose a deployment" /></x-slot:empty>
        @if ($deployment) … @endif
    </x-lifna::split-view>
    <x-slot:aside>
        <x-lifna::side-panel id="details" title="Deployment details" :drawer="true">…</x-lifna::side-panel>
    </x-slot:aside>
</x-lifna::app-shell>
<x-lifna::nav-toggle for="details" icon="lucide:info">Details</x-lifna::nav-toggle>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Breadcrumbs" description="An ordered list in a labelled nav. The last crumb is the current page; a crumb with items becomes a switcher, for moving between environments without leaving the page.">
        <x-lifna::breadcrumbs id="crumb-compare" :items="[
            ['label' => 'Acme Studio', 'url' => '#navigation'],
            ['label' => 'acme-storefront', 'url' => '#navigation'],
            ['label' => 'Production'],
        ]" />
        <x-slot:code>@verbatim<x-lifna::breadcrumbs :items="[
    ['label' => $team->name, 'url' => route('teams.show', $team)],
    ['label' => $project->name, 'url' => route('projects.show', $project)],
    ['label' => $environment->name, 'items' => $environmentSwitcherItems],
]" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Workspace and product switchers" description="Menu buttons that say where you are and offer the alternatives as checked menu items. The lists, and actions such as Create a team, come from the app.">
        <div class="flex flex-wrap items-start gap-6">
            <x-lifna-brand::product-switcher id="nav-ex-product" current="pilot" :products="[
                ['product' => 'cloud', 'href' => '#navigation', 'description' => 'Hosting for Drupal and Laravel'],
                ['product' => 'pilot', 'href' => '#navigation', 'description' => 'Development tasks to pull requests'],
            ]" />
            <div class="w-60">
                <x-lifna::workspace-switcher id="nav-ex-team" current="Acme Studio" group-label="Teams" :workspaces="[
                    ['name' => 'Acme Studio', 'href' => '#navigation', 'description' => 'Owner · 12 projects', 'current' => true],
                    ['name' => 'Northwind Digital Agency Partners', 'href' => '#navigation', 'description' => 'Developer · 3 projects'],
                ]">
                    <x-slot:header><p class="px-2.5 py-1.5 text-xs text-fg-muted">Signed in as <span class="font-medium text-fg">ada@example.com</span></p></x-slot:header>
                    <x-lifna::dropdown-item href="#navigation" icon="lucide:plus">Create a team</x-lifna::dropdown-item>
                </x-lifna::workspace-switcher>
            </div>
            <x-lifna::workspace-switcher id="nav-ex-repo" variant="inline" kind="project" current="acme-storefront" :workspaces="[
                ['name' => 'acme-storefront', 'href' => '#navigation', 'current' => true],
                ['name' => 'northwind-intranet', 'href' => '#navigation'],
            ]" />
        </div>
        <x-slot:code>@verbatim<x-lifna::workspace-switcher current="{{ $team->name }}" group-label="Teams" :workspaces="$teams->map(fn ($t) => [
    'name' => $t->name, 'href' => route('teams.switch', $t), 'description' => $t->pivot->role, 'current' => $t->is($team),
])">
    <x-slot:header>Signed in as {{ $user->email }}</x-slot:header>
    <x-lifna::dropdown-item :href="route('teams.create')" icon="lucide:plus">Create a team</x-lifna::dropdown-item>
</x-lifna::workspace-switcher>
<x-lifna::workspace-switcher variant="inline" kind="repository" current="acme-storefront" :workspaces="$repositories" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Command palette" description="Opened by the trigger, or by ⌘K or Ctrl+K anywhere. The app supplies the items, so it only lists what the user may do." :compare="true">
        <div class="flex flex-wrap items-center gap-3">
            <x-lifna::command-trigger class="max-w-xs" />
            <x-lifna::command-trigger variant="icon" />
        </div>
        <x-slot:code>@verbatim<x-lifna::command-trigger />
<x-lifna::command-palette :items="$commands" />  {{-- [['label', 'href', 'group', 'icon', 'hint', 'shortcut'], …] --}}@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Contextual tabs" description="Sections of one object, as links with aria-current. They underline in ink, so the accent rail keeps meaning where you are in the app.">
        <x-lifna::tabs label="Project sections">
            <x-lifna::tab href="#navigation" :active="true">Environments</x-lifna::tab>
            <x-lifna::tab href="#navigation" count="148" countLabel="148 deployments">Deployments</x-lifna::tab>
            <x-lifna::tab href="#navigation">Backups</x-lifna::tab>
            <x-lifna::tab href="#navigation">Settings</x-lifna::tab>
        </x-lifna::tabs>
    </x-sc::example>
</div>
