<?php

use Illuminate\Support\Facades\Blade;
use Lifnaio\LifnaUi\ServiceWorker;

test('the page gets the addresses it needs as data, with nothing that could close the script early', function (): void {
    $html = Blade::render('<x-lifna::notification-sync state="/state" devices="/devices" test="/test" public-key="</script>" registered :every="120" />');

    expect($html)->toContain('type="application/json" data-lifna-notifications')
        ->and(substr_count($html, '</script>'))->toBe(1)
        ->and(json_decode(strip_tags($html), true))->toMatchArray(['state' => '/state', 'devices' => '/devices', 'key' => '</script>', 'registered' => true, 'every' => 120, 'worker' => '/service-worker.js']);
});

test('a signed-out page says only that nobody is signed in', function (): void {
    expect(trim(strip_tags(Blade::render('<x-lifna::notification-sync />'))))->toBe('{}');
});

test('every state of a device is in the markup, hidden until the script knows which is true', function (): void {
    $html = Blade::render('<x-lifna::push-device app="Lifna Cloud" device="Chrome on Mac" registered />');

    foreach (['ready', 'on', 'blocked', 'install', 'unsupported'] as $state) {
        expect($html)->toContain('data-push-state="' . $state . '" hidden');
    }
    expect($html)->toContain('data-registered')->toContain('Chrome on Mac')->toContain('Add Lifna Cloud to your Home Screen first')
        ->toContain('role="status"')->toContain('needs JavaScript')
        // Only a press may ask for permission.
        ->toMatch('/<button[^>]*type="button"[^>]*data-push-action="enable"/');
});

test('a device is removed with its own form, whose button names it', function (): void {
    $html = Blade::render('<x-lifna::device-list :devices="$devices" />', ['devices' => [
        ['name' => 'Safari on <b>iPhone</b>', 'detail' => 'last used today', 'current' => true, 'action' => '/devices/1'],
        ['name' => 'Chrome on Mac', 'action' => '/devices/2'],
    ]]);

    expect($html)->toContain('This device · last used today')->toContain('action="/devices/2"')->toContain('value="DELETE"')
        ->toContain('Remove Chrome on Mac')->not->toContain('<b>iPhone');
});

test('each switch in the grid is named after its row and column', function (): void {
    $html = Blade::render('<x-lifna::preference-grid :columns="$columns" :rows="$rows" />', [
        'columns' => ['push' => 'Push', 'email' => 'Email'],
        'rows' => [['label' => 'Failures', 'description' => 'A build fails.', 'fields' => ['push' => ['name' => 'push_failures', 'checked' => true]]]],
    ]);

    expect($html)->toContain('aria-label="Failures: Push"')->toMatch('/name="push_failures"[^>]*checked/')->not->toContain('Failures: Email');
});

test('the worker is one classic script that carries its config and caches nothing', function (): void {
    $script = ServiceWorker::script(['name' => 'Lifna Pilot', 'icon' => '/icon.png', 'badge' => '/badge.png', 'home' => '/dashboard']);

    expect($script)->toContain('"name":"Lifna Pilot"')->toContain('Open Lifna Pilot to see what needs you.')
        ->toContain('async function applyBadge')->not->toMatch('/^(export|import) /m')
        ->not->toContain("addEventListener('fetch'")->not->toContain('caches.');
    expect(ServiceWorker::HEADERS['Cache-Control'])->toBe('no-cache');
});
