<?php

namespace Lifnaio\LifnaUi;

use Illuminate\Support\Str;

/**
 * The one registry of brands <x-lifna::brand-logo> knows: Git hosts, ticket tools, AI and hosting providers, services
 * and Lifna's own products. Marks are SVG files in resources/brand-logos, inlined at render and never fetched.
 * docs/brand-logos.md covers each brand's source and terms, and how to add one.
 */
final class BrandLogos
{
    /** The brand's published terms allow its mark for naming an integration. */
    public const PERMITTED = 'permitted';

    /** The brand publishes no terms; its mark is used only to name the service. */
    public const UNSTATED = 'unstated';

    /** The brand's published terms ask for permission first. No mark is bundled, so a monogram shows until it is given. */
    public const PERMISSION_NEEDED = 'permission-needed';

    /** The brand's published terms refuse or restrict its mark, and Lifna's owner chose to show it to name the integration. docs/brand-logos.md says when. */
    public const OWNER_DECISION = 'owner-decision';

    /** Lifna's own marks, drawn by the lifna-brand components. */
    public const OWN = 'own';

    /**
     * color: null when the file has its own colours, or when the brand's mark is black or white and so takes the text colour.
     * dark: only where the brand's colour is too dark for a dark surface.
     * scale: optical balance. Marks that fill their square look bigger than open ones, so they are drawn slightly smaller.
     *
     * @var array<string, array{name: string, usage: string, terms?: string, color?: string, dark?: string, scale?: float, monogram?: string, component?: string, props?: array<string, string>}>
     */
    public const BRANDS = [
        'github' => ['name' => 'GitHub', 'usage' => self::PERMITTED, 'terms' => 'https://brand.github.com/foundations/logo'],
        'gitlab' => ['name' => 'GitLab', 'usage' => self::OWNER_DECISION, 'scale' => 0.94, 'terms' => 'https://handbook.gitlab.com/handbook/marketing/brand-and-product-marketing/brand/brand-activation/trademark-guidelines/'],
        'bitbucket' => ['name' => 'Bitbucket', 'usage' => self::PERMITTED, 'scale' => 0.9, 'terms' => 'https://www.atlassian.com/legal/trademark'],

        'jira' => ['name' => 'Jira', 'usage' => self::PERMITTED, 'scale' => 0.9, 'terms' => 'https://www.atlassian.com/legal/trademark'],
        'atlassian' => ['name' => 'Atlassian', 'usage' => self::PERMITTED, 'color' => '#1868DB', 'dark' => '#357DE8', 'terms' => 'https://www.atlassian.com/legal/trademark'],
        'linear' => ['name' => 'Linear', 'usage' => self::PERMITTED, 'color' => '#232326', 'dark' => '#F7F8F8', 'scale' => 0.96, 'terms' => 'https://linear.app/brand'],

        'figma' => ['name' => 'Figma', 'usage' => self::PERMITTED, 'scale' => 0.9, 'terms' => 'https://www.figma.com/using-the-figma-brand/'],

        'anthropic' => ['name' => 'Anthropic', 'usage' => self::UNSTATED],
        'claude' => ['name' => 'Claude', 'usage' => self::UNSTATED, 'color' => '#D97757'],
        'openai' => ['name' => 'OpenAI', 'usage' => self::PERMITTED, 'terms' => 'https://openai.com/brand/'],
        'google-gemini' => ['name' => 'Google Gemini', 'usage' => self::PERMISSION_NEEDED, 'monogram' => 'Ge', 'terms' => 'https://partnermarketinghub.withgoogle.com/brands/google/branding-guidelines/how-to-show-googles-brand/'],

        // Google allows its G on a "Sign in with Google" button, in its own four colours only.
        'google' => ['name' => 'Google', 'usage' => self::PERMITTED, 'terms' => 'https://developers.google.com/identity/branding-guidelines'],

        'hetzner' => ['name' => 'Hetzner', 'usage' => self::UNSTATED, 'scale' => 0.88],
        'digitalocean' => ['name' => 'DigitalOcean', 'usage' => self::OWNER_DECISION, 'color' => '#0080FF', 'scale' => 0.92, 'terms' => 'https://www.digitalocean.com/legal/trademark-usage-guidelines'],
        'aws' => ['name' => 'AWS', 'usage' => self::OWNER_DECISION, 'color' => '#252F3E', 'dark' => '#FFFFFF', 'terms' => 'https://aws.amazon.com/trademark-guidelines'],
        'google-cloud' => ['name' => 'Google Cloud', 'usage' => self::OWNER_DECISION, 'terms' => 'https://partnermarketinghub.withgoogle.com/brands/google/branding-guidelines/how-to-show-googles-brand/'],
        'azure' => ['name' => 'Azure', 'usage' => self::PERMISSION_NEEDED, 'monogram' => 'Az', 'terms' => 'https://microsoft.com/legal/intellectualproperty/trademarks'],
        'vultr' => ['name' => 'Vultr', 'usage' => self::PERMITTED, 'color' => '#007BFC', 'terms' => 'https://www.vultr.com/company/brand-assets'],
        'linode' => ['name' => 'Linode', 'usage' => self::PERMISSION_NEEDED, 'monogram' => 'Li', 'terms' => 'https://akamai.com/site/es/documents/akamai/akamai-brand-guide-for-third-party-use.pdf'],

        'cloudflare' => ['name' => 'Cloudflare', 'usage' => self::PERMISSION_NEEDED, 'monogram' => 'CF', 'terms' => 'https://www.cloudflare.com/trademark/'],
        'bunny' => ['name' => 'Bunny.net', 'usage' => self::UNSTATED],
        'resend' => ['name' => 'Resend', 'usage' => self::PERMITTED, 'scale' => 0.92, 'terms' => 'https://resend.com/brand'],
        'logzio' => ['name' => 'Logz.io', 'usage' => self::UNSTATED, 'color' => '#053447', 'dark' => '#FFFFFF'],
        'newrelic' => ['name' => 'New Relic', 'usage' => self::PERMITTED, 'color' => '#000000', 'dark' => '#1CE783', 'terms' => 'https://newrelic.com/about/media-assets'],
        'redis' => ['name' => 'Redis', 'usage' => self::UNSTATED, 'color' => '#FF4438'],
        'valkey' => ['name' => 'Valkey', 'usage' => self::PERMISSION_NEEDED, 'monogram' => 'VK', 'terms' => 'https://www.linuxfoundation.org/legal/trademark-usage'],
        'meilisearch' => ['name' => 'Meilisearch', 'usage' => self::UNSTATED, 'color' => '#FF5CAA'],
        'rabbitmq' => ['name' => 'RabbitMQ', 'usage' => self::PERMISSION_NEEDED, 'monogram' => 'RQ', 'terms' => 'https://www.rabbitmq.com/trademark-guidelines.html'],
        'stripe' => ['name' => 'Stripe', 'usage' => self::PERMITTED, 'color' => '#635BFF', 'scale' => 0.92, 'terms' => 'https://stripe.com/legal/marks'],

        'drupal' => ['name' => 'Drupal', 'usage' => self::PERMITTED, 'color' => '#0678BE', 'terms' => 'https://www.drupal.org/about/trademark'],
        'laravel' => ['name' => 'Laravel', 'usage' => self::PERMISSION_NEEDED, 'monogram' => 'La', 'terms' => 'https://laravel.com/legal/trademark'],

        // The company has no symbol yet, so Lifna itself is its wordmark: wider than the square every other mark sits in.
        'lifna' => ['name' => 'Lifna', 'usage' => self::OWN, 'component' => 'lifna-brand::logo'],
        'lifna-cloud' => ['name' => 'Lifna Cloud', 'usage' => self::OWN, 'component' => 'lifna-brand::product-icon', 'props' => ['product' => 'cloud']],
        'lifna-pilot' => ['name' => 'Lifna Pilot', 'usage' => self::OWN, 'component' => 'lifna-brand::product-icon', 'props' => ['product' => 'pilot']],
    ];

