@props([
    'devices', // [['name', 'detail', 'current', 'icon', 'action' (address that removes it)]]
    'removeLabel' => 'Remove :name',
])
{{-- Devices a person has registered, each with its own Remove. The app decides what counts as a device. --}}
<ul {{ $attributes->class('divide-y divide-line') }}>
    @foreach ($devices as $device)
        <li class="flex items-center gap-3 py-2 first:pt-0 last:pb-0">
            <iconify-icon icon="{{ $device['icon'] ?? 'lucide:monitor' }}" class="text-lg text-fg-muted" aria-hidden="true"></iconify-icon>
            <span class="min-w-0 flex-1">
                <span class="block truncate text-sm font-medium text-fg">{{ $device['name'] }}</span>
                <span class="block text-xs text-fg-muted">{{ implode(' · ', array_filter([($device['current'] ?? false) ? 'This device' : null, $device['detail'] ?? null])) }}</span>
            </span>
            <form method="POST" action="{{ $device['action'] }}">
                @csrf
                @method('DELETE')
                <x-lifna::button size="sm" variant="ghost" icon="lucide:x" :label="str_replace(':name', $device['name'], $removeLabel)" />
            </form>
        </li>
    @endforeach
</ul>
