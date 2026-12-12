<div class="col-span-full">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="room_type_id">Тип комнаты</label>
    <select class="
        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
        dark:text-white
    " id="room_type_id" name="room_type_id" required>
        <option value="">Выберите тип комнаты</option>
        @foreach ($roomTypes as $roomType)
            <option value="{{ $roomType->id }}" @selected(old('room_type_id', $room?->room_type_id) == $roomType->id)>{{ $roomType->name }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('room_type_id')" />
    @if ($roomTypes->isEmpty())
        <p class="mt-2 text-[0.8125rem] leading-relaxed text-gray-600 dark:text-gray-300">Сначала <a class="
            font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
            focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
        " href="{{ route('roomTypes.create') }}">создайте тип комнаты</a>.</p>
    @endif
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="number">Номер комнаты</label>
    <input class="
        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
        dark:text-white
    " id="number" name="number" type="text" value="{{ old('number', $room?->number) }}" maxlength="255" required>
    <x-input-error :messages="$errors->get('number')" />
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="floor">Этаж</label>
    <input class="
        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
        dark:text-white
    " id="floor" name="floor" type="number" value="{{ old('floor', $room?->floor) }}" step="1" required>
    <x-input-error :messages="$errors->get('floor')" />
</div>
