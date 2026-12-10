@props([
    'title',
    'description' => null,
    'breadcrumbs' => null,
    'showBreadcrumbs' => true,
])

@php
    $explicitBreadcrumbs = $breadcrumbs !== null;
    $breadcrumbItems = $explicitBreadcrumbs ? $breadcrumbs : null;

    $actionSlot = $actions ?? null;
    $secondarySlot = $secondary ?? null;
    $tabsSlot = $tabs ?? null;

    $hasActions = $actionSlot !== null && $actionSlot->isNotEmpty();
    $hasSecondary = $secondarySlot !== null && $secondarySlot->isNotEmpty();
    $hasTabs = $tabsSlot !== null && $tabsSlot->isNotEmpty();

    $breadcrumbClasses = $explicitBreadcrumbs ? 'mb-1 flex' : 'mb-1 flex md:hidden';
@endphp

<header {{ $attributes->class('flex flex-col gap-4') }}>
    @if ($showBreadcrumbs)
        <x-app.breadcrumbs :items="$breadcrumbItems" class="{{ $breadcrumbClasses }}" />
    @endif

    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0 space-y-1">
            <flux:heading level="1" size="xl" class="font-bold leading-tight tracking-tight">
                {{ $title }}
            </flux:heading>

            @if (filled($description))
                <flux:subheading class="max-w-2xl text-sm">
                    {{ $description }}
                </flux:subheading>
            @endif
        </div>

        @if ($hasActions || $hasSecondary)
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                {{ $secondarySlot }}

                {{ $actionSlot }}
            </div>
        @endif
    </div>

    @if ($hasTabs)
        <div class="border-b border-zinc-200 dark:border-white/10">
            {{ $tabsSlot }}
        </div>
    @endif
</header>
