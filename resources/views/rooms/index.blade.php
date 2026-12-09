<x-admin-layout title="Комнаты" section="rooms" description="Номера гостиницы и их типы">
    <x-slot name="actions"><a class="hotel-button" href="{{ route('rooms.create') }}">Создать комнату</a></x-slot>

    @if ($rooms->isEmpty())
        <x-admin-empty title="Комнат пока нет" description="Добавьте комнату и выберите для неё тип." />
    @else
        <div class="hotel-panel admin-table-scroll">
            <table class="admin-table">
                <caption>Всего комнат: {{ $rooms->count() }}</caption>
                <thead><tr><th scope="col">ID</th><th scope="col">Номер комнаты</th><th scope="col">Тип комнаты</th><th scope="col">Этаж</th><th scope="col">Действия</th></tr></thead>
                <tbody>
                    @foreach ($rooms as $room)
                        <tr>
                            <td><a class="admin-link" href="{{ route('rooms.show', $room->id) }}">#{{ $room->id }}</a></td>
                            <td class="admin-table__primary">{{ $room->number }}</td>
                            <td>{{ $room->roomType?->name ?? '—' }}</td>
                            <td>{{ $room->floor }}</td>
                            <td><div class="admin-actions">
                                <a class="hotel-button hotel-button--secondary admin-button--small" href="{{ route('rooms.show', $room->id) }}">Открыть</a>
                                <a class="admin-link" href="{{ route('rooms.edit', $room->id) }}">Изменить</a>
                                <form method="POST" action="{{ route('rooms.destroy', $room->id) }}" onsubmit="return confirm('Удалить комнату?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="hotel-button hotel-button--danger admin-button--small" type="submit">Удалить</button>
                                </form>
                            </div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin-layout>
