<x-admin-layout title="Комнаты" section="rooms" :archive="$archive" description="Номера гостиницы и их типы">
    <x-slot name="actions">
        <a href="{{ route('rooms.create') }}"
           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                  border-transparent bg-indigo-600 text-white hover:bg-indigo-700">Создать комнату</a>
    </x-slot>

    <x-admin-table :records="$rooms" :archive="$archive">
        <caption>{{ $archive ? 'Архив · ' : '' }}Всего комнат: {{ $rooms->total() }}</caption>
        <thead><tr><th scope="col">ID</th><th scope="col">Номер комнаты</th><th scope="col">Тип комнаты</th><th scope="col">Этаж</th><th scope="col">Действия</th></tr></thead>
        <tbody>
            @foreach ($rooms as $room)
                <tr wire:key="row-{{ $room->id }}">
                    <td><a class="
                        font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                        focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                    " href="{{ route('rooms.show', $room->id) }}">#{{ $room->id }}</a></td>
                    <td class="font-semibold">{{ $room->number }}</td>
                    <td>{{ $room->roomType?->name ?? '—' }}</td>
                    <td>{{ $room->floor }}</td>
                    <td><div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('rooms.show', $room->id) }}"
                           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Открыть</a>
                        @unless ($room->trashed())
                        <a class="
                            font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                            focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                        " href="{{ route('rooms.edit', $room->id) }}">Изменить</a>
                        @endunless
                        @if (!$room->trashed())
                            <button type="button" wire:click="archiveRecord({{ $room->id }})"
                                    wire:confirm="Отправить запись и связанные с ней записи в архив? Возврата оплаты не будет."
                                    class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                                           border-transparent bg-red-600 text-white hover:bg-red-700">В архив</button>
                        @endif
                    </div></td>
                </tr>
            @endforeach
        </tbody>
    </x-admin-table>
</x-admin-layout>
