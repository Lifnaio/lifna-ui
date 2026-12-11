<?php

namespace Lifnaio\LifnaUi;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class LifnaUiServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Blade::anonymousComponentPath(__DIR__ . '/../resources/views/components', 'lifna');
    }
}
