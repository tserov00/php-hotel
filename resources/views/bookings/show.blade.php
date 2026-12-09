<x-admin-layout :title="'Бронирование №'.$booking->id" section="bookings" description="Поездка, гость и оплата">
    <x-slot name="actions"><a class="hotel-button hotel-button--secondary" href="{{ route('bookings.index') }}">Все бронирования</a></x-slot>

    <section class="hotel-panel admin-panel">
        <div class="admin-panel__heading">
            <h2 class="hotel-section-title">{{ $booking->room?->roomType?->name ?? 'Детали бронирования' }}</h2>
            <span class="hotel-badge admin-badge {{ $booking->status === \App\Enums\BookingStatus::confirmed ? '' : 'hotel-badge--muted' }}">{{ $booking->status === \App\Enums\BookingStatus::confirmed ? 'Подтверждено' : 'Отменено' }}</span>
        </div>
        <dl class="admin-details">
            <div><dt>Гость</dt><dd><a class="admin-link" href="{{ route('users.show', $booking->user_id) }}">{{ $booking->user?->name ?? '—' }}</a></dd></div>
            <div><dt>Email</dt><dd>{{ $booking->user?->email ?? '—' }}</dd></div>
            <div><dt>Комната</dt><dd><a class="admin-link" href="{{ route('rooms.show', $booking->room_id) }}">№ {{ $booking->room?->number ?? '—' }}</a></dd></div>
            <div><dt>Количество гостей</dt><dd>{{ $booking->guests_count }}</dd></div>
            <div><dt>Заезд</dt><dd>{{ \Carbon\Carbon::parse($booking->check_in)->format('d.m.Y') }}</dd></div>
            <div><dt>Выезд</dt><dd>{{ \Carbon\Carbon::parse($booking->check_out)->format('d.m.Y') }}</dd></div>
            <div><dt>Стоимость проживания</dt><dd>{{ number_format((float) ($booking->payment?->amount ?? 0), 2, ',', ' ') }}</dd></div>
            <div><dt>Платёж</dt><dd>
                @if ($booking->payment)
                    <a class="admin-link" href="{{ route('payments.show', $booking->payment->id) }}">#{{ $booking->payment->id }} · {{ $booking->payment->method === \App\Enums\PaymentMethod::card ? 'Карта' : 'Наличные' }}</a>
                @else
                    —
                @endif
            </dd></div>
            <div class="admin-details__wide"><dt>Комментарий</dt><dd class="admin-prose">{{ $booking->comment ?: 'Комментарий не указан' }}</dd></div>
        </dl>
        @if ($booking->status === \App\Enums\BookingStatus::confirmed)
            <div class="admin-actions admin-actions--footer">
                <form method="POST" action="{{ route('bookings.cancel') }}" onsubmit="return confirm('Отменить бронирование?')">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="bookingId" value="{{ $booking->id }}">
                    <button class="hotel-button hotel-button--danger" type="submit">Отменить бронирование</button>
                </form>
            </div>
        @endif
    </section>

    <section class="hotel-panel service-orders">
        <h2 class="hotel-section-title">Услуги к бронированию</h2>
        @include('services._orders', ['bookedServices' => $booking->bookedServices])
    </section>
</x-admin-layout>
