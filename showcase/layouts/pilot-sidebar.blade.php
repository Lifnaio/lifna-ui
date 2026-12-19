{{-- Pilot, alternative A: one persistent, task-focused sidebar holds everything; no top bar on wide screens. --}}
<x-lifna::app-shell main-id="main-pilot-sidebar">
    <x-slot:header>
        <x-lifna::app-header :mobile-only="true">
            <x-slot:start>
                <x-lifna::nav-toggle for="pilot-side" label="Open tasks and navigation" />
                <x-lifna-brand::logo product="pilot" />
            </x-slot:start>
            <x-slot:end>
                <x-lifna::button variant="ghost" icon="lucide:plus" label="New task" type="button" class="!h-10 !w-10" />
                <x-lifna::command-trigger variant="icon" />
            </x-slot:end>
        </x-lifna::app-header>
    </x-slot:header>
    <x-slot:sidebar>
        <x-lifna::app-sidebar id="pilot-side" label="Tasks" width="lg">
            <x-slot:header>
                <div class="flex items-center justify-between gap-2">
                    <x-lifna-brand::product-switcher id="ps-product" current="pilot" :products="$products" class="min-w-0" />
                    <x-lifna::button size="sm" icon="lucide:plus" type="button">New task</x-lifna::button>
                </div>
                <x-lifna::workspace-switcher id="ps-repo" current="acme-storefront" kind="project" :workspaces="[
                    ['name' => 'acme-storefront', 'href' => '#demo-pilot-sidebar', 'description' => 'Acme Studio · 4 open tasks', 'current' => true],
                    ['name' => 'northwind-intranet', 'href' => '#demo-pilot-sidebar', 'description' => 'Northwind · 1 open task'],
                ]" />
                <x-lifna::command-trigger label="Search tasks or jump to…" />
            </x-slot:header>
            <x-lifna::nav-section>
                <x-lifna::nav-item href="#demo-pilot-sidebar" icon="lucide:inbox" count="2" countLabel="2 need you">Inbox</x-lifna::nav-item>
                <x-lifna::nav-item href="#demo-pilot-sidebar" icon="lucide:git-pull-request">Pull requests</x-lifna::nav-item>
            </x-lifna::nav-section>
            <div class="mt-3 space-y-3">
                @include('showcase::layouts.pilot-tasks', ['demo' => 'demo-pilot-sidebar'])
            </div>
            <x-slot:footer class="justify-between">
                <span class="flex min-w-0 items-center gap-2">
                    <span class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-subtle text-2xs font-medium text-fg-muted" aria-hidden="true">AO</span>
                    <span class="truncate text-sm text-fg-muted">Ada Okafor</span>
                </span>
                <x-lifna::button variant="ghost" size="sm" icon="lucide:settings" label="Pilot settings" href="#demo-pilot-sidebar" />
            </x-slot:footer>
        </x-lifna::app-sidebar>
    </x-slot:sidebar>
    @include('showcase::layouts.pilot-task', ['demo' => 'demo-pilot-sidebar'])
</x-lifna::app-shell>
@include('showcase::layouts.bar', ['name' => 'Pilot A', 'pattern' => 'Persistent task sidebar'])
