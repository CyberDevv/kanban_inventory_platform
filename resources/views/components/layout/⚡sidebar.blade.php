<?php

use Livewire\Component;

new class extends Component {
    public array $menuItems = [];

    public function mount()
    {
        $this->menuItems = [
            [
                'label' => 'Dashboard',
                'icon' => 'home',
                'route' => route('home'),
                'active' => request()->routeIs('home'),
            ],
            [
                'label' => 'Inventory',
                'icon' => 'archive-box',
                'route' => '/inventory',
                'active' => request()->routeIs('inventory*'),
            ],
            [
                'label' => 'Reports',
                'icon' => 'chart-bar',
                'route' => '/reports',
                'active' => request()->routeIs('reports*'),
            ],
            [
                'label' => 'Suppliers',
                'icon' => 'truck',
                'route' => '/suppliers',
                'active' => request()->routeIs('suppliers*'),
            ],
            [
                'label' => 'Orders',
                'icon' => 'clipboard-document-list',
                'route' => '/orders',
                'active' => request()->routeIs('orders*'),
            ],
            [
                'label' => 'Manage Store',
                'icon' => 'building-office-2',
                'route' => '/manage-store',
                'active' => request()->routeIs('manage-store*'),
            ],
        ];
    }
};
?>

<>
    <flux:sidebar sticky collapsible="mobile" class="bg-white">
        <flux:sidebar.header>
            <x-svg.app-logo-icon-side-label :sidebar="true" href="/" wire:navigate class="h-12" />
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.group class="grid mt-10">
                @foreach ($menuItems as $item)
                    <flux:sidebar.item :icon="$item['icon']" :href="$item['route']" :current="$item['active']"
                        class="h-auto py-4" wire:navigate>
                        {{ $item['label'] }}
                    </flux:sidebar.item>
                @endforeach
            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:spacer />

        {{-- <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" /> --}}
    </flux:sidebar>
</>