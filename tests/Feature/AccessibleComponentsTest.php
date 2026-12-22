<?php

use Illuminate\Support\Facades\Blade;

test('an icon-only button needs a label and gets it as its accessible name', function (): void {
    $html = Blade::render('<x-lifna::button icon="lucide:trash-2" label="Delete backup" variant="danger" />');

    expect($html)->toContain('aria-label="Delete backup"')->toContain('bg-danger-solid')->toContain('text-danger-on');
});

test('a toggle button reports whether it is pressed', function (): void {
    expect(Blade::render('<x-lifna::button :pressed="true">Bold</x-lifna::button>'))->toContain('aria-pressed="true"');
    expect(Blade::render('<x-lifna::button :pressed="false">Bold</x-lifna::button>'))->toContain('aria-pressed="false"');
});

test('a loading button is busy, disabled and says what it is doing', function (): void {
    $html = Blade::render('<x-lifna::button :loading="true">Saving</x-lifna::button>');
    $iconOnly = Blade::render('<x-lifna::button icon="lucide:refresh-cw" label="Refresh" :loading="true" loadingLabel="Refreshing" />');

    expect($html)->toContain('aria-busy="true"')->toContain('disabled')->toContain('Saving')->toContain('motion-safe:animate-spin');
    expect($iconOnly)->toContain('sr-only">Refreshing<');
});

test('input links its hint and error and marks itself invalid', function (): void {
    $html = Blade::render('<x-lifna::input id="email" hint="We send receipts here." error="Enter an email address." />');

    expect($html)
        ->toContain('id="email-hint"')
        ->toContain('id="email-error"')
        ->toContain('aria-describedby="email-hint email-error"')
        ->toContain('aria-invalid="true"')
        ->toContain('border-danger');
});

test('input without an error is not marked invalid', function (): void {
    expect(Blade::render('<x-lifna::input id="name" hint="Lowercase only." />'))
        ->toContain('aria-describedby="name-hint"')
        ->not->toContain('aria-invalid')
        ->toContain('border-line-control');
});

test('checkbox, radio and toggle are real inputs tied to their labels', function (): void {
    $checkbox = Blade::render('<x-lifna::checkbox id="n1" name="n[]" label="A deployment fails" description="Every environment." />');
    $radio = Blade::render('<x-lifna::radio id="r1" name="who" label="Owners only" />');
    $toggle = Blade::render('<x-lifna::toggle id="t1" name="push" label="Deploy on push" />');

    expect($checkbox)->toContain('type="checkbox"')->toContain('id="n1"')->toContain('A deployment fails')->toContain('aria-describedby="n1-description"');
    expect($radio)->toContain('type="radio"')->toContain('Owners only');
    expect($toggle)->toContain('type="checkbox"')->toContain('role="switch"')->toContain('Deploy on push');
});

test('dropdown follows the menu button pattern', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::dropdown id="env" label="Actions">
            <x-lifna::dropdown-item href="/logs">View logs</x-lifna::dropdown-item>
            <x-lifna::dropdown-item :disabled="true">Restore</x-lifna::dropdown-item>
            <x-lifna::dropdown-separator />
            <x-lifna::dropdown-item :danger="true">Delete</x-lifna::dropdown-item>
        </x-lifna::dropdown>
        BLADE);

    expect($html)
        ->toContain('aria-haspopup="menu"')
        ->toContain('aria-expanded="false"')
        ->toContain('aria-controls="env-menu"')
        ->toContain('id="env-menu"')
        ->toContain('role="menu"')
        ->toContain('role="menuitem"')
        ->toContain('aria-disabled="true"')
        ->toContain('role="separator"')
        ->toContain('tabindex="-1"');
});

test('dialog is a native modal dialog labelled by its title', function (): void {
    $html = Blade::render('<x-lifna::dialog id="rename" title="Rename project" description="Used in URLs.">Body</x-lifna::dialog>');

    expect($html)
        ->toContain('<dialog')
        ->toContain('id="rename"')
        ->toContain('aria-labelledby="rename-title"')
        ->toContain('aria-describedby="rename-description"')
        ->toContain('data-lifna-close')
        ->toContain('window.lifnaOpenDialog');
});

test('confirmation dialog is an alertdialog that starts on Cancel', function (): void {
    $html = Blade::render('<x-lifna::confirm-modal id="del" title="Delete project?" action="/projects/1" method="DELETE" confirmLabel="Delete" />');

    expect($html)
        ->toContain('<dialog')
        ->toContain('role="alertdialog"')
        ->toContain('data-lifna-initial-focus')
        ->toContain('name="_method" value="DELETE"')
        ->toContain('bg-danger-solid');
});

