<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="border-b border-gray-100 bg-white dark:bg-gray-800 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex">
                <!-- Logo -->
                <div class="flex shrink-0 items-center">
                    <a href="{{ route('search.index') }}" wire:navigate>
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:-my-px sm:ms-10 sm:flex sm:gap-8">
                    <x-nav-link :href="route('search.index')" :active="request()->routeIs('search.*')" wire:navigate>
                        Поиск номеров
                    </x-nav-link>

                    <x-nav-link :href="route('bookings.mine')" :active="request()->routeIs('bookings.mine')" wire:navigate>
                        Личный кабинет
                    </x-nav-link>

                    @auth
                        @if (auth()->user()->hasRole('admin'))
                            <div class="flex items-center">
                                <x-dropdown align="left" width="48">
                                    <x-slot name="trigger">
                                        <button type="button" class="
                                            inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium leading-5 transition-colors
                                            focus:outline-none border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-600
                                            focus:border-gray-300 focus:text-gray-600 dark:text-gray-400 dark:hover:border-gray-500
                                            dark:hover:text-gray-300
                                        " :aria-expanded="open.toString()" aria-controls="admin-navigation" @keydown.escape="open = false">
                                            Админ панель
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <div id="admin-navigation">
                                            <x-dropdown-link :href="route('bookings.index')" wire:navigate>Бронирования</x-dropdown-link>
                                            <x-dropdown-link :href="route('payments.index')" wire:navigate>Платежи</x-dropdown-link>
                                            <x-dropdown-link :href="route('analytics.index')" wire:navigate>Аналитика</x-dropdown-link>
                                            <x-dropdown-link :href="route('adminServices.index')" wire:navigate>Услуги</x-dropdown-link>
                                            <x-dropdown-link :href="route('rooms.index')" wire:navigate>Комнаты</x-dropdown-link>
                                            <x-dropdown-link :href="route('roomTypes.index')" wire:navigate>Типы комнат</x-dropdown-link>
                                            <x-dropdown-link :href="route('users.index')" wire:navigate>Пользователи</x-dropdown-link>
                                        </div>
                                    </x-slot>
                                </x-dropdown>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:ms-6 sm:flex sm:items-center">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="
                                inline-flex items-center rounded-md border border-transparent bg-white dark:bg-gray-800 px-3 py-2
                                text-sm font-medium leading-4 text-gray-500 dark:text-gray-400 transition-colors hover:text-gray-600
                                dark:hover:text-gray-300 focus-visible:outline focus-visible:outline-2
                                focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                            ">
                                <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>

                                <div class="ms-1">
                                    <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile')" wire:navigate>
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <button wire:click="logout" class="w-full text-start">
                                <x-dropdown-link>
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </button>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-4">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100">
                            Войти
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                                Регистрация
                            </a>
                        @endif
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="
                    inline-flex items-center justify-center rounded-md p-2 text-gray-500 dark:text-gray-400
                    transition-colors hover:bg-gray-100 hover:text-gray-600 focus-visible:bg-gray-100
                    dark:hover:bg-gray-700 dark:hover:text-gray-300 dark:focus-visible:bg-gray-700 focus-visible:outline
                    focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                ">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div x-show="open" x-cloak class="sm:!hidden">
        <div class="space-y-1 pb-3 pt-2">
            <x-responsive-nav-link :href="route('search.index')" :active="request()->routeIs('search.*')" wire:navigate>
                Поиск номеров
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('bookings.mine')" :active="request()->routeIs('bookings.mine')" wire:navigate>
                Личный кабинет
            </x-responsive-nav-link>

            @auth
                @if (auth()->user()->hasRole('admin'))
                    <details class="[&_summary]:cursor-pointer [&>a]:ps-6">
                        <summary class="
                            block w-full border-l-4 py-2 ps-3 pe-4 text-start text-base font-medium transition-colors
                            focus:outline-none border-transparent text-gray-600 hover:border-gray-300 hover:bg-gray-100
                            hover:text-gray-800 focus:border-gray-300 focus:bg-gray-100 dark:text-gray-400
                            dark:hover:border-gray-500 dark:hover:bg-gray-700 dark:hover:text-gray-200 dark:focus:bg-gray-700
                        ">Админ панель</summary>
                        <x-responsive-nav-link :href="route('bookings.index')" :active="request()->routeIs('bookings.index', 'bookings.show')" wire:navigate>Бронирования</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('payments.index')" :active="request()->routeIs('payments.*')" wire:navigate>Платежи</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('analytics.index')" :active="request()->routeIs('analytics.*')" wire:navigate>Аналитика</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('adminServices.index')" :active="request()->routeIs('adminServices.*')" wire:navigate>Услуги</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.*')" wire:navigate>Комнаты</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('roomTypes.index')" :active="request()->routeIs('roomTypes.*')" wire:navigate>Типы комнат</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" wire:navigate>Пользователи</x-responsive-nav-link>
                    </details>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        @auth
            <div class="border-t border-gray-300 pb-1 pt-4 dark:border-gray-500">
                <div class="px-4">
                    <div class="text-base font-medium text-gray-800 dark:text-gray-200" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                    <div class="text-sm font-medium text-gray-500">{{ auth()->user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile')" wire:navigate>
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <button wire:click="logout" class="w-full text-start">
                        <x-responsive-nav-link>
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </button>
                </div>
            </div>
        @else
            <div class="border-t border-gray-300 pb-1 pt-4 dark:border-gray-500">
                <div class="space-y-1">
                    <x-responsive-nav-link :href="route('login')" wire:navigate>
                        Войти
                    </x-responsive-nav-link>
                    @if (Route::has('register'))
                        <x-responsive-nav-link :href="route('register')" wire:navigate>
                            Регистрация
                        </x-responsive-nav-link>
                    @endif
                </div>
            </div>
        @endauth
    </div>
</nav>
