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

<nav x-data="{ open: false }" class="site-nav">
    <!-- Primary Navigation Menu -->
    <div class="site-nav__container">
        <div class="site-nav__bar">
            <div class="site-nav__main">
                <!-- Logo -->
                <div class="site-nav__brand">
                    <a href="{{ route('search.index') }}" wire:navigate>
                        <x-application-logo class="site-nav__logo" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="site-nav__links">
                    <x-nav-link :href="route('search.index')" :active="request()->routeIs('search.*')" wire:navigate>
                        Поиск номеров
                    </x-nav-link>

                    <x-nav-link :href="route('bookings.mine')" :active="request()->routeIs('bookings.mine')" wire:navigate>
                        Личный кабинет
                    </x-nav-link>

                    @auth
                        @if (auth()->user()->hasRole('admin'))
                            <div class="site-nav__admin">
                                <x-dropdown align="left" width="48">
                                    <x-slot name="trigger">
                                        <button type="button" class="nav-link" :aria-expanded="open.toString()" aria-controls="admin-navigation" @keydown.escape="open = false">
                                            Администрировать
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <div id="admin-navigation">
                                            <x-dropdown-link :href="route('bookings.index')" wire:navigate>Бронирования</x-dropdown-link>
                                            <x-dropdown-link :href="route('payments.index')" wire:navigate>Платежи</x-dropdown-link>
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
            <div class="site-nav__account">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="site-nav__account-button">
                                <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>

                                <div class="site-nav__chevron">
                                    <svg class="site-nav__chevron-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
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
                            <button wire:click="logout" class="site-nav__logout">
                                <x-dropdown-link>
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </button>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="site-nav__guest-actions">
                        <a href="{{ route('login') }}" class="site-nav__login">
                            Войти
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="site-nav__register">
                                Регистрация
                            </a>
                        @endif
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="site-nav__mobile-toggle">
                <button @click="open = ! open" class="site-nav__toggle-button">
                    <svg class="site-nav__toggle-icon" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div x-show="open" x-cloak class="site-nav__mobile">
        <div class="site-nav__mobile-links">
            <x-responsive-nav-link :href="route('search.index')" :active="request()->routeIs('search.*')" wire:navigate>
                Поиск номеров
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('bookings.mine')" :active="request()->routeIs('bookings.mine')" wire:navigate>
                Личный кабинет
            </x-responsive-nav-link>

            @auth
                @if (auth()->user()->hasRole('admin'))
                    <details class="site-nav__admin-mobile">
                        <summary class="mobile-nav-link">Администрировать</summary>
                        <x-responsive-nav-link :href="route('bookings.index')" :active="request()->routeIs('bookings.index', 'bookings.show')" wire:navigate>Бронирования</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('payments.index')" :active="request()->routeIs('payments.*')" wire:navigate>Платежи</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.*')" wire:navigate>Комнаты</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('roomTypes.index')" :active="request()->routeIs('roomTypes.*')" wire:navigate>Типы комнат</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" wire:navigate>Пользователи</x-responsive-nav-link>
                    </details>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        @auth
            <div class="site-nav__mobile-account">
                <div class="site-nav__identity">
                    <div class="site-nav__user-name" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                    <div class="site-nav__user-email">{{ auth()->user()->email }}</div>
                </div>

                <div class="site-nav__mobile-settings">
                    <x-responsive-nav-link :href="route('profile')" wire:navigate>
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <button wire:click="logout" class="site-nav__logout">
                        <x-responsive-nav-link>
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </button>
                </div>
            </div>
        @else
            <div class="site-nav__mobile-account">
                <div class="site-nav__mobile-options">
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
