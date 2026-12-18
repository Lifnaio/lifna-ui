<div class="mx-auto max-w-6xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="Servers" subtitle="Dedicated Pods for Acme Studio. Each Pod runs sites; each site has its environments and the services they share." :breadcrumbs="[['label' => 'Acme Studio', 'url' => '#overview'], ['label' => 'Servers']]">
        <x-slot:actions>
            <x-lifna::button variant="secondary" icon="lucide:plus" type="button">Add a Pod</x-lifna::button>
        </x-slot:actions>
    </x-lifna::page-header>
    <x-lifna::pod-map :servers="[
        [
            'name' => 'pod-fsn1-2', 'region' => 'fsn1 · Falkenstein', 'pool' => 'Dedicated', 'specs' => 'CCX23 · 4 vCPU · 16 GB', 'status' => 'success', 'state' => 'Healthy',
            'usage' => [['label' => 'CPU', 'value' => 38], ['label' => 'Memory', 'value' => 61], ['label' => 'Disk', 'value' => 44]],
            'sites' => [
                [
                    'name' => 'acme-storefront-eu-replatform', 'domain' => 'shop.acme-storefront.eu', 'href' => '#overview',
                    'environments' => [
                        ['name' => 'Production', 'branch' => 'main', 'status' => 'success', 'state' => 'Live', 'workers' => 2, 'href' => '#overview'],
                        ['name' => 'Staging', 'branch' => 'develop', 'status' => 'success', 'state' => 'Live', 'workers' => 1, 'href' => '#overview'],
                        ['name' => 'Preview #48', 'branch' => 'feature/search-facets', 'status' => 'running', 'state' => 'Building', 'href' => '#overview'],
                    ],
                    'services' => [
                        ['name' => 'MySQL 8.4', 'icon' => 'lucide:database', 'meta' => '4.2 GB', 'status' => 'success'],
                        ['name' => 'Redis 7', 'icon' => 'lucide:layers', 'meta' => '210 MB', 'status' => 'warning', 'state' => 'Near memory limit'],
                    ],
                ],
                [
                    'name' => 'acme-brand-site', 'domain' => 'acme.studio',
                    'environments' => [
                        ['name' => 'Production', 'branch' => 'main', 'status' => 'success', 'state' => 'Live', 'workers' => 1],
                    ],
                    'services' => [['name' => 'MySQL 8.4', 'icon' => 'lucide:database', 'meta' => '380 MB', 'status' => 'success']],
                ],
            ],
        ],
        [
            'name' => 'pod-hel1-1', 'region' => 'hel1 · Helsinki', 'pool' => 'Dedicated', 'specs' => 'CCX13 · 2 vCPU · 8 GB', 'status' => 'warning', 'state' => 'Reboot needed',
            'usage' => [['label' => 'CPU', 'value' => 12], ['label' => 'Memory', 'value' => 78], ['label' => 'Disk', 'value' => 91]],
            'sites' => [[
                'name' => 'northwind-intranet', 'domain' => 'intranet.northwind.example',
                'environments' => [
                    ['name' => 'Production', 'branch' => 'main', 'status' => 'success', 'state' => 'Live', 'workers' => 3],
                    ['name' => 'Staging', 'branch' => 'release/2027-q1', 'status' => 'danger', 'state' => 'Failed'],
                ],
                'services' => [['name' => 'MySQL 8.4', 'icon' => 'lucide:database', 'meta' => '11.8 GB', 'status' => 'success'], ['name' => 'Redis 7', 'icon' => 'lucide:layers', 'meta' => '96 MB', 'status' => 'success']],
            ]],
        ],
    ]" />
</div>
