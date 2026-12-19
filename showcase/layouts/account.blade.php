<x-lifna::dropdown :id="$id" align="right">
    <x-slot:trigger>
        <button type="button" id="{{ $id }}-button" data-lifna-menu-button aria-haspopup="menu" aria-expanded="false" aria-controls="{{ $id }}-menu"
            class="flex h-10 w-10 items-center justify-center rounded-full lg:h-8 lg:w-8">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-subtle text-2xs font-semibold text-fg-muted ring-1 ring-line" aria-hidden="true">AO</span>
            <span class="sr-only">Ada Okafor, account menu</span>
        </button>
    </x-slot:trigger>
    <x-lifna::dropdown-item href="#{{ $demo }}" icon="lucide:user">Profile</x-lifna::dropdown-item>
    <x-lifna::dropdown-item href="#demo-settings-hybrid" icon="lucide:settings">Settings</x-lifna::dropdown-item>
    <x-lifna::dropdown-item href="#{{ $demo }}" icon="lucide:book-open">Documentation</x-lifna::dropdown-item>
    <x-lifna::dropdown-separator />
    <x-lifna::dropdown-item icon="lucide:log-out">Sign out</x-lifna::dropdown-item>
</x-lifna::dropdown>
