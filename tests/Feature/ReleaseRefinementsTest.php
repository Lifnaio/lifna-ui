<?php

use Illuminate\Support\Facades\Blade;
use Lifnaio\LifnaUi\Id;

test('health summary only says healthy when every item is explicitly healthy', function (): void {
    $verdict = function (array $items, ?string $summary = null): string {
        $html = Blade::render('<x-lifna::health-summary :items="$items" :summary="$summary" />', ['items' => $items, 'summary' => $summary]);
        preg_match('/data-health-verdict="([a-z]+)"/', $html, $m);

        return $m[1];
    };

    expect($verdict([]))->toBe('unknown')
        ->and($verdict([['name' => 'Site', 'status' => 'success']]))->toBe('healthy')
        ->and($verdict([['name' => 'Site', 'status' => 'success'], ['name' => 'Queue', 'status' => 'pending']]))->toBe('pending')
        ->and($verdict([['name' => 'Site']]))->toBe('pending')
        ->and($verdict([['name' => 'Site', 'status' => 'success'], ['name' => 'Mail', 'status' => 'warning']]))->toBe('attention')
        ->and($verdict([['name' => 'Site', 'status' => 'success']], 'unknown'))->toBe('unknown');
    expect(Blade::render('<x-lifna::health-summary :items="[]" />'))->not->toContain('Everything is working')->toContain('Status unknown');
    expect(Blade::render('<x-lifna::health-summary :items="[[\'name\' => \'Site\']]" />'))->toContain('Unknown');
});

test('status shown with a dot always comes with a word', function (): void {
    $item = Blade::render('<x-lifna::dropdown-item status="warning">Redis</x-lifna::dropdown-item>');
    $tree = Blade::render('<x-lifna::resource-tree :groups="$g" />', ['g' => [[
        'name' => 'Group', 'items' => [[
            'name' => 'Item',
            'children' => [['name' => 'Staging', 'status' => 'danger']],
            'resources' => [['name' => 'Redis', 'status' => 'warning'], ['name' => 'MySQL', 'status' => 'success']],
        ]],
    ]]]);

    expect($item)->toContain('Warning');
    expect($tree)->toMatch('/aria-hidden="true">Danger</')->toMatch('/<\/iconify-icon>Warning<\/span>/')
        ->toContain('lucide:circle-check')->toContain('lucide:triangle-alert')->toContain('lucide:circle-x');
});

test('generated ids are unique, even for identical components', function (): void {
    $html = Blade::render(str_repeat('<x-lifna::tooltip text="Copy"><button type="button">Copy</button></x-lifna::tooltip><x-lifna::health-summary title="Health" :items="[]" /><x-lifna::code-block>x</x-lifna::code-block>', 3)
        . '<x-lifna::product-switcher :items="[[\'name\' => \'A\', \'href\' => \'/a\']]" /><x-lifna::product-switcher :items="[[\'name\' => \'A\', \'href\' => \'/a\']]" />');
    preg_match_all('/\sid="([^"]+)"/', $html, $m);

    expect($m[1])->not->toBeEmpty()->and(array_unique($m[1]))->toHaveCount(count($m[1]));
    expect(Id::make('x'))->not->toBe(Id::make('x'));
});

test('a combobox value with no matching option still shows, selects and posts the same thing', function (): void {
    $html = Blade::render('<x-lifna::combobox id="r" label="Region" name="region" value="old" :options="[[\'value\' => \'fsn1\', \'label\' => \'Falkenstein\']]" />');

    expect($html)->toContain('value="old" placeholder')
        ->toMatch('/data-value="old" data-label="old" aria-selected="true"\s+data-initial/')
        ->toContain('<input type="hidden" name="region" value="old">');
});

