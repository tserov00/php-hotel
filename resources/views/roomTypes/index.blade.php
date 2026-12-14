<x-admin-layout title="Типы комнат" section="roomTypes" description="Категории размещения, вместимость и стоимость">
    <x-slot name="actions"><x-button href="{{ route('roomTypes.create') }}">Создать тип комнаты</x-button></x-slot>
    @if ($roomTypes->isEmpty())
        <x-admin-empty title="Типов комнат пока нет" description="Создайте первую категорию размещения и добавьте фотографию." />
    @else
        <div class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-x-auto">
            <x-admin-table>
                <caption>Всего типов комнат: {{ $roomTypes->total() }}</caption>
                <thead><tr><th scope="col">Тип комнаты</th><th scope="col">Вместимость</th><th scope="col">Площадь</th><th scope="col">Цена за ночь</th><th scope="col">Действия</th></tr></thead>
                <tbody>
                    @foreach ($roomTypes as $roomType)
                        <tr>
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
                            <td><div class="flex flex-wrap items-center gap-2.5 [&_form]:m-0">
                                <x-button size="sm" variant="secondary" href="{{ route('roomTypes.show', $roomType->id) }}">Открыть</x-button>
                                <a class="
                                    font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                                    focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                                " href="{{ route('roomTypes.edit', $roomType->id) }}">Изменить</a>
                                <form method="POST" action="{{ route('roomTypes.destroy', $roomType->id) }}" onsubmit="return confirm('Удалить тип комнаты?')">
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
            {{ $roomTypes->links() }}
        </div>
    @endif
</x-admin-layout>
