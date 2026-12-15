<x-admin-layout section="rooms" :title="$id ? 'Редактировать комнату' : 'Новая комната'"
                :description="$id ? 'Комната '.$number : 'Добавление номера в гостиницу'">
    @php($backUrl = $id ? route('rooms.show', $id) : route('rooms.index'))
    <x-slot name="actions">
        <a href="{{ $backUrl }}"
           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">{{ $id ? 'К комнате' : 'Все комнаты' }}</a>
    </x-slot>

    <x-admin-form wire:submit="save" :cancel-url="$backUrl"
                  title="Параметры комнаты"
                  :submit-label="$id ? 'Сохранить изменения' : 'Создать комнату'">
        <div class="col-span-full">
            <label for="room_type_id">Тип комнаты</label>
            <select class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="room_type_id" wire:model="room_type_id" required>
                <option value="">Выберите тип комнаты</option>
                @foreach ($roomTypes as $roomType)
                    <option value="{{ $roomType->id }}">{{ $roomType->name }}</option>
                @endforeach
            </select>
            @error('room_type_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            @if ($roomTypes->isEmpty())
                <p class="mt-2 text-[0.8125rem] leading-relaxed text-gray-600 dark:text-gray-300">Сначала <a class="
                    font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                    focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                " href="{{ route('roomTypes.create') }}">создайте тип комнаты</a>.</p>
            @endif
        </div>
        <div>
            <label for="number">Номер комнаты</label>
            <input class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="number" wire:model="number" type="text" maxlength="255" required>
            @error('number') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="floor">Этаж</label>
            <input class="mt-2 w-full rounded-xl border-gray-300 px-3 py-2.5 shadow-sm focus:border-indigo-600 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700" id="floor" wire:model="floor" type="number" step="1" required>
            @error('floor') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </x-admin-form>
</x-admin-layout>