test('command palette items without href are buttons that dispatch an action', function (): void {
    $html = Blade::render('<x-lifna::command-palette empty-label="Nothing found" :items="[[\'label\' => \'Dark theme\', \'action\' => \'theme-dark\'], [\'label\' => \'Pin\', \'action\' => \'pin\', \'keepOpen\' => true], [\'label\' => \'Home\', \'href\' => \'/\']]" />');

    expect($html)->toContain('data-command-action="theme-dark"')->toMatch('/data-command-action="pin"[^>]*data-keep-open/')
        ->toContain('href="/"')->toContain('Nothing found')->not->toContain('project, task or setting');
});

test('health summary picks columns that leave no empty cells', function (): void {
    $items = fn (int $n): array => array_map(fn (int $i): array => ['name' => "Item $i", 'status' => 'success'], range(1, $n));
    $render = fn (array $items, ?int $columns = null): string => Blade::render('<x-lifna::health-summary :items="$items" :columns="$columns" />', ['items' => $items, 'columns' => $columns]);

    expect($render($items(4)))->not->toContain('lg:grid-cols-3')->not->toContain('lg:grid-cols-4')->not->toContain('hidden bg-surface lg:block');
    expect($render($items(6)))->toContain('lg:grid-cols-3')->not->toContain('hidden bg-surface lg:block');
    expect(substr_count($render($items(5)), 'hidden bg-surface lg:block'))->toBe(1);
    expect($render($items(4), 4))->toContain('lg:grid-cols-4');
    expect(substr_count($render($items(3), 2), 'aria-hidden="true"></li>'))->toBe(1);
});

test('0.3.1 gives sidebars their own neutral surface and quietens warnings', function (): void {
    $sidebar = Blade::render('<x-lifna::app-sidebar id="s" label="Main">x</x-lifna::app-sidebar>');
    expect($sidebar)->toContain('bg-sidebar')->not->toContain('bg-canvas');

    $tokens = file_get_contents(__DIR__ . '/../../css/tokens.css');
    expect(substr_count($tokens, '--lifna-sidebar:'))->toBe(3);

    expect(Blade::render('<x-lifna::card tone="warning" title="T">x</x-lifna::card>'))->not->toContain('border-warning-line');
    expect(Blade::render('<x-lifna::entity-card title="Site"><x-slot:attention>Fix it</x-slot:attention></x-lifna::entity-card>'))
        ->not->toContain('bg-warning-soft');
    expect(Blade::render('<x-lifna::health-summary :items="[[\'name\' => \'A\', \'status\' => \'warning\', \'state\' => \'Late\', \'note\' => \'Check\']]" />'))
        ->not->toContain('bg-warning-soft');
});

