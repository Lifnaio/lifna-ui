<?php

namespace Lifnaio\LifnaUi;

/**
 * Lifna's official product marks. Only the lifna-brand components read this; the generic components never do.
 */
final class Brand
{
    public const WORDMARK = 'lifna';

    public const NAMES = ['cloud' => 'Cloud', 'pilot' => 'Pilot', 'energy' => 'Energy'];

    /** Lucide symbols (ISC licence) on one 24-unit grid, so every product shares the same stroke weight. */
    public const SYMBOLS = [
        'cloud' => '<path d="M13 13.74a2 2 0 0 1-2 0L2.5 8.87a1 1 0 0 1 0-1.74L11 2.26a2 2 0 0 1 2 0l8.5 4.87a1 1 0 0 1 0 1.74zm7 .545l1.5.845a1 1 0 0 1 0 1.74L13 21.74a2 2 0 0 1-2 0l-8.5-4.87a1 1 0 0 1 0-1.74l1.5-.845"/>',
        'pilot' => '<path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594zM20 2v4m2-2h-4"/><circle cx="4" cy="20" r="2"/>',
        'energy' => '<path d="M15.914 4a1.5 1.5 0 0 0-2.474-1.561l-9 9A1.5 1.5 0 0 0 5.5 14h4.002a.5.5 0 0 1 .471.666L8.086 20a1.5 1.5 0 0 0 2.475 1.56l9-9A1.5 1.5 0 0 0 18.5 10h-3.997a.5.5 0 0 1-.472-.667z"/>',
    ];

    /** Accepts a key ("pilot") or a display name ("Pilot", "Lifna Pilot"), as v0.1 did. */
    public static function key(?string $product): ?string
    {
        $key = $product ? preg_replace('/^lifna\s+/', '', strtolower(trim($product))) : null;

        return array_key_exists((string) $key, self::NAMES) ? $key : null;
    }
}
