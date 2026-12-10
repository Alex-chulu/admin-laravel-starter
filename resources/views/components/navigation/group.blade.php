@props([
    'group',
])

@php
    $items = $group['items'] ?? [];
    $heading = $group['heading'] ?? null;
    $expandable = (bool) ($group['expandable'] ?? false);
    $expanded = (bool) ($group['expanded'] ?? true) || \App\Support\Navigation::isActiveGroup($group);
@endphp

@if ($expandable && $heading)
    <flux:sidebar.group
        :heading="__($heading)"
        :icon="$group['icon'] ?? null"
        :expanded="$expanded"
        expandable
        class="grid"
    >
        @foreach ($items as $item)
            <x-navigation.item :item="$item" />
        @endforeach
    </flux:sidebar.group>
@elseif ($heading)
    <flux:sidebar.group :heading="__($heading)" class="grid">
        @foreach ($items as $item)
            <x-navigation.item :item="$item" />
        @endforeach
    </flux:sidebar.group>
@else
    {{-- Heading-less groups sit directly in the nav so they survive collapsed icon-only mode. --}}
    @foreach ($items as $item)
        <x-navigation.item :item="$item" />
    @endforeach
@endif
