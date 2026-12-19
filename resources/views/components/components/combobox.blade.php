@props([
    'id',
    'label', // visible label; required so the field always has a name
    'name' => null, // form field name; with multiple, values post as name[]
    // [['value' => 'eu', 'label' => 'Europe', 'description' => null, 'group' => null, 'status' => null, 'statusLabel' => null, 'disabled' => false], …]
    'options' => [],
    'value' => null, // the selected value, or an array of them with multiple
    'multiple' => false,
    'placeholder' => 'Search…',
    'emptyLabel' => 'No matches',
    'loading' => false,
    'loadingLabel' => 'Loading…',
    'selectedLabel' => ':count selected', // multiple: shown in the field when not typing
    'hint' => null,
    'error' => null,
    'open' => false, // render it open, for documentation and visual tests only
])
@php
    // For a short, fixed list prefer <x-lifna::select>: native selects are the most robust choice on touch and with assistive tech.
    $selected = array_values(array_unique(array_map('strval', array_filter((array) $value, fn ($v) => $v !== null && $v !== ''))));
    if (!$multiple) $selected = array_slice($selected, 0, 1);
    // A value with no matching option still gets one, so what the field shows, what is selected and what posts never drift.
    $known = collect($options)->map(fn ($o) => (string) $o['value'])->all();
    foreach (array_diff($selected, $known) as $missing) $options[] = ['value' => $missing, 'label' => $missing];
    $byValue = collect($options)->keyBy(fn ($o) => (string) $o['value']);
    $chosen = collect($selected)->map(fn ($v) => $byValue[$v]['label'] ?? $v)->values();
    $groups = collect($options)->groupBy(fn ($o) => $o['group'] ?? '');
    $errors = array_values(array_filter((array) $error));
    $hintId = $hint ? "{$id}-hint" : null;
    $errorId = $errors ? "{$id}-error" : null;
    $summaryId = $multiple ? "{$id}-summary" : null;
    $describedBy = trim(implode(' ', array_filter([$summaryId, $hintId, $errorId])));
    $dots = ['success' => 'bg-success', 'warning' => 'bg-warning', 'danger' => 'bg-danger', 'running' => 'bg-accent', 'info' => 'bg-info', 'neutral' => 'bg-fg-subtle', 'pending' => 'border-[1.5px] border-fg-subtle'];
    $display = $multiple ? '' : ($chosen[0] ?? '');
    $multiPlaceholder = $multiple && $chosen->count() ? str_replace(':count', $chosen->count(), $selectedLabel) : $placeholder;
