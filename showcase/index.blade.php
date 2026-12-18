@php
    $tiers = [
        ['label' => 'Edge', 'nodes' => [
            ['name' => 'Router', 'icon' => 'lucide:globe', 'meta' => 'acme.shop · TLS', 'status' => 'success'],
            ['name' => 'CDN', 'icon' => 'lucide:zap', 'meta' => '94% cache hits', 'status' => 'success'],
        ]],
        ['label' => 'Compute', 'nodes' => [
            ['name' => 'web', 'icon' => 'lucide:server', 'meta' => '2 × 1 vCPU · fsn1', 'status' => 'success', 'href' => '#overview'],
            ['name' => 'worker', 'icon' => 'lucide:cpu', 'meta' => 'queue: default', 'status' => 'running', 'href' => '#overview'],
            ['name' => 'scheduler', 'icon' => 'lucide:clock', 'meta' => 'every minute', 'status' => 'success'],
        ]],
        ['label' => 'Data', 'nodes' => [
            ['name' => 'MySQL 8.4', 'icon' => 'lucide:database', 'meta' => '4.2 GB · daily backup', 'status' => 'success'],
            ['name' => 'Redis', 'icon' => 'lucide:layers', 'meta' => '182 MB', 'status' => 'warning'],
            ['name' => 'Object storage', 'icon' => 'lucide:hard-drive', 'meta' => 'nbg1 · 38 GB', 'status' => 'success'],
        ]],
    ];
    $requests = [212, 240, 231, 260, 302, 288, 275, 310, 356, 342, 330, 365, 401, 388, 372, 360, 395, 420, 411, 398, 430, 452, 440, 468];
    $errors = [2, 1, 3, 2, 2, 4, 1, 2, 9, 6, 2, 3, 2, 1, 2, 3, 2, 1, 2, 2, 3, 1, 2, 1];
    $p95 = [182, 175, 190, 186, 201, 195, 188, 204, 262, 240, 198, 193, 189, 184, 192, 186, 181, 178, 185, 190, 183, 179, 176, 174];
    $hours = array_map(fn ($h) => sprintf('%02d:00', $h), range(0, 23));
    $deployments = [
        ['status' => 'running', 'label' => 'Building', 'sha' => 'a3f9e21', 'message' => 'Cache product images at the edge', 'branch' => 'main', 'who' => 'Sam Reyes', 'when' => 'just now', 'took' => '0m 41s'],
        ['status' => 'success', 'label' => 'Live', 'sha' => '9c41d07', 'message' => 'Fix checkout rounding on discounted totals', 'branch' => 'main', 'who' => 'Ada Okafor', 'when' => '2h ago', 'took' => '1m 52s'],
        ['status' => 'danger', 'label' => 'Failed', 'sha' => '51be8aa', 'message' => 'Upgrade to Drupal 11.1', 'branch' => 'upgrade/d11', 'who' => 'Ada Okafor', 'when' => '5h ago', 'took' => '3m 08s'],
        ['status' => 'neutral', 'label' => 'Superseded', 'sha' => 'e0d2c19', 'message' => 'Add search facets for materials', 'branch' => 'main', 'who' => 'Lifna Pilot', 'when' => 'yesterday', 'took' => '1m 47s'],
    ];
    $toneBadge = ['running' => 'accent', 'success' => 'success', 'danger' => 'danger', 'neutral' => 'neutral'];
    $palette = ['canvas', 'surface', 'subtle', 'line', 'line-strong', 'fg-subtle', 'fg-muted', 'fg'];
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lifna design system</title>
    <meta name="claude:search" content="A clickable showcase of the Lifna design system: a developer hosting console with a project overview, traffic charts, an infrastructure map, deployments, settings and loading, empty, success and error states. Monochrome ink interface with a single violet accent, in light and dark themes. Also a style guide and UI kit.">
    <x-lifna::theme-script />
    <style>
        /*__STYLES__*/
    </style>
</head>

