@props([
    'tone' => 'warning', // warning | danger | success | info | neutral
    'title' => null,
    'icon' => null, // override icon
])
@php
    $tones = [
        'warning' => ['box' => 'border-warning-line bg-warning-soft', 'icon' => 'text-warning-fg', 'glyph' => 'lucide:triangle-alert'],
        'danger' => ['box' => 'border-danger-line bg-danger-soft', 'icon' => 'text-danger-fg', 'glyph' => 'lucide:circle-x'],
        'success' => ['box' => 'border-success-line bg-success-soft', 'icon' => 'text-success-fg', 'glyph' => 'lucide:circle-check'],
        'info' => ['box' => 'border-info-line bg-info-soft', 'icon' => 'text-info-fg', 'glyph' => 'lucide:info'],
        'neutral' => ['box' => 'border-line bg-surface', 'icon' => 'text-fg-muted', 'glyph' => 'lucide:info'],
    ];
    $t = $tones[$tone] ?? $tones['warning'];
    $role = in_array($tone, ['warning', 'danger'], true) ? 'alert' : 'status';
@endphp
{{-- Tinted surface, ink text: the colour says what kind of message it is, the text stays easy to read. --}}
<div role="{{ $role }}" {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-card border px-4 py-3 text-sm {$t['box']}"]) }}>
    <iconify-icon icon="{{ $icon ?? $t['glyph'] }}" class="mt-0.5 flex-shrink-0 text-base {{ $t['icon'] }}"></iconify-icon>
    <div class="min-w-0 flex-1">
        @if ($title)
            <p class="font-medium text-fg">{{ $title }}</p>
        @endif
        <div class="{{ $title ? 'mt-0.5' : '' }} text-fg-muted">{{ $slot }}</div>
        @isset($actions)
            <div class="mt-3 flex flex-wrap items-center gap-2">{{ $actions }}</div>
        @endisset
    </div>
</div>
