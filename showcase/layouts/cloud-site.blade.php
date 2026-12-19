{{-- Shared page body for both Cloud alternatives, so the only thing that differs between them is the navigation. --}}
@php
    $envs = [
        ['name' => 'Production', 'icon' => 'lucide:globe', 'branch' => 'main', 'host' => 'shop.acme-storefront.eu', 'state' => 'success', 'label' => 'Healthy', 'deployed' => '2 hours ago', 'sha' => '9c41d07'],
        ['name' => 'Staging', 'icon' => 'lucide:flask-conical', 'branch' => 'develop', 'host' => 'staging.acme-storefront.eu', 'state' => 'running', 'label' => 'Deploying', 'deployed' => 'Just now', 'sha' => 'a3f9e21'],
        ['name' => 'Preview #48', 'icon' => 'lucide:git-branch', 'branch' => 'feature/search-facets', 'host' => 'pr-48.acme-storefront.lifna.site', 'state' => 'neutral', 'label' => 'Sleeping', 'deployed' => 'Yesterday', 'sha' => 'e0d2c19'],
    ];
    $badge = ['success' => 'success', 'running' => 'accent', 'neutral' => 'neutral'];
@endphp
<div class="mx-auto max-w-6xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="acme-storefront" :breadcrumbs="[
        ['label' => 'Acme Studio', 'url' => '#' . $demo],
        ['label' => 'Projects', 'url' => '#' . $demo],
        ['label' => 'acme-storefront'],
    ]">
        <x-slot:meta>
            <span class="flex items-center gap-1.5"><x-lifna::status-dot tone="success" label="Healthy" />All environments healthy</span>
            <span class="font-mono text-xs">Drupal 11.0.5 · PHP 8.3</span>
            <span class="font-mono text-xs">eu-central · fsn1</span>
        </x-slot:meta>
        <x-slot:actions>
            <x-lifna::button variant="secondary" icon="lucide:terminal" type="button" class="hidden sm:inline-flex">Shell</x-lifna::button>
            <x-lifna::button icon="lucide:rocket" type="button">Deploy</x-lifna::button>
        </x-slot:actions>
    </x-lifna::page-header>

    <x-lifna::tabs label="Project sections" class="mb-6">
        <x-lifna::tab href="#{{ $demo }}" :active="true">Environments</x-lifna::tab>
        <x-lifna::tab href="#{{ $demo }}" count="148" countLabel="148 deployments">Deployments</x-lifna::tab>
        <x-lifna::tab href="#{{ $demo }}">Backups</x-lifna::tab>
        <x-lifna::tab href="#{{ $demo }}">Domains</x-lifna::tab>
        <x-lifna::tab href="#{{ $demo }}">Logs</x-lifna::tab>
        <x-lifna::tab href="#{{ $demo }}">Variables</x-lifna::tab>
        <x-lifna::tab href="#{{ $demo }}">Settings</x-lifna::tab>
    </x-lifna::tabs>

    <h2 class="sr-only">This month</h2>
    <x-lifna::stats class="mb-6" :items="[
        ['label' => 'Requests · 24h', 'value' => '8.21M', 'delta' => '6.1%', 'trend' => 'up'],
        ['label' => 'p95 response', 'value' => '174 ms', 'delta' => '8 ms', 'trend' => 'down', 'good' => true],
        ['label' => 'Deploys · 30 days', 'value' => '41'],
        ['label' => 'Last backup', 'value' => '03:00', 'hint' => 'Nightly, kept 30 days'],
    ]" />

    <x-lifna::table caption="Environments">
        <thead class="border-b border-line text-left text-xs text-fg-muted">
            <tr>
                <th scope="col" class="px-4 py-2.5 font-medium">Environment</th>
                <th scope="col" class="px-4 py-2.5 font-medium">Status</th>
                <th scope="col" class="px-4 py-2.5 font-medium">Branch</th>
                <th scope="col" class="px-4 py-2.5 font-medium">Last deploy</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-line">
            @foreach ($envs as $e)
                <tr>
                    <td data-primary class="px-4 py-3">
                        <a href="#{{ $demo }}" class="flex items-center gap-2 font-medium text-fg hover:underline hover:underline-offset-4">
                            <iconify-icon icon="{{ $e['icon'] }}" class="text-fg-muted" aria-hidden="true"></iconify-icon>{{ $e['name'] }}
                        </a>
                        <span class="mt-0.5 block break-all font-mono text-xs text-fg-muted">{{ $e['host'] }}</span>
                    </td>
                    <td data-label="Status" class="px-4 py-3"><x-lifna::badge :tone="$badge[$e['state']]">{{ $e['label'] }}</x-lifna::badge></td>
                    <td data-label="Branch" class="break-all px-4 py-3 font-mono text-xs">{{ $e['branch'] }}</td>
                    <td data-label="Last deploy" class="px-4 py-3 text-fg-muted">{{ $e['deployed'] }} · <span class="font-mono text-xs">{{ $e['sha'] }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </x-lifna::table>
</div>
