<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-sm font-medium text-green-600 dark:text-green-400" :status="session('status')" />

    <form class="grid gap-4 [&>div:last-child]:mt-0" wire:submit="login">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="form.email" id="email" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input wire:model="form.password" id="password"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('form.password')" />
        </div>

        <!-- Remember Me -->
        <div>
            <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" class="
                    rounded border-gray-300 bg-white text-indigo-600 shadow-sm checked:bg-indigo-600
                    indeterminate:bg-indigo-600 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900
                    dark:checked:bg-indigo-600
                " name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="mt-4 flex items-center justify-end gap-4">
            @if (Route::has('password.request'))
                <a class="
                    rounded-md text-sm text-gray-600 underline hover:text-gray-900 dark:text-gray-400
                    dark:hover:text-gray-100 focus-visible:outline focus-visible:outline-2
                    focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                " href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button>
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    @if (Route::has('register'))
        <p class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
            Нет аккаунта?
            <a class="
                rounded-md text-sm text-gray-600 underline hover:text-gray-900 dark:text-gray-400
                dark:hover:text-gray-100 focus-visible:outline focus-visible:outline-2
                focus-visible:outline-offset-2 focus-visible:outline-indigo-600
            " href="{{ route('register') }}" wire:navigate>Зарегистрироваться</a>
        </p>
    @endif
</div>
