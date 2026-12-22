{{-- Master-detail with a context panel: deployments on the left, the open one in the middle, its facts on the right. --}}
@php
    $deploys = [
        ['sha' => 'a3f9e21', 'title' => 'Cache product images at the edge and serve WebP', 'status' => 'running', 'state' => 'Building', 'branch' => 'main', 'time' => 'now'],
        ['sha' => '9c41d07', 'title' => 'Fix checkout rounding on discounted totals', 'status' => 'success', 'state' => 'Live', 'branch' => 'main', 'time' => '2h'],
        ['sha' => '51be8aa', 'title' => 'Upgrade to Drupal 11.1 and replace the deprecated search_api_solr_legacy module', 'status' => 'danger', 'state' => 'Failed', 'branch' => 'upgrade/drupal-11-1', 'time' => '5h'],
        ['sha' => 'e0d2c19', 'title' => 'Add search facets for materials', 'status' => 'neutral', 'state' => 'Superseded', 'branch' => 'main', 'time' => '1d'],
        ['sha' => '7b20f4c', 'title' => 'Rotate the Stripe webhook secret', 'status' => 'neutral', 'state' => 'Superseded', 'branch' => 'main', 'time' => '2d'],
    ];
    $open = $deploys[2];
@endphp
<x-lifna::app-shell :main-id="'main-' . $demo">
    <x-slot:header>
        <x-lifna::app-header>
            <x-slot:start>
                <x-lifna::nav-toggle :for="$demo . '-nav'" />
                <x-lifna-brand::product-switcher :id="$demo . '-product'" current="cloud" :products="$products" />
            </x-slot:start>
            <x-lifna::top-nav :id="$demo . '-nav'" class="lg:ml-4">
                <x-lifna::nav-item href="#demo-cloud-top" icon="lucide:folder-kanban" :active="true">Projects</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-top" icon="lucide:globe">Sites</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-top" icon="lucide:server">Servers</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:settings">Settings</x-lifna::nav-item>
            </x-lifna::top-nav>
            <x-slot:end>
                <x-lifna::command-trigger variant="icon" />
                @include('showcase::layouts.account', ['id' => $demo . '-account', 'demo' => $demo])
            </x-slot:end>
        </x-lifna::app-header>
    </x-slot:header>

    <x-lifna::split-view list-label="Deployments" :detail="$detail" back-href="#demo-cloud-split-list" back-label="All deployments">
        <x-slot:list>
            <div class="flex min-h-12 items-center justify-between gap-2 border-b border-line px-4">
                <h2 class="text-sm font-semibold text-fg">Deployments</h2>
                <span class="font-mono text-xs text-fg-muted">148</span>
            </div>
            <div class="space-y-px p-2">
                @foreach ($deploys as $d)
                    <x-lifna::task-item href="#demo-cloud-split" :title="$d['title']" :status="$d['status']" :state="$d['state']" :meta="$d['sha'] . ' · ' . $d['branch']" :time="$d['time']" :active="$detail && $d === $open" />
                @endforeach
            </div>
        </x-slot:list>

        <div class="mx-auto max-w-3xl px-4 py-6 md:px-8">
            <x-lifna::page-header :title="$open['title']" :breadcrumbs="[
                ['label' => 'acme-storefront', 'url' => '#' . $demo],
                ['label' => 'Deployments', 'url' => '#demo-cloud-split-list'],
                ['label' => $open['sha']],
            ]">
                <x-slot:meta>
                    <x-lifna::badge tone="danger">Failed</x-lifna::badge>
                    <span class="break-all font-mono text-xs">{{ $open['branch'] }}</span>
                    <span class="font-mono text-xs">3m 08s</span>
                </x-slot:meta>
                <x-slot:actions>
                    <x-lifna::nav-toggle :for="$demo . '-details'" icon="lucide:info">Details</x-lifna::nav-toggle>
                    <x-lifna::button variant="secondary" icon="lucide:rotate-ccw" type="button">Retry</x-lifna::button>
                </x-slot:actions>
            </x-lifna::page-header>
            <x-lifna::alert tone="danger" title="Composer could not resolve drupal/search_api_solr 4.3" class="mb-6">
                The legacy module still requires Solr 3. Remove it from composer.json or pin search_api_solr to 4.2.
            </x-lifna::alert>
            @php $buildLog = implode("\n", ["\$ composer install --no-dev --optimize-autoloader", "Loading composer repositories with package information", "Updating dependencies", "Your requirements could not be resolved to an installable set of packages.", "", "  Problem 1", "    - drupal/search_api_solr_legacy 1.x requires drupal/search_api_solr ^3", "    - root composer.json requires drupal/search_api_solr ^4.3"]); @endphp
            <x-lifna::log-viewer source="Build log, step 4 of 7" :log="$buildLog" highlight="first-error" />
        </div>
    </x-lifna::split-view>

    <x-slot:aside>
        <x-lifna::side-panel :id="$demo . '-details'" title="Deployment details" :drawer="true">
            <dl class="space-y-3">
                <div><dt class="text-xs text-fg-muted">Commit</dt><dd class="font-mono text-xs text-fg">{{ $open['sha'] }}</dd></div>
                <div><dt class="text-xs text-fg-muted">Environment</dt><dd class="text-fg">Production</dd></div>
                <div><dt class="text-xs text-fg-muted">Triggered by</dt><dd class="text-fg">Ada Okafor, push to branch</dd></div>
                <div><dt class="text-xs text-fg-muted">Started</dt><dd class="font-mono text-xs text-fg">10:14:02 UTC</dd></div>
                <div><dt class="text-xs text-fg-muted">Region</dt><dd class="font-mono text-xs text-fg">eu-central · fsn1</dd></div>
            </dl>
        </x-lifna::side-panel>
    </x-slot:aside>
</x-lifna::app-shell>
@include('showcase::layouts.bar', ['name' => 'Master-detail', 'pattern' => 'List, detail and a context panel'])
