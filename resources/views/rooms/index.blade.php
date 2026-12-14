<x-admin-layout title="Комнаты" section="rooms" :archive="$archive" description="Номера гостиницы и их типы">
    <x-slot name="actions"><x-button href="{{ route('rooms.create') }}">Создать комнату</x-button></x-slot>

    @if ($rooms->isEmpty())
        <x-admin-empty :title="$archive ? 'Архив пуст' : 'Записей пока нет'" description="" />
    @else
        <div class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-x-auto">
            <x-admin-table>
                <caption>{{ $archive ? 'Архив · ' : '' }}Всего комнат: {{ $rooms->total() }}</caption>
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
                                @unless ($room->trashed())
                                <a class="
                                    font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                                    focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                                " href="{{ route('rooms.edit', $room->id) }}">Изменить</a>
                                @endunless
                                <x-archive-button :record="$room" :action="route('rooms.destroy', $room->id)" />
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
