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
    $tonesMap = [
        'primary' => $primary,
        'secondary' => $hard ? 'bg-danger/40' : ($warn ? 'bg-warning/40' : 'bg-fg-subtle'),
    ];
@endphp
<div {{ $attributes }}>
    <div class="flex items-center justify-between text-xs text-fg-muted">
        <span class="font-medium text-fg">{{ $label }}</span>
        <span class="font-mono tabular-nums {{ $hard ? 'text-danger-fg font-medium' : ($warn ? 'text-warning-fg font-medium' : 'text-fg-muted') }}">
            {{ number_format($used, $decimals) }} / {{ number_format($quota) }} {{ $unit }} · {{ number_format(min($pct, 9.99) * 100, 0) }}%
        </span>
    </div>
    <div class="mt-2 h-1.5 bg-subtle rounded-full overflow-hidden flex gap-px">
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
