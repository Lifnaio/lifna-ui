<?php

use Illuminate\Support\Facades\Blade;
use Lifnaio\LifnaUi\BrandLogos;

function brandLogo(string $attributes): string
{
    return Blade::render("<x-lifna::brand-logo {$attributes} />");
}

test('the registry covers every brand the Lifna products connect to', function (): void {
    expect(array_keys(BrandLogos::BRANDS))->toContain(
        'github', 'gitlab', 'bitbucket', 'jira', 'linear', 'anthropic', 'openai', 'google-gemini',
        'hetzner', 'digitalocean', 'aws', 'google-cloud', 'azure', 'vultr', 'linode',
        'cloudflare', 'bunny', 'resend', 'logzio', 'newrelic', 'redis', 'meilisearch', 'rabbitmq', 'drupal', 'laravel', 'lifna', 'lifna-cloud', 'lifna-pilot',
    );
});

test('a mark is bundled unless its owner asks for permission first and Lifna has not chosen to show it', function (): void {
    $bundled = array_map(fn (string $file): string => basename($file, '.svg'), glob(dirname(BrandLogos::path('x')) . '/*.svg'));
    $expected = array_keys(array_filter(BrandLogos::BRANDS, fn (array $brand): bool => in_array($brand['usage'], [BrandLogos::PERMITTED, BrandLogos::UNSTATED, BrandLogos::PERMISSION_OUTSTANDING, BrandLogos::OWNER_DECISION], true)));

    expect($bundled)->toEqualCanonicalizing($expected);

    foreach (BrandLogos::BRANDS as $key => $brand) {
        $needsTerms = in_array($brand['usage'], [BrandLogos::PERMITTED, BrandLogos::PERMISSION_NEEDED, BrandLogos::PERMISSION_OUTSTANDING, BrandLogos::OWNER_DECISION], true);
        expect(isset($brand['terms']))->toBe($needsTerms, "{$key}: terms")
            ->and(isset($brand['monogram']))->toBe($brand['usage'] === BrandLogos::PERMISSION_NEEDED, "{$key}: monogram");
    }
});

test('bundled marks are self-contained and fit the shared grid', function (string $key): void {
    $svg = (string) file_get_contents(BrandLogos::path($key));

    expect(simplexml_load_string($svg))->not->toBeFalse()
        ->and($svg)->toContain('viewBox="0 0 24 24"')
        ->not->toMatch('/<script|<image|<foreignObject|<style|href=|\son\w+=|url\((?!#)/i')
        ->and(isset(BrandLogos::BRANDS[$key]['color']) && ! str_contains($svg, 'currentColor'))->toBeFalse("{$key}: color needs currentColor");
})->with(fn (): array => array_keys(array_filter(BrandLogos::BRANDS, fn (array $brand): bool => ! isset($brand['component']) && ! isset($brand['monogram']))));

test('no brand logo makes a request at run time', function (): void {
    foreach ([...array_keys(BrandLogos::BRANDS), 'Unknown host'] as $brand) {
        expect(Blade::render('<x-lifna::brand-logo :brand="$b" />', ['b' => $brand]))->not->toMatch('/\b(src|href)=|iconify-icon|url\((?!#)/');
    }
});

test('a mark takes its brand colour, with a dark variant only where the brand has one', function (): void {
    expect(brandLogo('brand="logzio"'))->toContain('style="color: #053447; color: light-dark(#053447, #FFFFFF)"');
    expect(brandLogo('brand="drupal"'))->toContain('style="color: #0678BE"');
    // Black or white marks follow the text, so they are right in both themes.
    expect(brandLogo('brand="github"'))->toContain('currentColor')->not->toContain('style=');
});

// Logos are exempt from WCAG's 3:1, and some owners' colours fall just short of it, but none may fade into its surface.
test('every brand colour stands out on its theme', function (): void {
    $luminance = function (string $hex): float {
        [$r, $g, $b] = array_map(fn (string $c): float => ($v = hexdec($c) / 255) <= 0.04045 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4, str_split(ltrim($hex, '#'), 2));

        return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
    };
    $tokens = (string) file_get_contents(__DIR__ . '/../../tokens/tokens.json');
    preg_match_all('/"surface": "(#[0-9a-f]{6})"/', $tokens, $surfaces);
    [$light, $dark] = array_map($luminance, $surfaces[1]);

    foreach (BrandLogos::BRANDS as $key => $brand) {
        if (isset($brand['color'])) {
            expect(($light + 0.05) / ($luminance($brand['color']) + 0.05))->toBeGreaterThanOrEqual(2.5, "{$key} on light")
                ->and(($luminance($brand['dark'] ?? $brand['color']) + 0.05) / ($dark + 0.05))->toBeGreaterThanOrEqual(2.5, "{$key} on dark");
        }
    }
});

test('mono follows the text colour, but never recolours a mark with its own colours', function (): void {
    expect(brandLogo('brand="stripe" mono'))->toContain('currentColor')->not->toContain('style=');
    expect(brandLogo('brand="google" mono'))->toContain('#4285f4')->toContain('#ea4335')->toContain('#fbbc05')->toContain('#34a853');
    expect(brandLogo('brand="jira" mono'))->toContain('#1868db');
    expect(brandLogo('brand="gitlab" mono'))->toContain('#E24329')->toContain('#FC6D26')->toContain('#FCA326')->not->toContain('data-brand-logo-fallback');
    // Hetzner's H is white, not a hole that turns black on a dark page.
    expect(brandLogo('brand="hetzner" mono'))->toContain('fill="#fff"')->toContain('#d50c2d');
});

