@props(['app'])
{{-- How to add a web app to an iPhone's or iPad's Home Screen, where Apple offers push notifications only to installed apps. --}}
<ol {{ $attributes->class('space-y-2 text-sm text-fg') }}>
    @foreach ([
        ['lucide:share', 'Tap Share in your browser.'],
        ['lucide:square-plus', 'Choose Add to Home Screen, then Add.'],
        ['lucide:bell', "Open {$app} from its new icon, come back to this page and turn notifications on."],
    ] as [$icon, $step])
        <li class="flex items-start gap-3">
            <span class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-control bg-subtle text-fg-muted" aria-hidden="true"><iconify-icon icon="{{ $icon }}"></iconify-icon></span>
            <span class="pt-0.5">{{ $loop->iteration }}. {{ $step }}</span>
        </li>
    @endforeach
</ol>
