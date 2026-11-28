<x-app-layout>
    <x-slot name="header">
        <div class="hotel-page-header">
            <div>
                <p class="hotel-eyebrow">Hotel</p>
                <h1 class="hotel-page-title">Доступные типы комнат</h1>
            </div>
            <a
                href="{{ route('search.index', ['check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString(), 'guests' => $guests]) }}"
                class="hotel-button hotel-button--secondary"
            >
                Изменить поиск
            </a>
        </div>
    </x-slot>

    <main class="hotel-page">
        <div class="hotel-container hotel-container--wide">
            <section class="hotel-panel hotel-trip-summary">
                <div>
                    <p class="hotel-trip-summary__label">Заезд</p>
                    <p class="hotel-trip-summary__value">{{ $checkIn->format('d.m.Y') }}</p>
                </div>
                <div>
                    <p class="hotel-trip-summary__label">Выезд</p>
                    <p class="hotel-trip-summary__value">{{ $checkOut->format('d.m.Y') }}</p>
                </div>
                <div>
                    <p class="hotel-trip-summary__label">Гостей</p>
                    <p class="hotel-trip-summary__value">{{ $guests }}</p>
                </div>
                <div>
                    <p class="hotel-trip-summary__label">Ночей</p>
                    <p class="hotel-trip-summary__value">{{ $nights }}</p>
                </div>
            </section>

            @if ($roomTypes->isEmpty())
                <section class="hotel-panel hotel-empty-state">
                    <div class="hotel-empty-state__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9v11.25h13.5V9M9 20.25v-6h6v6" />
                        </svg>
                    </div>
                    <h2 class="hotel-empty-state__title">Подходящих комнат не найдено</h2>
                    <p class="hotel-empty-state__copy">
                        Попробуйте изменить даты поездки или количество гостей.
                    </p>
                    <a
                        href="{{ route('search.index', ['check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString(), 'guests' => $guests]) }}"
                        class="hotel-button hotel-empty-state__action"
                    >
                        Изменить параметры
                    </a>
                </section>
            @else
                <div class="hotel-results-heading">
                    <div>
                        <h2 class="hotel-results-heading__title">Найдено вариантов: {{ $roomTypes->count() }}</h2>
                        <p class="hotel-results-heading__copy">Цена указана за одну ночь.</p>
                    </div>
                </div>

                <div class="hotel-room-grid">
                    @foreach ($roomTypes as $roomType)
                        <article class="hotel-room-card">
                            @if (filled($roomType->photo_path))
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($roomType->photo_path) }}"
                                    alt="{{ $roomType->name }}"
                                    class="hotel-room-card__image"
                                >
                            @else
                                <div class="hotel-room-card__placeholder">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9v11.25h13.5V9M9 20.25v-6h6v6" />
                                    </svg>
                                </div>
                            @endif

                            <div class="hotel-room-card__body">
                                <div class="hotel-room-card__heading">
                                    <h3 class="hotel-room-card__title">{{ $roomType->name }}</h3>
                                    <span class="hotel-badge">Доступен</span>
                                </div>

                                @if ($roomType->description)
                                    <p class="hotel-room-card__description">{{ $roomType->description }}</p>
                                @endif

                                <dl class="hotel-room-card__details">
                                    <div>
                                        <dt class="hotel-card__meta-label">Вместимость</dt>
                                        <dd class="hotel-card__meta-value">До {{ $roomType->capacity }} гостей</dd>
                                    </div>
                                    <div>
                                        <dt class="hotel-card__meta-label">Площадь</dt>
                                        <dd class="hotel-card__meta-value">{{ $roomType->area }} м²</dd>
                                    </div>
                                </dl>

                                <div class="hotel-room-card__footer">
                                    <div>
                                        <p class="hotel-price__label">Цена за ночь</p>
                                        <p class="hotel-price__value">{{ number_format((float) $roomType->price_per_night, 2, ',', ' ') }}</p>
                                    </div>
                                    <a
                                        href="{{ route('bookings.create', ['room_type_id' => $roomType->id, 'check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString(), 'guests_count' => $guests]) }}"
                                        class="hotel-button"
                                    >
                                        Забронировать
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
</x-app-layout>
