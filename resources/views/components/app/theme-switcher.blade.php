<flux:dropdown position="bottom" align="end">
    <flux:button variant="ghost" square aria-label="{{ __('Appearance') }}">
        <flux:icon.sun class="size-5 dark:hidden" />
        <flux:icon.moon class="hidden size-5 dark:block" />
    </flux:button>

    <flux:menu>
        <flux:menu.radio.group x-model="$flux.appearance">
            <flux:menu.radio value="light" icon:trailing="sun">{{ __('Light') }}</flux:menu.radio>
            <flux:menu.radio value="dark" icon:trailing="moon">{{ __('Dark') }}</flux:menu.radio>
            <flux:menu.radio value="system" icon:trailing="computer-desktop">{{ __('System') }}</flux:menu.radio>
        </flux:menu.radio.group>
    </flux:menu>
</flux:dropdown>
