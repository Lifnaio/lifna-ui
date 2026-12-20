<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Str;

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

    // The shared script names these hooks too, so only the form's own markup is looked at.
    [$busy, $idle] = [Str::before($busy, '<script'), Str::before($idle, '<script')];

    expect($busy)->toContain('data-busy')->toContain('aria-busy="true"')
        ->toMatch('/data-lifna-composer-stop>\s*<button type="submit" formaction="\/stop">Stop/')
        ->not->toContain('data-lifna-composer-send');
    expect($idle)->toContain('data-lifna-composer-send')->not->toContain('formaction="/stop"')->not->toContain('data-busy');
});

test('composer with nothing to stop keeps Send but switches it off while busy, so a message can\'t be sent twice', function (): void {
    $html = Str::before(Blade::render('<x-lifna::composer action="/m" :busy="true" />'), '<script');

    expect($html)
        ->toContain('data-busy')
        ->toMatch('/<button[^>]*\sdisabled[^>]*data-lifna-composer-send|<button[^>]*data-lifna-composer-send[^>]*\sdisabled/')
        ->toContain('<span class="sr-only">, a reply is on its way</span>')
        ->not->toContain('data-lifna-composer-stop');

    expect(Blade::render('<x-lifna::composer action="/m" :busy="true" busy-label="thinking" />'))->toContain(', thinking</span>');
});

test('each composer on a page gets its own ids unless it is given one', function (): void {
    $html = Blade::render('<x-lifna::composer action="/a" /><x-lifna::composer action="/b" hint="Later" /><x-lifna::composer action="/c" id="note" /><x-lifna::composer action="/d" error="No" />');

    preg_match_all('/\sid="([^"]+)"/', $html, $ids);
    expect($ids[1])->toBe(array_unique($ids[1]))
        ->toContain('composer', 'composer-body', 'composer-2', 'composer-2-body', 'composer-2-hint', 'note', 'note-body', 'composer-3', 'composer-3-error')
        ->and($html)->toContain('<label for="composer-2-body"')->toContain('aria-describedby="composer-3-error"');

    // A new request starts counting again, so ids stay stable from one page load to the next.
    app()->instance('request', Illuminate\Http\Request::create('/'));
    expect(Blade::render('<x-lifna::composer action="/a" />'))->toContain('<form id="composer" ');
});

test('composer grows without a script where it can, falls back where it can\'t, and can take focus', function (): void {
    $html = Blade::render('<x-lifna::composer action="/m" error="Write something." hint="Ctrl+Enter to send" :focus="true" />');

    expect($html)
        ->toContain('[field-sizing:content]')
        // Without field-sizing and without the script, three lines that scroll rather than one.
        ->toContain('supports-[not(field-sizing:content)]:min-h-[5.5rem]')
        ->toContain('data-lifna-composer-input')
        ->toMatch('/<textarea[^>]*\sautofocus/')
        // The error is read before the hint.
        ->toContain('aria-describedby="composer-error composer-hint"')
        ->toContain('flex-wrap')
        ->toContain('window.lifnaBehaviours');

    expect(Blade::render('<x-lifna::composer action="/m" />'))->not->toMatch('/<textarea[^>]*\sautofocus/');
});

test('the shared behaviours size the composer, send it from the keyboard and send it once', function (): void {
    $script = Blade::render('<x-lifna::behaviours />');

    expect($script)
        ->toContain("CSS.supports('field-sizing', 'content')")
        ->toContain('input.scrollHeight')
        ->toContain('e.ctrlKey || e.metaKey')
        ->toContain('e.isComposing')
        ->toContain("form.hasAttribute('data-busy') && !stopping")
        ->toContain("'data-sending'")
        ->toContain('lifna:composer-ready')
        ->toContain("'pageshow'");
});

test('activity summary folds finished work into one line that opens without JavaScript', function (): void {
    $html = Blade::render('<x-lifna::activity-summary title="Read 12 files" meta="8s" tone="success">app/Models/Task.php</x-lifna::activity-summary>');

    expect($html)
        ->toMatch('/<details[^>]*data-lifna-activity-summary data-tone="success"\s*>/')
        ->toContain('<summary')
        ->toContain('Read 12 files')
        ->toContain('8s')
        ->toContain('icon="lucide:check"')
        ->toContain('app/Models/Task.php')
        ->not->toContain(' open');

    expect(Blade::render('<x-lifna::activity-summary title="Tests failed" tone="danger" :open="true" icon="lucide:x">Output</x-lifna::activity-summary>'))
        ->toMatch('/data-tone="danger"\s+open/')
        ->toContain('icon="lucide:x"');
});

