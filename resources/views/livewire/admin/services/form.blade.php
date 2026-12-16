<x-admin-layout section="adminServices" :title="$id ? 'Редактировать услугу' : 'Новая услуга'" description="Название, описание и стоимость услуги">
    @php($backUrl = $id ? route('adminServices.show', $id) : route('adminServices.index'))
    <x-slot name="actions">
        <a href="{{ $backUrl }}" class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">{{ $id ? 'К услуге' : 'Все услуги' }}</a>
    </x-slot>
    <x-admin-form wire:submit="save" :cancel-url="$backUrl" title="Параметры услуги" :submit-label="$id ? 'Сохранить изменения' : 'Создать услугу'">
        <div class="col-span-full">
            <label for="name">Название</label>
            <input id="name" wire:model="name" type="text" maxlength="255" required class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700">
            @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="code">Код услуги</label>
            <input id="code" wire:model="code" type="text" maxlength="255" required @readonly($id) aria-describedby="code-help" class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700">
            <p id="code-help" class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ $id ? 'Код сохраняется, чтобы не менять правила расчёта заказов.' : 'Латинские буквы, цифры и подчёркивания. Например, transfer.' }}</p>
            @error('code') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="price_per_unit">Цена за единицу, ₽</label>
            <input id="price_per_unit" wire:model="price_per_unit" type="number" min="0.01" max="99999999.99" step="0.01" required class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700">
            @error('price_per_unit') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="col-span-full">
            <label for="description">Описание</label>
            <textarea id="description" wire:model="description" rows="4" maxlength="5000" class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700"></textarea>
            @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </x-admin-form>
</x-admin-layout>
