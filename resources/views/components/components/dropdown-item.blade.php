@props([
    'href' => null,
    'icon' => null,
    'description' => null, // a second line, e.g. what a workspace is for
    'danger' => false, // a destructive action: red text, and a red wash on focus
    'disabled' => false,
    'checked' => null, // bool: menuitemradio with a tick, for one choice among several (a switcher)
    'multiple' => false, // with checked: menuitemcheckbox with a box, for toggles that keep the menu open
    'status' => null, // a tone (success | warning | danger | running | info | neutral | pending) for a dot before the label
    'statusLabel' => null, // the status in words, spoken and shown after the label
    'meta' => null, // right-aligned hint, e.g. a shortcut or a count
])
@php
    // A status always has a word, so the dot's colour is never the only signal.
    $statusLabel ??= $status ? ucfirst($status) : null;
    $role = $checked === null ? 'menuitem' : ($multiple ? 'menuitemcheckbox' : 'menuitemradio');
    $dots = ['success' => 'bg-success', 'warning' => 'bg-warning', 'danger' => 'bg-danger', 'running' => 'bg-accent', 'info' => 'bg-info', 'neutral' => 'bg-fg-subtle', 'pending' => 'border-[1.5px] border-fg-subtle'];
    $cls = 'group/item flex w-full min-h-9 items-center gap-2.5 rounded-control px-2.5 py-1.5 text-left text-sm outline-none transition-colors [@media(pointer:coarse)]:min-h-11 ' .
        'focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-accent ' .
        ($disabled ? 'cursor-not-allowed text-fg-subtle' : ($danger
            ? 'text-danger-fg hover:bg-danger-soft focus:bg-danger-soft active:bg-danger-soft-active'
            : 'text-fg hover:bg-subtle focus:bg-subtle active:bg-subtle-active aria-checked:font-medium'));
@endphp
@if ($href && !$disabled)
    <a href="{{ $href }}" role="{{ $role }}" data-lifna-item tabindex="-1" @if ($checked !== null) aria-checked="{{ $checked ? 'true' : 'false' }}" @endif {{ $attributes->merge(['class' => $cls]) }}>
@else
    <button type="button" role="{{ $role }}" data-lifna-item tabindex="-1" @if ($disabled) disabled aria-disabled="true" @endif @if ($checked !== null) aria-checked="{{ $checked ? 'true' : 'false' }}" @endif
        {{ $attributes->merge(['class' => $cls]) }}>
@endif
    @if ($multiple && $checked !== null)
        {{-- The box reflects aria-checked, so the script only has to flip the attribute. --}}
        <span class="flex h-4 w-4 flex-shrink-0 items-center justify-center rounded-[4px] border border-line-control bg-surface text-transparent group-aria-checked/item:border-accent-solid group-aria-checked/item:bg-accent-solid group-aria-checked/item:text-accent-on forced-colors:group-aria-checked/item:bg-[Highlight]" aria-hidden="true">
            <iconify-icon icon="lucide:check" class="text-xs"></iconify-icon>
        </span>
    @elseif ($icon)
        <iconify-icon icon="{{ $icon }}" class="flex-shrink-0 text-base {{ $danger ? '' : 'text-fg-muted' }}" aria-hidden="true"></iconify-icon>
    @endif
    @if ($status)
        <span class="h-2 w-2 flex-shrink-0 rounded-full {{ $dots[$status] ?? $dots['neutral'] }} forced-colors:bg-[CanvasText]" aria-hidden="true"></span>
    @endif
    <span class="min-w-0 flex-1">
        <span class="block break-words">{{ $slot }}@if ($statusLabel)<span class="sr-only">, {{ $statusLabel }}</span>@endif</span>
        @if ($description)
            <span class="block break-words text-xs font-normal text-fg-muted">{{ $description }}</span>
        @endif
    </span>
    @if ($statusLabel)
        <span class="flex-shrink-0 text-xs text-fg-muted" aria-hidden="true">{{ $statusLabel }}</span>
    @endif
    @if ($meta)
        <span class="flex-shrink-0 font-mono text-xs text-fg-muted">{{ $meta }}</span>
    @endif
    @if ($checked !== null && !$multiple)
        <iconify-icon icon="lucide:check" class="flex-shrink-0 text-base text-accent-fg {{ $checked ? '' : 'invisible' }}" aria-hidden="true"></iconify-icon>
    @endif
@if ($href && !$disabled)
    </a>
@else
    </button>
@endif
