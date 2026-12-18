<?php

// Writes brand/{cloud,pilot,energy}.svg favicons from <x-lifna::product-icon>, so files and components never drift apart.

use Illuminate\Support\Facades\Blade;
use Lifnaio\LifnaUi\LifnaUiServiceProvider;
use Orchestra\Testbench\Foundation\Application;

require __DIR__ . '/../vendor/autoload.php';

Application::create(resolvingCallback: fn ($app) => $app->register(LifnaUiServiceProvider::class));

@mkdir(__DIR__ . '/../brand');
foreach (['cloud', 'pilot', 'energy'] as $product) {
    $svg = Blade::render('<x-lifna::product-icon :product="$p" :size="32" :standalone="true" />', ['p' => $product]);
    $svg = preg_replace('/\s+class="[^"]*"/', '', trim($svg));
    $svg = preg_replace('/\s+data-product-icon="[^"]*"/', '', $svg);
    file_put_contents(__DIR__ . "/../brand/{$product}.svg", preg_replace('/>\s+</', '><', $svg) . "\n");
}
