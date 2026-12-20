{{-- Pilot, alternative B: product areas across the top, the task list as a collapsible contextual sidebar. --}}
<x-lifna::app-shell main-id="main-pilot-hybrid">
    <x-slot:header>
        <x-lifna::app-header>
            <x-slot:start>
                <x-lifna::nav-toggle for="pilot-top-nav" />
                <x-lifna-brand::product-switcher id="ph-product" current="pilot" :products="$products" />
                <span class="hidden text-line-control md:inline" aria-hidden="true">/</span>
                <x-lifna::workspace-switcher id="ph-repo" variant="inline" current="acme-storefront" kind="project" class="hidden md:block" :workspaces="[
                    ['name' => 'acme-storefront', 'href' => '#demo-pilot-hybrid', 'description' => 'Acme Studio · 4 open tasks', 'current' => true],
                    ['name' => 'northwind-intranet', 'href' => '#demo-pilot-hybrid', 'description' => 'Northwind · 1 open task'],
                ]" />
            </x-slot:start>
            <x-lifna::top-nav id="pilot-top-nav" class="lg:ml-4">
                <x-lifna::nav-item href="#demo-pilot-hybrid" icon="lucide:list-checks" :active="true" count="4" countLabel="4 open">Tasks</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-pilot-hybrid" icon="lucide:git-pull-request">Pull requests</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-pilot-hybrid" icon="lucide:book-open">Context</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-pilot-hybrid" icon="lucide:settings">Settings</x-lifna::nav-item>
            </x-lifna::top-nav>
            <x-slot:end>
                <x-lifna::command-trigger class="hidden !w-56 xl:flex" />
                <x-lifna::command-trigger variant="icon" class="xl:hidden" />
                @include('showcase::layouts.account', ['id' => 'ph-account', 'demo' => 'demo-pilot-hybrid'])
            </x-slot:end>
        </x-lifna::app-header>
    </x-slot:header>
    <x-slot:sidebar>
        <x-lifna::app-sidebar id="pilot-tasks" label="Tasks" width="lg" :collapsible="true" persist="lifna.showcase.pilot-tasks">
            <x-slot:header>
                <div class="flex items-center justify-between gap-2">
                    <x-lifna::button size="sm" icon="lucide:plus" type="button" class="flex-1"><span data-sidebar-label>New task</span></x-lifna::button>
                    <x-lifna::nav-toggle for="pilot-tasks" action="collapse" data-collapse-label="Collapse task list" data-expand-label="Expand task list" />
                </div>
            </x-slot:header>
            <div class="space-y-3 pt-2">
                @include('showcase::layouts.pilot-tasks', ['demo' => 'demo-pilot-hybrid'])
            </div>
        </x-lifna::app-sidebar>
    </x-slot:sidebar>
    @include('showcase::layouts.pilot-task', ['demo' => 'demo-pilot-hybrid', 'tasksToggle' => 'pilot-tasks'])
</x-lifna::app-shell>
@include('showcase::layouts.bar', ['name' => 'Pilot B', 'pattern' => 'Hybrid: top navigation with a collapsible task list'])
