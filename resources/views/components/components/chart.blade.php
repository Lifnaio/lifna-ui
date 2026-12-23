@props([
    'title' => null,
    'type' => 'line', // line | bar (bars stack when there is more than one series)
    'series' => [], // [['label' => 'Spend', 'values' => [1.2, 0, null, 3.4], 'tone' => 'accent'], …]; null is "no data", which is not zero
    'labels' => [], // one per point: shown in the tip, the keyboard readout and the data table
    'value' => null, // headline figure under the title
    'stats' => [], // [['label' => 'Total', 'value' => '7'], …] shown top right
    'totals' => false, // show each series' total under its legend entry
    'max' => null,
    'axis' => false, // print the first, middle and last label under the plot
    'format' => null, // fn (float $value): string, for the axis, totals and tips
    'height' => 'h-24',
    'description' => null, // one-sentence summary of what the chart shows, read before the data
    'wide' => false, // span every column of a chart panel
    'level' => 3, // heading level of the title
    'missing' => 'No data', // shown for a null value: a gap in the chart, never a zero
    'empty' => null, // said in the plot when every point is zero, such as "No errors"; without it the plot is just its baseline
])
@php
    // Ink bars are softened, as a solid black row outweighs the figures above it.
    // Series lean on ink and greys; colour is for the one series that matters and for status. Every tone used for
    // data keeps 3:1 against the surface (WCAG 1.4.11); gridlines are decoration and may be fainter.
    $tones = [
        'ink' => ['stroke' => 'stroke-fg', 'bar' => 'bg-fg/75', 'bg' => 'bg-fg'],
        'accent' => ['stroke' => 'stroke-accent', 'bar' => 'bg-accent', 'bg' => 'bg-accent'],
        'grey' => ['stroke' => 'stroke-fg-muted', 'bar' => 'bg-fg-muted', 'bg' => 'bg-fg-muted'],
        'faint' => ['stroke' => 'stroke-line-control', 'bar' => 'bg-line-control', 'bg' => 'bg-line-control'],
        'info' => ['stroke' => 'stroke-info', 'bar' => 'bg-info', 'bg' => 'bg-info'],
        'success' => ['stroke' => 'stroke-success', 'bar' => 'bg-success', 'bg' => 'bg-success'],
        'warning' => ['stroke' => 'stroke-warning', 'bar' => 'bg-warning', 'bg' => 'bg-warning'],
        'danger' => ['stroke' => 'stroke-danger', 'bar' => 'bg-danger', 'bg' => 'bg-danger'],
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
    // Lines after the first are dashed, so overlapping series stay apart without colour.
    $dashes = [null, '4 3', '1 3', '6 2 1 2'];
    $format ??= fn ($v) => rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
    $series = array_values(array_map(fn ($s, $n) => [
        'label' => $s['label'] ?? '',
        // Null means nothing was measured: it stays a gap instead of turning into a zero.
        'values' => array_map(fn ($v) => $v === null ? null : (float) $v, array_values($s['values'] ?? [])),
        'tone' => $tones[$s['tone'] ?? 'accent'] ?? $tones['accent'],
        'dash' => $type === 'line' ? ($dashes[$n % 4]) : null,
    ], $series, array_keys($series)));
    $count = max(array_map(fn ($s) => count($s['values']), $series) ?: [0]);
    $isBar = $type === 'bar';
    $peak = 0;
    for ($i = 0; $i < $count; $i++) {
        $column = array_map(fn ($s) => $s['values'][$i] ?? 0.0, $series);
        $peak = max($peak, $isBar ? array_sum($column) : max($column ?: [0]));
    }
    $top = (float) ($max ?? $peak);
    // A point is missing when no series has a figure for it.
    $gaps = array_values(array_filter(range(0, max($count - 1, 0)), fn ($i) => $count > 0 && array_filter($series, fn ($s) => ($s['values'][$i] ?? null) !== null) === []));
    $scale = $top > 0 ? $top : 1;
    $width = max($count, 1);
    $x = fn (int $i) => $count > 1 ? $i * $width / ($count - 1) : $width / 2;
    $y = fn (float $v) => round(100 - min($v, $scale) / $scale * 100, 3);
    $flat = $peak <= 0 && $max === null;
    // Bars keep a gap between them that shrinks as they get denser, so 90 days still reads as bars.
    $barInset = $count > 45 ? 'inset-x-px' : ($count > 20 ? 'inset-x-[14%]' : 'inset-x-[18%]');
    $showLegend = count($series) > 1 || $totals;
    $h = 'h' . max(2, min(6, (int) $level));
    $show = fn (?float $v) => $v === null ? $missing : $format($v);
    // A line breaks at every gap, so it never draws through days with no data.
    $segments = function (array $values) use ($x, $y): array {
        $runs = [[]];
        foreach ($values as $i => $v) {
            if ($v === null) {
                $runs[] = [];
                continue;
            }
            $runs[count($runs) - 1][] = round($x($i), 3).','.$y($v);
        }

        return array_values(array_filter($runs));
    };
    $plotLabel = trim(($title ?? 'Chart') . '. ' . ($description ?? '') . ' Use the arrow keys to read each point.');
@endphp
<div {{ $attributes->class(['min-w-0 rounded-card border border-line bg-surface px-4 pb-3 pt-3.5 shadow-surface', 'sm:col-span-full' => $wide]) }} data-chart="{{ $type }}">
    <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-2">
        <div class="min-w-0">
            @if ($title)
                <{{ $h }} class="text-xs font-medium text-fg-muted">{{ $title }}</{{ $h }}>
            @endif
            @if ($value !== null)
                <p class="mt-1 font-mono text-lg font-medium tabular-nums tracking-tight text-fg" data-chart-value>{{ $value }}</p>
            @endif
        </div>
        <div class="flex flex-wrap items-start gap-x-4 gap-y-1 text-xs">
            @foreach ($stats as $stat)
                <span class="flex items-baseline gap-1.5" data-chart-stat>
                    <span class="text-fg-muted">{{ $stat['label'] }}</span>
                    <span class="font-mono font-medium tabular-nums text-fg">{{ $stat['value'] }}</span>
                </span>
            @endforeach
            @if ($showLegend)
                <ul class="flex flex-wrap items-start gap-x-4 gap-y-1" aria-label="Legend">
                    @foreach ($series as $s)
                        <li class="flex flex-col gap-0.5" data-chart-legend>
                            <span class="flex items-center gap-1.5 text-fg-muted">
                                @if ($s['dash'])
                                    <svg class="h-2 w-3.5 flex-shrink-0" viewBox="0 0 14 8" aria-hidden="true"><line x1="0" y1="4" x2="14" y2="4" class="{{ $s['tone']['stroke'] }}" stroke-width="2" stroke-dasharray="{{ $s['dash'] }}" /></svg>
                                @else
                                    <span class="h-2 w-2 flex-shrink-0 rounded-[2px] {{ $s['tone'][$isBar ? 'bar' : 'bg'] }} forced-colors:bg-[CanvasText]" aria-hidden="true"></span>
                                @endif
                                {{ $s['label'] }}
                            </span>
                            @if ($totals)
                                <span class="pl-3.5 font-mono font-medium tabular-nums text-fg">{{ $format(array_sum(array_filter($s['values'], fn ($v) => $v !== null))) }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="mt-3 flex gap-2">
        <div class="flex {{ $height }} flex-col justify-between text-right font-mono text-2xs leading-none tabular-nums text-fg-muted" aria-hidden="true">
            <span class="-mt-1.5" data-chart-max>{{ $flat ? '' : $format($top) }}</span>
            <span class="-mb-1.5">{{ $format(0) }}</span>
        </div>
        {{-- Focusable plot: arrow keys move through the points and show the same tip as hovering. --}}
        <div class="relative {{ $height }} min-w-0 flex-1 rounded-sm focus-visible:outline-offset-4" tabindex="0" role="img" data-chart-plot data-index="-1"
            data-label="{{ $plotLabel }}" aria-label="{{ $plotLabel }}">
            <svg class="absolute inset-0 h-full w-full overflow-visible" viewBox="0 0 {{ $width }} 100" preserveAspectRatio="none" aria-hidden="true">
                {{-- Two faint levels to read heights against and one baseline: nothing boxes the plot in. --}}
                @unless ($flat)
                    @foreach ([0, 50] as $level)
                        <line x1="0" x2="{{ $width }}" y1="{{ $level }}" y2="{{ $level }}" class="stroke-chart-grid" stroke-width="1" vector-effect="non-scaling-stroke" />
                    @endforeach
                @endunless
                <line x1="0" x2="{{ $width }}" y1="100" y2="100" class="stroke-line" stroke-width="1" vector-effect="non-scaling-stroke" />

                {{-- Points without data get a dashed baseline, so a gap never reads as a zero. --}}
                @foreach ($gaps as $i)
                    <line x1="{{ $isBar ? $i + 0.2 : max(0, $x($i) - 0.5) }}" x2="{{ $isBar ? $i + 0.8 : min($width, $x($i) + 0.5) }}" y1="96" y2="96" class="stroke-line-control" stroke-width="2" stroke-dasharray="2 2" vector-effect="non-scaling-stroke" data-chart-gap />
                @endforeach

                @unless ($isBar)
                    @foreach ($series as $s)
                        @foreach ($segments($s['values']) as $points)
                            <polyline fill="none" class="{{ $s['tone']['stroke'] }}" stroke-width="{{ $s['dash'] ? 1.5 : 2 }}" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke"
                                @if ($s['dash']) stroke-dasharray="{{ $s['dash'] }}" @endif
                                points="{{ count($points) === 1 ? $points[0].' '.$points[0] : implode(' ', $points) }}" />
                        @endforeach
                    @endforeach
                @endunless
            </svg>

            @if ($flat && $empty !== null)
                <p class="absolute inset-0 flex items-center justify-center text-xs text-fg-muted" aria-hidden="true" data-chart-empty>{{ $empty }}</p>
            @endif

            {{-- Line points sit on slot edges, so the hover columns overhang by half a slot to centre each on its point. --}}
            <div class="absolute inset-y-0 flex" style="{{ $isBar || $count < 2 ? 'left: 0; right: 0' : 'left: -'.round(50 / ($count - 1), 3).'%; right: -'.round(50 / ($count - 1), 3).'%' }}" aria-hidden="true">
                @for ($i = 0; $i < $count; $i++)
                    <div class="group relative flex-1" data-chart-col>
                        <span @class([
                            'pointer-events-none absolute hidden group-hover:block group-data-[active]:block',
                            'inset-y-0 left-1/2 w-px bg-fg-subtle' => ! $isBar,
                            'inset-y-0 inset-x-0 rounded-[3px] bg-fg/[0.05]' => $isBar,
                        ])></span>
                        @if ($isBar && ($total = array_sum(array_map(fn ($s) => $s['values'][$i] ?? 0.0, $series))) > 0)
                            {{-- One rounded bar per point; the first series sits at the bottom and the rest stack on it. --}}
                            <span class="pointer-events-none absolute bottom-0 {{ $barInset }} mx-auto flex max-w-10 flex-col-reverse gap-px overflow-hidden rounded-[3px]" style="height: {{ round(min($total, $scale) / $scale * 100, 3) }}%; min-height: 3px" data-chart-bar>
                                @foreach ($series as $s)
                                    @if (($s['values'][$i] ?? 0) > 0)
                                        <span class="min-h-px {{ $s['tone']['bar'] }} forced-colors:border forced-colors:border-[Canvas] forced-colors:bg-[CanvasText]" style="flex: {{ round($s['values'][$i] / $total, 5) }} 1 0%"></span>
                                    @endif
                                @endforeach
                            </span>
                        @endif
                        <div data-chart-tip @class([
                            // Tips sit inside the plot beside the point, so a panel's rounded, clipped frame never cuts them off.
                            'pointer-events-none absolute top-0 z-10 hidden min-w-[8rem] whitespace-nowrap rounded-control border border-line bg-surface px-2.5 py-1.5 text-xs text-fg shadow-overlay group-hover:block group-data-[active]:block',
                            'left-1/2 ml-2' => $i < $count * 2 / 3,
                            'right-1/2 mr-2' => $i >= $count * 2 / 3,
                        ])>
                            @if (isset($labels[$i]))
                                <p class="font-mono text-2xs text-fg-muted">{{ $labels[$i] }}</p>
                            @endif
                            @foreach ($series as $s)
                                <p class="flex items-center gap-1.5">
                                    @if (count($series) > 1)
                                        <span class="h-2 w-2 rounded-[2px] {{ $s['tone'][$isBar ? 'bar' : 'bg'] }}"></span>{{ $s['label'] }}
                                    @endif
                                    <span class="ml-auto pl-3 font-mono font-medium tabular-nums">{{ $show($s['values'][$i] ?? null) }}</span>
                                </p>
                            @endforeach
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    @if ($axis && $count > 0)
        {{-- The width of the figures beside the plot, so the labels start under its first point. --}}
        <div class="mt-1.5 flex gap-2 font-mono text-2xs leading-none tabular-nums text-fg-muted" aria-hidden="true" data-chart-axis>
            <span class="invisible h-0 overflow-hidden">{{ $format($top) }}</span>
            <span class="flex min-w-0 flex-1 justify-between gap-2">
                @foreach (array_unique([0, intdiv($count - 1, 2), $count - 1]) as $i)
                    <span class="whitespace-nowrap">{{ $labels[$i] ?? '' }}</span>
                @endforeach
            </span>
        </div>
    @endif

    {{-- The same numbers as a table for screen readers. --}}
    <div class="sr-only">
    <table>
        <caption>{{ $title ?? 'Chart data' }}{{ $description ? '. '.$description : '' }}</caption>
        <thead>
            <tr>
                <th scope="col">Point</th>
                @foreach ($series as $s)
                    <th scope="col">{{ $s['label'] ?: 'Value' }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @for ($i = 0; $i < $count; $i++)
                <tr>
                    <th scope="row">{{ $labels[$i] ?? $i + 1 }}</th>
                    @foreach ($series as $s)
                        <td>{{ $show($s['values'][$i] ?? null) }}</td>
                    @endforeach
                </tr>
            @endfor
        </tbody>
    </table>
    </div>
</div>
<x-lifna::behaviours />
