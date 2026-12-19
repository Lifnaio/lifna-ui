<?php

// Writes the brand files from the lifna-brand components, so files and components never drift apart:
// brand/{product}.svg and {product}-mono.svg (favicons) and brand/app/{product}.svg (full-bleed app icon, maskable safe).

use Illuminate\Support\Facades\Blade;
use Lifnaio\LifnaUi\Brand;
use Lifnaio\LifnaUi\LifnaUiServiceProvider;
use Orchestra\Testbench\Foundation\Application;

require __DIR__ . '/../vendor/autoload.php';

Application::create(resolvingCallback: fn ($app) => $app->register(LifnaUiServiceProvider::class));

$tidy = function (string $svg): string {
    $svg = preg_replace('/\s+(class|data-product-icon|data-tone)="[^"]*"/', '', trim($svg));

    return preg_replace('/>\s+</', '><', $svg) . "\n";
};

@mkdir(__DIR__ . '/../brand/app', recursive: true);
foreach (array_keys(Brand::NAMES) as $product) {
    foreach (['brand' => '', 'mono' => '-mono'] as $tone => $suffix) {
        $svg = Blade::render('<x-lifna-brand::product-icon :product="$p" :size="32" :tone="$t" :standalone="true" />', ['p' => $product, 't' => $tone]);
        file_put_contents(__DIR__ . "/../brand/{$product}{$suffix}.svg", $tidy($svg));
    }

    // Launchers mask and round the icon themselves, so the app icon is a full square and the symbol stays inside
    // the 80% safe circle that maskable icons require (here it spans 50%).
    $app = '<svg xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512" role="img" aria-label="Lifna ' . Brand::NAMES[$product] . '">'
        . '<rect width="512" height="512" fill="#6d28d9"/>'
        . '<g transform="translate(128 128) scale(10.6667)" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'
        . Brand::SYMBOLS[$product] . '</g></svg>';
    file_put_contents(__DIR__ . "/../brand/app/{$product}.svg", $app . "\n");
}
