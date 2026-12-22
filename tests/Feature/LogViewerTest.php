<?php

use Illuminate\Support\Facades\Blade;
use Lifnaio\LifnaUi\LogLines;

test('log lines carry their timestamp and severity, and the first error is found', function (): void {
    $parsed = LogLines::parse("2026-12-21 10:00:01 Starting build\n\$ composer install\nWarning: deprecated option\n[10:00:05] Error: config import failed\nfatal again");

    expect($parsed['total'])->toBe(5)
        ->and($parsed['lines'][0]['time'])->toBe('2026-12-21 10:00:01')
        ->and($parsed['lines'][0]['text'])->toBe('Starting build')
        ->and($parsed['lines'][1]['level'])->toBe('command')
        ->and($parsed['lines'][2]['level'])->toBe('warning')
        ->and($parsed['lines'][3]['time'])->toBe('10:00:05')
        ->and($parsed['lines'][3]['level'])->toBe('error')
        ->and($parsed['firstError'])->toBe(4)
        ->and(LogLines::level('Finished with 0 errors'))->not->toBe('error');
});

test('a huge log only draws its last lines and says so', function (): void {
    $log = implode("\n", array_map(fn (int $i): string => "line {$i}", range(1, 5000)));
    $html = Blade::render('<x-lifna::log-viewer :log="$log" source="build.log" :max-lines="100" />', ['log' => $log]);

    expect(substr_count($html, 'data-log-line='))->toBe(100)
        ->and($html)->toContain('last 100 of 5,000 lines')
        ->and($html)->toContain('data-log-line="5000"')
        ->and($html)->not->toContain('data-log-line="4900"')
        ->and($html)->toContain('Only the last 100 lines are shown');
});

test('the log viewer is dark in every theme and marks the first error', function (): void {
    $html = Blade::render('<x-lifna::log-viewer :log="$log" source="deploy" />', ['log' => "ok\nError: boom\nError: again"]);

    expect($html)->toContain('bg-terminal')
        ->and($html)->toContain('role="log"')->and($html)->toContain('aria-live="off"')
        ->and($html)->toContain('aria-label="deploy log"')
        ->and(substr_count($html, 'data-log-first-error'))->toBe(1)
        ->and(substr_count($html, 'data-log-line='))->toBe(3)
        ->and($html)->toContain('<span class="sr-only">Error: </span>')
        ->and($html)->toContain('<button type="button" data-log-copy')
        ->and($html)->toContain('data-log-download="deploy.log"')
        ->and($html)->toContain('aria-pressed="true"');
});

test('log viewer states: empty, loading, failed, streaming and an authorised download link', function (): void {
    expect(Blade::render('<x-lifna::log-viewer empty-message="Nothing ran." />'))->toContain('Nothing ran.')->not->toContain('<button type="button" data-log-copy')
        ->and(Blade::render('<x-lifna::log-viewer state="loading" />'))->toContain('Loading the log')
        ->and(Blade::render('<x-lifna::log-viewer state="failed" failed-message="Pod unreachable." />'))->toContain('role="alert"')->toContain('Pod unreachable.')
        ->and(Blade::render('<x-lifna::log-viewer state="streaming" />'))->toContain('Live')->toContain('aria-live="polite"')->toContain('Waiting for output')
        ->and(Blade::render('<x-lifna::log-viewer log="a" download-url="/logs/1/download" />'))->toContain('href="/logs/1/download"')->not->toContain('data-log-download=');
});

test('log text is escaped, never rendered as markup', function (): void {
    $html = Blade::render('<x-lifna::log-viewer :log="$log" />', ['log' => '<script>alert(1)</script>']);

    expect($html)->not->toContain('<script>alert(1)</script>')->toContain('&lt;script&gt;');
});

test('step markers such as "Running drush cim..." read as commands', function (): void {
    expect(LogLines::level('Running drush cim...'))->toBe('command')
        ->and(LogLines::parse('[10:00:01] Running composer install...')['lines'][0]['level'])->toBe('command');
});

test('a compact viewer shows a command with only its source and Copy', function (): void {
    $html = explode('<script', Blade::render('<x-lifna::log-viewer log="drush cron" source="Production" :compact="true" />'))[0];

    expect($html)->toContain('drush cron')->toContain('data-log-copy')->toContain('bg-terminal')->toContain('role="group"')
        ->not->toContain('<button type="button" data-log-wrap')->not->toContain('<button type="button" data-log-expand')
        ->not->toContain('data-log-download="')->not->toContain('data-log-count>')->not->toContain('w-10 shrink-0 select-none');
});

test('a tool tagging progress as [notice] is not a warning, but a bare PHP notice is', function (): void {
    expect(LogLines::level(' [notice] 212 products in the feed'))->toBe('info')
        ->and(LogLines::level('PHP Notice: Undefined index'))->toBe('warning')
        ->and(LogLines::level(' [notice] Import failed'))->toBe('error');
});
