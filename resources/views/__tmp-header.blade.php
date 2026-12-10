<x-layouts::app.header :title="__('Header layout')">
    <div class="mx-auto w-full max-w-[1600px] px-4 py-8 sm:px-6 lg:px-8">
        <x-app.page-header
            :title="__('Header layout')"
            :description="__('The alternative shell renders the same navigation in a top header instead of a sidebar.')"
        >
            <x-slot:actions>
                <flux:button variant="primary" icon="cog-6-tooth" :href="route('profile.edit')">
                    {{ __('Account settings') }}
                </flux:button>
            </x-slot:actions>
        </x-app.page-header>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <flux:card>
                <flux:heading size="lg" class="font-semibold">{{ __('Sidebar layout') }}</flux:heading>
                <flux:subheading>{{ __('The default administration shell.') }}</flux:subheading>
            </flux:card>

            <flux:card>
                <flux:heading size="lg" class="font-semibold">{{ __('Header layout') }}</flux:heading>
                <flux:subheading>{{ __('The same configuration, navigation and header components.') }}</flux:subheading>
            </flux:card>
        </div>
    </div>
</x-layouts::app.header>
