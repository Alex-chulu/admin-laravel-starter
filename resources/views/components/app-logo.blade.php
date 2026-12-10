@props([
    'sidebar' => false,
    'name' => null,
])

@php
    $brandName = $name ?? config('branding.name');
    $logo = config('branding.logo');
    $logoDark = config('branding.logo_dark');
@endphp

@if ($sidebar)
    <flux:sidebar.brand :name="$brandName" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center overflow-hidden rounded-lg">
            @if ($logo)
                <img src="{{ $logo }}" alt="" class="size-8 dark:hidden" />
                <img src="{{ $logoDark ?? $logo }}" alt="" class="hidden size-8 dark:block" />
            @else
                <x-app-logo-icon class="size-8" />
            @endif
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand :name="$brandName" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center overflow-hidden rounded-lg">
            @if ($logo)
                <img src="{{ $logo }}" alt="" class="size-8 dark:hidden" />
                <img src="{{ $logoDark ?? $logo }}" alt="" class="hidden size-8 dark:block" />
            @else
                <x-app-logo-icon class="size-8" />
            @endif
        </x-slot>
    </flux:brand>
@endif
