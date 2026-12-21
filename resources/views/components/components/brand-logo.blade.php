@props([
    'brand', // github | gitlab | bitbucket | jira | atlassian | anthropic | claude | laravel | stripe | drupal | hetzner | digitalocean | googlecloud | cloudflare | bunny | redis | meilisearch | rabbitmq | resend | newrelic, or any name
    'size' => 'md', // xs 0.875rem | sm 1rem | md 1.25rem | lg 1.5rem | xl 2rem
    'label' => null, // the accessible name; leave out when the brand's name is written beside the mark
    'mono' => false, // one colour (the surrounding text colour), e.g. in a primary button or on a coloured background
])
@php
    $logo = \Lifnaio\LifnaUi\BrandLogos::get($brand);
    $box = ['xs' => 'h-3.5 w-3.5', 'sm' => 'h-4 w-4', 'md' => 'h-5 w-5', 'lg' => 'h-6 w-6', 'xl' => 'h-8 w-8'][$size] ?? 'h-5 w-5';
    $coloured = $logo && $logo['color'] && ! $mono;
    $a11y = $label ? 'role="img" aria-label="' . e($label) . '"' : 'aria-hidden="true"';
@endphp
{{-- An official mark at a fixed square size, so a row of providers lines up whatever their shapes. Brand colour where the
     brand uses one (with its lighter tint in dark mode), the surrounding text colour where it asks for black and white (so it also reads inside a dark button). A name with
     no bundled mark gets a neutral monogram rather than a made-up logo. --}}
@if ($logo)
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" {!! $a11y !!} focusable="false" data-brand-logo="{{ strtolower($brand) }}"
        @if ($coloured) style="--brand-mark: {{ $logo['color'] }}; --brand-mark-dark: {{ $logo['dark'] ?? $logo['color'] }}" @endif
        {{ $attributes->class([$box, 'shrink-0 fill-current', $coloured ? 'text-[color:var(--brand-mark)] dark:text-[color:var(--brand-mark-dark)]' : null]) }}><path d="{{ $logo['path'] }}"/></svg>
@else
    <span {!! $a11y !!} data-brand-logo="{{ \Illuminate\Support\Str::slug($brand) }}"
        {{ $attributes->class([$box, 'inline-flex shrink-0 items-center justify-center rounded-[0.25rem] border border-line bg-subtle font-semibold leading-none text-fg-muted', $size === 'xl' ? 'text-sm' : 'text-[0.5625rem]']) }}>{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim($brand), 0, 1)) }}</span>
@endif
