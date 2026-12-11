<?php

use Illuminate\Support\Facades\Blade;

test('button renders the primary purple by default', function (): void {
    $html = Blade::render('<x-lifna::button>Save</x-lifna::button>');

    expect($html)
        ->toContain('<button type="submit"')
        ->toContain('bg-purple-700')
        ->toContain('Save');
});

test('button renders a link when href is set', function (): void {
    $html = Blade::render('<x-lifna::button href="/sites" variant="secondary" icon="lucide:plus">New</x-lifna::button>');

    expect($html)
        ->toContain('<a href="/sites"')
        ->toContain('border-slate-200')
        ->toContain('icon="lucide:plus"');
});

test('button shows a spinner and disables itself while loading', function (): void {
    $html = Blade::render('<x-lifna::button :loading="true">Saving</x-lifna::button>');

    expect($html)->toContain('animate-spin')->toContain('disabled');
});

test('badge maps tones to colours', function (string $tone, string $class): void {
    expect(Blade::render("<x-lifna::badge tone=\"{$tone}\">x</x-lifna::badge>"))->toContain($class);
})->with([
    ['neutral', 'bg-slate-100'],
    ['success', 'bg-emerald-100'],
    ['warning', 'bg-amber-100'],
    ['danger', 'bg-red-100'],
    ['info', 'bg-cyan-100'],
    ['purple', 'bg-purple-100'],
]);

test('card renders its title, subtitle and actions', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::card title="Backups" subtitle="Daily" tone="accent">
            <x-slot:actions><span>act</span></x-slot:actions>
            Body
        </x-lifna::card>
        BLADE);

    expect($html)
        ->toContain('Backups')
        ->toContain('Daily')
        ->toContain('<span>act</span>')
        ->toContain('ring-purple-50')
        ->toContain('Body');
});

test('status dot pulses while running', function (): void {
    expect(Blade::render('<x-lifna::status-dot tone="running" />'))->toContain('animate-ping');
    expect(Blade::render('<x-lifna::status-dot tone="success" />'))->not->toContain('animate-ping');
});

test('page header renders breadcrumbs and the title', function (): void {
    $html = Blade::render(
        '<x-lifna::page-header title="Sites" :breadcrumbs="$crumbs" />',
        ['crumbs' => [['label' => 'Home', 'url' => '/'], ['label' => 'Sites']]],
    );

    expect($html)
        ->toContain('aria-label="Breadcrumb"')
        ->toContain('<a href="/"')
        ->toContain('Sites');
});

test('empty state renders its title and description', function (): void {
    $html = Blade::render('<x-lifna::empty-state title="No sites" description="Create one" />');

    expect($html)->toContain('No sites')->toContain('Create one');
});

test('alert uses role alert for warnings and status otherwise', function (): void {
    expect(Blade::render('<x-lifna::alert title="Careful">Body</x-lifna::alert>'))
        ->toContain('role="alert"')
        ->toContain('bg-amber-50')
        ->toContain('Careful');

    expect(Blade::render('<x-lifna::alert tone="success">Done</x-lifna::alert>'))
        ->toContain('role="status"')
        ->toContain('bg-emerald-50');
});

test('toast renders its tone and auto dismiss delay', function (): void {
    $html = Blade::render('<x-lifna::toast tone="error" :auto-dismiss-ms="0">Failed</x-lifna::toast>');

    expect($html)
        ->toContain('role="alert"')
        ->toContain('data-auto-dismiss="0"')
        ->toContain('bg-red-50');
});

test('confirm modal posts to its action with the method spoofed', function (): void {
    $html = Blade::render('<x-lifna::confirm-modal id="del" action="/sites/1" method="DELETE" />');

    expect($html)
        ->toContain('id="del"')
        ->toContain('action="/sites/1"')
        ->toContain('name="_method" value="DELETE"');
});

test('usage meter turns amber at 80 percent and red at the limit', function (): void {
    expect(Blade::render('<x-lifna::usage-meter label="Disk" :used="50" :quota="100" />'))->toContain('bg-purple-700');
    expect(Blade::render('<x-lifna::usage-meter label="Disk" :used="85" :quota="100" />'))->toContain('bg-amber-500');
    expect(Blade::render('<x-lifna::usage-meter label="Disk" :used="100" :quota="100" />'))->toContain('bg-red-600');
});

test('form fields render label, input and errors', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::label for="email">Email</x-lifna::label>
        <x-lifna::input id="email" name="email" type="email" :invalid="true" />
        <x-lifna::field-error :messages="['Required']" />
        BLADE);

    expect($html)
        ->toContain('for="email"')
        ->toContain('type="email"')
        ->toContain('aria-invalid="true"')
        ->toContain('border-red-300')
        ->toContain('Required');
});
