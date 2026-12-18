<?php

// Renders showcase/index.blade.php through the real components, for scripts/build-showcase.mjs.

use Illuminate\Support\Facades\Blade;
use Lifnaio\LifnaUi\LifnaUiServiceProvider;
use Orchestra\Testbench\Foundation\Application;

require __DIR__ . '/../vendor/autoload.php';

$app = Application::create(resolvingCallback: fn ($app) => $app->register(LifnaUiServiceProvider::class));

echo Blade::render(file_get_contents(__DIR__ . '/../showcase/index.blade.php'));
