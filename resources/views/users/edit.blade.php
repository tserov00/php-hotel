<x-admin-layout title="Изменить имя пользователя" section="users" :description="$user->email">
    <x-slot name="actions"><x-button variant="secondary" href="{{ route('users.show', $user->id) }}">К пользователю</x-button></x-slot>

    <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm min-w-0 p-6 sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4"><h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">Имя пользователя</h2></div>
        <x-admin-form method="POST" action="{{ route('users.update', $user->id) }}">
            @csrf
            @method('PUT')
            <div class="col-span-full">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="name">Имя</label>
                <input class="
                    mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                    focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                    dark:text-white
                " id="name" type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="255" autocomplete="name" required>
                <x-input-error :messages="$errors->get('name')" />
            </div>
            <div class="col-span-full flex flex-col items-stretch gap-2.5 sm:flex-row sm:flex-wrap sm:items-center mt-7 border-t border-gray-200 dark:border-gray-700 pt-6">
                <x-button type="submit">Сохранить изменения</x-button>
                <x-button variant="secondary" href="{{ route('users.show', $user->id) }}">Отмена</x-button>
            </div>
        </x-admin-form>
    </section>
</x-admin-layout>
