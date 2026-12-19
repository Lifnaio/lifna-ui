<x-lifna::nav-section :title="null">
    <div class="pt-2"></div>
    <x-lifna::nav-item href="#overview" icon="lucide:layout-grid" data-view-link="overview">Project overview</x-lifna::nav-item>
    <x-lifna::nav-item href="#shared" icon="lucide:globe" data-view-link="shared">Shared hosting site</x-lifna::nav-item>
    <x-lifna::nav-item href="#servers" icon="lucide:server" data-view-link="servers" count="3" countLabel="3 servers">Servers</x-lifna::nav-item>
    <x-lifna::nav-item href="#project-settings" icon="lucide:settings-2" data-view-link="project-settings">Project settings</x-lifna::nav-item>
</x-lifna::nav-section>
<x-lifna::nav-section title="Pilot" :id="$prefix.'-pilot'">
    <x-lifna::nav-item href="#pilot" icon="lucide:sparkles" data-view-link="pilot" count="2" countLabel="2 tasks need review">Task workspace</x-lifna::nav-item>
</x-lifna::nav-section>
<x-lifna::nav-section title="Design system" :id="$prefix.'-ds'">
    <x-lifna::nav-item href="#navigation" icon="lucide:layout-template" data-view-link="navigation">Navigation and layouts</x-lifna::nav-item>
    <x-lifna::nav-item href="#brand" icon="lucide:palette" data-view-link="brand">Brand</x-lifna::nav-item>
    <x-lifna::nav-item href="#foundations" icon="lucide:swatch-book" data-view-link="foundations">Foundations</x-lifna::nav-item>
    <x-lifna::nav-item href="#components" icon="lucide:component" data-view-link="components">Components</x-lifna::nav-item>
    <x-lifna::nav-item href="#menus" icon="lucide:list-collapse" data-view-link="menus">Menus and selection</x-lifna::nav-item>
    <x-lifna::nav-item href="#patterns" icon="lucide:blocks" data-view-link="patterns">Patterns</x-lifna::nav-item>
    <x-lifna::nav-item href="#states" icon="lucide:shapes" data-view-link="states">States</x-lifna::nav-item>
    <x-lifna::nav-item href="#reference" icon="lucide:book-open" data-view-link="reference">API reference</x-lifna::nav-item>
    <x-lifna::nav-item href="#accessibility" icon="lucide:accessibility" data-view-link="accessibility">Accessibility</x-lifna::nav-item>
</x-lifna::nav-section>
