@props([
    'id' => 'lifna-command',
    // [['label' => 'Invite a teammate', 'href' => '/…', 'group' => 'Actions', 'icon' => 'lucide:user-plus', 'hint' => 'Settings', 'shortcut' => 'I'], …]
    // Without href an item is a button that dispatches lifna:command with detail.action = its 'action'. Choosing any item
    // closes the palette unless it sets 'keepOpen' => true.
    'items' => [],
    'placeholder' => 'Search or jump to…',
    'label' => 'Command palette',
    'shortcut' => true, // ⌘K / Ctrl+K opens it; false when the app owns that shortcut
    'resultLabel' => ':count result', // :count is replaced; the plural form is used for anything but 1
    'resultsLabel' => ':count results',
    'moveHint' => 'to move',
    'openHint' => 'to open',
    'emptyLabel' => 'No matches.',
    'listLabel' => 'Results',
])
@php $groups = collect($items)->groupBy(fn ($i) => $i['group'] ?? 'Results'); @endphp
{{-- ⌘K or Ctrl+K toggles it anywhere unless shortcut is false or the app handled the key first; arrows move, Enter opens, Escape closes. --}}
<dialog id="{{ $id }}" data-lifna-dialog data-lifna-command @if ($shortcut) data-lifna-shortcut @endif aria-label="{{ $label }}"
    class="mx-auto mb-auto mt-[12vh] max-h-[70dvh] w-[calc(100%-2rem)] max-w-xl overflow-hidden rounded-card border border-line bg-surface p-0 text-fg shadow-overlay backdrop:bg-black/40 open:flex open:flex-col dark:backdrop:bg-black/60">
    <div class="flex items-center gap-2 border-b border-line px-3">
        <iconify-icon icon="lucide:search" class="text-base text-fg-subtle" aria-hidden="true"></iconify-icon>
        <input type="text" role="combobox" aria-expanded="true" aria-controls="{{ $id }}-list" aria-autocomplete="list" autocomplete="off" spellcheck="false"
            aria-label="{{ $placeholder }}" placeholder="{{ $placeholder }}" data-lifna-initial-focus
            class="h-12 flex-1 border-0 bg-transparent px-0 text-base text-fg placeholder:text-fg-subtle focus:outline-none focus:ring-0">
        <x-lifna::kbd>Esc</x-lifna::kbd>
    </div>
    <div id="{{ $id }}-list" role="listbox" aria-label="{{ $listLabel }}" class="min-h-0 flex-1 overflow-y-auto p-1.5">
        @foreach ($groups as $group => $groupItems)
            <div role="group" aria-labelledby="{{ $id }}-g{{ $loop->index }}" data-command-group>
                <p id="{{ $id }}-g{{ $loop->index }}" class="px-2.5 pb-1 pt-2 text-xs font-medium text-fg-muted">{{ $group }}</p>
                @foreach ($groupItems as $item)
                    @php
                        $tag = isset($item['href']) ? 'a' : 'button';
                        $optionId = $id . '-o' . $loop->parent->index . '-' . $loop->index;
                    @endphp
                    <{{ $tag }} @if ($tag === 'a') href="{{ $item['href'] }}" @else type="button" data-command-action="{{ $item['action'] ?? '' }}" @endif
                        role="option" id="{{ $optionId }}" aria-selected="false" tabindex="-1" @if (!empty($item['keepOpen'])) data-keep-open @endif
                        class="flex min-h-9 w-full items-center gap-2.5 rounded-control px-2.5 py-1.5 text-left text-sm text-fg hover:bg-subtle aria-selected:bg-subtle [@media(pointer:coarse)]:min-h-11">
                        <iconify-icon icon="{{ $item['icon'] ?? 'lucide:arrow-right' }}" class="flex-shrink-0 text-base text-fg-muted" aria-hidden="true"></iconify-icon>
                        <span class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                        @if (!empty($item['hint']))
                            <span class="hidden truncate font-mono text-xs text-fg-subtle sm:inline">{{ $item['hint'] }}</span>
                        @endif
                        @if (!empty($item['shortcut']))
                            <x-lifna::kbd>{{ $item['shortcut'] }}</x-lifna::kbd>
                        @endif
                    </{{ $tag }}>
                @endforeach
            </div>
        @endforeach
        <p data-command-empty hidden class="px-3 py-8 text-center text-sm text-fg-muted">{{ $emptyLabel }}</p>
    </div>
    <div class="flex items-center justify-between gap-3 border-t border-line bg-subtle/60 px-3 py-2 text-xs text-fg-muted">
        <span class="flex items-center gap-1.5"><x-lifna::kbd>↑</x-lifna::kbd><x-lifna::kbd>↓</x-lifna::kbd> {{ $moveHint }} <x-lifna::kbd>↵</x-lifna::kbd> {{ $openHint }}</span>
        <span data-command-count role="status" data-one="{{ $resultLabel }}" data-many="{{ $resultsLabel }}">{{ str_replace(':count', count($items), count($items) === 1 ? $resultLabel : $resultsLabel) }}</span>
    </div>
</dialog>
<x-lifna::behaviours />
