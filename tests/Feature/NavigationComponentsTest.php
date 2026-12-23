<?php

use Illuminate\Support\Facades\Blade;

// The shared behaviours script mentions every data attribute, so negative checks look at the markup alone.
function markup(string $blade): string
{
    return preg_replace('/<script\b.*?<\/script>/s', '', Blade::render($blade));
}

test('app shell adds a skip link to its main landmark and lays out whichever slots it is given', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::app-shell main-id="content">
            <x-slot:header><x-lifna::app-header>Top</x-lifna::app-header></x-slot:header>
            <x-slot:sidebar><x-lifna::app-sidebar id="side">Links</x-lifna::app-sidebar></x-slot:sidebar>
            Page
        </x-lifna::app-shell>
        BLADE);

    expect($html)
        ->toContain('<a href="#content" class="lifna-skip-link">Skip to content</a>')
        ->toMatch('/<main id="content" tabindex="-1"/')
        ->toContain('data-lifna-app-header')
        ->toContain('data-lifna-sidebar')
        ->toContain('Page');
    expect(markup('<x-lifna::app-shell>Only content</x-lifna::app-shell>'))
        ->not->toContain('data-lifna-app-header')->not->toContain('data-lifna-sidebar');
});

test('app header can be limited to small screens for sidebar layouts', function (): void {
    expect(Blade::render('<x-lifna::app-header :mobile-only="true">x</x-lifna::app-header>'))
        ->toContain('data-mobile-only')->toContain('lg:hidden')->toContain('<header');
    expect(Blade::render('<x-lifna::app-header>x</x-lifna::app-header>'))->not->toContain('data-mobile-only');
});

test('app sidebar is a labelled navigation landmark that becomes a drawer on small screens by default', function (): void {
    $html = Blade::render('<x-lifna::app-sidebar id="settings-nav" label="Settings" title="Team settings">Links</x-lifna::app-sidebar>');

    expect($html)
        ->toContain('<nav aria-label="Settings"')
        ->toContain('data-lifna-drawer')
        ->toContain('data-lifna-drawer-close')
        ->toContain('Close team settings navigation')
        ->toMatch('/>Team settings<\/h2>/')
        ->toContain('data-collapsed="false"');
    expect(markup('<x-lifna::app-sidebar id="s" mobile="inline">x</x-lifna::app-sidebar>'))->not->toContain('data-lifna-drawer');
});

test('a collapsible sidebar can start collapsed and remember the choice', function (): void {
    $html = Blade::render('<x-lifna::app-sidebar id="main-nav" :collapsible="true" :collapsed="true" persist="cloud.sidebar">x</x-lifna::app-sidebar>');

    expect($html)
        ->toContain('data-collapsible')
        ->toContain('data-collapsed="true"')
        ->toContain('data-persist="cloud.sidebar"')
        ->toContain('localStorage.getItem')
        ->toContain('document.getElementById("main-nav")');
    // A sidebar that can't collapse ignores a stray collapsed flag rather than hiding its labels.
    expect(markup('<x-lifna::app-sidebar id="s" :collapsed="true">x</x-lifna::app-sidebar>'))
        ->toContain('data-collapsed="false"')->not->toContain('localStorage');
});

test('nav toggle controls a drawer or a collapse and reports its state', function (): void {
    $drawer = Blade::render('<x-lifna::nav-toggle for="main-nav" />');
    $collapse = Blade::render('<x-lifna::nav-toggle for="main-nav" action="collapse" />');
    $text = Blade::render('<x-lifna::nav-toggle for="settings-nav">Settings sections</x-lifna::nav-toggle>');

    expect($drawer)->toContain('aria-controls="main-nav"')->toContain('aria-expanded="false"')->toContain('aria-label="Open navigation"')
        ->toContain('data-lifna-drawer-open="main-nav"')->toContain('lg:hidden');
    expect($collapse)->toContain('aria-expanded="true"')->toContain('aria-label="Collapse sidebar"')
        ->toContain('data-lifna-collapse="main-nav"')->toContain('max-lg:hidden');
    expect($text)->toContain('Settings sections')->not->toContain('aria-label=');
});

