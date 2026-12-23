@props([
    'state' => null, // address of the count; leave out when nobody is signed in, which clears the number on the icon
    'devices' => null, // POST registers this browser, DELETE removes it
    'test' => null,
    'worker' => '/service-worker.js',
    'publicKey' => null, // VAPID public key
    'registered' => false, // this browser is one of the person's devices
    'every' => null, // seconds between checks while the app is open and in view; none by default
])
{{-- What js/notifications.js needs to know, once per page. Data, not code, so it runs nothing. --}}
<script type="application/json" data-lifna-notifications @if (\Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" @endif>
{!! json_encode($state ? ['state' => $state, 'devices' => $devices, 'test' => $test, 'worker' => $worker, 'key' => $publicKey, 'registered' => (bool) $registered, 'every' => $every, 'token' => csrf_token()] : new stdClass, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) !!}
</script>
