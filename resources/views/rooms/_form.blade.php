<div class="admin-form__wide">
    <label class="hotel-label" for="room_type_id">Тип комнаты</label>
    <select class="hotel-input" id="room_type_id" name="room_type_id" required>
        <option value="">Выберите тип комнаты</option>
        @foreach ($roomTypes as $roomType)
            <option value="{{ $roomType->id }}" @selected(old('room_type_id', $room?->room_type_id) == $roomType->id)>{{ $roomType->name }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('room_type_id')" />
    @if ($roomTypes->isEmpty())
        <p class="admin-form__hint">Сначала <a class="admin-link" href="{{ route('roomTypes.create') }}">создайте тип комнаты</a>.</p>
    @endif
</div>
<div>
    <label class="hotel-label" for="number">Номер комнаты</label>
    <input class="hotel-input" id="number" name="number" type="text" value="{{ old('number', $room?->number) }}" maxlength="255" required>
    <x-input-error :messages="$errors->get('number')" />
</div>
<div>
    <label class="hotel-label" for="floor">Этаж</label>
    <input class="hotel-input" id="floor" name="floor" type="number" value="{{ old('floor', $room?->floor) }}" step="1" required>
    <x-input-error :messages="$errors->get('floor')" />
</div>
