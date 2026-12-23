<?php

use Illuminate\Support\Facades\Blade;

test('button renders the ink primary by default', function (): void {
    $html = Blade::render('<x-lifna::button>Save</x-lifna::button>');

    expect($html)
        ->toContain('<button type="submit"')
        ->toContain('bg-fg text-fg-inverse')
        ->toContain('Save');
});

test('button renders a link when href is set', function (): void {
    $html = Blade::render('<x-lifna::button href="/sites" variant="secondary" icon="lucide:plus">New</x-lifna::button>');

    expect($html)
        ->toContain('<a href="/sites"')
        ->toContain('border-line-strong')
        ->toContain('icon="lucide:plus"');
});

test('button shows a spinner and disables itself while loading', function (): void {
    $html = Blade::render('<x-lifna::button :loading="true">Saving</x-lifna::button>');

    expect($html)->toContain('animate-spin')->toContain('disabled');
});

test('badge maps tones to colours', function (string $tone, string $class): void {
    expect(Blade::render("<x-lifna::badge tone=\"{$tone}\">x</x-lifna::badge>"))->toContain($class);
})->with([
    ['neutral', 'bg-subtle'],
    ['success', 'bg-success-soft'],
    ['warning', 'bg-warning-soft'],
    ['danger', 'bg-danger-soft'],
    ['info', 'bg-info-soft'],
    ['accent', 'bg-accent-soft'],
    ['purple', 'bg-accent-soft'],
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
        ->toContain('border-accent-line')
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
        ->toContain('text-warning-fg')
        ->not->toContain('bg-warning-soft')
        ->not->toContain('border-warning-line')
        ->toContain('Careful');

    expect(Blade::render('<x-lifna::alert tone="success">Done</x-lifna::alert>'))
        ->toContain('role="status"')
        ->toContain('bg-success-soft');
});

test('toast renders its tone and auto dismiss delay', function (): void {
    $html = Blade::render('<x-lifna::toast tone="error" :auto-dismiss-ms="0">Failed</x-lifna::toast>');

    expect($html)
        ->toContain('data-tone="error"')
        ->toContain('data-auto-dismiss="0"')
        ->toContain('text-danger');
});

test('confirm modal posts to its action with the method spoofed', function (): void {
    $html = Blade::render('<x-lifna::confirm-modal id="del" action="/sites/1" method="DELETE" />');

    expect($html)
        ->toContain('id="del"')
        ->toContain('action="/sites/1"')
        ->toContain('name="_method" value="DELETE"');
});

test('usage meter turns amber at 80 percent and red at the limit', function (): void {
    expect(Blade::render('<x-lifna::usage-meter label="Disk" :used="50" :quota="100" />'))->toContain('bg-fg');
    expect(Blade::render('<x-lifna::usage-meter label="Disk" :used="85" :quota="100" />'))->toContain('bg-warning');
    expect(Blade::render('<x-lifna::usage-meter label="Disk" :used="100" :quota="100" />'))->toContain('bg-danger');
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
        ->toContain('border-danger')
        ->toContain('Required');
});

test('line chart draws one thin line per series with only the max and zero on its axis', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::chart title="Visits" :stats="[['label' => 'Total', 'value' => '7']]"
            :series="[['label' => 'Visits', 'values' => [0, 2, 8, 1], 'tone' => 'blue']]"
            :labels="['Mon', 'Tue', 'Wed', 'Thu']" />
        BLADE);

    expect($html)
        ->toContain('data-chart="line"')
        ->toContain('Visits')
        ->toContain('Total')
        ->toContain('>7<')
        ->toContain('data-chart-max>8<')
        ->toContain('points="0,100 1.333,75 2.667,0 4,87.5"')
        ->toContain('stroke-info')
        ->toContain('vector-effect="non-scaling-stroke"')
        ->toContain('Wed')
        ->not->toContain('data-chart-legend');
});

