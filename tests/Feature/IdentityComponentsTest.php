<?php

use Illuminate\Support\Facades\Blade;

test('logo pairs the product icon with the lowercase wordmark and a neutral product name', function (): void {
    $html = Blade::render('<x-lifna-brand::logo product="pilot" />');

    expect($html)->toContain('data-product-icon="pilot"')->toContain('fill-brand')->toContain('lifna')->toContain('Pilot')
        ->not->toContain('fill-accent')->not->toContain('rounded-full');
    expect(Blade::render('<x-lifna-brand::logo product="Lifna Cloud" />'))->toContain('data-product-icon="cloud"');
});

test('nav item marks the current page with the accent rail', function (): void {
    $active = Blade::render('<x-lifna::nav-item href="/tasks" icon="lucide:list" :active="true" count="3">Tasks</x-lifna::nav-item>');
    $idle = Blade::render('<x-lifna::nav-item href="/runs">Runs</x-lifna::nav-item>');

    expect($active)->toContain('aria-current="page"')->toContain('bg-accent')->toContain('>3<');
    expect($idle)->not->toContain('aria-current')->toMatch('/data-rail[^>]*class="[^"]*\\bhidden\\b/');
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

test('components live in layer folders and keep flat tag names', function (): void {
    $root = __DIR__ . '/../../resources/views/components';
    $loose = glob($root . '/*.blade.php');
    $layers = array_map('basename', glob($root . '/*', GLOB_ONLYDIR));
    sort($layers);
    $expected = Lifnaio\LifnaUi\LifnaUiServiceProvider::LAYERS;
    sort($expected);

    expect($loose)->toBe([])
        ->and($layers)->toBe($expected)
        ->and(Blade::render('<x-lifna::button>Save</x-lifna::button>'))->toContain('Save')
        ->and(Blade::render('<x-lifna::health-summary :items="[]" />'))->toContain('data-health-summary');
});

test('the generic components carry no Lifna brand', function (): void {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../../resources/views/components', FilesystemIterator::SKIP_DOTS));
    $offenders = [];
    foreach ($files as $file) {
        $code = preg_replace('/\{\{--.*?--\}\}|\/\/[^\n]*|\/\*.*?\*\//s', '', (string) file_get_contents($file->getPathname()));
        if (preg_match('/lifna-brand|Brand::|\b(Cloud|Pilot|Energy)\b|>\s*lifna\s*</', $code, $m)) {
            $offenders[] = $file->getFilename() . ': ' . $m[0];
        }
    }

    expect($offenders)->toBe([]);
});

test('generic logo, product icon and switcher take any brand', function (): void {
    $logo = Blade::render('<x-lifna::logo wordmark="acme" product="Billing" icon="lucide:receipt" />');
    $iconOnly = Blade::render('<x-lifna::logo label="Acme Billing" icon="lucide:receipt" />');
    $tile = Blade::render('<x-lifna::product-icon label="Billing" symbol="<path d=\'M1 1h2\'/>" />');
    $switcher = Blade::render('<x-lifna::product-switcher wordmark="acme" switch-label="change app" :items="[[\'name\' => \'Billing\', \'href\' => \'/b\', \'icon\' => \'lucide:receipt\', \'current\' => true], [\'name\' => \'Support\', \'href\' => \'/s\']]" />');

    expect($logo)->toContain('acme')->toContain('Billing')->toContain('lucide:receipt')->toContain('bg-brand')->not->toContain('lifna<');
    expect($iconOnly)->toContain('role="img"')->toContain('aria-label="Acme Billing"');
    expect($tile)->toContain('aria-label="Billing"')->toContain('M1 1h2')->toContain('fill-brand');
    expect($switcher)->toContain('change app')->toContain('Support')->toMatch('/role="menuitemradio"[^>]*aria-checked="true"/');
});

test('product icons and logos have one-colour tones for print and busy backgrounds', function (): void {
    $mono = Blade::render('<x-lifna-brand::product-icon product="pilot" tone="mono" />');
    $outline = Blade::render('<x-lifna-brand::logo product="cloud" tone="outline" />');
    $exported = Blade::render('<x-lifna-brand::product-icon product="energy" tone="mono" :standalone="true" />');
    $unknown = Blade::render('<x-lifna::product-icon label="x" icon="lucide:box" tone="neon" />');

    expect($mono)->toContain('data-tone="mono"')->toContain('fill-fg')->toContain('stroke-fg-inverse')->not->toContain('fill-brand');
    expect($outline)->toContain('data-tone="outline"')->toContain('stroke-current')->not->toContain('fill-brand');
    expect($exported)->toContain('fill="#17171c"')->toContain('stroke="#ffffff"')->not->toContain('fill-fg');
    expect($unknown)->toContain('data-tone="brand"')->toContain('bg-brand');
});

test('generated brand files match the components', function (): void {
    $dir = __DIR__ . '/../../brand/';
    foreach (['cloud', 'pilot', 'energy'] as $product) {
        expect($dir . "{$product}.svg")->toBeFile()
            ->and(file_get_contents($dir . "{$product}.svg"))->toContain('#6d28d9')
            ->and(file_get_contents($dir . "{$product}-mono.svg"))->toContain('#17171c')
            ->and(file_get_contents($dir . "app/{$product}.svg"))->toContain('width="512"')->toContain(Lifnaio\LifnaUi\Brand::SYMBOLS[$product]);
        foreach (["{$product}-32.png", "app/{$product}-180.png", "app/{$product}-192.png", "app/{$product}-512.png"] as $png) {
            expect(getimagesize($dir . $png)[0])->toBe((int) (preg_match('/-(\d+)\.png$/', $png, $m) ? $m[1] : 0));
        }
    }
});