@endphp
{{-- WAI-ARIA combobox with a listbox popup: type to filter, arrows to move, Enter to choose, Escape to close. --}}
<div {{ $attributes->merge(['class' => 'relative']) }} data-lifna-combobox @if ($multiple) data-multiple @endif data-name="{{ $name }}" data-selected-label="{{ $selectedLabel }}" data-placeholder="{{ $placeholder }}">
    <x-lifna::label :for="$id . '-input'" :id="$id . '-label'">{{ $label }}</x-lifna::label>
    <div class="relative">
        <input type="text" id="{{ $id }}-input" role="combobox" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="{{ $id }}-listbox" aria-autocomplete="list" autocomplete="off" spellcheck="false"
            value="{{ $display }}" placeholder="{{ $multiPlaceholder }}"
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif @if ($errors) aria-invalid="true" @endif
            @class([
                'block h-10 w-full rounded-control border bg-surface pl-2.5 pr-9 text-base text-fg shadow-surface transition-colors placeholder:text-fg-subtle focus:outline-none sm:h-8 sm:text-sm',
                'border-line-control hover:border-fg-subtle focus:border-accent focus:ring-2 focus:ring-accent/25' => !$errors,
                'border-danger focus:border-danger focus:ring-2 focus:ring-danger/25' => $errors,
                'placeholder:text-fg' => $multiple && $chosen->count(),
            ])>
        <span class="pointer-events-none absolute inset-y-0 right-0 flex w-9 items-center justify-center text-fg-muted" aria-hidden="true">
            <iconify-icon icon="lucide:chevrons-up-down" class="text-sm"></iconify-icon>
        </span>
    </div>
    <ul id="{{ $id }}-listbox" role="listbox" aria-labelledby="{{ $id }}-label" @unless ($open) hidden @endunless @if ($multiple) aria-multiselectable="true" @endif @if ($loading) aria-busy="true" @endif data-align="start"
        class="absolute left-0 right-0 z-50 mt-1 max-h-[min(18rem,calc(100dvh-5rem))] overflow-y-auto overscroll-contain rounded-card border border-line bg-surface p-1 shadow-overlay data-[side=top]:bottom-full data-[side=top]:mb-1 data-[side=top]:mt-0">
        @if ($loading)
            <li role="presentation" class="flex items-center gap-2 px-2.5 py-2 text-sm text-fg-muted"><iconify-icon icon="lucide:loader-circle" class="text-base motion-safe:animate-spin" aria-hidden="true"></iconify-icon><span role="status">{{ $loadingLabel }}</span></li>
        @endif
        @foreach ($groups as $group => $items)
            @php $gid = $id . '-group-' . $loop->index; @endphp
            <li role="presentation" data-combobox-group class="[&+&]:mt-1 [&+&]:border-t [&+&]:border-line [&+&]:pt-1">
                @if ($group !== '')
                    <p id="{{ $gid }}" class="px-2.5 pb-1 pt-1 text-xs font-medium text-fg-muted">{{ $group }}</p>
                @endif
                <ul role="group" @if ($group !== '') aria-labelledby="{{ $gid }}" @else aria-label="{{ $label }}" @endif>
                    @foreach ($items as $o)
                        @php
                            $isSel = in_array((string) $o['value'], $selected, true);
                            $off = !empty($o['disabled']);
                            // A status always has a word, so it never relies on the dot's colour alone.
                            $o['statusLabel'] = $o['statusLabel'] ?? (!empty($o['status']) ? ucfirst($o['status']) : null);
                        @endphp
                        <li role="option" id="{{ $id }}-opt-{{ $loop->parent->index }}-{{ $loop->index }}"
                            data-value="{{ $o['value'] }}" data-label="{{ $o['label'] }}" aria-selected="{{ $isSel ? 'true' : 'false' }}" @if ($isSel) data-initial @endif @if ($off) aria-disabled="true" @endif
                            @class([
                                'group/opt flex min-h-9 cursor-default [&[hidden]]:hidden items-center gap-2.5 rounded-control px-2.5 py-1.5 text-sm [@media(pointer:coarse)]:min-h-11',
                                'text-fg data-[active]:bg-subtle hover:bg-subtle aria-selected:font-medium' => !$off,
                                'cursor-not-allowed text-fg-subtle' => $off,
                                'data-[active]:outline data-[active]:outline-2 data-[active]:-outline-offset-2 data-[active]:outline-accent forced-colors:data-[active]:outline-[Highlight]',
                            ])>
                            @if ($multiple)
                                <span class="flex h-4 w-4 flex-shrink-0 items-center justify-center rounded-[4px] border border-line-control bg-surface text-transparent group-aria-selected/opt:border-accent-solid group-aria-selected/opt:bg-accent-solid group-aria-selected/opt:text-accent-on" aria-hidden="true">
                                    <iconify-icon icon="lucide:check" class="text-xs"></iconify-icon>
                                </span>
                            @endif
                            @if (!empty($o['status']))
                                <span class="h-2 w-2 flex-shrink-0 rounded-full {{ $dots[$o['status']] ?? $dots['neutral'] }} forced-colors:bg-[CanvasText]" aria-hidden="true"></span>
                            @endif
                            <span class="min-w-0 flex-1">
                                <span class="block break-words">{{ $o['label'] }}@if (!empty($o['statusLabel']))<span class="sr-only">, {{ $o['statusLabel'] }}</span>@endif</span>
                                @if (!empty($o['description']))
                                    <span class="block break-words text-xs font-normal text-fg-muted">{{ $o['description'] }}</span>
                                @endif
                            </span>
                            @if (!empty($o['statusLabel']))
                                <span class="flex-shrink-0 text-xs text-fg-muted" aria-hidden="true">{{ $o['statusLabel'] }}</span>
                            @endif
                            @unless ($multiple)
                                <iconify-icon icon="lucide:check" class="invisible flex-shrink-0 text-base text-accent-fg group-aria-selected/opt:visible" aria-hidden="true"></iconify-icon>
                            @endunless
                        </li>
                    @endforeach
                </ul>
            </li>
        @endforeach
        <li role="presentation" data-combobox-empty @if (count($options) || $loading) hidden @endif class="px-2.5 py-2 text-sm text-fg-muted">{{ $emptyLabel }}</li>
    </ul>
    @if ($multiple)
        <p id="{{ $summaryId }}" class="mt-1.5 text-xs text-fg-muted" data-combobox-summary>{{ $chosen->count() ? $chosen->implode(', ') : '' }}</p>
    @endif
    <span data-combobox-values hidden>
        @if ($name)
            @foreach ($selected as $v)
                <input type="hidden" name="{{ $multiple ? $name . '[]' : $name }}" value="{{ $v }}">
            @endforeach
        @endif
    </span>
    @if ($hint)
        <p id="{{ $hintId }}" class="mt-1.5 text-xs text-fg-muted">{{ $hint }}</p>
    @endif
    @if ($errors)
        <x-lifna::field-error :id="$errorId" :messages="$errors" />
    @endif
</div>
<x-lifna::behaviours />
