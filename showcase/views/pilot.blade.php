{{-- Pilot keeps a persistent task list beside the work; same visual language as Cloud, its own layout. --}}
<div class="flex min-h-screen flex-col xl:flex-row">
    <section aria-labelledby="pilot-tasks-title" class="hidden w-72 flex-shrink-0 flex-col border-r border-line bg-canvas lg:flex">
        <div class="flex h-14 items-center justify-between gap-2 border-b border-line px-3">
            <h2 id="pilot-tasks-title" class="flex items-center gap-2 text-sm font-semibold text-fg"><x-lifna-brand::logo product="pilot" size="sm" /></h2>
            <x-lifna::button size="sm" icon="lucide:plus" type="button">New task</x-lifna::button>
        </div>
        <div class="p-3"><x-lifna::search-input label="Search tasks" shortcut="/" /></div>
        <div class="flex-1 space-y-3 overflow-y-auto px-2 pb-4">
            <x-lifna::task-group title="Needs you" count="2">
                <x-lifna::task-item href="#pilot" title="Fix checkout rounding on discounted totals" status="review" meta="PIL-482 · acme-storefront" time="4m" :active="true" />
                <x-lifna::task-item href="#pilot" title="Upgrade Drupal core to 11.1 and replace the deprecated Solr legacy module across all three environments" status="warning" state="Question for you" meta="PIL-479" time="1h" :unread="true" />
            </x-lifna::task-group>
            <x-lifna::task-group title="Working" count="2">
                <x-lifna::task-item href="#pilot" title="Add search facets for materials" status="running" meta="PIL-490 · step 3 of 5" time="12m" />
                <x-lifna::task-item href="#pilot" title="Write release notes for 2027.1" status="pending" meta="PIL-491" />
            </x-lifna::task-group>
            <x-lifna::task-group title="Done this week" count="9" :open="false">
                <x-lifna::task-item href="#pilot" title="Rotate the Stripe webhook secret" status="success" meta="PIL-470" time="Mon" />
            </x-lifna::task-group>
        </div>
    </section>

    <div class="min-w-0 flex-1">
        <div class="mx-auto max-w-3xl px-4 py-6 md:px-8 md:py-8">
            <x-lifna::page-header title="Fix checkout rounding on discounted totals" :breadcrumbs="[['label' => 'Pilot', 'url' => '#pilot'], ['label' => 'acme-storefront', 'url' => '#pilot'], ['label' => 'PIL-482']]">
                <x-slot:meta>
                    <x-lifna::badge tone="info">Needs review</x-lifna::badge>
                    <span class="font-mono text-xs">pilot/pil-482-checkout-rounding</span>
                    <x-lifna::link href="#pilot" :subtle="true" class="text-xs">Jira PIL-482</x-lifna::link>
                </x-slot:meta>
            </x-lifna::page-header>

            <h2 class="sr-only">Conversation</h2>
            <div class="space-y-6">
                <x-lifna::message author="Ada Okafor" time="10:42">
                    <p>Discounted baskets are a penny out at checkout when a percentage voucher meets a fixed shipping discount. Can you find out why and fix it?</p>
                </x-lifna::message>

                <x-lifna::message author="Lifna Pilot" role="assistant" time="10:44">
                    <x-slot:avatar><x-lifna-brand::product-icon product="pilot" size="lg" /></x-slot:avatar>
                    <p>Found it. <code class="rounded bg-subtle px-1 font-mono text-[0.8125rem]">OrderTotal::apply()</code> rounds each adjustment before summing, so two half-pennies become a whole one. Here's the plan:</p>
                    <div class="rounded-card border border-line bg-surface p-4">
                        <x-lifna::timeline label="Implementation plan">
                            <x-lifna::timeline-item title="Reproduce with a failing test" status="done" time="10:45" />
                            <x-lifna::timeline-item title="Round once, after summing adjustments" status="done" time="10:51">Changes <code class="font-mono text-xs">src/Order/OrderTotal.php</code> only.</x-lifna::timeline-item>
                            <x-lifna::timeline-item title="Run the checkout test suite" status="done" time="10:58">412 tests passed in 1m 54s.</x-lifna::timeline-item>
                            <x-lifna::timeline-item title="Open a pull request for review" status="current" />
                            <x-lifna::timeline-item title="Deploy to staging after approval" status="pending" :last="true" />
                        </x-lifna::timeline>
                    </div>
                    <x-lifna::code-block filename="src/Order/OrderTotal.php">-        $total += round($adjustment->amount(), 2);
+        $total += $adjustment->amount();
     }
-    return $total;
+    return round($total, 2, PHP_ROUND_HALF_EVEN);</x-lifna::code-block>
                </x-lifna::message>

                <x-lifna::approval-panel title="Open the pull request and deploy to staging" subject="a3f9e21" subjectLabel="For revision" description="New commits will need a fresh approval." status="pending">
                    1 file changed, 3 additions, 2 deletions. Tests passed. Nothing goes to production without a separate approval.
                    <x-slot:actions>
                        <x-lifna::button icon="lucide:check" type="button">Approve</x-lifna::button>
                        <x-lifna::button variant="secondary" icon="lucide:message-square" type="button">Request changes</x-lifna::button>
                        <x-lifna::button variant="ghost" type="button" class="sm:ml-auto">View diff</x-lifna::button>
                    </x-slot:actions>
                </x-lifna::approval-panel>

                <x-lifna::approval-panel title="Deploy PIL-470 to production" subject="e0d2c19" subjectLabel="For revision" description="New commits arrived after it was approved, so it needs a fresh look." status="stale" by="approved by Sam Reyes yesterday" />

                <form class="bottom-0 [@media(min-height:40em)]:sticky -mx-4 border-t border-line bg-canvas px-4 py-3 md:mx-0 md:rounded-card md:border md:bg-surface md:shadow-surface focus-within:ring-2 focus-within:ring-accent" aria-label="Reply to Pilot">
                    <label for="reply" class="sr-only">Message Pilot</label>
                    <x-lifna::textarea id="reply" rows="2" placeholder="Reply, or ask for a change…" class="border-0 !shadow-none focus:!ring-0" />
                    <div class="mt-2 flex items-center justify-between">
                        <x-lifna::button variant="ghost" size="sm" icon="lucide:paperclip" label="Attach a file" type="button" />
                        <x-lifna::button size="sm" icon="lucide:send" type="button">Send</x-lifna::button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-lifna::side-panel title="Task details" class="border-t xl:w-80 xl:border-l xl:border-t-0">
        <dl class="space-y-3 text-sm">
            <div><dt class="text-xs text-fg-muted">Project</dt><dd class="text-fg">acme-storefront-eu-replatform</dd></div>
            <div><dt class="text-xs text-fg-muted">Source</dt><dd class="text-fg">Jira <span class="font-mono">PIL-482</span></dd></div>
            <div><dt class="text-xs text-fg-muted">Workspace</dt><dd class="font-mono text-xs text-fg">ws-7f3a · isolated, no production access</dd></div>
            <div><dt class="text-xs text-fg-muted">AI spend</dt><dd class="font-mono tabular-nums text-fg">$0.42 <span class="text-fg-muted">of $5.00 task limit</span></dd></div>
        </dl>
        <x-lifna::progress label="Task budget used" :value="42" :max="500" class="mt-4" :showValue="true" />
        <x-lifna::progress label="Running checkout tests" class="mt-4" tone="accent" />
    </x-lifna::side-panel>
</div>
