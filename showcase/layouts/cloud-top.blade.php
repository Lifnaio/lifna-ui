{{-- Cloud, alternative A: global navigation across the top, the project's own sections as tabs. --}}
<x-lifna::app-shell main-id="main-cloud-top">
    <x-slot:header>
        <x-lifna::app-header>
            <x-slot:start>
                <x-lifna::nav-toggle for="cloud-top-nav" />
                <x-lifna-brand::product-switcher id="ct-product" current="cloud" :products="$products" />
                <span class="hidden text-line-control md:inline" aria-hidden="true">/</span>
                <x-lifna::workspace-switcher id="ct-team" variant="inline" current="Acme Studio" :workspaces="$teams" group-label="Teams" class="hidden md:block">
                    <x-lifna::dropdown-item href="#demo-settings-hybrid" icon="lucide:users">Manage teams</x-lifna::dropdown-item>
                </x-lifna::workspace-switcher>
            </x-slot:start>
            <x-lifna::top-nav id="cloud-top-nav" class="lg:ml-4">
                <x-lifna::nav-item href="#demo-cloud-top" icon="lucide:folder-kanban" :active="true">Projects</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-top" icon="lucide:globe">Sites</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-top" icon="lucide:server" count="3" countLabel="3 servers">Servers</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-top" icon="lucide:archive">Backups</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:settings">Settings</x-lifna::nav-item>
                <x-slot:drawerFooter>
                    <x-lifna::workspace-switcher id="ct-team-m" current="Acme Studio" :workspaces="$teams" group-label="Teams" />
                </x-slot:drawerFooter>
            </x-lifna::top-nav>
            <x-slot:end>
                <x-lifna::command-trigger class="hidden !w-56 xl:flex" />
                <x-lifna::command-trigger variant="icon" class="xl:hidden" />
                <x-lifna::button variant="ghost" icon="lucide:bell" label="Notifications" type="button" class="max-lg:!h-10 max-lg:!w-10" />
                @include('showcase::layouts.account', ['id' => 'ct-account', 'demo' => 'demo-cloud-top'])
            </x-slot:end>
        </x-lifna::app-header>
    </x-slot:header>
    @include('showcase::layouts.cloud-site', ['demo' => 'demo-cloud-top'])
</x-lifna::app-shell>
@include('showcase::layouts.bar', ['name' => 'Cloud A', 'pattern' => 'Top navigation with contextual tabs'])
