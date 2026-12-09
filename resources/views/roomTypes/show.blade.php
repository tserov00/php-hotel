<x-admin-layout :title="$roomType->name" section="roomTypes" :description="'Тип комнаты №'.$roomType->id">
    <x-slot name="actions">
        <a class="hotel-button hotel-button--secondary" href="{{ route('roomTypes.index') }}">Все типы комнат</a>
        <a class="hotel-button" href="{{ route('roomTypes.edit', $roomType->id) }}">Редактировать</a>
    </x-slot>
    <section class="hotel-panel admin-panel">
        @if ($roomType->photo_path)
            <img class="admin-photo" src="{{ asset($roomType->photo_path) }}" alt="{{ $roomType->name }}">
        @endif
        <div class="admin-panel__heading"><h2 class="hotel-section-title">Параметры размещения</h2></div>
        <dl class="admin-details">
            <div><dt>Название</dt><dd>{{ $roomType->name }}</dd></div>
            <div><dt>Цена за ночь</dt><dd>{{ number_format((float) $roomType->price_per_night, 2, ',', ' ') }}</dd></div>
            <div><dt>Вместимость</dt><dd>{{ $roomType->capacity }} чел.</dd></div>
            <div><dt>Площадь</dt><dd>{{ $roomType->area }} м²</dd></div>
            <div class="admin-details__wide"><dt>Описание</dt><dd class="admin-prose">{{ $roomType->description ?: 'Описание не указано' }}</dd></div>
        </dl>
        <div class="admin-actions admin-actions--footer">
            <form method="POST" action="{{ route('roomTypes.destroy', $roomType->id) }}" onsubmit="return confirm('Удалить тип комнаты?')">
                @csrf
                @method('DELETE')
                <button class="hotel-button hotel-button--danger" type="submit">Удалить тип комнаты</button>
            </form>
        </div>
    </section>
</x-admin-layout>
