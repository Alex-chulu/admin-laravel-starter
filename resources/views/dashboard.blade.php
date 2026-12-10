@php
    $metrics = [
        [
            'label' => __('Active users'),
            'value' => '1,248',
            'change' => '+12.4%',
            'trend' => 'up',
            'icon' => 'users',
            'tone' => 'teal',
        ],
        [
            'label' => __('Open sessions'),
            'value' => '86',
            'change' => '+4.1%',
            'trend' => 'up',
            'icon' => 'signal',
            'tone' => 'teal',
        ],
        [
            'label' => __('Pending invitations'),
            'value' => '12',
            'change' => '-3',
            'trend' => 'down',
            'icon' => 'clock',
            'tone' => 'amber',
        ],
        [
            'label' => __('System health'),
            'value' => '99.98%',
            'icon' => 'server-stack',
            'tone' => 'green',
        ],
    ];

    $activities = [
        ['initials' => 'AC', 'name' => 'Alex Chulu', 'activity' => __('Updated the account security policy'), 'type' => __('Security'), 'time' => __('10 min ago')],
        ['initials' => 'TM', 'name' => 'Thandi Moyo', 'activity' => __('Started a new administration session'), 'type' => __('Session'), 'time' => __('24 min ago')],
        ['initials' => 'KB', 'name' => 'Kelvin Banda', 'activity' => __('Changed the application appearance'), 'type' => __('Settings'), 'time' => __('1 hr ago')],
        ['initials' => 'NM', 'name' => 'Natasha Mwale', 'activity' => __('Updated profile information'), 'type' => __('Profile'), 'time' => __('3 hrs ago')],
    ];

    $systems = [
        ['label' => __('Application'), 'detail' => __('Web shell and routing')],
        ['label' => __('Database'), 'detail' => __('Primary connection')],
        ['label' => __('Queue worker'), 'detail' => __('Background processing')],
        ['label' => __('Storage'), 'detail' => __('Local filesystem')],
    ];
@endphp

