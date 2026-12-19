<?php

// Renders the showcase (showcase/index.blade.php and its partials) through the real components, for scripts/build-showcase.mjs.

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Lifnaio\LifnaUi\LifnaUiServiceProvider;
use Orchestra\Testbench\Foundation\Application;

require __DIR__ . '/../vendor/autoload.php';

$app = Application::create(resolvingCallback: fn ($app) => $app->register(LifnaUiServiceProvider::class));

View::addNamespace('showcase', __DIR__ . '/../showcase');
View::share('reference', (require __DIR__ . '/../showcase/reference.php')());
View::share('tokens', json_decode(file_get_contents(__DIR__ . '/../tokens/tokens.json'), true));
Blade::anonymousComponentPath(__DIR__ . '/../showcase/components', 'sc');

echo view('showcase::index')->render();
