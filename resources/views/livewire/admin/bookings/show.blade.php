<x-admin-layout :title="'Бронирование №'.$booking->id" section="bookings" description="Поездка, гость и оплата">
    <x-slot name="actions">
        <a href="{{ route('bookings.index', $booking->trashed() ? ['archive' => 1] : []) }}"
           class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                  border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Все бронирования</a>
        @if (!$booking->trashed())
            <button type="button" wire:click="archiveRecord({{ $booking->id }})"
                    wire:confirm="Отправить запись и связанные с ней записи в архив? Возврата оплаты не будет."
                    class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-9 whitespace-nowrap px-3 py-1.5 text-sm
                           border-transparent bg-red-600 text-white hover:bg-red-700">В архив</button>
        @endif
    </x-slot>

    <x-archive-notice :record="$booking" />

    <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm min-w-0 p-6 sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">{{ $booking->room?->roomType?->name ?? 'Детали бронирования' }}</h2>
            <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold inline-flex whitespace-nowrap {{ $booking->status === \App\Enums\BookingStatus::confirmed ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">{{ $booking->status === \App\Enums\BookingStatus::confirmed ? 'Подтверждено' : 'Отменено' }}</span>
        </div>
        <dl class="
            grid grid-cols-1 gap-6 sm:grid-cols-2 [&_dt]:mb-1.5 [&_dt]:text-[0.8125rem] [&_dt]:text-gray-600
            dark:[&_dt]:text-gray-300 [&_dd]:text-base [&_dd]:font-medium [&_dd]:[overflow-wrap:anywhere]
            [&_dd]:text-gray-900 dark:[&_dd]:text-gray-50
        ">
            <div><dt>Гость</dt><dd><a class="
                font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
            " href="{{ route('users.show', $booking->user_id) }}">{{ $booking->user?->name ?? '—' }}</a></dd></div>
            <div><dt>Email</dt><dd>{{ $booking->user?->email ?? '—' }}</dd></div>
            <div><dt>Комната</dt><dd><a class="
                font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
            " href="{{ route('rooms.show', $booking->room_id) }}">№ {{ $booking->room?->number ?? '—' }}</a></dd></div>
            <div><dt>Количество гостей</dt><dd>{{ $booking->guests_count }}</dd></div>
            <div><dt>Заезд</dt><dd>{{ \Carbon\Carbon::parse($booking->check_in)->format('d.m.Y') }}</dd></div>
            <div><dt>Выезд</dt><dd>{{ \Carbon\Carbon::parse($booking->check_out)->format('d.m.Y') }}</dd></div>
            <div><dt>Стоимость проживания</dt><dd>{{ number_format((float) ($booking->payment?->amount ?? 0), 2, ',', ' ') }}</dd></div>
            <div><dt>Платёж</dt><dd>
                @if ($booking->payment)
                    <a class="
                        font-semibold text-indigo-600 no-underline hover:underline focus-visible:outline
                        focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                    " href="{{ route('payments.show', $booking->payment->id) }}">#{{ $booking->payment->id }} · {{ $booking->payment->method === \App\Enums\PaymentMethod::card ? 'Карта' : 'Наличные' }}</a>
                @else
                    —
                @endif
            </dd></div>
            <div class="col-span-full"><dt>Комментарий</dt><dd class="whitespace-pre-line leading-relaxed">{{ $booking->comment ?: 'Комментарий не указан' }}</dd></div>
        </dl>
        @if (!$booking->trashed() && $booking->status === \App\Enums\BookingStatus::confirmed && !$booking->hasCheckInStarted())
            <div class="flex flex-wrap items-center gap-2.5 mt-7 border-t border-gray-200 dark:border-gray-700 pt-6">
                <button type="button" wire:click="cancelBooking({{ $booking->id }})"
                        wire:confirm="Отменить бронирование и все активные услуги с возвратом платежей?"
                        class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-11 px-4 py-2.5 text-sm
                               border-transparent bg-red-600 text-white hover:bg-red-700">Отменить бронирование</button>
            </div>
        @elseif (!$booking->trashed() && $booking->status === \App\Enums\BookingStatus::confirmed)
            <p class="mt-6 text-sm text-gray-500 dark:text-gray-400">Отмена недоступна с даты заезда.</p>
        @endif
    </section>

    <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm mb-6 p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">Услуги к бронированию</h2>
        @if ($booking->bookedServices->whereNull('deleted_at')->isNotEmpty() || $booking->bookedServices->isEmpty())
            <x-service-orders :booking="$booking" :booked-services="$booking->bookedServices->whereNull('deleted_at')" :admin-view="true" />
        @endif
        @if ($booking->bookedServices->whereNotNull('deleted_at')->isNotEmpty())
            <details class="mt-6" @if ($booking->trashed()) open @endif>
                <summary class="cursor-pointer font-semibold">Архив заказов услуг ({{ $booking->bookedServices->whereNotNull('deleted_at')->count() }})</summary>
                <x-service-orders :booking="$booking" :booked-services="$booking->bookedServices->whereNotNull('deleted_at')" :admin-view="true" />
            </details>
        @endif
    </section>
</x-admin-layout>
