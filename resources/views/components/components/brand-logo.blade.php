@props([
    'brand', // a key from the registry (src/BrandLogos.php), or a stored name such as "Bunny.net"
    'size' => 'md', // xs 14px | sm 16px | md 20px | lg 24px | xl 32px
    'label' => null, // accessible name, or true for the brand's own; leave out when its name is written beside the mark
    'mono' => false, // the surrounding text colour, for one-colour marks in a primary button
])
@php
    $key = \Lifnaio\LifnaUi\BrandLogos::key($brand);
    $entry = \Lifnaio\LifnaUi\BrandLogos::get($brand);
    $markup = $key ? \Lifnaio\LifnaUi\BrandLogos::markup($key) : null;
    $box = ['xs' => 'h-3.5 w-3.5', 'sm' => 'h-4 w-4', 'md' => 'h-5 w-5', 'lg' => 'h-6 w-6', 'xl' => 'h-8 w-8'][$size] ?? 'h-5 w-5';
    $name = $label === true ? $entry['name'] ?? $brand : $label;
    $a11y = $name ? ['role' => 'img', 'aria-label' => $name] : ['aria-hidden' => 'true'];
    $data = ['data-brand-logo' => $key ?? \Illuminate\Support\Str::slug($brand)];
    $color = $mono ? null : $entry['color'] ?? null;
    $pad = round(12 / ($entry['scale'] ?? 1) - 12, 2);
@endphp
{{-- Official marks in one square, so a list of providers lines up whatever their shapes. Never recoloured beyond what the
     brand allows: a mark with its own colours keeps them even with mono. A brand that wants permission first shows a
     monogram, and an unknown one a neutral plug, never an invented logo. light-dark() rather than dark:, so a light panel
     inside a dark page still gets the light colour. --}}
@if (isset($entry['component']))
    @if ($entry['props'] ?? null)
        <x-dynamic-component :component="$entry['component']" :product="$entry['props']['product']" :size="['xs' => 14, 'sm' => 16, 'md' => 20, 'lg' => 24, 'xl' => 32][$size] ?? 20" :tone="$mono ? 'outline' : 'brand'" {{ $attributes->merge($a11y + $data) }} />
    @else
        <x-dynamic-component :component="$entry['component']" :size="['xs' => 'sm', 'sm' => 'sm', 'md' => 'md', 'lg' => 'lg', 'xl' => 'lg'][$size] ?? 'md'" {{ $attributes->merge($a11y + $data)->class(['shrink-0', '!text-current' => $mono]) }} />
    @endif
@elseif ($markup)
    <svg viewBox="{{ 0 - $pad }} {{ 0 - $pad }} {{ 24 + 2 * $pad }} {{ 24 + 2 * $pad }}" xmlns="http://www.w3.org/2000/svg" focusable="false"
        @if ($color) style="color: {{ $color }}@isset($entry['dark']); color: light-dark({{ $color }}, {{ $entry['dark'] }})@endisset" @endif
        {{ $attributes->merge($a11y + $data)->class([$box, 'shrink-0']) }}>{!! $markup !!}</svg>
@else
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" focusable="false" data-brand-logo-fallback
        {{ $attributes->merge($a11y + $data)->class([$box, 'shrink-0']) }}><rect x="0.75" y="0.75" width="22.5" height="22.5" rx="5" stroke-width="1.5" class="fill-subtle stroke-line-strong" />
        @if ($entry)
            <text x="12" y="16.25" text-anchor="middle" font-size="11.5" font-weight="600" class="fill-fg-muted font-sans">{{ $entry['monogram'] }}</text>
        @else
            {{-- Lucide "plug" (ISC), inlined so the fallback needs no icon loader either. --}}
            <g transform="translate(5.4 5.4) scale(0.55)" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="stroke-fg-muted"><path d="M12 22v-5m3-9V2m2 6a1 1 0 0 1 1 1v4a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1zM9 8V2" /></g>
        @endif
    </svg>
@endif
