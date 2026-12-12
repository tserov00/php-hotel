<x-admin-layout :title="'Комната '.$room->number" section="rooms" :description="'Запись №'.$room->id">
    <x-slot name="actions">
        <x-button variant="secondary" href="{{ route('rooms.index') }}">Все комнаты</x-button>
        <x-button href="{{ route('rooms.edit', $room->id) }}">Редактировать</x-button>
    </x-slot>

    <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm min-w-0 p-6 sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4"><h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">Информация о комнате</h2></div>
        <dl class="
            grid grid-cols-1 gap-6 sm:grid-cols-2 [&_dt]:mb-1.5 [&_dt]:text-[0.8125rem] [&_dt]:text-gray-600
            dark:[&_dt]:text-gray-300 [&_dd]:text-base [&_dd]:font-medium [&_dd]:[overflow-wrap:anywhere]
            [&_dd]:text-gray-900 dark:[&_dd]:text-gray-50
        ">
            <div><dt>Номер комнаты</dt><dd>{{ $room->number }}</dd></div>
            <div><dt>Этаж</dt><dd>{{ $room->floor }}</dd></div>
            <div class="col-span-full"><dt>Тип комнаты</dt><dd><a class="
                font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
            " href="{{ route('roomTypes.show', $room->room_type_id) }}">{{ $room->roomType?->name ?? '—' }}</a></dd></div>
        </dl>
        <div class="flex flex-wrap items-center gap-2.5 [&_form]:m-0 mt-7 border-t border-gray-200 dark:border-gray-700 pt-6">
            <form method="POST" action="{{ route('rooms.destroy', $room->id) }}" onsubmit="return confirm('Удалить комнату?')">
                @csrf
                @method('DELETE')
                <x-button variant="danger" type="submit">Удалить комнату</x-button>
            </form>
        </div>
    </section>
</x-admin-layout>
