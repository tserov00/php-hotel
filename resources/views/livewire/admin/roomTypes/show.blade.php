<x-admin-layout :title="$roomType->name" section="roomTypes" :description="'Тип комнаты №'.$roomType->id">
    <x-slot name="actions">
        <a href="{{ route('roomTypes.index', $roomType->trashed() ? ['archive' => 1] : []) }}"
           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Все типы комнат</a>
        @unless ($roomType->trashed())
            <a href="{{ route('roomTypes.edit', $roomType->id) }}"
               class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                      border-transparent bg-indigo-600 text-white hover:bg-indigo-700">Редактировать</a>
        @endunless
    </x-slot>
    <x-archive-notice :record="$roomType" />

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
        <div class="flex flex-wrap items-center gap-2.5 mt-7 border-t border-gray-200 dark:border-gray-700 pt-6">
            @if (!$roomType->trashed())
                <button type="button" wire:click="archiveRecord({{ $roomType->id }})"
                        wire:confirm="Отправить запись и связанные с ней записи в архив? Возврата оплаты не будет."
                        class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                               border-transparent bg-red-600 text-white hover:bg-red-700">В архив</button>
            @endif
        </div>
    </section>
</x-admin-layout>
