<!DOCTYPE html>
<html lang="en-GB">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lifna design system</title>
    <meta name="claude:search" content="A clickable reference for the Lifna design system, Ink and Signal: brand and product icons, colour and type tokens, every shared component with its states and Blade usage, accessibility notes, and example Lifna Cloud and Pilot screens in light and dark themes. Also a style guide and UI kit.">
    <x-lifna::theme-script />
    <style>
        /*__STYLES__*/
    </style>
</head>

<body class="min-h-screen text-sm">
    <div data-showcase-chrome>
    <a href="#main" class="lifna-skip-link">Skip to content</a>

    {{-- Phones and small tablets: a top bar, with the navigation in a drawer that manages focus. --}}
    <header class="sticky top-0 z-30 flex h-14 items-center justify-between gap-3 border-b border-line bg-surface px-4 lg:hidden">
        <x-lifna-brand::logo product="cloud" />
        <div class="flex items-center gap-1">
            <x-lifna::button variant="ghost" icon="lucide:search" label="Search and jump" type="button" data-lifna-open="lifna-command" class="!h-10 !w-10" />
            <x-lifna::button variant="ghost" icon="lucide:menu" label="Open navigation" type="button" data-lifna-open="mobile-nav" class="!h-10 !w-10" />
        </div>
    </header>
    <x-lifna::dialog id="mobile-nav" title="Navigation" :drawer="true" size="sm">
        <nav aria-label="Main" class="-mx-2">
            @include('showcase::views.nav', ['prefix' => 'm'])
        </nav>
        <div class="mt-6 flex items-center justify-between border-t border-line pt-4">
            <span class="text-sm text-fg-muted">Theme</span>
            <x-lifna::theme-toggle />
        </div>
    </x-lifna::dialog>

    <div class="flex">
        <aside class="sticky top-0 hidden h-screen w-64 flex-shrink-0 flex-col border-r border-line bg-surface lg:flex" aria-label="Sidebar">
            <div class="flex h-14 items-center justify-between gap-2 px-4">
                <x-lifna-brand::product-switcher current="cloud" :products="[
                    ['product' => 'cloud', 'href' => '#overview', 'description' => 'Hosting for Drupal and Laravel'],
                    ['product' => 'pilot', 'href' => '#pilot', 'description' => 'Development tasks to pull requests'],
                    ['product' => 'energy', 'href' => '#brand', 'description' => 'Coming later'],
                ]" />
                <x-lifna::tooltip text="Search and jump (Ctrl K)" side="bottom">
                    <button type="button" data-lifna-open="lifna-command" class="flex h-8 items-center rounded-control border border-line bg-surface px-1.5 text-fg-muted hover:text-fg">
                        <span class="sr-only">Search and jump</span>
                        <x-lifna::kbd class="border-0 bg-transparent">⌘K</x-lifna::kbd>
                    </button>
                </x-lifna::tooltip>
            </div>
            <div class="px-3">
                <x-lifna::dropdown id="team-switch" class="w-full">
                    <x-slot:trigger>
                        <button type="button" id="team-switch-button" data-lifna-menu-button aria-haspopup="menu" aria-expanded="false" aria-controls="team-switch-menu"
                            class="flex min-h-9 w-full items-center gap-2 rounded-control border border-line bg-surface px-2.5 py-1.5 text-left shadow-surface hover:border-line-strong">
                            <span class="flex h-5 w-5 items-center justify-center rounded-[4px] bg-fg text-[0.625rem] font-semibold text-fg-inverse" aria-hidden="true">AS</span>
                            <span class="min-w-0 flex-1 truncate text-sm font-medium text-fg">Acme Studio</span>
                            <iconify-icon icon="lucide:chevrons-up-down" class="text-fg-muted" aria-hidden="true"></iconify-icon>
                            <span class="sr-only">, switch team</span>
                        </button>
                    </x-slot:trigger>
                    <x-lifna::dropdown-item href="#overview" :checked="true">Acme Studio</x-lifna::dropdown-item>
                    <x-lifna::dropdown-item href="#overview" :checked="false">Northwind Digital Agency Partners</x-lifna::dropdown-item>
                    <x-lifna::dropdown-separator />
                    <x-lifna::dropdown-item href="#overview" icon="lucide:users">Create a team</x-lifna::dropdown-item>
                </x-lifna::dropdown>
            </div>
            <nav class="flex-1 overflow-y-auto px-3 pb-4" aria-label="Main">
                @include('showcase::views.nav', ['prefix' => 'd'])
            </nav>
            <div class="flex items-center justify-between gap-2 border-t border-line px-4 py-3">
                <div class="flex min-w-0 items-center gap-2">
                    <span class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-subtle text-2xs font-medium text-fg-muted" aria-hidden="true">AO</span>
                    <span class="truncate text-sm text-fg-muted">Ada Okafor</span>
                </div>
                <x-lifna::theme-toggle />
            </div>
        </aside>

        <main id="main" tabindex="-1" class="min-w-0 flex-1 focus:outline-none">
            @foreach (['overview', 'shared', 'servers', 'project-settings', 'pilot', 'navigation', 'brand', 'foundations', 'components', 'menus', 'patterns', 'states', 'reference', 'accessibility'] as $view)
                <div data-view="{{ $view }}" @if ($view !== 'overview') hidden @endif>
                    @include('showcase::views.' . $view)
                </div>
            @endforeach
        </main>
    </div>
    </div>

    {{-- Full-page layout previews. Each is a complete app shell, so it replaces the showcase chrome while open. --}}
    @php
        $products = [
            ['product' => 'cloud', 'href' => '#demo-cloud-top', 'description' => 'Hosting for Drupal and Laravel'],
            ['product' => 'pilot', 'href' => '#demo-pilot-sidebar', 'description' => 'Development tasks to pull requests'],
            ['product' => 'energy', 'href' => '#brand', 'description' => 'Coming later'],
        ];
    @endphp
    @foreach (['cloud-top', 'cloud-sidebar', 'settings-hybrid', 'pilot-sidebar', 'pilot-hybrid', 'cloud-split', 'cloud-split-list'] as $demo)
        <div id="demo-{{ $demo }}" data-demo="demo-{{ $demo }}" hidden>
            {{-- The split preview is drawn twice, item open and list only, as an app would for its two URLs. --}}
            @include('showcase::layouts.' . str_replace('-list', '', $demo), ['demo' => 'demo-' . $demo, 'detail' => !str_ends_with($demo, '-list'), 'teams' => [
                ['name' => 'Acme Studio', 'href' => '#demo-' . $demo, 'description' => 'Owner · 12 projects', 'current' => true],
                ['name' => 'Northwind Digital Agency Partners', 'href' => '#demo-' . $demo, 'description' => 'Developer · 3 projects'],
            ]])
        </div>
    @endforeach

    <x-lifna::command-palette :items="[
        ['label' => 'Project overview', 'href' => '#overview', 'group' => 'Go to', 'icon' => 'lucide:layout-grid'],
        ['label' => 'Shared hosting site', 'href' => '#shared', 'group' => 'Go to', 'icon' => 'lucide:globe'],
        ['label' => 'Servers', 'href' => '#servers', 'group' => 'Go to', 'icon' => 'lucide:server'],
        ['label' => 'Project settings', 'href' => '#project-settings', 'group' => 'Go to', 'icon' => 'lucide:settings-2'],
        ['label' => 'Pilot task workspace', 'href' => '#pilot', 'group' => 'Go to', 'icon' => 'lucide:sparkles'],
        ['label' => 'Navigation and layouts', 'href' => '#navigation', 'group' => 'Design system', 'icon' => 'lucide:layout-template'],
        ['label' => 'Components', 'href' => '#components', 'group' => 'Design system', 'icon' => 'lucide:component'],
        ['label' => 'Menus and selection', 'href' => '#menus', 'group' => 'Design system', 'icon' => 'lucide:list-collapse'],
        ['label' => 'Patterns', 'href' => '#patterns', 'group' => 'Design system', 'icon' => 'lucide:blocks'],
        ['label' => 'API reference', 'href' => '#reference', 'group' => 'Design system', 'icon' => 'lucide:book-open'],
        ['label' => 'Foundations', 'href' => '#foundations', 'group' => 'Design system', 'icon' => 'lucide:swatch-book'],
        ['label' => 'Brand', 'href' => '#brand', 'group' => 'Design system', 'icon' => 'lucide:palette'],
        ['label' => 'Accessibility', 'href' => '#accessibility', 'group' => 'Design system', 'icon' => 'lucide:accessibility'],
        ['label' => 'Deploy production', 'href' => '#overview-more', 'group' => 'Actions', 'icon' => 'lucide:rocket', 'hint' => 'acme-storefront'],
        ['label' => 'Open a shell', 'href' => '#overview-more', 'group' => 'Actions', 'icon' => 'lucide:terminal', 'hint' => 'production'],
        ['label' => 'Cloud A: top navigation', 'href' => '#demo-cloud-top', 'group' => 'Layout previews', 'icon' => 'lucide:panel-top'],
        ['label' => 'Cloud B: collapsible sidebar', 'href' => '#demo-cloud-sidebar', 'group' => 'Layout previews', 'icon' => 'lucide:panel-left'],
        ['label' => 'Settings: hybrid', 'href' => '#demo-settings-hybrid', 'group' => 'Layout previews', 'icon' => 'lucide:layout-dashboard'],
        ['label' => 'Pilot A: persistent task sidebar', 'href' => '#demo-pilot-sidebar', 'group' => 'Layout previews', 'icon' => 'lucide:panel-left'],
        ['label' => 'Pilot B: hybrid', 'href' => '#demo-pilot-hybrid', 'group' => 'Layout previews', 'icon' => 'lucide:layout-dashboard'],
        ['label' => 'Master-detail with a context panel', 'href' => '#demo-cloud-split', 'group' => 'Layout previews', 'icon' => 'lucide:columns-3'],
        ['label' => 'Use the light theme', 'action' => 'theme-light', 'group' => 'Theme', 'icon' => 'lucide:sun'],
        ['label' => 'Use the dark theme', 'action' => 'theme-dark', 'group' => 'Theme', 'icon' => 'lucide:moon'],
    ]" />

    <x-lifna::toast-region id="toasts" />
    <template id="toast-template">
        <x-lifna::toast tone="success">Backup started for <span class="font-mono text-xs">acme-storefront</span>. We'll tell you when it's done.</x-lifna::toast>
    </template>
    <template id="toast-error-template">
        <x-lifna::toast tone="error">Backup failed: the database didn't respond within 30 seconds. Try again, or open a shell to check it.</x-lifna::toast>
    </template>

    <script>
        // Palette items without an href dispatch lifna:command; the app decides what each action does.
        document.addEventListener('lifna:command', function(e) {
            if (e.detail.action === 'theme-light' || e.detail.action === 'theme-dark') window.lifnaSetTheme(e.detail.action.slice(6));
        });
        {
            const views = document.querySelectorAll('[data-view]');
            const chrome = document.querySelector('[data-showcase-chrome]');
            const demos = document.querySelectorAll('[data-demo]');
            const show = () => {
                const id = (location.hash || '#overview').slice(1);
                // A hash inside a preview (its skip link's target, say) keeps that preview open.
                const inner = id && document.getElementById(id);
                const demo = inner && inner.closest('[data-demo]');
                demos.forEach(d => { d.hidden = d !== demo; });
                chrome.hidden = !!demo;
                if (demo) { if (inner === demo) window.scrollTo(0, 0); return; }
                // A hash that points inside a view (an example's anchor) opens that view and scrolls to it.
                const target = id && document.getElementById(id);
                const owner = target && target.closest('[data-view]');
                const view = owner ? owner.dataset.view : (document.querySelector('[data-view="' + id + '"]') ? id : 'overview');
                views.forEach(v => { v.hidden = v.dataset.view !== view; });
                document.querySelectorAll('[data-view-link]').forEach(a => {
                    const on = a.dataset.viewLink === view;
                    if (on) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
                    a.classList.toggle('bg-subtle', on);
                    a.classList.toggle('font-medium', on);
                    a.classList.toggle('text-fg', on);
                    a.classList.toggle('text-fg-muted', !on);
                    a.querySelector('[data-rail]')?.classList.toggle('hidden', !on);
                });
                const nav = document.getElementById('mobile-nav');
                if (nav && nav.open) nav.close();
                if (owner && target !== owner) target.scrollIntoView();
                else window.scrollTo(0, 0);
            };
            window.addEventListener('hashchange', show);
            show();

            // The disabled-item demo: if one of these ever runs, the guard failed. Tests read the counter.
            window.lifnaDemoActivations = 0;
            document.querySelectorAll('[data-demo-must-not-run]').forEach(el => el.addEventListener('click', () => { window.lifnaDemoActivations++; }));
            document.querySelectorAll('[data-demo-toast]').forEach(b => b.addEventListener('click', () => {
                const t = document.getElementById(b.dataset.demoToast === 'error' ? 'toast-error-template' : 'toast-template').content.firstElementChild.cloneNode(true);
                document.getElementById('toasts').appendChild(t);
                window.lifnaAnnounce && window.lifnaAnnounce(t.textContent.trim());
            }));
        }
    </script>
</body>

</html>