test('tooltip describes the element it wraps and can be dismissed', function (): void {
    $html = Blade::render('<x-lifna::tooltip text="Copy the commit" id="tip1"><button type="button">Copy</button></x-lifna::tooltip>');

    expect($html)->toContain('role="tooltip"')->toContain('id="tip1"')->toContain('data-lifna-tooltip')->toContain('group-data-[dismissed]/tip:!hidden');
});

test('command palette is a combobox with a listbox of options', function (): void {
    $html = Blade::render('<x-lifna::command-palette :items="[[\'label\' => \'Deploy production\', \'href\' => \'/deploy\', \'group\' => \'Actions\']]" />');

    expect($html)
        ->toContain('data-lifna-command')
        ->toContain('role="combobox"')
        ->toContain('aria-expanded="true"')
        ->toContain('role="listbox"')
        ->toContain('role="option"')
        ->toContain('Deploy production');
});

test('product icon draws a brand tile with the product symbol and no signal dot', function (): void {
    foreach (['cloud', 'pilot', 'energy'] as $product) {
        $html = Blade::render('<x-lifna-brand::product-icon :product="$p" />', ['p' => $product]);
        expect($html)->toContain('data-product-icon="' . $product . '"')->toContain('fill-brand')->not->toContain('fill-accent');
    }

    expect(Blade::render('<x-lifna-brand::product-icon product="pilot" :standalone="true" />'))->toContain('#6d28d9')->not->toContain('fill-brand');
});

test('logo can stack and can show the wordmark alone', function (): void {
    expect(Blade::render('<x-lifna-brand::logo product="energy" layout="stacked" />'))->toContain('flex-col')->toContain('Energy');
    expect(Blade::render('<x-lifna-brand::logo />'))->toContain('lifna')->not->toContain('data-product-icon');
    expect(Blade::render('<x-lifna-brand::logo product="cloud" :wordmark="false" />'))->toContain('role="img"')->toContain('aria-label="Lifna Cloud"');
});

test('product switcher marks the current product', function (): void {
    $html = Blade::render('<x-lifna-brand::product-switcher current="pilot" :products="[[\'product\' => \'cloud\', \'href\' => \'/c\'], [\'product\' => \'pilot\', \'href\' => \'/p\']]" />');

    expect($html)->toContain('role="menuitemradio"')->toContain('aria-checked="true"')->toContain('aria-checked="false"');
});

test('alert and status badges say their tone in words, not colour alone', function (): void {
    expect(Blade::render('<x-lifna::alert tone="danger">Backup failed.</x-lifna::alert>'))->toMatch('/sr-only">\s*Error/');
    expect(Blade::render('<x-lifna::alert tone="danger" :live="true">Backup failed.</x-lifna::alert>'))->toContain('role="alert"');
});

test('usage meter is a meter and warns in words near the limit', function (): void {
    $html = Blade::render('<x-lifna::usage-meter label="Storage" :used="95" :quota="100" unit="GB" />');

    expect($html)->toContain('role="meter"')->toContain('aria-valuenow="95"')->toContain('aria-valuemax="100"')->toContain('Near limit');
});

test('progress is determinate with a value and indeterminate without one', function (): void {
    expect(Blade::render('<x-lifna::progress label="Budget used" :value="8" />'))->toContain('role="progressbar"')->toContain('aria-valuenow="8"');
    expect(Blade::render('<x-lifna::progress label="Running tests" />'))->toContain('role="progressbar"')->not->toContain('aria-valuenow')->toContain('motion-safe:animate-indeterminate');
});

test('links are underlined and external links say they open a new tab', function (): void {
    $html = Blade::render('<x-lifna::link href="https://example.com" :external="true">Docs</x-lifna::link>');

    expect($html)->toContain('underline')->toContain('target="_blank"')->toContain('rel="noopener noreferrer"')->toContain('opens in a new tab');
});

test('table has a caption, is a scrollable region and can stack on phones', function (): void {
    $html = Blade::render('<x-lifna::table caption="Domains"><tr><td data-label="Domain">a.test</td></tr></x-lifna::table>');

    expect($html)->toContain('<caption')->toContain('Domains')->toContain('role="region"')->toContain('tabindex="0"')->toContain('lifna-stack');
    expect(Blade::render('<x-lifna::table caption="Domains" :stack="false"><tr><td>a</td></tr></x-lifna::table>'))->not->toContain('lifna-stack');
});

