@props([
    'items' => [], // [['label' => 'Requests', 'value' => '1.2M', 'delta' => '+4.1%', 'trend' => 'up', 'good' => true, 'hint' => 'last 24h'], …]; 'mono' => false for a value in words
])
{{-- One strip divided by hairlines rather than a row of separate cards. --}}
<dl {{ $attributes->merge(['class' => 'grid grid-cols-2 overflow-hidden rounded-card border border-line bg-surface shadow-surface sm:grid-flow-col sm:auto-cols-fr sm:grid-cols-none']) }} data-stats>
    @foreach ($items as $i => $item)
        @php
            $good = $item['good'] ?? (($item['trend'] ?? null) === 'up');
            $deltaTone = isset($item['trend']) ? ($good ? 'text-success-fg' : 'text-danger-fg') : 'text-fg-subtle';
        @endphp
        <div @class(['min-w-0 px-4 py-3.5', 'border-l border-line' => $i % 2 === 1, 'sm:border-l' => $i > 0, 'max-sm:border-t' => $i > 1])>
            <dt class="text-xs text-fg-muted">{{ $item['label'] }}</dt>
            <dd class="mt-1 flex flex-wrap items-baseline gap-x-2">
                <span @class(['font-medium text-fg', 'font-mono text-lg tabular-nums tracking-tight' => $item['mono'] ?? true, 'text-base leading-7' => !($item['mono'] ?? true)])>{{ $item['value'] }}</span>
                @if (isset($item['delta']))
                    <span class="flex items-center gap-0.5 font-mono text-xs tabular-nums {{ $deltaTone }}">
                        @if (($item['trend'] ?? null) === 'up')
                            <iconify-icon icon="lucide:arrow-up-right" class="text-xs" aria-hidden="true"></iconify-icon><span class="sr-only">Up</span>
                        @elseif (($item['trend'] ?? null) === 'down')
                            <iconify-icon icon="lucide:arrow-down-right" class="text-xs" aria-hidden="true"></iconify-icon><span class="sr-only">Down</span>
                        @endif
                        {{ $item['delta'] }}
                    </span>
                @endif
            </dd>
            @if (isset($item['hint']))
                <dd class="mt-0.5 text-xs text-fg-muted">{{ $item['hint'] }}</dd>
            @endif
        </div>
    @endforeach
</dl>
