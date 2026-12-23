@props([
    'app', // the product's name, for example Lifna Pilot
    'device' => null, // what this browser is called in the list of devices, when it is registered
    'registered' => false,
])
{{--
    Push notifications on this device: turn them on, send a test, or see why they can't be turned on. Goes inside a
    settings-section. js/notifications.js shows the one state that is true here, and only a press ever asks the browser
    for permission. Every state is in the markup, so nothing is built in script.
--}}
<div {{ $attributes->class('divide-y divide-line') }} data-lifna-push @if ($registered) data-registered @endif
    data-dismissed="Notifications are still off. Press Turn on again and choose Allow."
    data-failed="That didn't work. Check your connection and try again.">
    <noscript><x-lifna::settings-row label="This device" description="Turning notifications on needs JavaScript." /></noscript>
    <div data-push-state="ready" hidden>
        <x-lifna::settings-row label="This device" description="Off. Your browser asks for permission when you turn it on.">
            <x-lifna::button type="button" size="sm" data-push-action="enable" aria-label="Turn on push notifications on this device">Turn on</x-lifna::button>
        </x-lifna::settings-row>
    </div>
    <div data-push-state="on" hidden>
        <x-lifna::settings-row label="This device" :description="$device">
            <x-lifna::badge tone="success" icon="lucide:check">On</x-lifna::badge>
        </x-lifna::settings-row>
        <div class="-mt-2 flex flex-wrap gap-2 px-4 pb-4 sm:px-5">
            <x-lifna::button type="button" size="sm" variant="secondary" icon="lucide:send" data-push-action="test">Send a test</x-lifna::button>
            <x-lifna::button type="button" size="sm" variant="ghost" data-push-action="disable">Turn off on this device</x-lifna::button>
        </div>
    </div>
    <div data-push-state="blocked" hidden>
        <x-lifna::settings-row label="This device" :description="'Notifications from '.$app.' are blocked. Allow them in your browser\'s or device\'s settings, then come back to this page.'">
            <x-lifna::badge tone="warning" icon="lucide:bell-off">Blocked</x-lifna::badge>
        </x-lifna::settings-row>
    </div>
    <div data-push-state="install" hidden>
        <x-lifna::settings-row stacked :label="'Add '.$app.' to your Home Screen first'" description="iPhone and iPad only send notifications to apps on the Home Screen. It needs iOS or iPadOS 16.4 or later.">
            <x-lifna::install-steps :app="$app" />
        </x-lifna::settings-row>
    </div>
    <div data-push-state="unsupported" hidden>
        <x-lifna::settings-row label="This device" description="This browser can't receive push notifications. Try an up-to-date Chrome, Edge, Firefox or Safari.">
            <x-lifna::badge>Not available</x-lifna::badge>
        </x-lifna::settings-row>
    </div>
    <p class="px-4 py-3 text-sm text-fg-muted data-[failed]:text-danger-fg sm:px-5" role="status" data-push-message hidden></p>
</div>