test('code block names its file and offers a copy button tied to the code', function (): void {
    $html = Blade::render('<x-lifna::code-block filename="OrderTotal.php" id="c1">return $total;</x-lifna::code-block>');

    expect($html)->toContain('OrderTotal.php')->toContain('id="c1"')->toContain('data-lifna-copy="c1"')->toContain('return $total;');
});

test('chart has a keyboard-readable plot, a data table alternative and dashes later lines', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::chart title="Response time" :labels="['10:00', '11:00']" :series="[
            ['label' => 'p95', 'values' => [180, 200]],
            ['label' => 'p50', 'values' => [90, 95]],
        ]" />
        BLADE);

    expect($html)
        ->toContain('data-chart-plot')
        ->toContain('tabindex="0"')
        ->toContain('<div class="sr-only">')
        ->toContain('<table')
        ->toContain('<th scope="col"')
        ->toContain('stroke-dasharray');
});

test('health summary lists each item with its state in words, and its wording is configurable', function (): void {
    $items = [['name' => 'Website', 'status' => 'success', 'state' => 'Up', 'detail' => '182 ms'], ['name' => 'Cron', 'status' => 'warning', 'state' => 'Late', 'note' => 'Last ran 3 hours ago', 'href' => '/cron']];
    $html = Blade::render('<x-lifna::health-summary :items="$items" />', ['items' => $items]);
    $custom = Blade::render('<x-lifna::health-summary title="Status" attention-label=":count to check" review-label="Open" :items="$items" />', ['items' => $items]);
    $ok = Blade::render('<x-lifna::health-summary healthy-label="All good" :items="$items" />', ['items' => [$items[0]]]);

    expect($html)->toContain('<ul')->toContain('Website')->toContain('Up')->toContain('Late')->toContain('Last ran 3 hours ago')->toContain('1 needs attention');
    expect($custom)->toContain('1 to check')->toMatch('/>Open<span class="sr-only">: Cron/');
    expect($ok)->toContain('All good');
});

test('resource tree renders any three-level inventory with the labels it is given', function (): void {
    $groups = [[
        'name' => 'eu-central-1', 'icon' => 'lucide:server', 'tag' => 'Dedicated', 'status' => 'success', 'state' => 'Healthy',
        'meta' => ['Frankfurt', ['4 vCPU', 'mono' => true]], 'metrics' => [['label' => 'CPU', 'value' => 38], ['label' => 'Disk', 'value' => 91]],
        'itemsLabel' => 'Projects in eu-central-1',
        'items' => [[
            'name' => 'storefront', 'detail' => 'shop.example.com',
            'childrenLabel' => 'Stages', 'children' => [['name' => 'Production', 'status' => 'success', 'state' => 'Live', 'meta' => ['main', '2 replicas']]],
            'resourcesLabel' => 'Shared by these stages', 'resources' => [['name' => 'Database', 'icon' => 'lucide:database', 'meta' => '4.2 GB', 'status' => 'success', 'state' => 'Up']],
        ]],
    ]];
    $html = Blade::render('<x-lifna::resource-tree :groups="$groups" :danger-at="95" />', ['groups' => $groups]);

    expect($html)
        ->toContain('eu-central-1')->toContain('Healthy')->toContain('aria-label="Projects in eu-central-1"')->toContain('storefront')
        ->toContain('aria-label="Stages"')->toContain('2 replicas')->toContain('Shared by these stages')->toMatch('/<\/iconify-icon>Up<\/span>/')
        ->toContain('38%')->toContain('<span class="font-mono">4 vCPU</span>')
        ->not->toContain('bg-danger" style="width: 91%');
});

test('resource tree knows nothing about any product', function (): void {
    $source = file_get_contents(__DIR__ . '/../../resources/views/components/patterns/resource-tree.blade.php');
    $code = preg_replace('/\/\*.*?\*\/|\{\{--.*?--\}\}/s', '', $source);

    expect($code)->not->toMatch('/\b(site|environment|branch|worker|pod|server)s?\b/i');
});

test('task item marks the current task and says its state', function (): void {
    $html = Blade::render('<x-lifna::task-item title="Fix checkout rounding" status="review" state="Needs review" :active="true" :unread="true" />');

    expect($html)->toContain('aria-current="page"')->toContain('Needs review')->toContain(', unread');
});

