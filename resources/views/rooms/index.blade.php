<x-admin-layout title="Комнаты" section="rooms" description="Номера гостиницы и их типы">
    <x-slot name="actions"><x-button href="{{ route('rooms.create') }}">Создать комнату</x-button></x-slot>

    @if ($rooms->isEmpty())
        <x-admin-empty title="Комнат пока нет" description="Добавьте комнату и выберите для неё тип." />
    @else
        <div class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-x-auto">
            <x-admin-table>
                <caption>Всего комнат: {{ $rooms->total() }}</caption>
                <thead><tr><th scope="col">ID</th><th scope="col">Номер комнаты</th><th scope="col">Тип комнаты</th><th scope="col">Этаж</th><th scope="col">Действия</th></tr></thead>
                <tbody>
                    @foreach ($rooms as $room)
                        <tr>
                            <td><a class="
                                font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                                focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                            " href="{{ route('rooms.show', $room->id) }}">#{{ $room->id }}</a></td>
                            <td class="font-semibold">{{ $room->number }}</td>
                            <td>{{ $room->roomType?->name ?? '—' }}</td>
                            <td>{{ $room->floor }}</td>
                            <td><div class="flex flex-wrap items-center gap-2.5 [&_form]:m-0">
                                <x-button size="sm" variant="secondary" href="{{ route('rooms.show', $room->id) }}">Открыть</x-button>
                                <a class="
                                    font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                                    focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                                " href="{{ route('rooms.edit', $room->id) }}">Изменить</a>
                                <form method="POST" action="{{ route('rooms.destroy', $room->id) }}" onsubmit="return confirm('Удалить комнату?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-button size="sm" variant="danger" type="submit">Удалить</x-button>
                                </form>
                            </div></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin-table>
        </div>
        <div class="mt-6">
            {{ $rooms->links() }}
        </div>
    @endif
</x-admin-layout>
