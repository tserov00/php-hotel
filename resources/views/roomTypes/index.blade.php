<x-admin-layout title="Типы комнат" section="roomTypes" description="Категории размещения, вместимость и стоимость">
    <x-slot name="actions"><a class="hotel-button" href="{{ route('roomTypes.create') }}">Создать тип комнаты</a></x-slot>
    @if ($roomTypes->isEmpty())
        <x-admin-empty title="Типов комнат пока нет" description="Создайте первую категорию размещения и добавьте фотографию." />
    @else
        <div class="hotel-panel admin-table-scroll">
            <table class="admin-table">
                <caption>Всего типов комнат: {{ $roomTypes->count() }}</caption>
                <thead><tr><th scope="col">Тип комнаты</th><th scope="col">Вместимость</th><th scope="col">Площадь</th><th scope="col">Цена за ночь</th><th scope="col">Действия</th></tr></thead>
                <tbody>
                    @foreach ($roomTypes as $roomType)
                        <tr>
                            <td><div class="admin-table__room">
                                @if ($roomType->photo_path)
                                    <img class="admin-thumbnail" src="{{ asset($roomType->photo_path) }}" alt="{{ $roomType->name }}" loading="lazy">
                                @else
                                    <span class="admin-thumbnail admin-thumbnail--empty" aria-hidden="true">—</span>
                                @endif
                                <div><a class="admin-link" href="{{ route('roomTypes.show', $roomType->id) }}">{{ $roomType->name }}</a><span class="admin-table__secondary">Тип №{{ $roomType->id }}</span></div>
                            </div></td>
                            <td>{{ $roomType->capacity }} чел.</td>
                            <td class="admin-nowrap">{{ $roomType->area }} м²</td>
                            <td class="admin-nowrap admin-table__primary">{{ number_format((float) $roomType->price_per_night, 2, ',', ' ') }}</td>
                            <td><div class="admin-actions">
                                <a class="hotel-button hotel-button--secondary admin-button--small" href="{{ route('roomTypes.show', $roomType->id) }}">Открыть</a>
                                <a class="admin-link" href="{{ route('roomTypes.edit', $roomType->id) }}">Изменить</a>
                                <form method="POST" action="{{ route('roomTypes.destroy', $roomType->id) }}" onsubmit="return confirm('Удалить тип комнаты?')">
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