test('timeline is an ordered list and marks the current step', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::timeline label="Plan">
            <x-lifna::timeline-item title="Reproduce" status="done" />
            <x-lifna::timeline-item title="Fix" status="current" :last="true" />
        </x-lifna::timeline>
        BLADE);

    expect($html)->toContain('<ol')->toContain('aria-label="Plan"')->toContain('aria-current="step"')->toMatch('/sr-only">\s*Done/');
});

test('task states can be renamed and added by the app', function (): void {
    $html = Blade::render('<x-lifna::task-item title="Ship" status="blocked" :states="[\'blocked\' => [\'label\' => \'Blocked\', \'tone\' => \'danger\']]" />');
    $renamed = Blade::render('<x-lifna::task-item title="Ship" status="running" :states="[\'running\' => [\'label\' => \'In progress\']]" />');

    expect($html)->toContain('Blocked')->toContain('bg-danger');
    expect($renamed)->toContain('In progress')->toContain('bg-accent');
});

test('approval panel shows the decision it is given and owns no approval wording about commits', function (): void {
    $pending = Blade::render('<x-lifna::approval-panel title="Publish the release" subject="v2.4.0" />');
    $stale = Blade::render('<x-lifna::approval-panel title="Publish" subject="e0d2c19" subject-label="For revision" description="It changed after approval." status="stale" :level="2" />');
    $custom = Blade::render('<x-lifna::approval-panel title="Budget" status="escalated" :states="[\'escalated\' => [\'label\' => \'Escalated\', \'tone\' => \'danger\', \'icon\' => \'lucide:arrow-up\']]" />');

    expect($pending)->toContain('v2.4.0')->toContain('Waiting for approval')->toContain('<h3')->not->toContain('commit');
    expect($stale)->toContain('Approval no longer applies')->toContain('For revision')->toContain('It changed after approval.')->toContain('<h2');
    expect($custom)->toContain('Escalated')->toContain('border-danger-line')->toContain('lucide:arrow-up');
});

test('message takes any avatar or icon, and a person gets initials', function (): void {
    expect(Blade::render('<x-lifna::message author="Build bot" icon="lucide:bot">Hi</x-lifna::message>'))->toContain('lucide:bot');
    $custom = Blade::render(<<<'BLADE'
        <x-lifna::message author="Bot">
            <x-slot:avatar><img src="/a.png" alt=""></x-slot:avatar>
            Hi
        </x-lifna::message>
        BLADE);
    expect($custom)->toContain('/a.png')->not->toContain('data-product-icon');
    expect(Blade::render('<x-lifna::message author="Ada Okafor">Hi</x-lifna::message>'))->toContain('AO');
});

test('command palette wording is configurable', function (): void {
    $html = Blade::render('<x-lifna::command-palette label="Go to" result-label=":count match" results-label=":count matches" :items="[[\'label\' => \'Home\', \'href\' => \'/\']]" />');

    expect($html)->toContain('aria-label="Go to"')->toContain('1 match')->toContain('data-many=":count matches"');
});

test('search input is labelled and is a search field', function (): void {
    $html = Blade::render('<x-lifna::search-input id="q" label="Search tasks" shortcut="/" />');

    expect($html)->toContain('type="search"')->toContain('aria-label="Search tasks"')->toContain('placeholder:text-fg-subtle');
});

test('toast region is labelled without clashing with a Notifications section', function (): void {
    expect(Blade::render('<x-lifna::toast-region />'))->toContain('role="region"')->toContain('aria-label="Status messages"');
});

test('behaviours script runs once and carries the CSP nonce', function (): void {
    Illuminate\Support\Facades\Vite::useCspNonce('abc123');
    $html = Blade::render('<x-lifna::behaviours /><x-lifna::behaviours />');

    expect(substr_count($html, 'window.lifnaBehaviours = true'))->toBe(1);
    expect($html)->toContain('nonce="abc123"');
});

test('a disabled menu item is a disabled button, so it can be neither focused nor clicked', function (): void {
    $html = Blade::render('<x-lifna::dropdown-item href="/redeploy" :disabled="true">Redeploy</x-lifna::dropdown-item>');

    expect($html)->toContain('<button')->toContain(' disabled')->toContain('aria-disabled="true"')->not->toContain('href=');
});

test('an empty menu says there is nothing to choose', function (): void {
    expect(Blade::render('<x-lifna::dropdown id="filters" label="Saved filters" />'))->toContain('No actions available')->toContain('role="menu"');
});

