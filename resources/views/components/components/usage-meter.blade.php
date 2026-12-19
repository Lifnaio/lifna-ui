@props([
    'label',
    'used', // float, in same units as quota
    'quota', // float
    'unit' => 'MB',
    'decimals' => 1,
    'segments' => null, // optional [['label' => 'DB', 'value' => 12.4, 'tone' => 'primary'], …]
])
@php
    $pct = $quota > 0 ? $used / $quota : 0;
    $hard = $pct >= 1.0;
    $warn = !$hard && $pct >= 0.8;
    $primary = $hard ? 'bg-danger' : ($warn ? 'bg-warning' : 'bg-fg');
    $state = $hard ? 'At limit' : ($warn ? 'Near limit' : null);
    $tonesMap = [
        'primary' => $primary,
        'secondary' => $hard ? 'bg-danger/40' : ($warn ? 'bg-warning/40' : 'bg-fg-subtle'),
    ];
@endphp
<div {{ $attributes }}>
    {{-- The visible figures are the accessible text; the bar is a meter for assistive tech too. --}}
    <div class="flex flex-wrap items-center justify-between gap-x-3 text-xs text-fg-muted">
        {{-- Inline text, so a long label wraps as a sentence and the state stays together after it. --}}
        <span class="min-w-0 font-medium text-fg">{{ $label }}@if ($state) <span class="whitespace-nowrap font-normal {{ $hard ? 'text-danger-fg' : 'text-warning-fg' }}">· {{ $state }}</span>@endif</span>
        <span class="whitespace-nowrap font-mono tabular-nums {{ $hard ? 'text-danger-fg font-medium' : ($warn ? 'text-warning-fg font-medium' : 'text-fg-muted') }}">
            {{ number_format($used, $decimals) }} / {{ number_format($quota) }} {{ $unit }} · {{ number_format(min($pct, 9.99) * 100, 0) }}%
        </span>
    </div>
    <div class="mt-2 flex h-1.5 gap-px overflow-hidden rounded-full bg-subtle forced-colors:border forced-colors:border-[CanvasText]" role="meter" aria-label="{{ $label }}" aria-valuemin="0" aria-valuemax="{{ $quota }}" aria-valuenow="{{ min($used, $quota) }}" aria-valuetext="{{ number_format($used, $decimals) }} of {{ number_format($quota) }} {{ $unit }}">
        @if ($segments)
            @foreach ($segments as $seg)
                @php
                    $segPct = $quota > 0 ? min(100, ($seg['value'] / $quota) * 100) : 0;
                    $cls = $tonesMap[$seg['tone'] ?? 'primary'] ?? $tonesMap['primary'];
                @endphp
                <div class="h-full {{ $cls }}" style="width: {{ $segPct }}%"
                    title="{{ $seg['label'] }}: {{ number_format($seg['value'], 1) }} {{ $unit }}"></div>
            @endforeach
        @else
            <div class="h-full {{ $primary }}" style="width: {{ min(100, $pct * 100) }}%"></div>
        @endif
    </div>
    @if ($segments)
        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-fg-muted">
            @foreach ($segments as $seg)
                @php $cls = $tonesMap[$seg['tone'] ?? 'primary'] ?? $tonesMap['primary']; @endphp
                <span class="flex items-center gap-1.5">
                    <span class="inline-block w-2 h-2 rounded-[2px] {{ $cls }}"></span>
                    {{ $seg['label'] }} <span class="font-mono font-medium tabular-nums text-fg">{{ number_format($seg['value'], 1) }} {{ $unit }}</span>
                </span>
            @endforeach
        </div>
    @endif
</div>
