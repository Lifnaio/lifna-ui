<?php

use Illuminate\Support\Facades\Blade;
use Lifnaio\LifnaUi\BrandLogos;

test('a brand logo is the bundled official mark, in the brand colour with its dark tint, decorative unless labelled', function (): void {
    $jira = Blade::render('<x-lifna::brand-logo brand="jira" />');

    expect($jira)->toContain('data-brand-logo="jira"')
        ->toContain('aria-hidden="true"')
        ->toContain('--brand-mark: #0052CC; --brand-mark-dark: #4C9AFF')
        ->toContain('dark:text-[color:var(--brand-mark-dark)]')
        ->toContain('<path d="M11.571')
        // Bundled, never fetched.
        ->not->toMatch('/(src|href)=/');

    expect(Blade::render('<x-lifna::brand-logo brand="GitLab" label="GitLab" size="lg" />'))
        ->toContain('role="img" aria-label="GitLab"')->toContain('h-6 w-6');
});

test('brands that ask for a one-colour mark, and mono logos, take the text colour', function (): void {
    expect(Blade::render('<x-lifna::brand-logo brand="github" />'))->toContain('fill-current')->not->toContain('text-fg')->not->toContain('--brand-mark');
    expect(Blade::render('<x-lifna::brand-logo brand="anthropic" />'))->not->toContain('--brand-mark');
    expect(Blade::render('<x-lifna::brand-logo brand="stripe" mono />'))->toContain('fill-current')->not->toContain('text-fg')->not->toContain('--brand-mark');
});

test('a name with no bundled mark gets a neutral monogram, never an invented logo', function (): void {
    $html = Blade::render('<x-lifna::brand-logo brand="Upsun" label="Upsun" />');

    expect($html)->toContain('data-brand-logo="upsun"')->toContain('>U</span>')->toContain('bg-subtle')->not->toContain('<svg');
});

test('every bundled mark has a name, a path, its guidelines and a colour that reads in dark mode', function (): void {
    foreach (BrandLogos::LOGOS as $key => $logo) {
        expect($logo['name'])->not->toBe('')
            ->and($logo['path'])->toMatch('/^[Mm][\d.\- ]/')
            ->and($logo['guidelines'])->toStartWith('https://')
            ->and(($logo['color'] === null) === ($logo['dark'] === null))->toBeTrue("{$key} needs both colours or neither");
    }
});

test('the infrastructure providers and services Lifna Cloud connects to have marks', function (string $brand, string $name): void {
    expect(BrandLogos::get($brand)['name'] ?? null)->toBe($name)
        ->and(Blade::render('<x-lifna::brand-logo :brand="$brand" />', ['brand' => $brand]))->toContain('<svg')->toContain('data-brand-logo="' . $brand . '"');
})->with([
    ['hetzner', 'Hetzner'], ['digitalocean', 'DigitalOcean'], ['googlecloud', 'Google Cloud'], ['cloudflare', 'Cloudflare'], ['bunny', 'bunny.net'],
    ['redis', 'Redis'], ['meilisearch', 'Meilisearch'], ['rabbitmq', 'RabbitMQ'], ['resend', 'Resend'], ['newrelic', 'New Relic'],
]);

// Simple Icons has none of these, so they keep the monogram until someone adds the owner's official mark.
test('providers without a bundled mark keep the neutral monogram', function (string $brand, string $letter): void {
    expect(Blade::render('<x-lifna::brand-logo :brand="$brand" />', ['brand' => $brand]))->toContain(">{$letter}</span>")->not->toContain('<svg');
})->with([['aws', 'A'], ['logzio', 'L'], ['openai', 'O']]);
