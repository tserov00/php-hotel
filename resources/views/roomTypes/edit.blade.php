<x-admin-layout title="Редактировать тип комнаты" section="roomTypes" :description="$roomType->name">
    <x-slot name="actions"><x-button variant="secondary" href="{{ route('roomTypes.show', $roomType->id) }}">К типу комнаты</x-button></x-slot>
    <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm min-w-0 p-6 sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4"><h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">Параметры размещения</h2></div>
        <x-admin-form method="POST" action="{{ route('roomTypes.update', $roomType->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('roomTypes._form')
            <div class="col-span-full flex flex-col items-stretch gap-2.5 sm:flex-row sm:flex-wrap sm:items-center mt-7 border-t border-gray-200 dark:border-gray-700 pt-6">
                <x-button type="submit">Сохранить изменения</x-button>
                <x-button variant="secondary" href="{{ route('roomTypes.show', $roomType->id) }}">Отмена</x-button>
            </div>
        </x-admin-form>
    </section>
</x-admin-layout>