<x-layouts::app :title="__('Dashboard')">
    <div class="space-y-6">
        <x-app.page-header
            :title="__('Dashboard')"
            :description="__('An overview of the administration foundation and the activity running through it.')"
        >
            <x-slot:secondary>
                <!-- <flux:button variant="ghost" icon="book-open-text" href="https://laravel.com/docs" target="_blank" rel="noopener noreferrer">
                    {{ __('Documentation') }}
                </flux:button> -->
            </x-slot:secondary>

            <x-slot:actions>
                <!-- <flux:button variant="primary" icon="cog-6-tooth" :href="route('profile.edit')" wire:navigate>
                    {{ __('Account settings') }}
                </flux:button> -->
            </x-slot:actions>
        </x-app.page-header>

        <section aria-label="{{ __('Key metrics') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($metrics as $metric)
                <flux:card class="relative overflow-hidden">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="text-[13px] font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">
                                {{ $metric['label'] }}
                            </div>

                            <div class="mt-2 text-3xl font-semibold leading-none tracking-tight tabular-nums text-zinc-900 dark:text-white">
                                {{ $metric['value'] }}
                            </div>
                        </div>

                        <span @class([
                            'flex size-10 shrink-0 items-center justify-center rounded-lg',
                            'bg-brand-teal/10 text-brand-teal' => $metric['tone'] === 'teal',
                            'bg-amber-500/10 text-amber-600 dark:text-amber-400' => $metric['tone'] === 'amber',
                            'bg-green-500/10 text-green-600 dark:text-green-400' => $metric['tone'] === 'green',
                        ])>
                            <flux:icon :icon="$metric['icon']" class="size-5" />
                        </span>
                    </div>

                    <div class="mt-4 flex items-center gap-2 text-xs">
                        @if (isset($metric['change']))
                            <span @class([
                                'inline-flex items-center gap-1 font-medium',
                                'text-brand-teal' => $metric['trend'] === 'up',
                                'text-amber-600 dark:text-amber-400' => $metric['trend'] === 'down',
                            ])>
                                <flux:icon :icon="$metric['trend'] === 'up' ? 'arrow-trending-up' : 'arrow-trending-down'" class="size-3.5" />
                                {{ $metric['change'] }}
                            </span>
                            <span class="text-zinc-500 dark:text-zinc-400">{{ __('vs last month') }}</span>
                        @else
                            <span class="inline-flex items-center gap-1.5 font-medium text-green-600 dark:text-green-400">
                                <span class="size-1.5 rounded-full bg-green-500"></span>
                                {{ __('All systems operational') }}
                            </span>
                        @endif
                    </div>
                </flux:card>
            @endforeach
        </section>

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">
            <flux:card class="min-w-0 xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <flux:heading size="lg" class="font-semibold">{{ __('Recent activity') }}</flux:heading>
                        <flux:subheading>{{ __('A sample of events across the administration shell.') }}</flux:subheading>
                    </div>

                    <flux:badge color="zinc" size="sm">{{ __('Last 7 days') }}</flux:badge>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-start text-[13px] font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">
                                <th scope="col" class="whitespace-nowrap pb-3 pe-4 text-start font-medium">{{ __('User') }}</th>
                                <th scope="col" class="whitespace-nowrap pb-3 pe-4 text-start font-medium">{{ __('Activity') }}</th>
                                <th scope="col" class="whitespace-nowrap pb-3 pe-4 text-start font-medium">{{ __('Type') }}</th>
                                <th scope="col" class="whitespace-nowrap pb-3 text-end font-medium">{{ __('When') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-white/10">
                            @foreach ($activities as $activity)
                                <tr>
                                    <td class="whitespace-nowrap py-3 pe-4">
                                        <div class="flex items-center gap-2.5">
                                            <flux:avatar size="xs" :initials="$activity['initials']" />
                                            <span class="text-sm font-medium text-zinc-800 dark:text-zinc-100">{{ $activity['name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="pe-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $activity['activity'] }}</td>
                                    <td class="whitespace-nowrap pe-4 py-3">
                                        <flux:badge color="zinc" size="sm">{{ $activity['type'] }}</flux:badge>
                                    </td>
                                    <td class="whitespace-nowrap py-3 text-end text-zinc-500 dark:text-zinc-400">{{ $activity['time'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </flux:card>

            <div class="space-y-6">
                <flux:card>
                    <div>
                        <flux:heading size="lg" class="font-semibold">{{ __('System status') }}</flux:heading>
                        <flux:subheading>{{ __('Current service availability.') }}</flux:subheading>
                    </div>

                    <ul class="mt-4 space-y-3" role="list">
                        @foreach ($systems as $system)
                            <li class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-zinc-800 dark:text-zinc-100">{{ $system['label'] }}</div>
                                    <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $system['detail'] }}</div>
                                </div>

                                <span class="inline-flex shrink-0 items-center gap-1.5 text-xs font-medium text-green-600 dark:text-green-400">
                                    <span class="size-1.5 rounded-full bg-green-500"></span>
                                    {{ __('Operational') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </flux:card>

                <flux:card>
                    <flux:heading size="lg" class="font-semibold">{{ __('Quick links') }}</flux:heading>

                    <div class="mt-3 -mx-2">
                        <a href="{{ route('profile.edit') }}" wire:navigate class="flex items-center justify-between gap-3 rounded-lg px-2 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal dark:text-zinc-200 dark:hover:bg-white/10">
                            <span class="flex items-center gap-2">
                                <flux:icon.user-circle class="size-4 text-zinc-400" />
                                {{ __('Profile settings') }}
                            </span>
                            <flux:icon.chevron-right class="size-4 text-zinc-400" />
                        </a>

                        <a href="{{ route('security.edit') }}" wire:navigate class="flex items-center justify-between gap-3 rounded-lg px-2 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal dark:text-zinc-200 dark:hover:bg-white/10">
                            <span class="flex items-center gap-2">
                                <flux:icon.shield-check class="size-4 text-zinc-400" />
                                {{ __('Account & security') }}
                            </span>
                            <flux:icon.chevron-right class="size-4 text-zinc-400" />
                        </a>

                        <a href="{{ route('appearance.edit') }}" wire:navigate class="flex items-center justify-between gap-3 rounded-lg px-2 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal dark:text-zinc-200 dark:hover:bg-white/10">
                            <span class="flex items-center gap-2">
                                <flux:icon.swatch class="size-4 text-zinc-400" />
                                {{ __('Appearance') }}
                            </span>
                            <flux:icon.chevron-right class="size-4 text-zinc-400" />
                        </a>
                    </div>
                </flux:card>
            </div>
        </div>
    </div>
</x-layouts::app>
