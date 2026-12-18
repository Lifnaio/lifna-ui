@props([
    'tone' => 'warning', // warning | danger | success | info | neutral
    'title' => null,
    'icon' => null, // override icon
    'live' => null, // null = role alert for warning and danger, status otherwise; false for a static message
])
@php
    $tones = [
        'warning' => ['box' => 'border-warning-line bg-warning-soft', 'icon' => 'text-warning-fg', 'glyph' => 'lucide:triangle-alert', 'word' => 'Warning'],
        'danger' => ['box' => 'border-danger-line bg-danger-soft', 'icon' => 'text-danger-fg', 'glyph' => 'lucide:circle-x', 'word' => 'Error'],
        'success' => ['box' => 'border-success-line bg-success-soft', 'icon' => 'text-success-fg', 'glyph' => 'lucide:circle-check', 'word' => 'Success'],
        'info' => ['box' => 'border-info-line bg-info-soft', 'icon' => 'text-info-fg', 'glyph' => 'lucide:info', 'word' => 'Note'],
        'neutral' => ['box' => 'border-line bg-surface', 'icon' => 'text-fg-muted', 'glyph' => 'lucide:info', 'word' => null],
    ];
    $t = $tones[$tone] ?? $tones['warning'];
    $role = $live === false ? null : (in_array($tone, ['warning', 'danger'], true) ? 'alert' : 'status');
@endphp
{{-- Tinted surface, ink text: the colour says what kind of message it is, the icon and a hidden word say it without colour. --}}
<div @if ($role) role="{{ $role }}" @endif {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-card border px-4 py-3 text-sm {$t['box']}"]) }}>
    <iconify-icon icon="{{ $icon ?? $t['glyph'] }}" class="mt-0.5 flex-shrink-0 text-base {{ $t['icon'] }}" aria-hidden="true"></iconify-icon>
    <div class="min-w-0 flex-1 break-words">
        @if ($title)
            <p class="font-medium text-fg">@if ($t['word'])<span class="sr-only">{{ $t['word'] }}: </span>@endif{{ $title }}</p>
        @elseif ($t['word'])
            <span class="sr-only">{{ $t['word'] }}: </span>
        @endif
        <div class="{{ $title ? 'mt-0.5' : '' }} text-fg-muted">{{ $slot }}</div>
        @isset($actions)
            <div class="mt-3 flex flex-wrap items-center gap-2">{{ $actions }}</div>
        @endisset
    </div>
</div>
