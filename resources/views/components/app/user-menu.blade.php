@props([
    'variant' => 'header',
])

@php
    $user = auth()->user();
@endphp

@if ($user)
    <flux:dropdown position="bottom" :align="$variant === 'sidebar' ? 'start' : 'end'">
        @if ($variant === 'sidebar')
            <flux:sidebar.profile
                :name="$user->name"
                :initials="$user->initials()"
                icon:trailing="chevrons-up-down"
                data-test="sidebar-menu-button"
            />
        @else
            <button
                type="button"
                class="group flex items-center gap-2 rounded-lg p-1 text-start transition hover:bg-zinc-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal dark:hover:bg-white/10"
                aria-label="{{ __('Account menu') }}"
                data-test="sidebar-menu-button"
            >
                <flux:avatar :name="$user->name" :initials="$user->initials()" size="sm" />

                <span class="hidden min-w-0 flex-col xl:flex">
                    <span class="truncate text-sm font-medium leading-tight text-zinc-800 dark:text-zinc-100">{{ $user->name }}</span>
                    <span class="truncate text-xs leading-tight text-zinc-500 dark:text-zinc-400">{{ $user->email }}</span>
                </span>

                <flux:icon.chevron-down variant="micro" class="hidden size-4 text-zinc-400 sm:block" />
            </button>
        @endif

        <flux:menu class="min-w-64">
            <div class="flex items-center gap-3 px-2 py-2">
                <flux:avatar :name="$user->name" :initials="$user->initials()" size="md" />

                <div class="min-w-0">
                    <div class="truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $user->name }}</div>
                    <div class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $user->email }}</div>
                </div>
            </div>

            <flux:menu.group :heading="__('Account')">
                <flux:menu.item :href="route('profile.edit')" icon="user" wire:navigate>
                    {{ __('Profile settings') }}
                </flux:menu.item>

                <flux:menu.item :href="route('security.edit')" icon="shield-check" wire:navigate>
                    {{ __('Account & security') }}
                </flux:menu.item>

                <flux:menu.item :href="route('appearance.edit')" icon="swatch" wire:navigate>
                    {{ __('Appearance') }}
                </flux:menu.item>
            </flux:menu.group>

            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <flux:menu.item
                    as="button"
                    type="submit"
                    icon="arrow-right-start-on-rectangle"
                    class="w-full cursor-pointer"
                    data-test="logout-button"
                >
                    {{ __('Log out') }}
                </flux:menu.item>
            </form>
        </flux:menu>
    </flux:dropdown>
@endif
