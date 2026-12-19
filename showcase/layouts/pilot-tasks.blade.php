{{-- The task list both Pilot alternatives share: tickets grouped by what they need from you, then conversations. --}}
<x-lifna::task-group title="Needs you" count="2">
    <x-lifna::task-item href="#{{ $demo }}" title="Fix checkout rounding on discounted totals" status="review" meta="PIL-482" time="4m" :active="true" />
    <x-lifna::task-item href="#{{ $demo }}" title="Upgrade Drupal core to 11.1 and replace the deprecated Solr module" status="warning" state="Question for you" meta="PIL-479" time="1h" :unread="true" />
</x-lifna::task-group>
<x-lifna::task-group title="Working" count="2">
    <x-lifna::task-item href="#{{ $demo }}" title="Add search facets for materials" status="running" meta="PIL-490 · step 3 of 5" time="12m" />
    <x-lifna::task-item href="#{{ $demo }}" title="Write release notes for 2027.1" status="pending" meta="PIL-491" />
</x-lifna::task-group>
<x-lifna::task-group title="Conversations" count="2">
    <x-lifna::task-item href="#{{ $demo }}" title="Why is the staging cron slow?" status="neutral" state="Answered" meta="no ticket" time="2h" />
    <x-lifna::task-item href="#{{ $demo }}" title="Plan the move to Redis sessions" status="neutral" state="Draft plan" meta="no ticket" time="Tue" />
</x-lifna::task-group>
<x-lifna::task-group title="Done this week" count="9" :open="false">
    <x-lifna::task-item href="#{{ $demo }}" title="Rotate the Stripe webhook secret" status="success" meta="PIL-470" time="Mon" />
</x-lifna::task-group>
