<?php

namespace Lifnaio\LifnaUi;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class LifnaUiServiceProvider extends ServiceProvider
{
    /** The component layers, from the most basic up. Each is a folder under resources/views/components. */
    public const LAYERS = ['foundations', 'primitives', 'components', 'patterns', 'layouts'];

    /**
     * Absolute paths of every layer folder. An app that wants bare tag names (<x-button>) can register these
     * itself with Blade::anonymousComponentPath($path).
     *
     * @return list<string>
     */
    public static function componentPaths(): array
    {
        return array_map(fn (string $layer): string => dirname(__DIR__) . '/resources/views/components/' . $layer, self::LAYERS);
    }

    public function boot(): void
    {
        // Every layer answers to the same prefix, so tags stay flat (<x-lifna::button>) whichever folder a file lives in.
        foreach (self::componentPaths() as $path) {
            Blade::anonymousComponentPath($path, 'lifna');
        }

        // Lifna's own logo, product icons and switcher, kept apart so the generic components carry no brand.
        // Apps opt in by using <x-lifna-brand::…>.
        Blade::anonymousComponentPath(dirname(__DIR__) . '/resources/views/brand', 'lifna-brand');

        // php artisan vendor:publish --tag=lifna-brand puts the product favicons in public/vendor/lifna-ui/brand.
        $this->publishes([__DIR__ . '/../brand' => public_path('vendor/lifna-ui/brand')], 'lifna-brand');
    }
}
