@php
    // Requests per hour, in thousands. Every figure on this page is computed from these arrays so the totals agree.
    $hours = array_map(fn ($h) => sprintf('%02d:00', $h), range(0, 23));
    $ok = [212, 198, 176, 160, 151, 158, 190, 248, 312, 356, 381, 397, 402, 395, 388, 391, 404, 418, 433, 452, 470, 441, 362, 281];
    $client = array_map(fn ($v) => round($v * 0.045, 1), $ok);
    $server = [0.2, 0.1, 0.1, 0.1, 0.1, 0.2, 0.2, 0.4, 3.9, 2.6, 0.5, 0.4, 0.3, 0.3, 0.4, 0.3, 0.4, 0.3, 0.5, 0.4, 0.6, 0.4, 0.3, 0.2];
    $p95 = [182, 175, 171, 169, 168, 170, 178, 190, 262, 240, 198, 193, 189, 184, 192, 186, 181, 178, 185, 190, 183, 179, 176, 174];
    $p50 = array_map(fn ($v) => round($v * 0.46), $p95);
    $total = array_sum($ok) + array_sum($client) + array_sum($server);
    $errRate = array_sum($server) / $total * 100;
    $k = fn ($v) => $v >= 1000 ? round($v / 1000, 2).'M' : rtrim(rtrim(number_format($v, 1), '0'), '.').'k';
    $deployments = [
        ['status' => 'running', 'label' => 'Building', 'sha' => 'a3f9e21', 'message' => 'Cache product images at the edge and serve WebP to browsers that support it', 'branch' => 'main', 'who' => 'Sam Reyes', 'when' => 'Just now', 'took' => '0m 41s'],
        ['status' => 'success', 'label' => 'Live', 'sha' => '9c41d07', 'message' => 'Fix checkout rounding on discounted totals', 'branch' => 'main', 'who' => 'Ada Okafor', 'when' => '2 hours ago', 'took' => '1m 52s'],
        ['status' => 'danger', 'label' => 'Failed', 'sha' => '51be8aa', 'message' => 'Upgrade to Drupal 11.1 and replace the deprecated search_api_solr_legacy module', 'branch' => 'upgrade/drupal-11-1-with-solr-migration', 'who' => 'Ada Okafor', 'when' => '5 hours ago', 'took' => '3m 08s'],
        ['status' => 'neutral', 'label' => 'Superseded', 'sha' => 'e0d2c19', 'message' => 'Add search facets for materials', 'branch' => 'main', 'who' => 'Lifna Pilot', 'when' => 'Yesterday', 'took' => '1m 47s'],
    ];
    $badge = ['running' => 'accent', 'success' => 'success', 'danger' => 'danger', 'neutral' => 'neutral'];
