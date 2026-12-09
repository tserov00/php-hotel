<div class="admin-form__wide">
    <label class="hotel-label" for="name">Название</label>
    <input class="hotel-input" id="name" name="name" type="text" value="{{ old('name', $roomType?->name) }}" maxlength="255" required>
    <x-input-error :messages="$errors->get('name')" />
</div>
<div class="admin-form__wide">
    <label class="hotel-label" for="description">Описание</label>
    <textarea class="hotel-input" id="description" name="description" rows="4" maxlength="5000">{{ old('description', $roomType?->description) }}</textarea>
    <x-input-error :messages="$errors->get('description')" />
</div>
<div>
    <label class="hotel-label" for="capacity">Вместимость, гостей</label>
    <input class="hotel-input" id="capacity" name="capacity" type="number" value="{{ old('capacity', $roomType?->capacity) }}" min="1" step="1" required>
    <x-input-error :messages="$errors->get('capacity')" />
</div>
<div>
    <label class="hotel-label" for="area">Площадь, м²</label>
    <input class="hotel-input" id="area" name="area" type="number" value="{{ old('area', $roomType?->area) }}" min="1" step="1" required>
    <x-input-error :messages="$errors->get('area')" />
</div>
<div>
    <label class="hotel-label" for="price_per_night">Цена за ночь</label>
    <input class="hotel-input" id="price_per_night" name="price_per_night" type="number" value="{{ old('price_per_night', $roomType?->price_per_night) }}" min="0.01" max="99999999.99" step="0.01" required>
    <x-input-error :messages="$errors->get('price_per_night')" />
</div>
<div class="admin-form__wide">
    <label class="hotel-label" for="photo">Фото комнаты</label>
    @if ($roomType?->photo_path)
        <img class="admin-photo admin-photo--preview" src="{{ asset($roomType->photo_path) }}" alt="{{ $roomType->name }}">
    @endif
    <input class="hotel-input" id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="photo-help">
    <p class="admin-form__hint" id="photo-help">JPG, PNG или WebP, до 5 МБ. Поле необязательное. Без нового файла текущее фото сохранится.</p>
    @if ($errors->any())
        <p class="admin-form__hint">После ошибки формы файл нужно выбрать повторно.</p>
    @endif
    <x-input-error :messages="$errors->get('photo')" />
</div>