test('top nav reuses nav items and doubles as the small-screen drawer', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::top-nav id="cloud-nav" label="Main">
            <x-lifna::nav-item href="/projects" :active="true">Projects</x-lifna::nav-item>
            <x-lifna::nav-item href="/sites">Sites</x-lifna::nav-item>
        </x-lifna::top-nav>
        BLADE);

    expect($html)
        ->toMatch('/<nav id="cloud-nav" aria-label="Main" data-lifna-top-nav data-lifna-drawer/')
        ->toMatch('/data-nav-item\s+aria-current="page"/')
        ->toContain('Close navigation');
    expect(substr_count(preg_replace('/<script\b.*?<\/script>/s', '', $html), 'aria-current="page"'))->toBe(1);
});

test('nav items and sections mark what a collapsed rail keeps as tooltips and what it drops', function (): void {
    $html = Blade::render('<x-lifna::nav-section title="Project" id="p"><x-lifna::nav-item href="/d" count="3" countLabel="3 deploys">Deploys</x-lifna::nav-item></x-lifna::nav-section>');

    expect($html)
        ->toContain('data-nav-section')
        ->toMatch('/<p id="p" data-sidebar-label/')
        ->toMatch('/data-sidebar-label class="[^"]*">Deploys</')
        ->toMatch('/data-sidebar-hide class="font-mono[^"]*"\s+aria-hidden="true"\s*>3</')
        ->toContain('sr-only">, 3 deploys');
});

test('breadcrumbs render an ordered trail with the current page last', function (): void {
    $html = Blade::render('<x-lifna::breadcrumbs :items="[[\'label\' => \'Acme\', \'url\' => \'/acme\'], [\'label\' => \'Settings\']]" />');

    expect($html)
        ->toMatch('/<nav aria-label="Breadcrumb"/')
        ->toContain('<ol')
        ->toContain('href="/acme"')
        ->toMatch('/aria-current="page"\s*>Settings</');
});

test('page header still renders breadcrumbs, now through the shared component', function (): void {
    $html = Blade::render('<x-lifna::page-header title="General" :breadcrumbs="[[\'label\' => \'Production\', \'items\' => [[\'label\' => \'Staging\', \'url\' => \'/s\']]]]" />');

    expect($html)->toContain('aria-label="Breadcrumb"')->toContain('aria-haspopup="menu"')->toContain('href="/s"')->toContain('<h1');
});

test('workspace switcher is a menu button listing the app\'s workspaces with the current one checked', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::workspace-switcher id="team" current="Acme Studio" kind="team" :workspaces="[
            ['name' => 'Acme Studio', 'href' => '/t/acme', 'current' => true],
            ['name' => 'Northwind Digital', 'href' => '/t/northwind', 'meta' => '3 projects'],
        ]">
            <x-lifna::dropdown-item href="/teams/new">Create a team</x-lifna::dropdown-item>
        </x-lifna::workspace-switcher>
        BLADE);

    expect($html)
        ->toContain('aria-haspopup="menu"')
        ->toContain('aria-controls="team-menu"')
        ->toContain(', switch team')
        ->toContain('>AS<')
        ->toContain('3 projects')
        ->toMatch('/href="\/t\/acme" role="menuitemradio"[^>]*aria-checked="true"/')
        ->toContain('role="separator"')
        ->toContain('Create a team');
});

test('workspace switcher can group its list, add a header and show a loading row', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::workspace-switcher id="team" current="Acme Studio" group-label="Teams" width="xl" :workspaces="[
            ['name' => 'Acme Studio', 'href' => '/t/acme', 'description' => 'Owner · 12 projects', 'current' => true],
        ]">
            <x-slot:header><p>Signed in as ada@example.com</p></x-slot:header>
        </x-lifna::workspace-switcher>
        BLADE);
    $loading = Blade::render('<x-lifna::workspace-switcher id="team" current="Acme Studio" :loading="true" />');

    expect($html)
        ->toMatch('/role="group" aria-labelledby="team-group"/')
        ->toContain('id="team-group"')
        ->toContain('Owner · 12 projects')
        ->toContain('Signed in as ada@example.com')
        ->toContain('w-[22rem]')
        ->not->toContain('role="separator"');
    expect($loading)->toContain('aria-busy="true"')->toContain('Loading…');
});

test('command trigger opens the palette and advertises its shortcut', function (): void {
    $field = Blade::render('<x-lifna::command-trigger />');
    $icon = Blade::render('<x-lifna::command-trigger variant="icon" label="Search…" />');

    expect($field)->toContain('data-lifna-open="lifna-command"')->toContain('aria-keyshortcuts="Control+K Meta+K"')->toContain('Search or jump to…')->toContain('⌘K');
    expect($icon)->toContain('aria-label="Search"')->not->toContain('⌘K');
});

