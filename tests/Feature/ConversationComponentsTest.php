<?php

use Illuminate\Support\Facades\Blade;

test('composer is one labelled form: a growing text box with tools and Send inside the same border', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::composer action="/messages" label="Message the team" placeholder="Write…" hint="Enter to send" maxlength="500">
            <x-slot:tools><button type="button">Attach</button></x-slot:tools>
            <x-slot:actions><button type="submit" name="draft" value="1">Save draft</button></x-slot:actions>
        </x-lifna::composer>
        BLADE);

    expect($html)
        ->toContain('<form id="composer" method="POST" action="/messages" data-lifna-composer')
        ->toContain('name="_token"')
        ->toContain('<label for="composer-body" class="sr-only">Message the team</label>')
        ->toMatch('/<textarea id="composer-body" name="body" rows="1" placeholder="Write…"/')
        ->toContain('maxlength="500"')
        ->toContain('aria-describedby="composer-hint"')
        ->toContain('[field-sizing:content]')
        ->toContain('focus-within:ring-2')
        ->toContain('Attach')
        ->toContain('Save draft')
        ->toContain('data-lifna-composer-send')
        ->toContain('Send');
});

test('composer spoofs other methods, shows an error to assistive technology and can be disabled', function (): void {
    $html = Blade::render('<x-lifna::composer action="/notes/1" method="put" id="note" name="text" error="Write something first." :disabled="true" value="Draft" />');

    expect($html)
        ->toContain('name="_method" value="PUT"')
        ->toContain('id="note-text" name="text"')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="note-error"')
        ->toContain('<p id="note-error" class="px-3 pt-1 text-xs text-danger-fg" role="alert">Write something first.</p>')
        ->toContain('>Draft</textarea>')
        ->toMatch('/<textarea[^>]*\sdisabled/')
        ->toMatch('/<button[^>]*\sdisabled[^>]*data-lifna-composer-send|<button[^>]*data-lifna-composer-send[^>]*\sdisabled/');

    expect(Blade::render('<x-lifna::composer action="/search" method="get" />'))->not->toContain('_token');
});

test('composer swaps Send for the stop slot while a reply is on its way', function (): void {
    $busy = Blade::render('<x-lifna::composer action="/m" :busy="true"><x-slot:stop><button type="submit" formaction="/stop">Stop</button></x-slot:stop></x-lifna::composer>');
    $idle = Blade::render('<x-lifna::composer action="/m"><x-slot:stop><button type="submit" formaction="/stop">Stop</button></x-slot:stop></x-lifna::composer>');

    expect($busy)->toContain('data-busy')->toContain('formaction="/stop"')->not->toContain('data-lifna-composer-send');
    expect($idle)->toContain('data-lifna-composer-send')->not->toContain('formaction="/stop"');
});

test('activity summary folds finished work into one line that opens without JavaScript', function (): void {
    $html = Blade::render('<x-lifna::activity-summary title="Read 12 files" meta="8s" tone="success">app/Models/Task.php</x-lifna::activity-summary>');

    expect($html)
        ->toMatch('/<details[^>]*data-lifna-activity-summary\s*>/')
        ->toContain('<summary')
        ->toContain('Read 12 files')
        ->toContain('8s')
        ->toContain('bg-success')
        ->toContain('app/Models/Task.php')
        ->not->toContain(' open');

    expect(Blade::render('<x-lifna::activity-summary title="Tests failed" tone="danger" :open="true" icon="lucide:x">Output</x-lifna::activity-summary>'))
        ->toMatch('/data-lifna-activity-summary\s+open/')
        ->toContain('icon="lucide:x"');
});

test('steps names the current step in text and marks it for assistive technology', function (): void {
    $html = Blade::render('<x-lifna::steps :steps="[\'Plan\', \'Implement\', \'Awaiting feedback\', \'Done\']" :current="1" label="Task progress" />');

    expect($html)
        ->toContain('aria-label="Task progress. Step 2 of 4: Implement"')
        ->toContain('data-current="1"')
        ->toMatch('/<li class="min-w-0 flex-1" data-state="done"\s*>/')
        ->toMatch('/data-state="current"\s+aria-current="step"/')
        ->toContain('Plan<span class="sr-only"> (done)</span>');
    expect(substr_count($html, 'aria-current="step"'))->toBe(1)
        ->and(substr_count($html, 'data-state="upcoming"'))->toBe(2);

    $done = Blade::render('<x-lifna::steps :steps="[\'A\', \'B\']" :current="9" :labels="false" />');
    expect($done)->toContain('All 2 steps done')->not->toContain('aria-current')->toContain('sr-only');
});

test('the preset only applies hover styles where a pointer can hover', function (): void {
    expect(file_get_contents(__DIR__ . '/../../tailwind/preset.cjs'))->toContain('hoverOnlyWhenSupported: true');
});
