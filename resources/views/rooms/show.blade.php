<x-admin-layout :title="'Комната '.$room->number" section="rooms" :description="'Запись №'.$room->id">
    <x-slot name="actions">
        <a class="hotel-button hotel-button--secondary" href="{{ route('rooms.index') }}">Все комнаты</a>
        <a class="hotel-button" href="{{ route('rooms.edit', $room->id) }}">Редактировать</a>
    </x-slot>

    <section class="hotel-panel admin-panel">
        <div class="admin-panel__heading"><h2 class="hotel-section-title">Информация о комнате</h2></div>
        <dl class="admin-details">
            <div><dt>Номер комнаты</dt><dd>{{ $room->number }}</dd></div>
            <div><dt>Этаж</dt><dd>{{ $room->floor }}</dd></div>
            <div class="admin-details__wide"><dt>Тип комнаты</dt><dd><a class="admin-link" href="{{ route('roomTypes.show', $room->room_type_id) }}">{{ $room->roomType?->name ?? '—' }}</a></dd></div>
        </dl>
        <div class="admin-actions admin-actions--footer">
            <form method="POST" action="{{ route('rooms.destroy', $room->id) }}" onsubmit="return confirm('Удалить комнату?')">
                @csrf
                @method('DELETE')
                <button class="hotel-button hotel-button--danger" type="submit">Удалить комнату</button>
            </form>
        </div>
    </section>
</x-admin-layout>
