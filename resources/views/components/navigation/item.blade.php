@props([
    'item',
])

@php
    $url = \App\Support\Navigation::url($item);
    $active = \App\Support\Navigation::isActive($item);
    $external = (bool) ($item['external'] ?? false);
@endphp

@if ($url)
    <flux:sidebar.item
        :href="$url"
        :icon="$item['icon'] ?? null"
        :current="$active"
        :badge="$item['badge'] ?? null"
        :target="$external ? '_blank' : null"
        :rel="$external ? 'noopener noreferrer' : null"
    >
        {{ __($item['label']) }}
    </flux:sidebar.item>
@else
    <flux:sidebar.item
        as="div"
        :icon="$item['icon'] ?? null"
        class="cursor-default opacity-60"
        aria-disabled="true"
    >
        {{ __($item['label']) }}
    </flux:sidebar.item>
@endif
