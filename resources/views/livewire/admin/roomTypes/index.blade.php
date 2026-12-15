<x-admin-layout title="Типы комнат" section="roomTypes" :archive="$archive" description="Категории размещения, вместимость и стоимость">
    <x-slot name="actions">
        <a href="{{ route('roomTypes.create') }}"
           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                  border-transparent bg-indigo-600 text-white hover:bg-indigo-700">Создать тип комнаты</a>
    </x-slot>
    <x-admin-table :records="$roomTypes" :archive="$archive">
        <caption>{{ $archive ? 'Архив · ' : '' }}Всего типов комнат: {{ $roomTypes->total() }}</caption>
        <thead><tr><th scope="col">Тип комнаты</th><th scope="col">Вместимость</th><th scope="col">Площадь</th><th scope="col">Цена за ночь</th><th scope="col">Действия</th></tr></thead>
        <tbody>
            @foreach ($roomTypes as $roomType)
                <tr wire:key="row-{{ $roomType->id }}">
                    <td><div class="flex min-w-56 items-center gap-3.5">
                        @if ($roomType->photo_path)
                            <img class="h-[3.25rem] w-16 shrink-0 rounded-lg object-cover bg-gray-100 dark:bg-gray-900" src="{{ asset($roomType->photo_path) }}" alt="{{ $roomType->name }}" loading="lazy">
                        @else
                            <span class="h-[3.25rem] w-16 shrink-0 rounded-lg object-cover bg-gray-100 dark:bg-gray-900 grid place-items-center text-gray-500 dark:text-gray-400" aria-hidden="true">—</span>
                        @endif
                        <div><a class="
                            font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                            focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                        " href="{{ route('roomTypes.show', $roomType->id) }}">{{ $roomType->name }}</a><span class="mt-1 block text-[0.8125rem] [overflow-wrap:anywhere] text-gray-600 dark:text-gray-300">Тип №{{ $roomType->id }}</span></div>
                    </div></td>
                    <td>{{ $roomType->capacity }} чел.</td>
                    <td class="whitespace-nowrap">{{ $roomType->area }} м²</td>
                    <td class="whitespace-nowrap font-semibold">{{ number_format((float) $roomType->price_per_night, 2, ',', ' ') }}</td>
                    <td><div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('roomTypes.show', $roomType->id) }}"
                           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Открыть</a>
                        @unless ($roomType->trashed())
                        <a class="
                            font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                            focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                        " href="{{ route('roomTypes.edit', $roomType->id) }}">Изменить</a>
                        @endunless
                        @if (!$roomType->trashed())
                            <button type="button" wire:click="archiveRecord({{ $roomType->id }})"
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