it('folds a disclosure to its title and summary, opens it on request and keeps the heading level', function () {
    $html = Blade::render('<x-lifna::disclosure title="Jira" summary="3 projects linked" id="jira">Settings</x-lifna::disclosure>');

    expect($html)->toContain('<details id="jira" data-lifna-disclosure')
        ->not->toMatch('/data-lifna-disclosure\s+open/')
        ->toContain('<h3 id="jira-title"')
        ->toContain('data-lifna-disclosure-summary>3 projects linked</span>')
        ->toContain('aria-hidden="true"')
        ->toContain('rounded-card border border-line bg-surface');

    $open = Blade::render('<x-lifna::disclosure title="Repositories" :open="true" :level="2" :framed="false">
        <x-slot:aside><x-lifna::badge tone="danger">Failing</x-lifna::badge></x-slot:aside>
        Body
    </x-lifna::disclosure>');
    expect($open)->toMatch('/data-lifna-disclosure\s+open/')
        ->toContain('<h2 id=')
        ->toContain('Failing')
        ->not->toContain('rounded-card border border-line bg-surface');
});

it('lays out a sign-in page with the product mark, one heading and the card', function () {
    $html = Blade::render('<x-lifna::auth-shell title="Sign in to Pilot" subtitle="Welcome back" home="/start">
        <x-slot:mark><x-lifna-brand::logo product="pilot" size="lg" /></x-slot:mark>
        <x-slot:notice><p>Demo</p></x-slot:notice>
        <form>Fields</form>
        <x-slot:after>New here?</x-slot:after>
        <x-slot:footer><a href="/privacy">Privacy</a></x-slot:footer>
    </x-lifna::auth-shell>');

    expect($html)->toContain('<main id="main"')
        ->toContain('href="/start"')
        ->toContain('data-product-icon="pilot"')
        ->toContain('<h1 class="text-center text-2xl')
        ->toContain('Sign in to Pilot')
        ->toContain('Welcome back')
        ->toContain('Demo')
        ->toContain('New here?')
        ->toContain('<footer');
    expect(substr_count($html, '<h1'))->toBe(1);
});

it('gives a password field a named Show button that never submits', function () {
    $html = Blade::render('<x-lifna::password-input id="password" autocomplete="new-password" hint="At least 12 characters." />');

    expect($html)->toContain('type="password"')
        ->toContain('autocomplete="new-password"')
        ->toContain('name="password"')
        ->toContain('<button type="button" data-lifna-password-toggle aria-controls="password" aria-pressed="false"')
        ->toContain('<span class="sr-only"> password</span>')
        ->toContain('aria-describedby="password-hint"');
});

it('takes a one-time code in one field that paste and autofill can fill', function () {
    $html = Blade::render('<x-lifna::code-input id="code" error="That code didn\'t work." />');

    expect($html)->toContain('autocomplete="one-time-code"')->toContain('inputmode="numeric"')->toContain('maxlength="6"')
        ->toContain('aria-invalid="true"')->toContain('aria-describedby="code-error"');
    expect(substr_count($html, '<input'))->toBe(1);
});

it('draws a choice card as a labelled radio with an ink selected state and no coloured fill', function () {
    $html = Blade::render('<x-lifna::choice-card name="account_type" value="team" id="account_team" label="A team" description="You will be the owner." icon="lucide:users-round" :checked="true" />');

    expect($html)->toMatch('/<label\s+for="account_team"/')->toMatch('/type="radio"\s+id="account_team"\s+name="account_type" value="team"\s+checked/')
        ->toContain('has-[:checked]:border-fg')->not->toContain('bg-accent');
});

it('hides a divider from screen readers and labels a provider button', function () {
    expect(Blade::render('<x-lifna::divider label="or with email" />'))->toContain('aria-hidden="true"')->toContain('or with email')
        ->and(Blade::render('<x-lifna::provider-button />'))->toContain('Continue with GitHub')->toContain('data-brand-logo="github"')->toContain('aria-hidden="true"');
});

test('tabs can offer phones a labelled dropdown of the same links', function (): void {
    $html = Blade::render('<x-lifna::tabs label="Settings sections" :select="true"><x-lifna::tab href="/a" :active="true">A</x-lifna::tab><x-lifna::tab href="/b">B</x-lifna::tab></x-lifna::tabs>');

    expect($html)->toMatch('/<nav data-lifna-tabs\s+data-lifna-tabs-select/')->toContain('aria-label="Settings sections"')
        ->and(Blade::render('<x-lifna::tabs>x</x-lifna::tabs>'))->not->toMatch('/<nav data-lifna-tabs\s+data-lifna-tabs-select/');
});

test('a choice card can show the command it stands for, and a stat can be words', function (): void {
    expect(Blade::render('<x-lifna::choice-card name="p" value="cron" label="Drupal cron" meta="drush cron" />'))->toMatch('/<code class="[^"]*font-mono[^"]*">drush cron<\/code>/')
        ->and(Blade::render('<x-lifna::choice-card name="p" value="own" label="Your own" />'))->not->toContain('<code')
        ->and(Blade::render('<x-lifna::stats :items="[[\'label\' => \'Status\', \'value\' => \'Paused\', \'mono\' => false]]" />'))->toContain('Paused')->not->toContain('font-mono text-lg');
});
