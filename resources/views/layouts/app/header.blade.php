<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-svh bg-zinc-100 text-zinc-900 antialiased dark:bg-[#0a0a0a] dark:text-zinc-100">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-brand-red focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white"
        >
            {{ __('Skip to content') }}
        </a>

        <x-app.header :navigation="true" :breadcrumbs="false" />

        <flux:sidebar
            collapsible="mobile"
            sticky
            class="lg:hidden border-e border-zinc-200/80 bg-white dark:border-white/10 dark:bg-brand-black"
        >
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" :href="route('dashboard')" wire:navigate />
                <flux:sidebar.collapse :tooltip="__('Close navigation')" />
            </flux:sidebar.header>

            <flux:sidebar.nav class="flex-1" aria-label="{{ __('Main navigation') }}">
                @foreach (\App\Support\Navigation::groups() as $group)
                    <x-navigation.group :group="$group" />
                @endforeach
            </flux:sidebar.nav>
        </flux:sidebar>

        <flux:main inset class="bg-white dark:bg-[#151515]">
            <main id="main-content" tabindex="-1" class="mx-auto w-full max-w-[1600px] focus:outline-none">
                {{ $slot }}
            </main>
        </flux:main>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
