<x-admin-layout title="Новый пользователь" section="users" description="Создание аккаунта гостя">
    <x-slot name="actions"><x-button variant="secondary" href="{{ route('users.index') }}">Все пользователи</x-button></x-slot>

    <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm min-w-0 p-6 sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4"><h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">Данные аккаунта</h2><span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300 inline-flex whitespace-nowrap">Роль: user</span></div>
        <x-admin-form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="col-span-full">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="name">Имя</label>
                <input class="
                    mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                    focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                    dark:text-white
                " id="name" name="name" type="text" value="{{ old('name') }}" maxlength="255" autocomplete="name" required>
                <x-input-error :messages="$errors->get('name')" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="email">Email</label>
                <input class="
                    mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                    focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                    dark:text-white
                " id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
                <x-input-error :messages="$errors->get('email')" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="phone">Телефон</label>
                <input class="
                    mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                    focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                    dark:text-white
                " id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="30" autocomplete="tel">
                <x-input-error :messages="$errors->get('phone')" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="password">Пароль</label>
                <input class="
                    mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                    focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                    dark:text-white
                " id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
                <p class="mt-2 text-[0.8125rem] leading-relaxed text-gray-600 dark:text-gray-300">Не менее 8 символов.</p>
                <x-input-error :messages="$errors->get('password')" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="password_confirmation">Подтверждение пароля</label>
                <input class="
                    mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                    focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                    dark:text-white
                " id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
            </div>
            <div class="col-span-full flex flex-col items-stretch gap-2.5 sm:flex-row sm:flex-wrap sm:items-center mt-7 border-t border-gray-200 dark:border-gray-700 pt-6">
                <x-button type="submit">Создать пользователя</x-button>
                <x-button variant="secondary" href="{{ route('users.index') }}">Отмена</x-button>
            </div>
        </x-admin-form>
    </section>
</x-admin-layout>
