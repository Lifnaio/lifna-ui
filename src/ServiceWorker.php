<?php

namespace Lifnaio\LifnaUi;

/**
 * The service worker behind push notifications, for an app to serve from its own root. A worker only controls
 * addresses below its own, so it can't come from the build folder:
 *
 *     Route::get('/service-worker.js', fn () => response(ServiceWorker::script([...]), 200, ServiceWorker::HEADERS));
 */
final class ServiceWorker
{
    public const HEADERS = [
        'Content-Type' => 'text/javascript; charset=utf-8',
        // Browsers check for a new worker often; an old copy in a cache would hold a fix back.
        'Cache-Control' => 'no-cache',
        'X-Content-Type-Options' => 'nosniff',
    ];

    /**
     * `name` and `icon` brand the notification, `badge` is Android's one-colour status bar icon, `home` is where a
     * notification with no address of its own opens, and `fallback` is what one says when it has nothing it may show.
     *
     * @param  array{name: string, icon: string, badge: string, home: string, fallback?: string}  $config
     */
    public static function script(array $config): string
    {
        $config += ['fallback' => "Open {$config['name']} to see what needs you."];
        $root = dirname(__DIR__);

        return implode("\n", [
            'const CONFIG = ' . json_encode($config, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . ';',
            // A classic script, because Firefox was late to module workers. The page imports the same file as a module.
            preg_replace('/^export /m', '', (string) file_get_contents("{$root}/js/badge.js")),
            file_get_contents("{$root}/resources/pwa/service-worker.js"),
        ]);
    }
}
