<flux:header class="bg-white py-4.5 ml-1">
    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

    <div class="border border-[#F0F1F3] rounded-sm flex items-center gap-2 px-4 py-2.5 md:min-w-100 w-150">
        <flux:icon.magnifying-glass class="text-[#858D9D] size-5" />
        <flux:input variant="filled" type="search" placeholder="{{ 'Search product, supplier, order' }}"
            input:class="p-0! bg-transparent! h-auto! text-[#67696b] placeholder:text-[#858D9D] text-base border-0 ring-0 focus:ring-0! focus:ring-offset-0! focus:outline-none!" />
    </div>

    <flux:spacer />

    <flux:dropdown position="top" align="end">
        <flux:profile :initials="auth()->user()->initials()" icon-trailing="chevron-down" circle />

        <flux:menu>
            <flux:menu.radio.group>
                <div class="p-0 text-sm font-normal">
                    <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                        <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" />

                        <div class="grid flex-1 text-start text-sm leading-tight">
                            <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                            <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                        </div>
                    </div>
                </div>
            </flux:menu.radio.group>

            <flux:menu.separator />

            <flux:menu.radio.group>
                <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                    {{ __('Settings') }}
                </flux:menu.item>
            </flux:menu.radio.group>

            <flux:menu.separator />

            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                    class="w-full cursor-pointer" data-test="logout-button">
                    {{ __('Log out') }}
                </flux:menu.item>
            </form>
        </flux:menu>
    </flux:dropdown>
</flux:header>