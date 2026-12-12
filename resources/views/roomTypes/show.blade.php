<x-admin-layout :title="$roomType->name" section="roomTypes" :description="'Тип комнаты №'.$roomType->id">
    <x-slot name="actions">
        <x-button variant="secondary" href="{{ route('roomTypes.index') }}">Все типы комнат</x-button>
        <x-button href="{{ route('roomTypes.edit', $roomType->id) }}">Редактировать</x-button>
    </x-slot>
    <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm min-w-0 p-6 sm:p-8">
        @if ($roomType->photo_path)
            <img class="mb-7 block max-h-[26rem] w-full max-w-[40rem] rounded-2xl object-cover" src="{{ asset($roomType->photo_path) }}" alt="{{ $roomType->name }}">
        @endif
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4"><h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">Параметры размещения</h2></div>
        <dl class="
            grid grid-cols-1 gap-6 sm:grid-cols-2 [&_dt]:mb-1.5 [&_dt]:text-[0.8125rem] [&_dt]:text-gray-600
            dark:[&_dt]:text-gray-300 [&_dd]:text-base [&_dd]:font-medium [&_dd]:[overflow-wrap:anywhere]
            [&_dd]:text-gray-900 dark:[&_dd]:text-gray-50
        ">
            <div><dt>Название</dt><dd>{{ $roomType->name }}</dd></div>
            <div><dt>Цена за ночь</dt><dd>{{ number_format((float) $roomType->price_per_night, 2, ',', ' ') }}</dd></div>
            <div><dt>Вместимость</dt><dd>{{ $roomType->capacity }} чел.</dd></div>
            <div><dt>Площадь</dt><dd>{{ $roomType->area }} м²</dd></div>
            <div class="col-span-full"><dt>Описание</dt><dd class="whitespace-pre-line leading-relaxed">{{ $roomType->description ?: 'Описание не указано' }}</dd></div>
        </dl>
        <div class="flex flex-wrap items-center gap-2.5 [&_form]:m-0 mt-7 border-t border-gray-200 dark:border-gray-700 pt-6">
            <form method="POST" action="{{ route('roomTypes.destroy', $roomType->id) }}" onsubmit="return confirm('Удалить тип комнаты?')">
                @csrf
                @method('DELETE')
                <x-button variant="danger" type="submit">Удалить тип комнаты</x-button>
            </form>
        </div>
    </section>
</x-admin-layout>
