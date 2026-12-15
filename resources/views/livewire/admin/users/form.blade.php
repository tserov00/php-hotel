<x-admin-layout section="users" :title="$id ? 'Изменить имя пользователя' : 'Новый пользователь'"
                :description="$id ? $email : 'Создание аккаунта гостя'">
    @php($backUrl = $id ? route('users.show', $id) : route('users.index'))
    <x-slot name="actions">
        <a href="{{ $backUrl }}"
           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">{{ $id ? 'К пользователю' : 'Все пользователи' }}</a>
    </x-slot>

    <x-admin-form wire:submit="save" :cancel-url="$backUrl"
                  title="Данные аккаунта"
                  :submit-label="$id ? 'Сохранить изменения' : 'Создать пользователя'">
        @unless ($id) <p class="col-span-full text-sm">Роль: user</p> @endunless
        <div class="col-span-full">
            <label for="name">Имя</label>
            <input class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="name" wire:model="name" type="text" maxlength="255" autocomplete="name" required>
            @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        @unless ($id)
            <div>
                <label for="email">Email</label>
                <input class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="email" wire:model="email" type="email" maxlength="255" autocomplete="email" required>
                @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone">Телефон</label>
                <input class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="phone" wire:model="phone" type="tel" maxlength="30" autocomplete="tel">
                @error('phone') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password">Пароль</label>
                <input class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="password" wire:model="password" type="password" minlength="8" autocomplete="new-password" required>
                <p class="mt-2 text-[0.8125rem] leading-relaxed text-gray-600 dark:text-gray-300">Не менее 8 символов.</p>
                @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation">Подтверждение пароля</label>
                <input class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="password_confirmation" wire:model="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
            </div>
        @endunless
    </x-admin-form>
</x-admin-layout>
