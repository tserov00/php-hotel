<x-app-layout>
    <x-slot name="header">
        <div>
            <div>
                <p class="hotel-eyebrow">Личный кабинет</p>
                <h1 class="hotel-page-title">Мои бронирования</h1>
            </div>
        </div>
    </x-slot>

    <main class="hotel-page">
        <div class="hotel-container hotel-container--narrow">
            @if (session('status'))
                <div class="hotel-notice hotel-notice--success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->has('booking'))
                <div class="hotel-notice hotel-notice--error" role="alert">
                    {{ $errors->first('booking') }}
                </div>
            @endif

            @if ($bookings->isEmpty())
                <section class="hotel-panel hotel-empty-state">
                    <div class="hotel-empty-state__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9v11.25h13.5V9M9 20.25v-6h6v6" />
                        </svg>
                    </div>
                    <h2 class="hotel-empty-state__title">У вас пока нет бронирований</h2>
                    <p class="hotel-empty-state__copy">
                        Найдите подходящую комнату и оформите бронирование — здесь появится информация о вашей поездке.
                    </p>
                    <a
                        href="{{ route('search.index') }}"
                        class="hotel-button hotel-empty-state__action"
                    >
                        Найти комнату
                    </a>
                </section>
            @else
                <div class="hotel-results-heading">
                    <h2 class="hotel-results-heading__title">Всего бронирований: {{ $bookings->count() }}</h2>
                    <p class="hotel-results-heading__copy">Здесь отображаются ваши поездки и их текущий статус.</p>
                </div>

                <div class="hotel-booking-list">
                    @foreach ($bookings as $booking)
                        <article class="hotel-booking-card">
                            <div class="hotel-booking-card__body">
                                <div class="hotel-booking-card__heading">
                                    <div>
                                        <p class="hotel-booking-card__number">Бронирование №{{ $booking->id }}</p>
                                        <h3 class="hotel-booking-card__title">
                                            {{ $booking->room?->roomType?->name ?? 'Комната' }}
                                        </h3>
                                        <p class="hotel-booking-card__room">
                                            @if ($booking->room)
                                                Комната {{ $booking->room->number }}, этаж {{ $booking->room->floor }}
                                            @else
                                                Номер комнаты не указан
                                            @endif
                                        </p>
                                    </div>

                                    @if ($booking->status === \App\Enums\BookingStatus::confirmed)
                                        <span class="hotel-badge">Подтверждено</span>
                                    @else
                                        <span class="hotel-badge hotel-badge--muted">Отменено</span>
                                    @endif
                                </div>

                                <dl class="hotel-booking-card__details">
                                    <div>
                                        <dt class="hotel-card__meta-label">Заезд</dt>
                                        <dd class="hotel-card__meta-value">{{ \Illuminate\Support\Carbon::parse($booking->check_in)->format('d.m.Y') }}</dd>
                                    </div>
                                    <div>
                                        <dt class="hotel-card__meta-label">Выезд</dt>
                                        <dd class="hotel-card__meta-value">{{ \Illuminate\Support\Carbon::parse($booking->check_out)->format('d.m.Y') }}</dd>
                                    </div>
                                    <div>
                                        <dt class="hotel-card__meta-label">Гостей</dt>
                                        <dd class="hotel-card__meta-value">{{ $booking->guests_count }}</dd>
                                    </div>
                                    <div>
                                        <dt class="hotel-card__meta-label">Стоимость</dt>
                                        <dd class="hotel-card__meta-value">{{ number_format((float) ($booking->payment?->amount ?? 0), 2, ',', ' ') }}</dd>
                                    </div>
                                </dl>

                                @if ($booking->comment)
                                    <p class="hotel-booking-card__comment">
                                        <strong>Комментарий:</strong>
                                        {{ $booking->comment }}
                                    </p>
                                @endif

                                <div class="hotel-booking-card__actions">
                                    <a class="hotel-button hotel-button--secondary" href="{{ route('services.index', $booking->id) }}">
                                        Услуги @if ($booking->booked_services_count > 0) ({{ $booking->booked_services_count }}) @endif
                                    </a>
                                    @if ($booking->status === \App\Enums\BookingStatus::confirmed)
                                        <form
                                            method="POST"
                                            action="{{ route('bookings.cancel') }}"
                                            onsubmit="return confirm('Вы уверены, что хотите отменить бронирование?')"
                                        >
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="bookingId" value="{{ $booking->id }}">
                                            <button type="submit" class="hotel-button hotel-button--danger">
                                                Отменить бронирование
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
</x-app-layout>