test('a logo is decorative unless it is named', function (): void {
    expect(brandLogo('brand="github"'))->toContain('aria-hidden="true"')->not->toContain('role="img"');
    expect(brandLogo('brand="github" label="GitHub"'))->toContain('role="img"')->toContain('aria-label="GitHub"')->not->toContain('aria-hidden');
    expect(brandLogo('brand="logzio" :label="true"'))->toContain('aria-label="Logz.io"');
    expect(brandLogo('brand="Example host" :label="true"'))->toContain('aria-label="Example host"');
    expect(Blade::render('<x-lifna::brand-logo :brand="$b" label="x" />', ['b' => '"><script>']))->not->toContain('<script>');
});

test('every size is the same square for every brand, and an unknown size falls back to md', function (): void {
    foreach (['github', 'jira', 'aws', 'Example host'] as $brand) {
        foreach (['xs' => 'h-3.5 w-3.5', 'sm' => 'h-4 w-4', 'md' => 'h-5 w-5', 'lg' => 'h-6 w-6', 'xl' => 'h-8 w-8', 'huge' => 'h-5 w-5'] as $size => $box) {
            expect(brandLogo("brand=\"{$brand}\" size=\"{$size}\""))->toContain($box);
        }
    }
    expect(brandLogo('brand="lifna-cloud" size="sm"'))->toContain('width="16" height="16"');
});

test('names and aliases an app already stores find their brand', function (string $stored, string $key): void {
    expect(BrandLogos::key($stored))->toBe($key);
})->with([['GitHub', 'github'], ['Bunny.net', 'bunny'], ['bunny-net', 'bunny'], ['Logz.io', 'logzio'], ['Google Cloud', 'google-cloud'], ['GCP', 'google-cloud'], ['googlecloud', 'google-cloud'], ['New Relic', 'newrelic'], ['gemini', 'google-gemini'], ['Microsoft Azure', 'azure'], ['digital-ocean', 'digitalocean'], ['Lifna Pilot', 'lifna-pilot']]);

test('a brand awaiting permission shows its monogram, and an unknown one a neutral icon', function (): void {
    expect(brandLogo('brand="azure"'))->toContain('data-brand-logo-fallback')->toContain('>Az</text>')->toContain('stroke-line-strong');
    expect(brandLogo('brand="Example host"'))->toContain('data-brand-logo="example-host"')->toContain('data-brand-logo-fallback')->toContain('stroke-fg-muted')->not->toContain('<text');
});

test('hosting providers show their own marks, readable on light and dark', function (): void {
    expect(brandLogo('brand="digitalocean"'))->toContain('style="color: #0080FF"')->not->toContain('data-brand-logo-fallback');
    // AWS keeps its orange smile and swaps its dark letters for white on a dark surface.
    expect(brandLogo('brand="aws"'))->toContain('light-dark(#252F3E, #FFFFFF)')->toContain('#f90')->not->toContain('data-brand-logo-fallback');
    expect(brandLogo('brand="google-cloud" mono'))->toContain('#ea4335')->toContain('#4285f4')->toContain('#34a853')->toContain('#fbbc05');
});

test("Lifna's own brands reuse the official product marks and never an L", function (): void {
    expect(brandLogo('brand="lifna-cloud"'))->toContain('data-product-icon="cloud"')->toContain('aria-hidden="true"')->toContain('data-brand-logo="lifna-cloud"');
    expect(brandLogo('brand="lifna-pilot" label="Lifna Pilot"'))->toContain('data-product-icon="pilot"')->toContain('aria-label="Lifna Pilot"');
    expect(brandLogo('brand="lifna"'))->toContain('lifna')->not->toContain('data-product-icon')->not->toContain('<text');
});

test('a gradient mark shown twice has no repeated ids', function (): void {
    preg_match_all('/ id="([^"]+)"/', brandLogo('brand="bunny"') . brandLogo('brand="bunny"'), $ids);

    expect($ids[1])->not->toBeEmpty()->and(array_unique($ids[1]))->toHaveCount(count($ids[1]));
});

test('provider buttons and choice cards draw their marks from the registry', function (): void {
    expect(Blade::render('<x-lifna::provider-button provider="bitbucket" />'))->toContain('Continue with Bitbucket')->toContain('data-brand-logo="bitbucket"');
    expect(Blade::render('<x-lifna::choice-card name="p" value="hetzner" label="Hetzner" brand="hetzner" />'))->toContain('data-brand-logo="hetzner"')->not->toContain('iconify-icon');
});

test('every registered brand is documented and shown in the showcase', function (): void {
    $docs = (string) file_get_contents(__DIR__ . '/../../docs/brand-logos.md');
    $showcase = (string) file_get_contents(__DIR__ . '/../../showcase/views/brand.blade.php');

    foreach (array_keys(BrandLogos::BRANDS) as $key) {
        expect($docs)->toContain("| `{$key}` |")->and($showcase)->toContain("'{$key}'");
    }
});
