@props([
    'items' => [], // [['label' => 'Requests', 'value' => '1.2M', 'delta' => '+4.1%', 'trend' => 'up', 'good' => true, 'hint' => 'last 24h'], …]
])
{{-- One strip divided by hairlines rather than a row of separate cards. --}}
<dl {{ $attributes->merge(['class' => 'grid grid-cols-2 overflow-hidden rounded-card border border-line bg-surface shadow-surface sm:grid-flow-col sm:auto-cols-fr sm:grid-cols-none']) }} data-stats>
    @foreach ($items as $i => $item)
        @php
            $good = $item['good'] ?? (($item['trend'] ?? null) === 'up');
            $deltaTone = isset($item['trend']) ? ($good ? 'text-success-fg' : 'text-danger-fg') : 'text-fg-subtle';
        @endphp
        <div @class(['px-4 py-3.5', 'border-l border-line' => $i % 2 === 1, 'sm:border-l' => $i > 0, 'max-sm:border-t' => $i > 1])>
            <dt class="text-xs text-fg-muted">{{ $item['label'] }}</dt>
            <dd class="mt-1 flex items-baseline gap-2">
                <span class="font-mono text-lg font-medium tabular-nums tracking-tight text-fg">{{ $item['value'] }}</span>
                @if (isset($item['delta']))
                    <span class="flex items-center gap-0.5 font-mono text-2xs tabular-nums {{ $deltaTone }}">
                        @if (($item['trend'] ?? null) === 'up')
                            <iconify-icon icon="lucide:arrow-up-right" class="text-xs"></iconify-icon>
                        @elseif (($item['trend'] ?? null) === 'down')
                            <iconify-icon icon="lucide:arrow-down-right" class="text-xs"></iconify-icon>
                        @endif
                        {{ $item['delta'] }}
                    </span>
                @endif
            </dd>
            @if (isset($item['hint']))
                <p class="mt-0.5 text-2xs text-fg-subtle">{{ $item['hint'] }}</p>
            @endif
        </div>
    @endforeach
</dl>
