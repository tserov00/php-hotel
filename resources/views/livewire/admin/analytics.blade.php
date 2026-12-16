<x-admin-layout title="Аналитика" section="analytics" description="Подтверждённые платежи за проживание и услуги без возвратов и архива">
    <x-slot name="actions">
        <div class="flex flex-wrap items-end gap-3">
            <label class="text-sm font-medium">
                Месяц оплаты
                <select wire:model.live="month"
                        class="mt-1 block min-h-11 rounded-xl border-gray-300 bg-white text-sm shadow-sm focus:border-indigo-600 focus:ring-indigo-600 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">За всё время</option>
                    @foreach ($months as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            @if (isset($months[$month]))
                <button type="button" wire:click="$set('month', '')"
                        class="min-h-11 rounded-xl border border-gray-300 px-4 py-2 text-sm font-semibold text-indigo-600 hover:bg-gray-50 dark:border-gray-600 dark:text-indigo-400 dark:hover:bg-gray-700">
                    За всё время
                </button>
            @endif
        </div>
    </x-slot>

    <dl aria-label="Основные показатели" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            'Общая выручка' => number_format((float) $summary['totalRevenue'], 2, ',', ' ').' ₽',
            'Выручка от бронирований' => number_format((float) $summary['bookingRevenue'], 2, ',', ' ').' ₽',
            'Выручка от услуг' => number_format((float) $summary['serviceRevenue'], 2, ',', ' ').' ₽',
            'Бронирований' => $summary['bookingCount'],
            'Средняя стоимость бронирования' => number_format((float) $summary['averageBooking'], 2, ',', ' ').' ₽',
            'Заказов услуг' => $summary['serviceCount'],
        ] as $label => $value)
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <dt class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ $label }}</dt>
                <dd class="mt-2 text-2xl font-bold tabular-nums text-indigo-600 dark:text-indigo-400">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    <div class="grid items-start gap-6 xl:grid-cols-2">
        @foreach ([
            ['Типы комнат', 'Бронирований', $roomTypes],
            ['Услуги', 'Заказов', $services],
        ] as [$title, $countLabel, $rows])
            <div class="min-w-0 overflow-x-auto rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <table class="w-full text-left text-sm">
                    <caption class="p-5 text-left text-lg font-semibold">{{ $title }}</caption>
                    <thead class="bg-gray-100 text-xs text-gray-600 dark:bg-gray-900 dark:text-gray-300">
                        <tr>
                            <th scope="col" class="p-4">Название</th>
                            <th scope="col" class="p-4 text-right">{{ $countLabel }}</th>
                            <th scope="col" aria-sort="descending" class="whitespace-nowrap p-4 text-right">Выручка ↓</th>
                        </tr>
                    </thead>
                    <tbody class="tabular-nums">
                        @forelse ($rows as $row)
                            <tr wire:key="analytics-{{ $row->getTable() }}-{{ $row->id }}" class="border-t border-gray-200 dark:border-gray-700">
                                <th scope="row" class="p-4 font-medium">{{ $row->name }}</th>
                                <td class="p-4 text-right">{{ $row->orders_count }}</td>
                                <td class="whitespace-nowrap p-4 text-right font-semibold">{{ number_format($row->revenue_kopecks / 100, 2, ',', ' ') }} ₽</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="p-5 text-center text-gray-500">Записей пока нет</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>
</x-admin-layout>
