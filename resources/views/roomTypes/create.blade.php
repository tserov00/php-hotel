<x-admin-layout title="Новый тип комнаты" section="roomTypes" description="Категория размещения и её параметры">
    <x-slot name="actions"><x-button variant="secondary" href="{{ route('roomTypes.index') }}">Все типы комнат</x-button></x-slot>
    <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm min-w-0 p-6 sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4"><h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">Параметры размещения</h2></div>
        <x-admin-form method="POST" action="{{ route('roomTypes.store') }}" enctype="multipart/form-data">
            @csrf
            @include('roomTypes._form', ['roomType' => null])
            <div class="col-span-full flex flex-col items-stretch gap-2.5 sm:flex-row sm:flex-wrap sm:items-center mt-7 border-t border-gray-200 dark:border-gray-700 pt-6">
                <x-button type="submit">Создать тип комнаты</x-button>
                <x-button variant="secondary" href="{{ route('roomTypes.index') }}">Отмена</x-button>
            </div>
        </x-admin-form>
    </section>
</x-admin-layout>
