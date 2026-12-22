@props([
    'for' => 'lifna-command', // id of the command palette
    'label' => 'Search or jump to…',
    'variant' => 'field', // field: looks like a search box | icon: a square button for tight headers
])
{{-- Opens the command palette; ⌘K or Ctrl+K does the same from anywhere. --}}
@if ($variant === 'field')
    <x-lifna::field-trigger :muted="true" data-lifna-open="{{ $for }}" aria-haspopup="dialog" aria-expanded="false" aria-keyshortcuts="Control+K Meta+K" {{ $attributes }}>
        <x-slot:leading><iconify-icon icon="lucide:search" class="text-base"></iconify-icon></x-slot:leading>
        {{ $label }}
        <x-slot:trailing><x-lifna::kbd>⌘K</x-lifna::kbd></x-slot:trailing>
    </x-lifna::field-trigger>
@else
    <button type="button" data-lifna-open="{{ $for }}" aria-haspopup="dialog" aria-expanded="false" aria-keyshortcuts="Control+K Meta+K" aria-label="{{ rtrim($label, '…') }}"
        {{ $attributes->class('flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-control text-fg-muted transition-colors hover:bg-subtle hover:text-fg lg:h-8 lg:w-8') }}>
        <iconify-icon icon="lucide:search" class="flex-shrink-0 text-base" aria-hidden="true"></iconify-icon>
    </button>
@endif
<x-lifna::behaviours />
