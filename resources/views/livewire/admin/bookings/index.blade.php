<x-admin-layout title="Бронирования" section="bookings" :archive="$archive" description="Все бронирования гостей гостиницы">
    <x-admin-table :records="$bookings" :archive="$archive" :today="$todayOnly">
        @unless ($archive)
            <x-slot:filters>
                <label class="inline-flex min-h-11 cursor-pointer items-center gap-2 text-sm font-medium">
                    <input type="checkbox" wire:model.live="todayOnly"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700">
                    Только на сегодня
                </label>
            </x-slot:filters>
        @endunless
        <caption>{{ $archive ? 'Архив · ' : '' }}Всего бронирований: {{ $bookings->total() }}</caption>
        <thead><tr><th scope="col">Бронь</th><th scope="col">Гость</th><th scope="col">Комната</th><th scope="col">Даты</th><th scope="col">Гостей</th><th scope="col">Стоимость</th><th scope="col">Статус</th><th scope="col">Действия</th></tr></thead>
        <tbody>
            @foreach ($bookings as $booking)
                <tr wire:key="row-{{ $booking->id }}">
                    <td><a class="
                        font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                        focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                    " href="{{ route('bookings.show', $booking->id) }}">#{{ $booking->id }}</a></td>
                    <td><span class="font-semibold">{{ $booking->user?->name ?? '—' }}</span><span class="mt-1 block text-[0.8125rem] [overflow-wrap:anywhere] text-gray-600 dark:text-gray-300">{{ $booking->user?->email ?? '—' }}</span></td>
                    <td><span class="font-semibold">№ {{ $booking->room?->number ?? '—' }}</span><span class="mt-1 block text-[0.8125rem] [overflow-wrap:anywhere] text-gray-600 dark:text-gray-300">{{ $booking->room?->roomType?->name ?? '—' }}</span></td>
                    <td class="whitespace-nowrap">{{ \Carbon\Carbon::parse($booking->check_in)->format('d.m.Y') }}<span class="mt-1 block text-[0.8125rem] [overflow-wrap:anywhere] text-gray-600 dark:text-gray-300">до {{ \Carbon\Carbon::parse($booking->check_out)->format('d.m.Y') }}</span></td>
                    <td>{{ $booking->guests_count }}</td>
                    <td class="whitespace-nowrap font-semibold">{{ number_format((float) ($booking->payment?->amount ?? 0), 2, ',', ' ') }}</td>
                    <td><span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold inline-flex whitespace-nowrap {{ $booking->status === \App\Enums\BookingStatus::confirmed ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">{{ $booking->status === \App\Enums\BookingStatus::confirmed ? 'Подтверждено' : 'Отменено' }}</span></td>
                    <td><div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('bookings.show', $booking->id) }}"
                           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Открыть</a>
                        @if (!$booking->trashed() && $booking->status === \App\Enums\BookingStatus::confirmed && !$booking->hasCheckInStarted())
                            <button type="button" wire:click="cancelBooking({{ $booking->id }})"
                                    wire:confirm="Отменить бронирование и все активные услуги с возвратом платежей?"
                                    class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                                           border-transparent bg-red-600 text-white hover:bg-red-700">Отменить</button>
                        @elseif (!$booking->trashed() && $booking->status === \App\Enums\BookingStatus::confirmed)
                            <span class="text-xs text-gray-500 dark:text-gray-400">Отмена недоступна с даты заезда</span>
                        @endif
                        @if (!$booking->trashed())
                            <button type="button" wire:click="archiveRecord({{ $booking->id }})"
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
