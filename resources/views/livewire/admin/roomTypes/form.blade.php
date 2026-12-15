<x-admin-layout section="roomTypes" :title="$id ? 'Редактировать тип комнаты' : 'Новый тип комнаты'"
                :description="$id ? $name : 'Категория размещения и её параметры'">
    @php($backUrl = $id ? route('roomTypes.show', $id) : route('roomTypes.index'))
    <x-slot name="actions">
        <a href="{{ $backUrl }}"
           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">{{ $id ? 'К типу комнаты' : 'Все типы комнат' }}</a>
    </x-slot>

    <x-admin-form wire:submit="save" :cancel-url="$backUrl"
                  title="Параметры размещения"
                  :submit-label="$id ? 'Сохранить изменения' : 'Создать тип комнаты'">
        <div class="col-span-full">
            <label for="name">Название</label>
            <input class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="name" wire:model="name" type="text" maxlength="255" required>
            @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="col-span-full">
            <label for="description">Описание</label>
            <textarea class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="description" wire:model="description" rows="4" maxlength="5000"></textarea>
            @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="capacity">Вместимость, гостей</label>
            <input class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="capacity" wire:model="capacity" type="number" min="1" step="1" required>
            @error('capacity') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="area">Площадь, м²</label>
            <input class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="area" wire:model="area" type="number" min="1" step="1" required>
            @error('area') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="price_per_night">Цена за ночь</label>
            <input class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="price_per_night" wire:model="price_per_night" type="number" min="0.01" max="99999999.99" step="0.01" required>
            @error('price_per_night') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="col-span-full">
            <label for="photo">Фото комнаты</label>
            @if ($roomType?->photo_path)
                <img class="mb-4 block max-h-48 w-full max-w-72 rounded-2xl object-cover" src="{{ asset($roomType->photo_path) }}" alt="{{ $roomType->name }}">
            @endif
            <input class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700"
                   id="photo" wire:model="photo" type="file" accept="image/jpeg,image/png,image/webp"
                   aria-describedby="photo-help"
                   x-on:change.capture="
                       $el.setCustomValidity('')
                       if ($el.files[0]?.size > 2 * 1024 * 1024) {
                           $event.stopImmediatePropagation()
                           $el.setCustomValidity('Размер фото не должен превышать 2 МБ.')
                           $el.reportValidity()
                       }"
                   x-on:livewire-upload-error="$el.setCustomValidity('Выберите фото ещё раз.')">
            <p class="mt-2 text-[0.8125rem] leading-relaxed text-gray-600 dark:text-gray-300" id="photo-help">JPG, PNG или WebP, до 2 МБ. Поле необязательное. Без нового файла текущее фото сохранится.</p>
            @error('photo') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </x-admin-form>
</x-admin-layout>
