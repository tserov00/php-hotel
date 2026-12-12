<div class="col-span-full">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="name">Название</label>
    <input class="
        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
        dark:text-white
    " id="name" name="name" type="text" value="{{ old('name', $roomType?->name) }}" maxlength="255" required>
    <x-input-error :messages="$errors->get('name')" />
</div>
<div class="col-span-full">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="description">Описание</label>
    <textarea class="
        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
        dark:text-white
    " id="description" name="description" rows="4" maxlength="5000">{{ old('description', $roomType?->description) }}</textarea>
    <x-input-error :messages="$errors->get('description')" />
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="capacity">Вместимость, гостей</label>
    <input class="
        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
        dark:text-white
    " id="capacity" name="capacity" type="number" value="{{ old('capacity', $roomType?->capacity) }}" min="1" step="1" required>
    <x-input-error :messages="$errors->get('capacity')" />
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="area">Площадь, м²</label>
    <input class="
        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
        dark:text-white
    " id="area" name="area" type="number" value="{{ old('area', $roomType?->area) }}" min="1" step="1" required>
    <x-input-error :messages="$errors->get('area')" />
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="price_per_night">Цена за ночь</label>
    <input class="
        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
        dark:text-white
    " id="price_per_night" name="price_per_night" type="number" value="{{ old('price_per_night', $roomType?->price_per_night) }}" min="0.01" max="99999999.99" step="0.01" required>
    <x-input-error :messages="$errors->get('price_per_night')" />
</div>
<div class="col-span-full">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="photo">Фото комнаты</label>
    @if ($roomType?->photo_path)
        <img class="mb-4 block max-h-48 w-full max-w-72 rounded-2xl object-cover" src="{{ asset($roomType->photo_path) }}" alt="{{ $roomType->name }}">
    @endif
    <input class="
        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
        dark:text-white text-sm file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-gray-100
        file:px-3 file:py-2 file:text-gray-900 dark:file:bg-gray-900 dark:file:text-gray-50
    " id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="photo-help">
    <p class="mt-2 text-[0.8125rem] leading-relaxed text-gray-600 dark:text-gray-300" id="photo-help">JPG, PNG или WebP, до 5 МБ. Поле необязательное. Без нового файла текущее фото сохранится.</p>
    @if ($errors->any())
        <p class="mt-2 text-[0.8125rem] leading-relaxed text-gray-600 dark:text-gray-300">После ошибки формы файл нужно выбрать повторно.</p>
    @endif
    <x-input-error :messages="$errors->get('photo')" />
</div>
