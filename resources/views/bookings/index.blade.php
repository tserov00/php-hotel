<x-admin-layout title="Бронирования" section="bookings" :archive="$archive" description="Все бронирования гостей гостиницы">
    @if ($bookings->isEmpty() && !$todayOnly)
        <x-admin-empty :title="$archive ? 'Архив пуст' : 'Записей пока нет'" description="" />
    @else
        <div class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-x-auto">
            <x-admin-table :empty-message="$bookings->total() === 0 ? 'На сегодня нет подтверждённых бронирований' : null">
                @unless ($archive)
                    <x-slot:filters>
                        <form method="GET" action="{{ route('bookings.index') }}" class="shrink-0">
                            <label class="inline-flex min-h-11 cursor-pointer items-center gap-2 text-sm font-medium">
                                <input type="checkbox" name="today" value="1" @checked($todayOnly)
                                    onchange="this.form.requestSubmit()"
                                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700">
                                Только на сегодня
                            </label>
                        </form>
                    </x-slot:filters>
                @endunless
                <caption>{{ $archive ? 'Архив · ' : '' }}Всего бронирований: {{ $bookings->total() }}</caption>
                <thead><tr><th scope="col">Бронь</th><th scope="col">Гость</th><th scope="col">Комната</th><th scope="col">Даты</th><th scope="col">Гостей</th><th scope="col">Стоимость</th><th scope="col">Статус</th><th scope="col">Действия</th></tr></thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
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
                            <td><div class="flex flex-wrap items-center gap-2.5 [&_form]:m-0">
                                <x-button size="sm" variant="secondary" href="{{ route('bookings.show', $booking->id) }}">Открыть</x-button>
                                @if (!$booking->trashed() && $booking->status === \App\Enums\BookingStatus::confirmed && !$booking->hasCheckInStarted())
                                    <form method="POST" action="{{ route('bookings.cancel') }}" onsubmit="return confirm('Отменить бронирование и все активные услуги с возвратом платежей?')">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="bookingId" value="{{ $booking->id }}">
                                        <x-button size="sm" variant="danger" type="submit">Отменить</x-button>
                                    </form>
                                @elseif (!$booking->trashed() && $booking->status === \App\Enums\BookingStatus::confirmed)
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Отмена недоступна с даты заезда</span>
                                @endif
                                <x-archive-button :record="$booking" :action="route('bookings.destroy', $booking->id)" />
                            </div></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin-table>
        </div>
        <div class="mt-6">
            {{ $bookings->links() }}
        </div>
    @endif
</x-admin-layout>
