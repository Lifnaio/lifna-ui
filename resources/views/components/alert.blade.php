@props([
    'tone' => 'warning', // warning | danger | success | info | neutral
    'title' => null,
    'icon' => null, // override icon
])
@php
    $tones = [
        'warning' => ['box' => 'border-amber-200 bg-amber-50', 'icon' => 'bg-amber-100 text-amber-700', 'title' => 'text-amber-950', 'text' => 'text-amber-800', 'glyph' => 'lucide:alert-triangle'],
        'danger' => ['box' => 'border-red-200 bg-red-50', 'icon' => 'bg-red-100 text-red-700', 'title' => 'text-red-950', 'text' => 'text-red-800', 'glyph' => 'lucide:x-circle'],
        'success' => ['box' => 'border-emerald-200 bg-emerald-50', 'icon' => 'bg-emerald-100 text-emerald-700', 'title' => 'text-emerald-950', 'text' => 'text-emerald-800', 'glyph' => 'lucide:check-circle-2'],
        'info' => ['box' => 'border-purple-200 bg-purple-50', 'icon' => 'bg-purple-100 text-purple-700', 'title' => 'text-purple-950', 'text' => 'text-purple-800', 'glyph' => 'lucide:info'],
        'neutral' => ['box' => 'border-slate-200 bg-white', 'icon' => 'bg-slate-100 text-slate-600', 'title' => 'text-slate-900', 'text' => 'text-slate-600', 'glyph' => 'lucide:info'],
    ];
    $t = $tones[$tone] ?? $tones['warning'];
    $role = in_array($tone, ['warning', 'danger'], true) ? 'alert' : 'status';
@endphp
<div role="{{ $role }}" {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-card border p-3.5 text-sm {$t['box']}"]) }}>
    <div class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-control {{ $t['icon'] }}">
        <iconify-icon icon="{{ $icon ?? $t['glyph'] }}" class="text-base"></iconify-icon>
    </div>
    <div class="min-w-0 flex-1">
        @if ($title)
            <p class="font-semibold {{ $t['title'] }}">{{ $title }}</p>
        @endif
        <div class="{{ $title ? 'mt-0.5' : '' }} {{ $t['text'] }}">{{ $slot }}</div>
        @isset($actions)
            <div class="mt-3 flex flex-wrap items-center gap-2">{{ $actions }}</div>
        @endisset
    </div>
</div>
