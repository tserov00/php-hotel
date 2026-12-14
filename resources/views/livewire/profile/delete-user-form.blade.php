<?php

use App\Livewire\Actions\Logout;
use App\Services\ArchiveService;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout, ArchiveService $archiveService): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        $archiveService->archiveUser(Auth::id());
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="space-y-6">
@unless (auth()->user()?->hasRole('admin'))
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            Архивировать аккаунт
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Аккаунт, бронирования, заказы услуг и связанные платежи будут отправлены в архив без возврата оплаты. Доступ к аккаунту будет закрыт.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Архивировать аккаунт</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="deleteUser" class="p-6">

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                Отправить аккаунт в архив?
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Архивация также затронет ваши бронирования, услуги и платежи. Возврата оплаты не будет. Введите пароль для подтверждения.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                <x-text-input
                    wire:model="password"
                    id="password"
                    name="password"
                    type="password"
                    class="!w-3/4"
                    placeholder="{{ __('Password') }}"
                />

                <x-input-error :messages="$errors->get('password')" />
            </div>

            <div class="flex flex-wrap items-center gap-4 !mt-6 justify-end !gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button>
                    Архивировать аккаунт
                </x-danger-button>
            </div>
        </form>
    </x-modal>
@else
    <p class="text-sm text-gray-600 dark:text-gray-300">Администратор не может архивировать собственный аккаунт.</p>
@endunless
</section>
