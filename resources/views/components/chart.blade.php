@props([
    'title' => null,
    'type' => 'line', // line | bar (bars stack when there is more than one series)
    'series' => [], // [['label' => 'Spend', 'values' => [1.2, 0, 3.4], 'tone' => 'accent'], …]
    'labels' => [], // one per point, shown in the hover tip
    'value' => null, // headline figure under the title
    'stats' => [], // [['label' => 'Total', 'value' => '7'], …] shown top right
    'totals' => false, // show each series' total under its legend entry
    'max' => null,
    'format' => null, // fn (float $value): string, for the axis, totals and tips
    'height' => 'h-24',
    'description' => null,
    'wide' => false, // span every column of a chart panel
])
@php
    // Series lean on ink and greys; colour is for the one series that matters and for status (errors, warnings).
    $tones = [
        'ink' => ['stroke' => 'stroke-fg', 'fill' => 'fill-fg', 'bg' => 'bg-fg'],
        'accent' => ['stroke' => 'stroke-accent', 'fill' => 'fill-accent', 'bg' => 'bg-accent'],
        'grey' => ['stroke' => 'stroke-fg-subtle', 'fill' => 'fill-fg-subtle', 'bg' => 'bg-fg-subtle'],
        'faint' => ['stroke' => 'stroke-line-strong', 'fill' => 'fill-line-strong', 'bg' => 'bg-line-strong'],
        'info' => ['stroke' => 'stroke-info', 'fill' => 'fill-info', 'bg' => 'bg-info'],
        'success' => ['stroke' => 'stroke-success', 'fill' => 'fill-success', 'bg' => 'bg-success'],
        'warning' => ['stroke' => 'stroke-warning', 'fill' => 'fill-warning', 'bg' => 'bg-warning'],
        'danger' => ['stroke' => 'stroke-danger', 'fill' => 'fill-danger', 'bg' => 'bg-danger'],
    ];
    // v0.1 tone names.
    $tones += [
        'purple' => $tones['accent'],
        'blue' => $tones['info'],
        'sky' => $tones['grey'],
        'emerald' => $tones['success'],
        'amber' => $tones['warning'],
        'red' => $tones['danger'],
        'slate' => $tones['faint'],
        'dark' => $tones['ink'],
    ];
    $format ??= fn ($v) => rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
    $series = array_values(array_map(fn ($s) => [
        'label' => $s['label'] ?? '',
        'values' => array_map('floatval', array_values($s['values'] ?? [])),
        'tone' => $tones[$s['tone'] ?? 'accent'] ?? $tones['accent'],
    ], $series));
    $count = max(array_map(fn ($s) => count($s['values']), $series) ?: [0]);
    $isBar = $type === 'bar';
    $peak = 0;
    for ($i = 0; $i < $count; $i++) {
        $column = array_map(fn ($s) => $s['values'][$i] ?? 0, $series);
        $peak = max($peak, $isBar ? array_sum($column) : max($column ?: [0]));
    }
    $top = (float) ($max ?? $peak);
    $scale = $top > 0 ? $top : 1;
    $width = max($count, 1);
    $x = fn (int $i) => $count > 1 ? $i * $width / ($count - 1) : $width / 2;
    $y = fn (float $v) => round(100 - min($v, $scale) / $scale * 100, 3);
    // Roughly 30 faint gridlines whatever the period.
    $gridStep = max(1, (int) ceil($count / 30));
    $showLegend = count($series) > 1 || $totals;
