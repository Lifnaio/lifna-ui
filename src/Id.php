<?php

namespace Lifnaio\LifnaUi;

/**
 * Generated element ids for ARIA references. A counter keeps them unique within one render, and a random part keeps
 * them unique against ids already on the page when Livewire or htmx re-renders only a fragment.
 */
final class Id
{
    private static int $count = 0;

    public static function make(string $prefix): string
    {
        return $prefix . '-' . (++self::$count) . bin2hex(random_bytes(3));
    }
}