    /** Other names apps already store for the same brand. */
    private const ALIASES = [
        'digital-ocean' => 'digitalocean',
        'gemini' => 'google-gemini',
        'amazon-web-services' => 'aws',
        'googlecloud' => 'google-cloud',
        'gcp' => 'google-cloud',
        'microsoft-azure' => 'azure',
        'bunny-net' => 'bunny',
        'bunnynet' => 'bunny',
        'new-relic' => 'newrelic',
        'logz-io' => 'logzio',
    ];

    /** @var array<string, string> */
    private static array $svg = [];

    /** The registry key for a key, display name or alias ("Bunny.net", "GCP"), or null for a brand that isn't registered. */
    public static function key(?string $brand): ?string
    {
        $slug = Str::slug((string) $brand);
        $key = self::ALIASES[$slug] ?? $slug;

        return isset(self::BRANDS[$key]) ? $key : null;
    }

    /** @return array{name: string, usage: string, terms?: string, color?: string, dark?: string, scale?: float, monogram?: string, component?: string, props?: array<string, string>}|null */
    public static function get(?string $brand): ?array
    {
        $key = self::key($brand);

        return $key === null ? null : self::BRANDS[$key];
    }

    public static function path(string $key): string
    {
        return dirname(__DIR__) . "/resources/brand-logos/{$key}.svg";
    }

    /** What goes inside the mark's <svg>, or null when no mark is bundled. Gradient ids are made unique, as one page can show a mark many times. */
    public static function markup(string $key): ?string
    {
        if (! is_file(self::path($key))) {
            return null;
        }
        $svg = self::$svg[$key] ??= trim((string) preg_replace('/^\s*<svg[^>]*>|<\/svg>\s*$/', '', (string) file_get_contents(self::path($key))));
        if (! str_contains($svg, 'url(#')) {
            return $svg;
        }
        $id = Id::make('brand');

        return preg_replace(['/ id="([^"]+)"/', '/url\(#([^)]+)\)/'], [' id="' . $id . '-$1"', 'url(#' . $id . '-$1)'], $svg);
    }
}
