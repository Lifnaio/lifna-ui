{{-- Settings and administration: global navigation on top, the settings sections in a contextual sidebar. --}}
<x-lifna::app-shell main-id="main-settings-hybrid">
    <x-slot:header>
        <x-lifna::app-header>
            <x-slot:start>
                <x-lifna::nav-toggle for="settings-top-nav" />
                <x-lifna-brand::product-switcher id="sh-product" current="cloud" :products="$products" />
                <span class="hidden text-line-control md:inline" aria-hidden="true">/</span>
                <x-lifna::workspace-switcher id="sh-team" variant="inline" current="Acme Studio" :workspaces="$teams" group-label="Teams" class="hidden md:block" />
            </x-slot:start>
            <x-lifna::top-nav id="settings-top-nav" class="lg:ml-4">
                <x-lifna::nav-item href="#demo-cloud-top" icon="lucide:folder-kanban">Projects</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-top" icon="lucide:globe">Sites</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-top" icon="lucide:server">Servers</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-cloud-top" icon="lucide:archive">Backups</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:settings" :active="true">Settings</x-lifna::nav-item>
            </x-lifna::top-nav>
            <x-slot:end>
                <x-lifna::command-trigger class="hidden !w-56 xl:flex" />
                <x-lifna::command-trigger variant="icon" class="xl:hidden" />
                @include('showcase::layouts.account', ['id' => 'sh-account', 'demo' => 'demo-settings-hybrid'])
            </x-slot:end>
        </x-lifna::app-header>
    </x-slot:header>
    <x-slot:sidebar>
        <x-lifna::app-sidebar id="settings-nav" label="Settings" title="Team settings" width="sm">
            <x-lifna::nav-section title="Team" id="sh-s-team">
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:sliders-horizontal" :active="true">General</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:users" count="8" countLabel="8 members">Members</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:credit-card">Billing</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:gauge">Usage</x-lifna::nav-item>
            </x-lifna::nav-section>
            <x-lifna::nav-section title="Security" id="sh-s-security">
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:key-round">API tokens</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:fingerprint">Single sign-on</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:scroll-text">Audit log</x-lifna::nav-item>
            </x-lifna::nav-section>
            <x-lifna::nav-section title="Administration" id="sh-s-admin">
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:map-pin">Regions</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:webhook">Webhooks</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-settings-hybrid" icon="lucide:triangle-alert">Danger zone</x-lifna::nav-item>
            </x-lifna::nav-section>
        </x-lifna::app-sidebar>
    </x-slot:sidebar>
    <div class="mx-auto max-w-4xl px-4 py-6 md:px-8 md:py-8">
        <x-lifna::page-header title="General" subtitle="How your team appears across Lifna." :breadcrumbs="[
            ['label' => 'Acme Studio', 'url' => '#demo-settings-hybrid'],
            ['label' => 'Settings', 'url' => '#demo-settings-hybrid'],
            ['label' => 'General'],
        ]">
            <x-slot:actions>
                {{-- On phones the settings sections live in a drawer of their own, separate from the main menu. --}}
                <x-lifna::nav-toggle for="settings-nav">Settings sections</x-lifna::nav-toggle>
            </x-slot:actions>
        </x-lifna::page-header>
        <div class="rounded-card border border-line bg-surface shadow-surface">
            <div class="divide-y divide-line">
                <x-lifna::settings-row label="Team name" for="sh-name" :stacked="true">
                    <x-lifna::input id="sh-name" value="Acme Studio" />
                </x-lifna::settings-row>
                <x-lifna::settings-row label="Team URL" description="Used in links to your projects." for="sh-slug" :stacked="true">
                    <x-lifna::input id="sh-slug" value="acme-studio" class="font-mono" aria-describedby="sh-slug-description" />
                </x-lifna::settings-row>
                <x-lifna::settings-row label="Require two-factor sign-in" description="Members without it are asked to set it up at their next sign-in." for="sh-2fa">
                    <x-lifna::toggle id="sh-2fa" checked aria-describedby="sh-2fa-description" />
                </x-lifna::settings-row>
            </div>
            <div class="flex justify-end border-t border-line bg-subtle/60 px-4 py-3 sm:px-5">
                <x-lifna::button type="button">Save</x-lifna::button>
            </div>
        </div>
    </div>
</x-lifna::app-shell>
@include('showcase::layouts.bar', ['name' => 'Settings', 'pattern' => 'Hybrid: top navigation with a contextual sidebar'])
