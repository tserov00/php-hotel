<x-admin-layout :title="$service->name" section="adminServices" :description="'Услуга №'.$service->id">
    <x-slot name="actions">
        <a href="{{ route('adminServices.index', $service->trashed() ? ['archive' => 1] : []) }}" class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Все услуги</a>
        @unless ($service->trashed())
            <a href="{{ route('adminServices.edit', $service->id) }}" class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm border-transparent bg-indigo-600 text-white hover:bg-indigo-700">Редактировать</a>
        @endunless
    </x-slot>
    <x-archive-notice :record="$service" />
    <section class="min-w-0 overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-8">
        <h2 class="mb-6 text-xl font-semibold">Параметры услуги</h2>
        <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2 [&_dt]:mb-1.5 [&_dt]:text-sm [&_dt]:text-gray-600 dark:[&_dt]:text-gray-300 [&_dd]:font-medium [&_dd]:[overflow-wrap:anywhere]">
            <div><dt>Название</dt><dd>{{ $service->name }}</dd></div>
            <div><dt>Код</dt><dd>{{ $service->code }}</dd></div>
            <div><dt>Цена за единицу</dt><dd>{{ number_format((float) $service->price_per_unit, 2, ',', ' ') }} ₽</dd></div>
            <div><dt>Количество</dt><dd>{{ $service->isMealPlan() ? 'Рассчитывается по длительности проживания, числу гостей и приёмов пищи' : 'Задаётся при заказе' }}</dd></div>
            <div class="col-span-full"><dt>Описание</dt><dd class="whitespace-pre-line leading-relaxed">{{ $service->description ?: 'Описание не указано' }}</dd></div>
        </dl>
        @unless ($service->trashed())
            <div class="mt-7 border-t border-gray-200 pt-6 dark:border-gray-700"><button type="button" wire:click="archiveRecord({{ $service->id }})" wire:confirm="Отправить услугу, все её заказы и связанные платежи в архив?" class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-9 px-3 py-1.5 text-sm border-transparent bg-red-600 text-white hover:bg-red-700">В архив</button></div>
        @endunless
    </section>
</x-admin-layout>
