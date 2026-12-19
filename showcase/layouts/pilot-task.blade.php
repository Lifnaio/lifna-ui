{{-- Shared task view for both Pilot alternatives: only the navigation around it changes. --}}
<div class="mx-auto max-w-3xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="Fix checkout rounding on discounted totals" :breadcrumbs="[
        ['label' => 'acme-storefront', 'url' => '#' . $demo],
        ['label' => 'Tasks', 'url' => '#' . $demo],
        ['label' => 'PIL-482'],
    ]">
        <x-slot:meta>
            <x-lifna::badge tone="info">Needs review</x-lifna::badge>
            <span class="break-all font-mono text-xs">pilot/pil-482-checkout-rounding</span>
            <x-lifna::link href="#{{ $demo }}" :subtle="true" class="text-xs">Jira PIL-482</x-lifna::link>
        </x-slot:meta>
        @isset($tasksToggle)
            <x-slot:actions><x-lifna::nav-toggle :for="$tasksToggle">All tasks</x-lifna::nav-toggle></x-slot:actions>
        @endisset
    </x-lifna::page-header>

    <x-lifna::tabs label="Task sections" class="mb-6">
        <x-lifna::tab href="#{{ $demo }}" :active="true">Conversation</x-lifna::tab>
        <x-lifna::tab href="#{{ $demo }}">Plan</x-lifna::tab>
        <x-lifna::tab href="#{{ $demo }}" count="1" countLabel="1 file changed">Changes</x-lifna::tab>
        <x-lifna::tab href="#{{ $demo }}">Checks</x-lifna::tab>
    </x-lifna::tabs>

    <h2 class="sr-only">Conversation</h2>
    <div class="space-y-6">
        <x-lifna::message author="Ada Okafor" time="10:42">
            <p>Discounted baskets are a penny out at checkout when a percentage voucher meets a fixed shipping discount. Can you find out why and fix it?</p>
        </x-lifna::message>
        <x-lifna::message author="Lifna Pilot" role="assistant" time="10:58">
            <x-slot:avatar><x-lifna-brand::product-icon product="pilot" size="lg" /></x-slot:avatar>
            <p>Found it: each adjustment was rounded before summing. I now round once, after the sum. 412 checkout tests pass.</p>
            <x-lifna::code-block filename="src/Order/OrderTotal.php">-        $total += round($adjustment->amount(), 2);
+        $total += $adjustment->amount();
     }
-    return $total;
+    return round($total, 2, PHP_ROUND_HALF_EVEN);</x-lifna::code-block>
        </x-lifna::message>
        <x-lifna::approval-panel title="Open the pull request" subject="a3f9e21" subjectLabel="For revision" description="New commits will need a fresh approval." status="pending">
            1 file changed, 3 additions, 2 deletions. Nothing goes to production without a separate approval.
            <x-slot:actions>
                <x-lifna::button icon="lucide:check" type="button">Approve</x-lifna::button>
                <x-lifna::button variant="secondary" icon="lucide:message-square" type="button">Request changes</x-lifna::button>
            </x-slot:actions>
        </x-lifna::approval-panel>
    </div>
</div>