test('success toasts leave after six seconds, errors stay, and neither relies on a freshly inserted live role', function (): void {
    $success = Blade::render('<x-lifna::toast>Saved.</x-lifna::toast>');
    $error = Blade::render('<x-lifna::toast tone="error">Failed.</x-lifna::toast>');
    $example = Blade::render('<x-lifna::toast :announce="false">Example.</x-lifna::toast>');

    $tag = fn (string $html): string => preg_match('/<div data-toast[^>]*>/', $html, $m) ? $m[0] : '';

    expect($tag($success))->toContain('data-auto-dismiss="6000"')->not->toContain('role=');
    expect($tag($error))->toContain('data-auto-dismiss="0"')->not->toContain('role=');
    expect($success)->toContain('data-toast-message');
    expect($example)->toContain('data-toast-quiet');
});

test('filled buttons use interaction tokens for hover and press, never opacity', function (): void {
    foreach (['primary' => 'ink', 'danger' => 'danger-solid', 'accent' => 'accent-solid'] as $variant => $token) {
        $html = Blade::render('<x-lifna::button :variant="$v">Go</x-lifna::button>', ['v' => $variant]);
        expect($html)->toContain("hover:bg-{$token}-hover")->toContain("active:bg-{$token}-active")->not->toMatch('/(hover|active):bg-[a-z-]+\/\d+/');
    }
});

test('tooltip links its trigger in the markup, keeping any description the trigger already has', function (): void {
    expect(Blade::render('<x-lifna::tooltip text="Copies it" id="t1"><button type="button">Copy</button></x-lifna::tooltip>'))
        ->toContain('<button aria-describedby="t1" type="button">');
    expect(Blade::render('<x-lifna::tooltip text="Copies it" id="t2"><button type="button" aria-describedby="hint">Copy</button></x-lifna::tooltip>'))
        ->toContain('aria-describedby="hint t2"');
});

test('a secondary button keeps its border colour, which a transparent base border once overrode', function (): void {
    $secondary = Blade::render('<x-lifna::button variant="secondary">Save</x-lifna::button>');

    expect($secondary)->toContain('border-line-strong')->not->toContain('border-transparent');
    expect(Blade::render('<x-lifna::button>Deploy</x-lifna::button>'))->toContain('border-transparent');
});

test('interactive components carry the data-lifna hooks the shared script is scoped to', function (): void {
    $menu = Blade::render(<<<'BLADE'
        <x-lifna::dropdown id="m" label="Actions">
            <x-lifna::dropdown-item>Edit</x-lifna::dropdown-item>
        </x-lifna::dropdown>
        BLADE);

    expect($menu)->toMatch('/role="menu" data-lifna-menu/')->toMatch('/role="menuitem" data-lifna-item/');
    expect(Blade::render('<x-lifna::dialog id="d" title="T">x</x-lifna::dialog>'))->toMatch('/<dialog id="d" data-lifna-dialog/');
    expect(Blade::render('<x-lifna::confirm-modal id="c" title="T" message="M" action="/x" />'))->toMatch('/<dialog id="c" data-lifna-dialog/');
    expect(Blade::render('<x-lifna::command-palette />'))->toContain('data-lifna-shortcut');
    expect(Blade::render('<x-lifna::command-palette :shortcut="false" />'))->not->toMatch('/<dialog[^>]*data-lifna-shortcut/');
});

test('menu items can carry a description, a status in words, and checkbox or radio state', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::dropdown id="m" label="Env" width="lg">
            <x-lifna::dropdown-group label="Previews">
                <x-lifna::dropdown-item :checked="false" status="danger" status-label="Failed" description="fix/rounding">Preview 47</x-lifna::dropdown-item>
            </x-lifna::dropdown-group>
            <x-lifna::dropdown-item :multiple="true" :checked="true">Name</x-lifna::dropdown-item>
        </x-lifna::dropdown>
        BLADE);

    expect($html)->toMatch('/role="group" aria-labelledby="menu-group-/')
        ->toContain('role="menuitemradio"')->toContain('role="menuitemcheckbox"')
        ->toContain('fix/rounding')->toContain('<span class="sr-only">, Failed</span>')->toContain('w-72');
});

test('loading and empty menus hold a disabled item, so the menu only contains items', function (): void {
    expect(Blade::render('<x-lifna::dropdown id="b" label="Branches" :loading="true" loading-label="Loading branches…" />'))
        ->toContain('aria-busy="true"')->toMatch('/role="menuitem" aria-disabled="true"[^>]*>\s*<iconify-icon[^>]*><\/iconify-icon>Loading branches…/');
    expect(Blade::render('<x-lifna::dropdown id="v" label="Views" empty-label="No saved views yet" />'))
        ->toMatch('/role="menuitem" aria-disabled="true"[^>]*>No saved views yet/');
});