<body class="min-h-screen text-sm">
    {{-- Mobile bar: the sidebar collapses into a sheet under 768px. --}}
    <div class="sticky top-0 z-30 flex h-12 items-center justify-between border-b border-line bg-surface px-4 md:hidden">
        <x-lifna::logo />
        <button type="button" data-menu class="flex h-8 w-8 items-center justify-center rounded-control text-fg-muted hover:bg-subtle" aria-label="Open navigation">
            <iconify-icon icon="lucide:menu" class="text-lg"></iconify-icon>
        </button>
    </div>

    <div class="flex">
        <aside data-sidebar class="fixed inset-y-0 left-0 z-40 hidden w-60 flex-col border-r border-line bg-canvas md:sticky md:top-0 md:flex md:h-screen">
            <div class="flex h-14 items-center justify-between px-4">
                <x-lifna::logo product="Cloud" />
                <x-lifna::kbd>⌘K</x-lifna::kbd>
            </div>
            <div class="px-3">
                <button type="button" class="flex w-full items-center gap-2 rounded-control border border-line bg-surface px-2.5 py-1.5 text-left shadow-surface hover:border-line-strong">
                    <span class="flex h-5 w-5 items-center justify-center rounded-[4px] bg-fg font-mono text-2xs font-semibold text-fg-inverse">AS</span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-medium text-fg">Acme Studio</span>
                    </span>
                    <iconify-icon icon="lucide:chevrons-up-down" class="text-fg-subtle"></iconify-icon>
                </button>
            </div>
            <nav class="flex-1 overflow-y-auto px-3 pb-4" aria-label="Main">
                <x-lifna::nav-section>
                    <div class="pt-3"></div>
                    <x-lifna::nav-item href="#overview" icon="lucide:layout-grid" data-view-link="overview">Overview</x-lifna::nav-item>
                    <x-lifna::nav-item href="#overview" icon="lucide:git-pull-request-arrow" count="2">Tasks</x-lifna::nav-item>
                    <x-lifna::nav-item href="#overview" icon="lucide:activity">Activity</x-lifna::nav-item>
                </x-lifna::nav-section>
                <x-lifna::nav-section title="acme-storefront">
                    <x-lifna::nav-item href="#overview" icon="lucide:rocket">Deployments</x-lifna::nav-item>
                    <x-lifna::nav-item href="#overview" icon="lucide:network">Infrastructure</x-lifna::nav-item>
                    <x-lifna::nav-item href="#overview" icon="lucide:archive">Backups</x-lifna::nav-item>
                    <x-lifna::nav-item href="#project-settings" icon="lucide:settings-2" data-view-link="project-settings">Settings</x-lifna::nav-item>
                </x-lifna::nav-section>
                <x-lifna::nav-section title="Design system">
                    <x-lifna::nav-item href="#foundations" icon="lucide:swatch-book" data-view-link="foundations">Foundations</x-lifna::nav-item>
                    <x-lifna::nav-item href="#states" icon="lucide:shapes" data-view-link="states">States</x-lifna::nav-item>
                </x-lifna::nav-section>
            </nav>
            <div class="flex items-center justify-between border-t border-line px-4 py-3">
                <div class="flex min-w-0 items-center gap-2">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-subtle font-mono text-2xs text-fg-muted">AO</span>
                    <span class="truncate text-sm text-fg-muted">Ada Okafor</span>
                </div>
                <x-lifna::theme-toggle />
            </div>
        </aside>

        <main class="min-w-0 flex-1">
            {{-- ───────────── Overview ───────────── --}}
            <section data-view="overview" class="mx-auto max-w-6xl px-4 py-6 md:px-8 md:py-8">
                <x-lifna::page-header title="acme-storefront" :breadcrumbs="[['label' => 'Acme Studio', 'url' => '#overview'], ['label' => 'Projects', 'url' => '#overview'], ['label' => 'Production', 'items' => [
                    ['label' => 'Production', 'url' => '#overview', 'meta' => 'main · acme.shop', 'icon' => 'lucide:globe', 'active' => true],
                    ['label' => 'Staging', 'url' => '#overview', 'meta' => 'develop · staging.acme.shop', 'icon' => 'lucide:flask-conical'],
                    ['label' => 'Preview #48', 'url' => '#overview', 'meta' => 'feature/search', 'icon' => 'lucide:git-branch'],
                ]]]">
                    <x-slot:meta>
                        <span class="flex items-center gap-1.5"><x-lifna::status-dot tone="success" label="Healthy" />Healthy</span>
                        <span class="flex items-center gap-1.5 font-mono text-xs"><iconify-icon icon="lucide:git-branch" class="text-fg-subtle"></iconify-icon>main</span>
                        <a href="#overview" class="flex items-center gap-1 font-mono text-xs text-fg-muted hover:text-fg">acme.shop<iconify-icon icon="lucide:arrow-up-right" class="text-fg-subtle"></iconify-icon></a>
                        <span class="font-mono text-xs">PHP 8.3 · Drupal 11.0.5</span>
                    </x-slot:meta>
                    <x-slot:actions>
                        <x-lifna::button variant="secondary" icon="lucide:terminal">Shell</x-lifna::button>
                        <x-lifna::button variant="secondary" icon="lucide:archive">Back up</x-lifna::button>
                        <x-lifna::button icon="lucide:rocket" :loading="false">Deploy</x-lifna::button>
                    </x-slot:actions>
                </x-lifna::page-header>

                <x-lifna::tabs label="Environment" class="mb-6">
                    <x-lifna::tab href="#overview" :active="true">Overview</x-lifna::tab>
                    <x-lifna::tab href="#overview" count="148">Deployments</x-lifna::tab>
                    <x-lifna::tab href="#overview">Logs</x-lifna::tab>
                    <x-lifna::tab href="#overview">Variables</x-lifna::tab>
                    <x-lifna::tab href="#overview">Domains</x-lifna::tab>
                    <x-lifna::tab href="#project-settings">Settings</x-lifna::tab>
                </x-lifna::tabs>

                <x-lifna::stats class="mb-6" :items="[
                    ['label' => 'Requests · 24h', 'value' => '8.42M', 'delta' => '6.1%', 'trend' => 'up'],
                    ['label' => 'Error rate', 'value' => '0.04%', 'delta' => '0.01', 'trend' => 'down', 'good' => true],
                    ['label' => 'p95 response', 'value' => '174 ms', 'delta' => '8 ms', 'trend' => 'down', 'good' => true],
                    ['label' => 'Uptime · 30d', 'value' => '99.98%', 'hint' => 'Last incident 12 days ago'],
                ]" />

                <x-lifna::chart-panel title="Traffic" subtitle="last 24 hours · UTC" icon="lucide:activity" class="mb-6">
                    <x-slot:actions>
                        <div class="inline-flex items-center gap-px rounded-control border border-line bg-subtle p-0.5 text-xs">
                            <button type="button" class="h-6 rounded-[4px] px-2 text-fg-subtle hover:text-fg">1h</button>
                            <button type="button" class="h-6 rounded-[4px] bg-surface px-2 font-medium text-fg shadow-surface">24h</button>
                            <button type="button" class="h-6 rounded-[4px] px-2 text-fg-subtle hover:text-fg">7d</button>
                            <button type="button" class="h-6 rounded-[4px] px-2 text-fg-subtle hover:text-fg">30d</button>
                        </div>
                    </x-slot:actions>
                    <x-lifna::chart type="bar" title="Requests by status" value="8,420,118" :wide="true" height="h-32" :totals="true" :labels="$hours"
                        :format="fn ($v) => $v >= 1000 ? round($v / 1000, 1).'k' : (string) round($v)"
                        :series="[
                            ['label' => '2xx', 'values' => $requests, 'tone' => 'faint'],
                            ['label' => '4xx', 'values' => array_map(fn ($v) => round($v * 0.06), $requests), 'tone' => 'grey'],
                            ['label' => '5xx', 'values' => array_map(fn ($v) => $v * 3, $errors), 'tone' => 'danger'],
                        ]" />
                    <x-lifna::chart title="p95 response time" value="174 ms" :labels="$hours" :format="fn ($v) => round($v).' ms'"
                        :series="[['label' => 'p95', 'values' => $p95, 'tone' => 'ink']]" :stats="[['label' => 'avg', 'value' => '191 ms']]" />
                    <x-lifna::chart title="PHP workers busy" value="38%" :labels="$hours" :max="100" :format="fn ($v) => round($v).'%'"
                        :series="[['label' => 'Busy', 'values' => array_map(fn ($v) => round($v / 12), $requests), 'tone' => 'accent']]" :stats="[['label' => 'peak', 'value' => '39%']]" />
                    <x-slot:footer>
                        <span>fsn1 · Falkenstein</span><span>2 × CX22</span><span>Updated 14:02:11</span>
                    </x-slot:footer>
                </x-lifna::chart-panel>

                <div class="mb-3 flex items-end justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-fg">Infrastructure</h2>
                        <p class="mt-0.5 text-sm text-fg-muted">How a request reaches your site. Select a service for logs and metrics.</p>
                    </div>
                    <x-lifna::button variant="ghost" size="sm" iconRight="lucide:arrow-right" href="#overview">Open map</x-lifna::button>
                </div>
                <x-lifna::topology :tiers="$tiers" class="mb-8" />

                <div class="mb-3 flex items-end justify-between">
                    <h2 class="text-sm font-semibold text-fg">Recent deployments</h2>
                    <x-lifna::button variant="ghost" size="sm" iconRight="lucide:arrow-right" href="#overview">All deployments</x-lifna::button>
                </div>
                {{-- Table pattern: hairline rows, mono for machine facts, actions revealed on hover. --}}
                <div class="overflow-x-auto rounded-card border border-line bg-surface shadow-surface">
                    <table class="w-full min-w-[640px] text-sm">
                        <thead>
                            <tr class="border-b border-line text-left text-xs text-fg-subtle">
                                <th class="px-4 py-2 font-medium">Status</th>
                                <th class="px-4 py-2 font-medium">Commit</th>
                                <th class="px-4 py-2 font-medium">Author</th>
                                <th class="px-4 py-2 text-right font-medium">Duration</th>
                                <th class="w-10 px-4 py-2"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($deployments as $d)
                                <tr class="group hover:bg-subtle/60">
                                    <td class="whitespace-nowrap px-4 py-3"><x-lifna::badge :tone="$toneBadge[$d['status']]" :pulse="$d['status'] === 'running'">{{ $d['label'] }}</x-lifna::badge></td>
                                    <td class="px-4 py-3">
                                        <p class="truncate font-medium text-fg">{{ $d['message'] }}</p>
                                        <p class="mt-0.5 flex items-center gap-2 font-mono text-2xs text-fg-subtle"><span>{{ $d['sha'] }}</span><span class="flex items-center gap-1"><iconify-icon icon="lucide:git-branch"></iconify-icon>{{ $d['branch'] }}</span></p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-fg-muted">{{ $d['who'] }}<span class="block text-2xs text-fg-subtle">{{ $d['when'] }}</span></td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right font-mono text-xs tabular-nums text-fg-muted">{{ $d['took'] }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <button type="button" class="flex h-7 w-7 items-center justify-center rounded-control text-fg-subtle opacity-0 hover:bg-surface hover:text-fg focus:opacity-100 group-hover:opacity-100" aria-label="More actions"><iconify-icon icon="lucide:ellipsis"></iconify-icon></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- ───────────── Settings ───────────── --}}
            <section data-view="project-settings" hidden class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
                <x-lifna::page-header title="Settings" subtitle="acme-storefront · Production" :breadcrumbs="[['label' => 'Acme Studio', 'url' => '#overview'], ['label' => 'acme-storefront', 'url' => '#overview']]" />
                <div class="grid gap-8 lg:grid-cols-[180px_minmax(0,1fr)]">
                    <nav class="hidden flex-col gap-px lg:flex" aria-label="Settings">
                        @foreach (['General' => true, 'Build & deploy' => false, 'Domains' => false, 'Variables' => false, 'Backups' => false, 'Access' => false, 'Notifications' => false, 'Danger zone' => false] as $item => $on)
                            <a href="#project-settings" @class(['rounded-control px-2.5 py-1.5 text-sm', 'bg-subtle font-medium text-fg' => $on, 'text-fg-muted hover:text-fg' => !$on])>{{ $item }}</a>
                        @endforeach
                    </nav>
                    <div>
                        <x-lifna::settings-section title="General" description="How this project is named and where it runs.">
                            <x-lifna::settings-row label="Project name" for="name" :stacked="true">
                                <x-lifna::input id="name" value="acme-storefront" />
                            </x-lifna::settings-row>
                            <x-lifna::settings-row label="Region" description="Moving region copies data and needs a short maintenance window." for="region" :stacked="true">
                                <x-lifna::select id="region"><option>fsn1 · Falkenstein, DE</option><option>nbg1 · Nuremberg, DE</option><option>hel1 · Helsinki, FI</option></x-lifna::select>
                            </x-lifna::settings-row>
                            <x-slot:footer>
                                <span>Changes apply to all environments.</span>
                                <x-lifna::button size="sm">Save</x-lifna::button>
                            </x-slot:footer>
                        </x-lifna::settings-section>

                        <x-lifna::settings-section title="Build & deploy" description="What happens when you push to a tracked branch.">
                            <x-lifna::settings-row label="Deploy on push" description="Pushes to main deploy to Production straight away." for="auto">
                                <x-lifna::toggle id="auto" checked />
                            </x-lifna::settings-row>
                            <x-lifna::settings-row label="Require approval" description="A person approves each production deployment before it goes live." for="approval">
                                <x-lifna::toggle id="approval" checked />
                            </x-lifna::settings-row>
                            <x-lifna::settings-row label="Preview environments" description="Create a temporary environment for each pull request." for="preview">
                                <x-lifna::toggle id="preview" />
                            </x-lifna::settings-row>
                            <x-lifna::settings-row label="Build command" for="build" :stacked="true">
                                <x-lifna::textarea id="build" :mono="true" rows="3">composer install --no-dev --optimize-autoloader