@endphp
<div class="mx-auto max-w-6xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="acme-storefront-eu-replatform" :breadcrumbs="[
        ['label' => 'Acme Studio', 'url' => '#overview'],
        ['label' => 'Projects', 'url' => '#overview'],
        ['label' => 'Production', 'items' => [
            ['label' => 'Production', 'url' => '#overview', 'meta' => 'main · shop.acme-storefront.eu', 'icon' => 'lucide:globe', 'active' => true],
            ['label' => 'Staging', 'url' => '#overview', 'meta' => 'develop · staging.acme-storefront.eu', 'icon' => 'lucide:flask-conical'],
            ['label' => 'Preview #48', 'url' => '#overview', 'meta' => 'feature/search-facets', 'icon' => 'lucide:git-branch'],
        ]],
    ]">
        <x-slot:meta>
            <span class="flex items-center gap-1.5"><x-lifna::status-dot tone="success" label="Healthy" />Healthy</span>
            <span class="flex items-center gap-1.5 font-mono text-xs"><iconify-icon icon="lucide:git-branch" class="text-fg-muted" aria-hidden="true"></iconify-icon>main</span>
            <x-lifna::link href="#overview" :subtle="true" class="inline-flex min-h-6 items-center break-all font-mono text-xs">shop.acme-storefront.eu</x-lifna::link>
            <span class="font-mono text-xs">PHP 8.3 · Drupal 11.0.5</span>
        </x-slot:meta>
        <x-slot:actions>
            {{-- On phones the secondary actions fold into a menu so Deploy stays in reach. --}}
            <x-lifna::button variant="secondary" icon="lucide:terminal" class="hidden sm:inline-flex">Shell</x-lifna::button>
            <x-lifna::button variant="secondary" icon="lucide:archive" type="button" data-demo-toast class="hidden sm:inline-flex">Back up</x-lifna::button>
            <x-lifna::dropdown id="overview-more" align="right" class="sm:hidden" ariaLabel="More actions" icon="lucide:ellipsis">
                <x-lifna::dropdown-item icon="lucide:terminal">Open a shell</x-lifna::dropdown-item>
                <x-lifna::dropdown-item icon="lucide:archive" data-demo-toast>Back up now</x-lifna::dropdown-item>
            </x-lifna::dropdown>
            <x-lifna::button icon="lucide:rocket" type="button">Deploy</x-lifna::button>
        </x-slot:actions>
    </x-lifna::page-header>

    <x-lifna::tabs label="Environment" class="mb-6">
        <x-lifna::tab href="#overview" :active="true">Overview</x-lifna::tab>
        <x-lifna::tab href="#overview" count="148" countLabel="148 deployments">Deployments</x-lifna::tab>
        <x-lifna::tab href="#overview">Logs</x-lifna::tab>
        <x-lifna::tab href="#overview">Variables</x-lifna::tab>
        <x-lifna::tab href="#overview">Domains</x-lifna::tab>
        <x-lifna::tab href="#overview">Workers</x-lifna::tab>
        <x-lifna::tab href="#project-settings">Settings</x-lifna::tab>
    </x-lifna::tabs>

    <h2 class="sr-only">Last 24 hours</h2>
    <x-lifna::stats class="mb-6" :items="[
        ['label' => 'Requests · 24h', 'value' => $k($total), 'delta' => '6.1%', 'trend' => 'up'],
        ['label' => 'Server errors', 'value' => number_format($errRate, 2).'%', 'delta' => '0.01 pts', 'trend' => 'down', 'good' => true],
        ['label' => 'p95 response', 'value' => end($p95).' ms', 'delta' => '8 ms', 'trend' => 'down', 'good' => true],
        ['label' => 'Uptime · 30 days', 'value' => '99.98%', 'hint' => 'Last incident 12 days ago'],
    ]" />

    <x-lifna::chart-panel title="Traffic" subtitle="Last 24 hours, UTC" icon="lucide:activity" class="mb-8">
        <x-slot:actions>
            <div class="inline-flex items-center gap-px rounded-control border border-line bg-subtle p-0.5 text-xs" role="group" aria-label="Period">
                @foreach (['1h' => false, '24h' => true, '7d' => false, '30d' => false] as $p => $on)
                    <button type="button" aria-pressed="{{ $on ? 'true' : 'false' }}" class="h-7 min-w-8 rounded-[4px] px-2 text-fg-muted hover:text-fg aria-pressed:bg-surface aria-pressed:font-medium aria-pressed:text-fg aria-pressed:shadow-surface">{{ $p }}</button>
                @endforeach
            </div>
        </x-slot:actions>
        <x-lifna::chart type="bar" title="Requests per hour by status" :value="$k($total)" :wide="true" height="h-36" :totals="true" :labels="$hours" :level="3"
            description="Mostly successful traffic peaking at 20:00, with a burst of server errors at 08:00 during a deployment."
            :format="fn ($v) => $k($v)"
            :series="[
                ['label' => '2xx and 3xx', 'values' => $ok, 'tone' => 'faint'],
                ['label' => '4xx', 'values' => $client, 'tone' => 'grey'],
                ['label' => '5xx', 'values' => $server, 'tone' => 'danger'],
            ]" />
        <x-lifna::chart title="Response time, milliseconds" :value="end($p95).' ms'" :labels="$hours" :format="fn ($v) => round($v).' ms'" :level="3" height="h-28"
            description="p95 steady around 180 ms with one spike to 262 ms at 08:00."
            :series="[['label' => 'p95', 'values' => $p95, 'tone' => 'ink'], ['label' => 'p50', 'values' => $p50, 'tone' => 'grey']]" />
        <x-lifna::chart title="PHP workers busy, percent" value="38%" :labels="$hours" :max="100" :format="fn ($v) => round($v).'%'" :level="3" height="h-28"
            description="Worker use follows traffic and stays under 40 percent."
            :series="[['label' => 'Busy', 'values' => array_map(fn ($v) => round($v / 12.4), $ok), 'tone' => 'accent']]" :stats="[['label' => 'Peak', 'value' => round(max($ok) / 12.4).'%']]" />
        <x-slot:footer>
            <span>fsn1 · Falkenstein</span><span>2 × CCX23</span><span>Updated 14:02:11 UTC</span>
        </x-slot:footer>
    </x-lifna::chart-panel>

    <div class="mb-3 flex flex-wrap items-end justify-between gap-2">
        <h2 class="text-sm font-semibold text-fg">Recent deployments</h2>
        <x-lifna::button variant="ghost" size="sm" iconRight="lucide:arrow-right" href="#overview">All deployments</x-lifna::button>
    </div>
    {{-- Table pattern: hairline rows, mono for machine facts; below 640px each row becomes a labelled block. --}}
    <x-lifna::table caption="Recent deployments">
        <thead>
            <tr class="border-b border-line text-left text-xs text-fg-muted">
                <th scope="col" class="px-4 py-2 font-medium">Status</th>
                <th scope="col" class="px-4 py-2 font-medium">Commit</th>
                <th scope="col" class="px-4 py-2 font-medium">Author</th>
                <th scope="col" class="px-4 py-2 text-right font-medium">Duration</th>
                <th scope="col" class="w-12 px-4 py-2"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-line">
            @foreach ($deployments as $i => $d)
                <tr class="hover:bg-subtle/60">
                    <td class="whitespace-nowrap px-4 py-3 align-top" data-label="Status"><x-lifna::badge :tone="$badge[$d['status']]" :pulse="$d['status'] === 'running'">{{ $d['label'] }}</x-lifna::badge></td>
                    <td class="px-4 py-3 align-top" data-primary>
                        <p class="max-w-xl break-words font-medium text-fg">{{ $d['message'] }}</p>
                        <p class="mt-0.5 flex flex-wrap items-center gap-x-2 font-mono text-xs text-fg-muted"><span>{{ $d['sha'] }}</span><span class="flex min-w-0 items-center gap-1 break-all"><iconify-icon icon="lucide:git-branch" aria-hidden="true"></iconify-icon>{{ $d['branch'] }}</span></p>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 align-top text-fg-muted" data-label="Author">{{ $d['who'] }}<span class="block text-xs max-sm:inline max-sm:before:content-['_·_']">{{ $d['when'] }}</span></td>
                    <td class="whitespace-nowrap px-4 py-3 text-right align-top font-mono text-xs tabular-nums text-fg-muted" data-label="Duration">{{ $d['took'] }}</td>
                    <td class="px-4 py-2 text-right align-top" data-label="Actions">
                        <x-lifna::dropdown :id="'dep-'.$i" align="right" variant="ghost" size="sm" icon="lucide:ellipsis" :ariaLabel="'Actions for '.$d['sha']">
                            <x-lifna::dropdown-item icon="lucide:scroll-text">View log</x-lifna::dropdown-item>
                            <x-lifna::dropdown-item icon="lucide:rotate-ccw" :disabled="$d['status'] === 'running'">Redeploy</x-lifna::dropdown-item>
                            <x-lifna::dropdown-separator />
                            <x-lifna::dropdown-item icon="lucide:undo-2" :danger="true" :disabled="$d['status'] !== 'success'">Roll back to this</x-lifna::dropdown-item>
                        </x-lifna::dropdown>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-lifna::table>

    <div class="mb-3 mt-8 flex flex-wrap items-end justify-between gap-2">
        <div>
            <h2 class="text-sm font-semibold text-fg">Where it runs</h2>
            <p class="mt-0.5 text-sm text-fg-muted">This project is on a dedicated Pod. See every site on it under Servers.</p>
        </div>
        <x-lifna::button variant="ghost" size="sm" iconRight="lucide:arrow-right" href="#servers">Servers</x-lifna::button>
    </div>
    <x-lifna::resource-tree :level="3" :groups="[[
        'name' => 'pod-fsn1-2', 'icon' => 'lucide:server', 'mono' => true, 'tag' => 'Dedicated', 'meta' => ['fsn1 · Falkenstein', ['CCX23 · 4 vCPU · 16 GB', 'mono' => true]], 'itemsLabel' => 'Sites on pod-fsn1-2', 'status' => 'success', 'state' => 'Healthy', 'href' => '#servers',
        'metrics' => [['label' => 'CPU', 'value' => 38], ['label' => 'Memory', 'value' => 61], ['label' => 'Disk', 'value' => 44]],
        'items' => [[
            'name' => 'acme-storefront-eu-replatform', 'detail' => 'shop.acme-storefront.eu',
            'childrenLabel' => 'Environments', 'children' => [
                ['name' => 'Production', 'meta' => ['main', '2 workers'], 'status' => 'success', 'state' => 'Live', 'href' => '#project-settings'],
                ['name' => 'Staging', 'meta' => ['develop', '1 worker'], 'status' => 'success', 'state' => 'Live', 'href' => '#project-settings'],
                ['name' => 'Preview #48', 'meta' => ['feature/search-facets'], 'status' => 'running', 'state' => 'Building', 'href' => '#project-settings'],
            ],
            'resourcesLabel' => 'Shared by these environments', 'resources' => [
                ['name' => 'MySQL 8.4', 'icon' => 'lucide:database', 'meta' => '4.2 GB', 'status' => 'success'],
                ['name' => 'Redis 7', 'icon' => 'lucide:layers', 'meta' => '210 MB', 'status' => 'warning', 'state' => 'Near memory limit'],
            ],
        ]],
    ]]" />
</div>
