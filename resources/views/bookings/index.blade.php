<x-admin-layout title="Бронирования" section="bookings" description="Все бронирования гостей гостиницы">
    @if ($bookings->isEmpty())
        <x-admin-empty title="Бронирований пока нет" description="Здесь появятся бронирования, оформленные гостями." />
    @else
        <div class="hotel-panel admin-table-scroll">
            <table class="admin-table">
                <caption>Всего бронирований: {{ $bookings->count() }}</caption>
                <thead><tr><th scope="col">Бронь</th><th scope="col">Гость</th><th scope="col">Комната</th><th scope="col">Даты</th><th scope="col">Гостей</th><th scope="col">Стоимость</th><th scope="col">Статус</th><th scope="col">Действия</th></tr></thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td><a class="admin-link" href="{{ route('bookings.show', $booking->id) }}">#{{ $booking->id }}</a></td>
                            <td><span class="admin-table__primary">{{ $booking->user?->name ?? '—' }}</span><span class="admin-table__secondary">{{ $booking->user?->email ?? '—' }}</span></td>
                            <td><span class="admin-table__primary">№ {{ $booking->room?->number ?? '—' }}</span><span class="admin-table__secondary">{{ $booking->room?->roomType?->name ?? '—' }}</span></td>
                            <td class="admin-nowrap">{{ \Carbon\Carbon::parse($booking->check_in)->format('d.m.Y') }}<span class="admin-table__secondary">до {{ \Carbon\Carbon::parse($booking->check_out)->format('d.m.Y') }}</span></td>
                            <td>{{ $booking->guests_count }}</td>
                            <td class="admin-nowrap admin-table__primary">{{ number_format((float) ($booking->payment?->amount ?? 0), 2, ',', ' ') }}</td>
                            <td><span class="hotel-badge admin-badge {{ $booking->status === \App\Enums\BookingStatus::confirmed ? '' : 'hotel-badge--muted' }}">{{ $booking->status === \App\Enums\BookingStatus::confirmed ? 'Подтверждено' : 'Отменено' }}</span></td>
                            <td><div class="admin-actions">
                                <a class="hotel-button hotel-button--secondary admin-button--small" href="{{ route('bookings.show', $booking->id) }}">Открыть</a>
                                @if ($booking->status === \App\Enums\BookingStatus::confirmed)
                                    <form method="POST" action="{{ route('bookings.cancel') }}" onsubmit="return confirm('Отменить бронирование?')">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="bookingId" value="{{ $booking->id }}">
                                        <button class="hotel-button hotel-button--danger admin-button--small" type="submit">Отменить</button>
                                    </form>
                                @endif
                            </div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin-layout>
