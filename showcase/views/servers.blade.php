<div class="mx-auto max-w-6xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="Servers" subtitle="Dedicated Pods for Acme Studio. Each Pod runs sites; each site has its environments and the services they share." :breadcrumbs="[['label' => 'Acme Studio', 'url' => '#overview'], ['label' => 'Servers']]">
        <x-slot:actions>
            <x-lifna::button variant="secondary" icon="lucide:plus" type="button">Add a Pod</x-lifna::button>
        </x-slot:actions>
    </x-lifna::page-header>
    <x-lifna::resource-tree :groups="[
        [
            'name' => 'pod-fsn1-2', 'icon' => 'lucide:server', 'mono' => true, 'tag' => 'Dedicated', 'meta' => ['fsn1 · Falkenstein', ['CCX23 · 4 vCPU · 16 GB', 'mono' => true]], 'itemsLabel' => 'Sites on pod-fsn1-2', 'status' => 'success', 'state' => 'Healthy',
            'metrics' => [['label' => 'CPU', 'value' => 38], ['label' => 'Memory', 'value' => 61], ['label' => 'Disk', 'value' => 44]],
            'items' => [
                [
                    'name' => 'acme-storefront-eu-replatform', 'detail' => 'shop.acme-storefront.eu', 'href' => '#overview',
                    'childrenLabel' => 'Environments', 'children' => [
                        ['name' => 'Production', 'meta' => ['main', '2 workers'], 'status' => 'success', 'state' => 'Live', 'href' => '#overview'],
                        ['name' => 'Staging', 'meta' => ['develop', '1 worker'], 'status' => 'success', 'state' => 'Live', 'href' => '#overview'],
                        ['name' => 'Preview #48', 'meta' => ['feature/search-facets'], 'status' => 'running', 'state' => 'Building', 'href' => '#overview'],
                    ],
                    'resourcesLabel' => 'Shared by these environments', 'resources' => [
                        ['name' => 'MySQL 8.4', 'icon' => 'lucide:database', 'meta' => '4.2 GB', 'status' => 'success'],
                        ['name' => 'Redis 7', 'icon' => 'lucide:layers', 'meta' => '210 MB', 'status' => 'warning', 'state' => 'Near memory limit'],
                    ],
                ],
                [
                    'name' => 'acme-brand-site', 'detail' => 'acme.studio',
                    'childrenLabel' => 'Environments', 'children' => [
                        ['name' => 'Production', 'meta' => ['main', '1 worker'], 'status' => 'success', 'state' => 'Live'],
                    ],
                    'resourcesLabel' => 'Shared by these environments', 'resources' => [['name' => 'MySQL 8.4', 'icon' => 'lucide:database', 'meta' => '380 MB', 'status' => 'success']],
                ],
            ],
        ],
        [
            'name' => 'pod-hel1-1', 'icon' => 'lucide:server', 'mono' => true, 'tag' => 'Dedicated', 'meta' => ['hel1 · Helsinki', ['CCX13 · 2 vCPU · 8 GB', 'mono' => true]], 'itemsLabel' => 'Sites on pod-hel1-1', 'status' => 'warning', 'state' => 'Reboot needed',
            'metrics' => [['label' => 'CPU', 'value' => 12], ['label' => 'Memory', 'value' => 78], ['label' => 'Disk', 'value' => 91]],
            'items' => [[
                'name' => 'northwind-intranet', 'detail' => 'intranet.northwind.example',
                'childrenLabel' => 'Environments', 'children' => [
                    ['name' => 'Production', 'meta' => ['main', '3 workers'], 'status' => 'success', 'state' => 'Live'],
                    ['name' => 'Staging', 'meta' => ['release/2027-q1'], 'status' => 'danger', 'state' => 'Failed'],
                ],
                'resourcesLabel' => 'Shared by these environments', 'resources' => [['name' => 'MySQL 8.4', 'icon' => 'lucide:database', 'meta' => '11.8 GB', 'status' => 'success'], ['name' => 'Redis 7', 'icon' => 'lucide:layers', 'meta' => '96 MB', 'status' => 'success']],
            ]],
        ],
    ]" />
</div>