drush deploy</x-lifna::textarea>
                                <x-lifna::field-error :messages="['drush deploy needs a database; run it in the release hook instead.']" />
                            </x-lifna::settings-row>
                            <x-slot:footer>
                                <span class="flex items-center gap-1.5"><iconify-icon icon="lucide:info" class="text-fg-subtle"></iconify-icon>Saved settings apply from the next deployment.</span>
                                <div class="flex gap-2"><x-lifna::button size="sm" variant="ghost" type="button">Reset</x-lifna::button><x-lifna::button size="sm">Save</x-lifna::button></div>
                            </x-slot:footer>
                        </x-lifna::settings-section>

                        <x-lifna::settings-section title="Danger zone" description="These actions can't be undone." :danger="true">
                            <x-lifna::settings-row label="Delete project" description="Removes every environment, backup and domain for acme-storefront.">
                                <x-lifna::button variant="danger" size="sm" type="button" onclick="openConfirmModal('confirm-delete')">Delete project</x-lifna::button>
                            </x-lifna::settings-row>
                        </x-lifna::settings-section>
                    </div>
                </div>
                <x-lifna::confirm-modal id="confirm-delete" action="#project-settings" title="Delete acme-storefront?" message="Every environment, backup and domain is removed. This can't be undone." confirmLabel="Delete project" />
            </section>

            {{-- ───────────── States ───────────── --}}
            <section data-view="states" hidden class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
                <x-lifna::page-header title="States" subtitle="Loading, empty, success and error, designed rather than left to chance." />
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <p class="mb-2 font-mono text-2xs uppercase tracking-[0.08em] text-fg-subtle">Loading</p>
                        <div class="rounded-card border border-line bg-surface p-4 shadow-surface">
                            <div class="flex items-center gap-3">
                                <x-lifna::skeleton class="h-8 w-8 rounded-full" />
                                <div class="flex-1 space-y-2"><x-lifna::skeleton class="h-3 w-2/5" /><x-lifna::skeleton class="h-2.5 w-3/5" /></div>
                            </div>
                            <div class="mt-4 space-y-2"><x-lifna::skeleton class="h-24" label="Loading metrics" /></div>
                            <div class="mt-4 flex items-center gap-2 text-xs text-fg-muted"><iconify-icon icon="lucide:loader-circle" class="animate-spin text-accent"></iconify-icon>Fetching metrics from fsn1…</div>
                        </div>
                    </div>
                    <div>
                        <p class="mb-2 font-mono text-2xs uppercase tracking-[0.08em] text-fg-subtle">Empty</p>
                        <div class="rounded-card border border-line bg-surface shadow-surface">
                            <x-lifna::empty-state icon="lucide:rocket" title="No deployments yet" description="Push to main or deploy by hand. Each deployment is built in isolation and kept for 30 days.">
                                <x-slot:action>
                                    <x-lifna::button variant="secondary" size="sm" icon="lucide:book-open" href="#states">Read the guide</x-lifna::button>
                                    <x-lifna::button size="sm" icon="lucide:rocket" type="button">Deploy now</x-lifna::button>
                                </x-slot:action>
                            </x-lifna::empty-state>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <p class="mb-2 font-mono text-2xs uppercase tracking-[0.08em] text-fg-subtle">Inline messages</p>
                        <x-lifna::alert tone="success" title="Backup complete">4.2 GB written to nbg1 in 1m 12s.</x-lifna::alert>
                        <x-lifna::alert tone="danger" title="Deployment 51be8aa failed">
                            <code class="font-mono text-xs">drush updb</code> exited with code 1 at step 4 of 6.
                            <x-slot:actions><x-lifna::button size="sm" variant="secondary" type="button" icon="lucide:scroll-text">View log</x-lifna::button><x-lifna::button size="sm" variant="ghost" type="button" icon="lucide:rotate-ccw">Retry</x-lifna::button></x-slot:actions>
                        </x-lifna::alert>
                        <x-lifna::alert tone="warning" title="Redis is at 82% of its memory">Keys will be evicted at 100%. Raise the limit or shorten cache lifetimes.</x-lifna::alert>
                        <x-lifna::alert tone="info">Drupal 11.1.2 is available. It includes 2 security fixes.</x-lifna::alert>
                    </div>
                    <div class="space-y-3">
                        <p class="mb-2 font-mono text-2xs uppercase tracking-[0.08em] text-fg-subtle">Toasts</p>
                        <x-lifna::toast tone="success" :auto-dismiss-ms="0">Deployment <span class="font-mono text-xs">9c41d07</span> is live.</x-lifna::toast>
                        <x-lifna::toast tone="error" :auto-dismiss-ms="0">Couldn't reach the shell. Try again in a moment.</x-lifna::toast>
                        <p class="pt-4 font-mono text-2xs uppercase tracking-[0.08em] text-fg-subtle">Usage</p>
                        <div class="space-y-4 rounded-card border border-line bg-surface p-4 shadow-surface">
                            <x-lifna::usage-meter label="Disk" :used="18.4" :quota="40" unit="GB" />
                            <x-lifna::usage-meter label="Redis memory" :used="210" :quota="256" unit="MB" :decimals="0" />
                            <x-lifna::usage-meter label="Build minutes" :used="1000" :quota="1000" unit="min" :decimals="0" />
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <p class="mb-2 font-mono text-2xs uppercase tracking-[0.08em] text-fg-subtle">Actions</p>
                        <div class="flex flex-wrap items-center gap-2 rounded-card border border-line bg-surface p-4 shadow-surface">
                            <x-lifna::button type="button">Primary</x-lifna::button>
                            <x-lifna::button variant="secondary" type="button">Secondary</x-lifna::button>
                            <x-lifna::button variant="ghost" type="button">Ghost</x-lifna::button>
                            <x-lifna::button variant="accent" type="button" icon="lucide:sparkles">Accent</x-lifna::button>
                            <x-lifna::button variant="danger" type="button">Danger</x-lifna::button>
                            <x-lifna::button variant="warning" type="button">Warning</x-lifna::button>
                            <x-lifna::button :loading="true" type="button">Deploying</x-lifna::button>
                            <x-lifna::button variant="secondary" type="button" disabled>Disabled</x-lifna::button>
                            <span class="mx-2 h-5 w-px bg-line"></span>
                            <x-lifna::badge tone="success">Live</x-lifna::badge>
                            <x-lifna::badge tone="accent" :pulse="true">Building</x-lifna::badge>
                            <x-lifna::badge tone="warning">Degraded</x-lifna::badge>
                            <x-lifna::badge tone="danger">Failed</x-lifna::badge>
                            <x-lifna::badge>Queued</x-lifna::badge>
                            <span class="mx-2 h-5 w-px bg-line"></span>
                            <span class="flex items-center gap-3">
                                <x-lifna::status-dot tone="success" /><x-lifna::status-dot tone="running" /><x-lifna::status-dot tone="warning" /><x-lifna::status-dot tone="danger" /><x-lifna::status-dot tone="pending" /><x-lifna::status-dot />
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ───────────── Foundations ───────────── --}}
            <section data-view="foundations" hidden class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
                <x-lifna::page-header title="Foundations" subtitle="Ink and signal: a monochrome product where colour always means something." />

                <div class="grid gap-x-10 gap-y-8 md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)]">
                    <div>
                        <h2 class="text-sm font-semibold">Ink</h2>
                        <p class="mt-1 text-fg-muted">Eight neutrals carry the whole interface: surfaces, hairlines and three weights of text. Primary actions are ink, not colour.</p>
                    </div>
                    <div class="grid grid-cols-4 gap-px overflow-hidden rounded-card border border-line bg-line sm:grid-cols-8">
                        @foreach ($palette as $name)
                            <div class="bg-surface">
                                <div class="h-14" style="background: rgb(var(--lifna-{{ $name }}))"></div>
                                <p class="px-2 py-1.5 font-mono text-2xs text-fg-muted">{{ $name }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold">Signal</h2>
                        <p class="mt-1 text-fg-muted">Lifna violet marks focus, the current place, selection and work in progress. Status colours appear only for status.</p>
                    </div>
                    <div class="grid grid-cols-5 gap-px overflow-hidden rounded-card border border-line bg-line">
                        @foreach (['accent' => 'focus · current · running', 'success' => 'healthy · live', 'warning' => 'needs attention', 'danger' => 'failed · destructive', 'info' => 'neutral notice'] as $name => $use)
                            <div class="bg-surface">
                                <div class="h-14" style="background: rgb(var(--lifna-{{ $name }}))"></div>
                                <p class="px-2 pt-1.5 font-mono text-2xs text-fg">{{ $name }}</p>
                                <p class="px-2 pb-1.5 text-2xs text-fg-subtle">{{ $use }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold">Type</h2>
                        <p class="mt-1 text-fg-muted">Inter for people, JetBrains Mono for machines: commits, hosts, regions, durations and every number you might compare.</p>
                    </div>
                    <div class="divide-y divide-line rounded-card border border-line bg-surface shadow-surface">
                        @foreach ([['text-xl font-semibold tracking-[-0.015em]', 'Page title', '20 / 28 semibold'], ['text-sm font-semibold', 'Section heading', '14 / 20 semibold'], ['text-sm', 'Body text explains what a setting does and why it matters.', '14 / 20 regular'], ['text-xs text-fg-muted', 'Helper and meta text', '12 / 16 regular'], ['font-mono text-2xs uppercase tracking-[0.08em] text-fg-subtle', 'Group label', 'mono 11 caps'], ['font-mono text-lg font-medium tracking-tight', '8,420,118 · 174 ms', 'mono 18 metric']] as [$cls, $sample, $spec])
                            <div class="flex items-baseline justify-between gap-4 px-4 py-3">
                                <span class="{{ $cls }} truncate">{{ $sample }}</span>
                                <span class="flex-shrink-0 font-mono text-2xs text-fg-subtle">{{ $spec }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold">Shape and depth</h2>
                        <p class="mt-1 text-fg-muted">6px controls, 10px panels. Hairlines separate; shadows are kept for what floats above the page.</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="flex h-24 items-end rounded-control border border-line-strong bg-surface p-3 font-mono text-2xs text-fg-subtle">control · 6px</div>
                        <div class="flex h-24 items-end rounded-card border border-line bg-surface p-3 font-mono text-2xs text-fg-subtle shadow-surface">panel · 10px · surface</div>
                        <div class="flex h-24 items-end rounded-card border border-line bg-surface p-3 font-mono text-2xs text-fg-subtle shadow-overlay">overlay · menus, toasts</div>
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold">The mark</h2>
                        <p class="mt-1 text-fg-muted">An ink block, an L, and one signal dot: the rule of the system, drawn small.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-8 rounded-card border border-line bg-surface p-6 shadow-surface">
                        <x-lifna::logo size="lg" />
                        <x-lifna::logo product="Pilot" />
                        <x-lifna::logo product="Cloud" />
                        <x-lifna::logo :wordmark="false" size="lg" />
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        (function() {
            var views = document.querySelectorAll('[data-view]');
            var show = function() {
                var id = (location.hash || '#overview').slice(1);
                if (!document.querySelector('[data-view="' + id + '"]')) id = 'overview';
                views.forEach(function(v) { v.hidden = v.dataset.view !== id; });
                // Re-mark the sidebar so the rail follows the page you are on.
                document.querySelectorAll('[data-view-link]').forEach(function(a) {
                    var on = a.dataset.viewLink === id;
                    a.toggleAttribute('aria-current', on);
                    a.classList.toggle('bg-subtle', on);
                    a.classList.toggle('font-medium', on);
                    a.classList.toggle('text-fg', on);
                    a.classList.toggle('text-fg-muted', !on);
                    var rail = a.querySelector('[data-rail]');
                    if (on && !rail) {
                        rail = document.createElement('span');
                        rail.dataset.rail = '';
                        rail.className = 'absolute left-0 top-2 bottom-2 w-[2px] rounded-r-full bg-accent';
                        a.prepend(rail);
                    }
                    if (!on && rail) rail.remove();
                });
                document.querySelector('[data-sidebar]').classList.remove('!flex');
                window.scrollTo(0, 0);
            };
            window.addEventListener('hashchange', show);
            document.querySelector('[data-menu]').addEventListener('click', function() {
                document.querySelector('[data-sidebar]').classList.toggle('!flex');
            });
            show();
        })();
    </script>
</body>

</html>
