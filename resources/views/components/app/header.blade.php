@props([
    'breadcrumbs' => true,
    'navigation' => false,
])

@php
    $breadcrumbItems = is_array($breadcrumbs) ? $breadcrumbs : null;
    $showBreadcrumbs = $breadcrumbs !== false;
@endphp

<flux:header sticky class="gap-2 border-b border-zinc-200/80 bg-white/90 backdrop-blur-sm dark:border-white/10 dark:bg-brand-black/95">
    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" :tooltip="__('Open navigation')" />

    @if ($navigation)
        <x-app-logo :href="route('dashboard')" wire:navigate class="lg:hidden" />

        <div class="hidden items-center gap-3 lg:flex">
            <x-app-logo :href="route('dashboard')" wire:navigate />

            <flux:navbar class="ms-2">
                @foreach (\App\Support\Navigation::primaryItems() as $item)
                    @php
                        $url = \App\Support\Navigation::url($item);
                        $external = (bool) ($item['external'] ?? false);
                    @endphp

                    @if ($url)
                        <flux:navbar.item
                            :href="$url"
                            :icon="$item['icon'] ?? null"
                            :current="$external ? false : \App\Support\Navigation::isActive($item)"
                            :target="$external ? '_blank' : null"
                            :rel="$external ? 'noopener noreferrer' : null"
                            wire:navigate
                        >
                            {{ __($item['label']) }}
                        </flux:navbar.item>
                    @endif
                @endforeach
            </flux:navbar>
        </div>
    @elseif ($showBreadcrumbs)
        <x-app.breadcrumbs :items="$breadcrumbItems" class="hidden min-w-0 md:flex" />
    @endif

    <flux:spacer />

    <div class="flex items-center gap-1">
        <button
            type="button"
            class="hidden h-9 items-center gap-2 rounded-lg border border-zinc-200 bg-white px-3 text-sm text-zinc-500 shadow-xs transition hover:bg-zinc-50 hover:text-zinc-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal dark:border-white/10 dark:bg-white/5 dark:text-zinc-400 dark:hover:bg-white/10 dark:hover:text-zinc-100 md:inline-flex"
            aria-label="{{ __('Search') }}"
        >
            <flux:icon.magnifying-glass class="size-4" />
            <span>{{ __('Search') }}</span>
            <kbd class="ms-6 rounded border border-zinc-200 bg-zinc-50 px-1.5 py-0.5 text-xs font-medium text-zinc-400 dark:border-white/10 dark:bg-white/5 dark:text-zinc-500">Ctrl K</kbd>
        </button>

        <flux:tooltip :content="__('Search')">
            <flux:button variant="ghost" square icon="magnifying-glass" class="md:hidden" aria-label="{{ __('Search') }}" />
        </flux:tooltip>

        <x-app.theme-switcher />

        <flux:tooltip :content="__('Notifications')">
            <button
                type="button"
                class="relative flex size-10 items-center justify-center rounded-lg text-zinc-500 transition hover:bg-zinc-100 hover:text-zinc-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal dark:text-zinc-400 dark:hover:bg-white/10 dark:hover:text-zinc-100"
                aria-label="{{ __('Notifications') }}"
            >
                <flux:icon.bell class="size-5" />
                <span class="absolute end-2.5 top-2.5 size-2 rounded-full bg-brand-red ring-2 ring-white dark:ring-brand-black"></span>
            </button>
        </flux:tooltip>

        <x-app.user-menu />
    </div>
</flux:header>
