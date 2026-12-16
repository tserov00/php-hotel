<x-admin-layout title="Услуги" section="adminServices" :archive="$archive" description="Каталог дополнительных услуг и стоимость">
    <x-slot name="actions">
        <a href="{{ route('adminServices.create') }}" class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm border-transparent bg-indigo-600 text-white hover:bg-indigo-700">Создать услугу</a>
    </x-slot>
    <x-admin-table :records="$services" :archive="$archive">
        <caption>{{ $archive ? 'Архив · ' : '' }}Всего услуг: {{ $services->total() }}</caption>
        <thead><tr><th scope="col">Услуга</th><th scope="col">Код</th><th scope="col">Цена за единицу</th><th scope="col">Действия</th></tr></thead>
        <tbody>
            @foreach ($services as $service)
                <tr wire:key="row-{{ $service->id }}">
                    <td><a href="{{ route('adminServices.show', $service->id) }}" class="font-semibold text-indigo-600 hover:underline dark:text-indigo-400">{{ $service->name }}</a></td>
                    <td>{{ $service->code }}</td>
                    <td class="whitespace-nowrap font-semibold">{{ number_format((float) $service->price_per_unit, 2, ',', ' ') }} ₽</td>
                    <td><div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('adminServices.show', $service->id) }}" class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Открыть</a>
                        @unless ($service->trashed())
                            <a href="{{ route('adminServices.edit', $service->id) }}" class="font-semibold text-indigo-600 hover:underline dark:text-indigo-400">Изменить</a>
                            <button type="button" wire:click="archiveRecord({{ $service->id }})" wire:confirm="Отправить услугу, все её заказы и связанные платежи в архив?" class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-9 px-3 py-1.5 text-sm border-transparent bg-red-600 text-white hover:bg-red-700">В архив</button>
                        @endunless
                    </div></td>
                </tr>
            @endforeach
        </tbody>
    </x-admin-table>
</x-admin-layout>
