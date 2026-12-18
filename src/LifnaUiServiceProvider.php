<?php

namespace Lifnaio\LifnaUi;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class LifnaUiServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Blade::anonymousComponentPath(__DIR__ . '/../resources/views/components', 'lifna');

        // php artisan vendor:publish --tag=lifna-brand puts the product favicons in public/vendor/lifna-ui/brand.
        $this->publishes([__DIR__ . '/../brand' => public_path('vendor/lifna-ui/brand')], 'lifna-brand');
    }
}