test('the switcher and the search box are the same control, so they line up in a sidebar', function (): void {
    $box = function (string $blade): string {
        preg_match('/<button[^>]*data-lifna-field-trigger[^>]*class="([^"]*)"/', Blade::render($blade), $m);

        return trim($m[1] ?? 'missing');
    };
    $switcher = $box('<x-lifna::workspace-switcher id="team" current="Acme Studio" />');
    $search = $box('<x-lifna::command-trigger />');

    expect($switcher)->toBe($search)->toContain('min-h-9')->toContain('border-line-strong')->toContain('aria-expanded:bg-subtle')->not->toContain('shadow');
    expect(Blade::render('<x-lifna::workspace-switcher id="team" current="Acme Studio" />'))->toContain('>Acme Studio</span>')->toContain(', switch team');
    expect(Blade::render('<x-lifna::command-trigger />'))->toContain('aria-expanded="false"')->toContain('>Search or jump to…</span>');
});

test('lifna-ui ships no application routes or product navigation', function (): void {
    foreach (['app-shell', 'app-header', 'app-sidebar', 'top-nav', 'nav-toggle', 'workspace-switcher', 'command-trigger', 'breadcrumbs', 'split-view', 'side-panel'] as $component) {
        $source = file_get_contents(__DIR__ . '/../../resources/views/components/layouts/' . $component . '.blade.php');
        expect($source)->not->toMatch('/route\(|url\(|href="\//')->not->toMatch('/@can|Gate::|->can\(/');
    }
});

test('split view labels its list and shows one pane at a time on small screens', function (): void {
    $open = markup(<<<'BLADE'
        <x-lifna::split-view list-label="Deployments" :detail="true" back-href="/deployments">
            <x-slot:list><a href="/d/1" aria-current="page">One</a></x-slot:list>
            Detail
        </x-lifna::split-view>
        BLADE);
    $closed = markup(<<<'BLADE'
        <x-lifna::split-view list-label="Deployments" back-href="/deployments">
            <x-slot:list>List</x-slot:list>
            <x-slot:empty>Choose one</x-slot:empty>
        </x-lifna::split-view>
        BLADE);

    expect($open)->toContain('aria-label="Deployments"')->toMatch('/<section[^>]*max-lg:hidden/')->toContain('href="/deployments"')->toContain('Back to list');
    expect($closed)->toMatch('/<div class="min-w-0 flex-1 max-lg:hidden">/')->toContain('Choose one')->not->toContain('Back to list');
});

test('side panel can become a right-hand drawer with its own close button', function (): void {
    $html = markup('<x-lifna::side-panel id="details" title="Deployment details" :drawer="true">Facts</x-lifna::side-panel>');

    expect($html)
        ->toMatch('/<aside id="details" aria-labelledby="details-title"\s+data-lifna-drawer data-side="right"/')
        ->toContain('lifna-context-panel')
        ->toContain('Close deployment details');
    expect(markup('<x-lifna::side-panel title="Task">x</x-lifna::side-panel>'))->not->toContain('data-lifna-drawer')->not->toContain('data-lifna-drawer-close');
});

test('layout components rendered twice on one page never repeat an id', function (): void {
    $html = Blade::render(<<<'BLADE'
        @foreach ([1, 2] as $i)
            <x-lifna::breadcrumbs :items="[['label' => 'Team', 'url' => '/t'], ['label' => 'Settings']]" />
            <x-lifna::page-header title="General" :breadcrumbs="[['label' => 'Team', 'url' => '/t']]" />
            <x-lifna::nav-section title="Team"><x-lifna::nav-item href="/m">Members</x-lifna::nav-item></x-lifna::nav-section>
            <x-lifna::side-panel title="Details">Body</x-lifna::side-panel>
            <x-lifna::workspace-switcher current="Acme Studio" :workspaces="[['name' => 'Acme Studio', 'href' => '/a', 'current' => true]]" />
        @endforeach
        BLADE);

    preg_match_all('/\sid="([^"]+)"/', markup($html), $m);
    expect($m[1])->not->toBeEmpty()
        ->and(array_diff_assoc($m[1], array_unique($m[1])))->toBe([]);
});
