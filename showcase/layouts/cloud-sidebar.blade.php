{{-- Cloud, alternative B: one collapsible sidebar with global items, then the current project's sections. --}}
<x-lifna::app-shell main-id="main-cloud-sidebar">
    <x-slot:header>
        <x-lifna::app-header :mobile-only="true">
            <x-slot:start>
                <x-lifna::nav-toggle for="cloud-side" />
                <x-lifna-brand::logo product="cloud" />
            </x-slot:start>
            <x-slot:end>
                <x-lifna::command-trigger variant="icon" />
                @include('showcase::layouts.account', ['id' => 'cs-account-m', 'demo' => 'demo-cloud-sidebar'])
            </x-slot:end>
        </x-lifna::app-header>
    </x-slot:header>
    <x-slot:sidebar>
        <x-lifna::app-sidebar id="cloud-side" :collapsible="true" persist="lifna.showcase.cloud-sidebar">
            <x-slot:header>
                <div class="flex items-center justify-between gap-2">
                    <x-lifna-brand::product-switcher id="cs-product" current="cloud" :products="$products" class="min-w-0" />
                    <x-lifna::nav-toggle for="cloud-side" action="collapse" />
                </div>
                <x-lifna::workspace-switcher id="cs-team" current="Acme Studio" :workspaces="$teams" group-label="Teams">
                    <x-lifna::dropdown-item href="#demo-settings-hybrid" icon="lucide:users">Manage teams</x-lifna::dropdown-item>
                </x-lifna::workspace-switcher>
                <x-lifna::command-trigger />
            </x-slot:header>
            <x-lifna::nav-section>
                <x-lifna::nav-item href="#demo-cloud-sidebar" icon="lucide:folder-kanban">Projects</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-sidebar" icon="lucide:globe">Sites</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-sidebar" icon="lucide:server" count="3" countLabel="3 servers">Servers</x-lifna::nav-item>
            </x-lifna::nav-section>
            <x-lifna::nav-section title="acme-storefront" id="cs-project">
                <x-lifna::nav-item href="#demo-cloud-sidebar" icon="lucide:layers" :active="true">Environments</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-sidebar" icon="lucide:rocket" count="148" countLabel="148 deployments">Deployments</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-sidebar" icon="lucide:archive">Backups</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-sidebar" icon="lucide:scroll-text">Logs</x-lifna::nav-item>
            </x-lifna::nav-section>
            <x-lifna::nav-section title="Team" id="cs-team-section">
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:users">Members</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:credit-card">Billing</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:settings">Settings</x-lifna::nav-item>
            </x-lifna::nav-section>
            <x-slot:footer class="justify-between">
                <span class="flex min-w-0 items-center gap-2">
                    <span class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-subtle text-2xs font-medium text-fg-muted" aria-hidden="true">AO</span>
                    <span data-sidebar-hide class="truncate text-sm text-fg-muted">Ada Okafor</span>
                </span>
                <x-lifna::theme-toggle data-sidebar-hide />
            </x-slot:footer>
        </x-lifna::app-sidebar>
    </x-slot:sidebar>
    @include('showcase::layouts.cloud-site', ['demo' => 'demo-cloud-sidebar'])
</x-lifna::app-shell>
@include('showcase::layouts.bar', ['name' => 'Cloud B', 'pattern' => 'Collapsible sidebar'])