@endphp
<div {{ $attributes->class(['rounded-card border border-line bg-surface px-4 pb-3 pt-3.5 shadow-surface', 'sm:col-span-full' => $wide]) }} data-chart="{{ $type }}">
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            @if ($title)
                <h3 class="truncate text-xs font-medium text-fg-muted">{{ $title }}</h3>
            @endif
            @if ($value !== null)
                <p class="mt-1 font-mono text-lg font-medium tabular-nums tracking-tight text-fg" data-chart-value>{{ $value }}</p>
            @endif
        </div>
        <div class="flex flex-shrink-0 items-start gap-4 text-xs">
            @foreach ($stats as $stat)
                <span class="flex items-baseline gap-1.5" data-chart-stat>
                    <span class="text-fg-subtle">{{ $stat['label'] }}</span>
                    <span class="font-mono text-xs font-medium tabular-nums text-fg">{{ $stat['value'] }}</span>
                </span>
            @endforeach
            @if ($showLegend)
                @foreach ($series as $s)
                    <span class="flex flex-col items-end gap-1" data-chart-legend>
                        <span class="flex items-center gap-1.5 text-fg-subtle"><span class="h-2 w-2 rounded-[2px] {{ $s['tone']['bg'] }}" aria-hidden="true"></span>{{ $s['label'] }}</span>
                        @if ($totals)
                            <span class="font-mono text-xs font-medium tabular-nums text-fg">{{ $format(array_sum($s['values'])) }}</span>
                        @endif
                    </span>
                @endforeach
            @endif
        </div>
    </div>

    <div class="mt-3 flex gap-2">
        <div class="flex {{ $height }} flex-col justify-between text-right font-mono text-[10px] leading-none tabular-nums text-fg-subtle" aria-hidden="true">
            <span class="-mt-1.5" data-chart-max>{{ $format($top) }}</span>
            <span class="-mb-1.5">{{ $format(0) }}</span>
        </div>
        <div class="relative {{ $height }} min-w-0 flex-1" role="img" aria-label="{{ $description ?? $title ?? 'Chart' }}">
            <svg class="absolute inset-0 h-full w-full overflow-visible" viewBox="0 0 {{ $width }} 100" preserveAspectRatio="none" aria-hidden="true">
                @for ($i = 0; $i <= $count; $i += $gridStep)
                    @php($gx = $isBar ? $i : $x(min($i, $count - 1)))
                    <line x1="{{ $gx }}" x2="{{ $gx }}" y1="0" y2="100" class="stroke-chart-grid" stroke-width="1" vector-effect="non-scaling-stroke" />
                @endfor
                <line x1="0" x2="{{ $width }}" y1="0" y2="0" class="stroke-line" stroke-width="1" vector-effect="non-scaling-stroke" />
                <line x1="0" x2="{{ $width }}" y1="100" y2="100" class="stroke-line" stroke-width="1" vector-effect="non-scaling-stroke" />

                @if ($isBar)
                    @for ($i = 0; $i < $count; $i++)
                        @php($base = 0)
                        @foreach ($series as $s)
                            @php($v = $s['values'][$i] ?? 0)
                            @if ($v > 0)
                                @php($h = max(1.5, min($v, $scale) / $scale * 100))
                                <rect x="{{ $i + 0.25 }}" width="0.5" y="{{ round(100 - $base - $h, 3) }}" height="{{ round($h, 3) }}" class="{{ $s['tone']['fill'] }}" />
                                @php($base += $h)
                            @endif
                        @endforeach
                    @endfor
                @else
                    @foreach ($series as $s)
                        <polyline fill="none" class="{{ $s['tone']['stroke'] }}" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke"
                            points="{{ collect($s['values'])->map(fn ($v, $i) => round($x($i), 3).','.$y($v))->implode(' ') }}" />
                    @endforeach
                @endif
            </svg>

            {{-- Line points sit on slot edges, so the hover columns overhang by half a slot to centre each on its point. --}}
            <div class="absolute inset-y-0 flex" style="{{ $isBar || $count < 2 ? 'left: 0; right: 0' : 'left: -'.round(50 / ($count - 1), 3).'%; right: -'.round(50 / ($count - 1), 3).'%' }}">
                @for ($i = 0; $i < $count; $i++)
                    <div class="group relative flex-1">
                        <span @class([
                            'pointer-events-none absolute hidden group-hover:block',
                            'inset-y-0 left-1/2 w-px bg-line-strong' => ! $isBar,
                            'inset-0 bg-fg/5' => $isBar,
                        ])></span>
                        <div @class([
                            'pointer-events-none absolute bottom-full z-10 mb-2 hidden whitespace-nowrap rounded-control border border-line bg-surface px-2.5 py-1.5 text-xs text-fg shadow-overlay group-hover:block',
                            'left-0' => $i < $count / 3,
                            'right-0' => $i >= $count * 2 / 3,
                            'left-1/2 -translate-x-1/2' => $i >= $count / 3 && $i < $count * 2 / 3,
                        ])>
                            @if (isset($labels[$i]))
                                <p class="font-mono text-2xs text-fg-subtle">{{ $labels[$i] }}</p>
                            @endif
                            @foreach ($series as $s)
                                <p class="flex items-center gap-1.5">
                                    @if (count($series) > 1)
                                        <span class="h-2 w-2 rounded-[2px] {{ $s['tone']['bg'] }}" aria-hidden="true"></span>{{ $s['label'] }}
                                    @endif
                                    <span class="ml-auto pl-3 font-mono font-medium tabular-nums">{{ $format($s['values'][$i] ?? 0) }}</span>
                                </p>
                            @endforeach
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>
</div>