test('bar chart stacks series and shows a coloured legend with totals', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::chart type="bar" title="Requests" value="204" :totals="true" :series="[
            ['label' => '2XX', 'values' => [10, 0], 'tone' => 'slate'],
            ['label' => '4XX', 'values' => [30, 5], 'tone' => 'amber'],
        ]" />
        BLADE);

    expect($html)
        ->toContain('data-chart="bar"')
        ->toContain('data-chart-value>204<')
        ->toContain('data-chart-max>40<')
        ->toContain('style="height: 100%; min-height: 3px" data-chart-bar')
        ->toMatch('/bg-line-control [^>]*style="flex: 0\.25 1 0%"/')
        ->toMatch('/bg-warning [^>]*style="flex: 0\.75 1 0%"/')
        ->toContain('>35<');

    expect(substr_count($html, 'data-chart-legend'))->toBe(2);
});

test('chart formats its axis and tips and survives having no data', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::chart type="bar" :format="fn ($v) => '$'.number_format($v, 2)" :series="[['label' => 'Spend', 'values' => [0, 0]]]" />
        BLADE);

    expect($html)->toContain('data-chart-max><')->toContain('>$0.00<')->not->toContain('data-chart-bar')->not->toContain('data-chart-empty');
});

test('chart says so when every point is zero, and draws no box or vertical gridlines', function (string $type): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::chart :type="$type" title="Errors" empty="No errors" :series="[['label' => 'Errors', 'values' => [0, 0, 0]]]" />
        <x-lifna::chart :type="$type" title="Errors" empty="No errors" :series="[['label' => 'Errors', 'values' => [0, 3, 0]]]" />
        BLADE, ['type' => $type]);

    expect(substr_count($html, 'data-chart-empty'))->toBe(1)
        ->and($html)->toContain('No errors')
        ->and($html)->not->toContain('y1="0" y2="100"');
})->with(['bar', 'line']);

test('tabs scroll sideways only', function (): void {
    expect(Blade::render('<x-lifna::tabs label="Sections"><x-lifna::tab href="#">One</x-lifna::tab></x-lifna::tabs>'))
        ->toContain('overflow-x-auto overflow-y-hidden');
});

test('chart keeps unmeasured points as gaps, never zeros', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::chart title="Visitors" missing="Not counted"
            :series="[['label' => 'Visitors', 'values' => [4, null, 8, 2]]]"
            :labels="['Mon', 'Tue', 'Wed', 'Thu']" />
        BLADE);

    expect($html)
        ->toContain('points="0,50 0,50"')
        ->toContain('points="2.667,0 4,75"')
        ->toContain('<td>Not counted</td>')
        ->not->toContain('<td>0</td>');
});

test('chart panel joins charts into one card with a footer row', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::chart-panel title="lifna_cloud" subtitle="Laravel MySQL" icon="lucide:database">
            <x-lifna::chart title="Storage" :wide="true" :series="[['label' => 'Storage', 'values' => [1, 2]]]" />
            <x-slot:footer><span>EU West (London)</span></x-slot:footer>
        </x-lifna::chart-panel>
        BLADE);

    expect($html)
        ->toContain('data-chart-panel')
        ->toContain('sm:grid-cols-2')
        ->toContain('*:border-0')
        ->toContain('sm:col-span-full')
        ->toContain('Laravel MySQL')
        ->toContain('icon="lucide:database"')
        ->toContain('<span>EU West (London)</span>');
});

test('a chart keeps missing data apart from zero, and can print its first, middle and last label', function (string $type): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::chart :type="$type" title="Spend" :axis="true" missing="Not reported" :labels="['1 Dec', '2 Dec', '3 Dec', '4 Dec', '5 Dec']"
            :series="[['label' => 'Spend', 'values' => [2, 0, null, 4, 1]]]" />
        BLADE, ['type' => $type]);

    expect(substr_count($html, 'data-chart-gap'))->toBe(1)
        // Once in the tip and once in the table for screen readers.
        ->and(substr_count($html, 'Not reported'))->toBe(2)
        ->and($html)->toContain('data-chart-axis')->toContain('<span class="whitespace-nowrap">3 Dec</span>')
        ->and(substr_count($html, '<polyline'))->toBe($type === 'line' ? 2 : 0);
})->with(['bar', 'line']);