test('combobox is a labelled WAI-ARIA combobox that posts its values', function (): void {
    $options = [['value' => 'a', 'label' => 'Alpha', 'group' => 'First'], ['value' => 'b', 'label' => 'Beta', 'disabled' => true]];
    $single = Blade::render('<x-lifna::combobox id="c" label="Pick" name="pick" :options="$o" value="a" />', ['o' => $options]);
    $multi = Blade::render('<x-lifna::combobox id="m" label="Pick" name="pick" :multiple="true" :options="$o" :value="[\'a\']" />', ['o' => $options]);

    expect($single)->toContain('role="combobox"')->toContain('aria-controls="c-listbox"')->toContain('for="c-input"')
        ->toContain('value="Alpha"')->toContain('name="pick" value="a"')->toContain('aria-disabled="true"')->toMatch('/role="group"\s+aria-labelledby="c-group-0"/');
    expect($multi)->toContain('aria-multiselectable="true"')->toContain('name="pick[]" value="a"')->toContain('placeholder="1 selected"')->toContain('aria-describedby="m-summary"');
});

test('resource tree cards fill the width on phones and take columns and density', function (): void {
    $groups = [['name' => 'G', 'items' => [['name' => 'I', 'children' => [['name' => 'C', 'href' => '/c', 'state' => 'Live', 'status' => 'success', 'meta' => ['main', '2 workers']]]]]]];
    $html = Blade::render('<x-lifna::resource-tree :groups="$g" :columns="2" density="compact" />', ['g' => $groups]);

    expect($html)->toContain('grid grid-cols-1 gap-2 sm:grid-cols-2')->toContain('px-4 py-2.5')->toContain('main · 2 workers')
        ->toMatch('/<a\s+href="\/c"[^>]*class="[^"]*w-full/s')->toContain('lucide:chevron-right');
});

test('entity card is named by its heading and its link covers the card', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-lifna::entity-card title="York Coppergate" href="/stores/388" id="store-388" meta="STORE-0388" initials="YC" link-hint="open store" :level="2">
            <x-slot:facts><div><dt class="sr-only">Tills</dt><dd>1 till offline</dd></div></x-slot:facts>
            <x-slot:attention><a href="/tills/3">Check till 3</a></x-slot:attention>
        </x-lifna::entity-card>
        BLADE);

    expect($html)
        ->toContain('<article aria-labelledby="store-388"')
        ->toContain('<h2 id="store-388"')
        ->toContain('href="/stores/388"')
        ->toContain('after:absolute after:inset-0')
        ->toContain('<span class="sr-only">, open store</span>')
        ->toContain('STORE-0388')
        ->toContain('<dl ')
        // The action has to sit above the stretched link to stay clickable.
        ->toMatch('/relative z-10[^>]*>\s*<a href="\/tills\/3"/');

    expect(substr_count($html, '<a '))->toBe(2);
});

test('entity card without a link is a plain card with a generated heading id', function (): void {
    $html = Blade::render('<x-lifna::entity-card title="Archive" icon="lucide:archive" />');

    expect($html)
        ->toMatch('/aria-labelledby="(entity-card-[A-Za-z0-9]{8})".*<h3 id="\\1"/s')
        ->not->toContain('<a ')
        ->not->toContain('lucide:chevron-right')
        ->not->toContain('<dl');
});

test('health summary fills an uneven last row instead of showing the divider colour', function (): void {
    $item = ['name' => 'Checkout', 'status' => 'success', 'state' => 'Working'];
    $render = fn (int $count, ?int $columns = null): string => Blade::render('<x-lifna::health-summary :items="$items" :columns="$columns" />', ['items' => array_fill(0, $count, $item), 'columns' => $columns]);

    // Four items default to two columns (no fillers); asked for three, the last row is filled.
    expect(substr_count($render(4), 'aria-hidden="true"></li>'))->toBe(0)
        ->and(substr_count($render(4, 3), 'aria-hidden="true"></li>'))->toBe(2)
        ->and(substr_count($render(4, 3), 'hidden bg-surface lg:block'))->toBe(2)
        ->and(substr_count($render(5), 'hidden bg-surface sm:block lg:hidden'))->toBe(1)
        ->and(substr_count($render(5), 'hidden bg-surface lg:block'))->toBe(1)
        ->and(substr_count($render(6), 'aria-hidden="true"></li>'))->toBe(0);
});
