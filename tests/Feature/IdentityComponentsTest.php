<?php

use Illuminate\Support\Facades\Blade;

test('logo draws the mark with an accent signal dot and an optional product name', function (): void {
    $html = Blade::render('<x-lifna::logo product="Pilot" />');

    expect($html)->toContain('fill-accent')->toContain('lifna')->toContain('Pilot');
    expect(Blade::render('<x-lifna::logo :wordmark="false" />'))->toContain('sr-only">Lifna<');
});

test('nav item marks the current page with the accent rail', function (): void {
    $active = Blade::render('<x-lifna::nav-item href="/tasks" icon="lucide:list" :active="true" count="3">Tasks</x-lifna::nav-item>');
    $idle = Blade::render('<x-lifna::nav-item href="/runs">Runs</x-lifna::nav-item>');

    expect($active)->toContain('aria-current="page"')->toContain('bg-accent')->toContain('>3<');
    expect($idle)->not->toContain('aria-current')->not->toContain('bg-accent');
});

test('tabs underline the active tab in ink', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::tabs label="Project">
            <x-lifna::tab href="/a" :active="true" count="12">Overview</x-lifna::tab>
            <x-lifna::tab href="/b">Settings</x-lifna::tab>
        </x-lifna::tabs>
        BLADE);

    expect($html)
        ->toContain('aria-label="Project"')
        ->toContain('border-fg font-medium text-fg')
        ->toContain('border-transparent')
        ->toContain('>12<');
});

test('settings section puts the description beside its rows and a footer under them', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::settings-section title="General" description="Name and slug">
            <x-lifna::settings-row label="Auto deploy" description="Deploy on push" for="auto">
                <x-lifna::toggle id="auto" name="auto" checked />
            </x-lifna::settings-row>
            <x-slot:footer><span>footer</span></x-slot:footer>
        </x-lifna::settings-section>
        BLADE);

    expect($html)
        ->toContain('General')
        ->toContain('Name and slug')
        ->toContain('for="auto"')
        ->toContain('role="switch"')
        ->toContain('peer-checked:bg-accent')
        ->toContain('<span>footer</span>');

    expect(Blade::render('<x-lifna::settings-section title="Delete" :danger="true">x</x-lifna::settings-section>'))
        ->toContain('border-danger-line');
});

test('select and textarea share the input styling and mark invalid values', function (): void {
    expect(Blade::render('<x-lifna::select name="region" :invalid="true"><option>eu</option></x-lifna::select>'))
        ->toContain('aria-invalid="true"')
        ->toContain('<option>eu</option>');

    expect(Blade::render('<x-lifna::textarea name="env" :mono="true">A=1</x-lifna::textarea>'))
        ->toContain('font-mono')
        ->toContain('>A=1</textarea>');
});

test('skeleton is hidden from screen readers unless it is labelled', function (): void {
    expect(Blade::render('<x-lifna::skeleton class="h-4 w-20" />'))->toContain('aria-hidden="true"')->toContain('animate-pulse');
    expect(Blade::render('<x-lifna::skeleton label="Loading runs" />'))->toContain('role="status"')->toContain('Loading runs');
});

test('stats render as one strip with trend colours that follow whether the change is good', function (): void {
    $html = Blade::render('<x-lifna::stats :items="$items" />', ['items' => [
        ['label' => 'Requests', 'value' => '1.2M', 'delta' => '+4%', 'trend' => 'up'],
        ['label' => 'Errors', 'value' => '12', 'delta' => '+3', 'trend' => 'up', 'good' => false],
        ['label' => 'Region', 'value' => 'fsn1'],
    ]]);

    expect($html)
        ->toContain('data-stats')
        ->toContain('text-success-fg')
        ->toContain('text-danger-fg')
        ->toContain('fsn1');
});

test('topology draws each tier with its nodes and links nodes that have a url', function (): void {
    $html = Blade::render('<x-lifna::topology :tiers="$tiers" />', ['tiers' => [
        ['label' => 'Edge', 'nodes' => [['name' => 'Traefik', 'icon' => 'lucide:globe', 'status' => 'success']]],
        ['label' => 'App', 'nodes' => [['name' => 'web', 'meta' => '2 replicas', 'href' => '/svc/web', 'status' => 'pending']]],
    ]]);

    expect(substr_count($html, 'data-topology-tier'))->toBe(2);
    expect($html)
        ->toContain('Traefik')
        ->toContain('href="/svc/web"')
        ->toContain('2 replicas')
        ->toContain('aria-label="pending"');
});

test('theme script and toggle work together through lifnaSetTheme', function (): void {
    expect(Blade::render('<x-lifna::theme-script />'))
        ->toContain('window.lifnaSetTheme')
        ->toContain("localStorage.getItem('lifna-theme')");

    expect(Blade::render('<x-lifna::theme-toggle />'))
        ->toContain('data-theme-choice="light"')
        ->toContain('data-theme-choice="dark"')
        ->toContain('data-theme-choice="system"');
});

test('kbd renders its key', function (): void {
    expect(Blade::render('<x-lifna::kbd>⌘K</x-lifna::kbd>'))->toContain('<kbd')->toContain('⌘K');
});

test('theme scripts carry the CSP nonce when the app sets one', function (): void {
    Illuminate\Support\Facades\Vite::useCspNonce('abc123');

    expect(Blade::render('<x-lifna::theme-script />'))->toContain('<script  nonce="abc123"');
    expect(Blade::render('<x-lifna::theme-toggle />'))->toContain('nonce="abc123"');
});

test('theme scripts have no nonce attribute without a CSP nonce', function (): void {
    expect(Blade::render('<x-lifna::theme-script />'))->not->toContain('nonce=');
});