test('activity summary gives every status words and its own mark, and shows the words for problems', function (): void {
    $render = fn (string $attributes) => Blade::render("<x-lifna::activity-summary title=\"Step\" {$attributes}>Detail</x-lifna::activity-summary>");

    expect($render('tone="success"'))->toContain('lucide:check')->toMatch('/class="[^"]*sr-only[^"]*" data-lifna-activity-status>Done</');
    expect($render('tone="running"'))->toContain('lucide:loader-circle')->toContain('motion-safe:animate-spin')->toContain('>In progress<');
    expect($render('tone="warning"'))->toContain('lucide:triangle-alert')->toMatch('/class="text-xs font-medium text-warning-fg" data-lifna-activity-status>Needs attention</');
    expect($render('tone="danger"'))->toContain('lucide:circle-x')->toMatch('/class="text-xs font-medium text-danger-fg" data-lifna-activity-status>Failed</');
    // Plain finished work has nothing to announce beyond its title.
    expect($render(''))->not->toContain('data-lifna-activity-status')->toContain('rounded-full bg-fg-subtle');

    expect($render('tone="danger" status="Timed out"'))->toContain('>Timed out<')->not->toContain('>Failed<');
    expect($render('tone="success" :show-status="true"'))->toMatch('/class="text-xs font-medium" data-lifna-activity-status>Done</');
    expect($render('tone="danger" :show-status="false"'))->toMatch('/sr-only[^"]*" data-lifna-activity-status>Failed</');
    expect($render('tone="success"'))->toContain('motion-reduce:transition-none')->toContain('[overflow-wrap:anywhere]');
});

test('steps names the current step in text and marks it for assistive technology', function (): void {
    $html = Blade::render('<x-lifna::steps :steps="[\'Plan\', \'Implement\', \'Awaiting feedback\', \'Done\']" :current="1" label="Task progress" />');

    expect($html)
        ->toContain('aria-label="Task progress. Step 2 of 4: Implement"')
        ->toContain('data-current="1"')
        ->toMatch('/<li class="min-w-0 flex-1" data-state="done"\s*>/')
        ->toMatch('/data-state="current"\s+aria-current="step"/')
        ->toContain('Plan<span class="sr-only"> (done)</span>')
        ->toContain('Implement<span class="sr-only"> (current)</span>')
        ->not->toContain('data-failed')
        // Labels wrap in full.
        ->not->toContain('truncate');
    expect(substr_count($html, 'aria-current="step"'))->toBe(1)
        ->and(substr_count($html, 'data-state="upcoming"'))->toBe(2)
        ->and(substr_count($html, 'lucide:check'))->toBe(1);

    $done = Blade::render('<x-lifna::steps :steps="[\'A\', \'B\']" :current="9" :labels="false" />');
    expect($done)->toContain('All 2 steps done')->not->toContain('aria-current')->toContain('sr-only');
});

test('steps can stop at a failed step, said in words and drawn differently from every other state', function (): void {
    $html = Blade::render('<x-lifna::steps :steps="[\'Plan\', \'Implement\', \'Review\']" :current="1" :failed="true" />');

    expect($html)
        ->toContain('aria-label="Progress. Step 2 of 3 failed: Implement"')
        ->toContain('data-failed')
        ->toMatch('/data-state="failed"\s+aria-current="step"/')
        ->toContain('Implement<span class="sr-only"> (failed)</span>')
        ->toContain('border-dashed border-danger')
        ->toContain('lucide:x')
        ->not->toContain('data-state="current"');

    // Each state draws its segment its own way: solid, tall, dashed, outlined.
    expect(Blade::render('<x-lifna::steps :steps="[\'A\', \'B\', \'C\']" :current="1" />'))
        ->toContain('h-1 bg-fg')->toContain('h-1.5 bg-accent')->toContain('h-1 border border-line-strong bg-transparent');

    // Nothing has failed once every step is done.
    expect(Blade::render('<x-lifna::steps :steps="[\'A\']" :current="1" :failed="true" />'))->toContain('All 1 steps done')->not->toContain('data-failed');
});

test('the preset only applies hover styles where a pointer can hover', function (): void {
    expect(file_get_contents(__DIR__ . '/../../tailwind/preset.cjs'))->toContain('hoverOnlyWhenSupported: true');
});
