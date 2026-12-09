<x-app-layout>
    <x-slot name="header">
        <div class="hotel-page-header">
            <div>
                <p class="hotel-eyebrow">Личный кабинет</p>
                <h1 class="hotel-page-title">Услуги для вашего проживания</h1>
            </div>
            <a class="hotel-button hotel-button--secondary" href="{{ route('bookings.mine') }}">Мои бронирования</a>
        </div>
    </x-slot>

    <div class="hotel-page">
        <div class="hotel-container hotel-container--wide">
            @if (session('status'))
                <div class="hotel-notice hotel-notice--success" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="hotel-notice hotel-notice--error" role="alert">
                    <p>Не удалось выполнить действие с услугой.</p>
                    <ul class="hotel-alert__list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="hotel-panel service-booking" aria-labelledby="service-booking-title">
                <div class="service-booking__heading">
                    <div>
                        <p class="hotel-booking-card__number">Бронирование №{{ $booking->id }}</p>
                        <h2 class="hotel-section-title" id="service-booking-title">{{ $booking->room?->roomType?->name ?? 'Комната' }}</h2>
                    </div>
                    @if ($booking->status === \App\Enums\BookingStatus::confirmed)
                        <span class="hotel-badge">Подтверждено</span>
                    @else
                        <span class="hotel-badge hotel-badge--muted">Отменено</span>
                    @endif
                </div>
                <dl class="service-booking__details">
                    <div>
                        <dt class="hotel-card__meta-label">Заезд</dt>
                        <dd class="hotel-card__meta-value">{{ \Carbon\Carbon::parse($booking->check_in)->format('d.m.Y') }}</dd>
                    </div>
                    <div>
                        <dt class="hotel-card__meta-label">Выезд</dt>
                        <dd class="hotel-card__meta-value">{{ \Carbon\Carbon::parse($booking->check_out)->format('d.m.Y') }}</dd>
                    </div>
                    <div>
                        <dt class="hotel-card__meta-label">Гостей</dt>
                        <dd class="hotel-card__meta-value">{{ $booking->guests_count }}</dd>
                    </div>
                    <div>
                        <dt class="hotel-card__meta-label">Ночей</dt>
                        <dd class="hotel-card__meta-value">{{ $nights }}</dd>
                    </div>
                </dl>
            </section>

            @if ($booking->status === \App\Enums\BookingStatus::confirmed)
                <section class="service-section" aria-labelledby="service-catalog-title">
                    <div class="hotel-results-heading">
                        <h2 class="hotel-results-heading__title" id="service-catalog-title">Добавьте удобства к поездке</h2>
                        <p class="hotel-results-heading__copy">Питание оформляется на всех гостей и весь срок проживания. Для остальных услуг укажите нужное количество.</p>
                    </div>

                    <div class="hotel-room-grid">
                        @forelse ($services as $service)
                            @php
                                $isPrevious = old('service_id') == $service->id;
                                $isMealPlan = $service->isMealPlan();
                                $quantity = $serviceQuantities[$service->id];

                                if (!$isMealPlan && $isPrevious) {
                                    $quantity = max(1, (int) old('quantity', 1));
                                }
                            @endphp

                            <article class="hotel-panel service-card">
                                <div class="service-card__heading">
                                    <h3 class="hotel-room-card__title">{{ $service->name }}</h3>
                                </div>
                                <p class="service-card__description">{{ $service->description }}</p>
                                <div class="service-card__price">
                                    <strong class="hotel-price__value">{{ number_format((float) $service->price_per_unit, 2, ',', ' ') }}</strong>
                                    <span class="hotel-muted-copy">
                                        @switch($service->code)
                                            @case('breakfast')
                                            @case('breakfast_dinner')
                                            @case('meals') за один приём пищи для одного гостя @break
                                            @case('crib') за одну кроватку на весь период @break
                                            @case('cleaning') за одну уборку @break
                                            @case('laundry') за одну загрузку белья @break
                                            @default за единицу
                                        @endswitch
                                    </span>
                                </div>

                                <form class="service-card__form" method="POST" action="{{ route('services.store', $booking->id) }}"
                                    x-data="{ quantity: {{ $quantity }} }">
                                    @csrf
                                    <input type="hidden" name="service_id" value="{{ $service->id }}">

                                    @if ($isMealPlan)
                                        <p class="hotel-muted-copy">Для {{ $booking->guests_count }} гостей на {{ $nights }} ноч.</p>
                                        <p class="hotel-muted-copy">Всего приёмов пищи: {{ $quantity }}.</p>
                                    @else
                                        <div class="hotel-field">
                                            <label class="hotel-label" for="quantity-{{ $service->id }}">Количество</label>
                                            <input class="hotel-input" id="quantity-{{ $service->id }}" name="quantity" type="number"
                                                min="1" max="4294967295" step="1" required value="{{ $quantity }}" x-model.number="quantity">
                                        </div>
                                    @endif

                                    <div class="service-card__total" x-cloak>
                                        <span>Итого</span>
                                        <strong x-text="new Intl.NumberFormat('ru-RU', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format({{ (float) $service->price_per_unit }} * quantity)"></strong>
                                    </div>
                                    @if ($isMealPlan && $hasMealPlan)
                                        <p class="hotel-muted-copy">Пакет питания уже оформлен. До даты заезда его можно изменить в списке заказов ниже.</p>
                                    @else
                                        <button class="hotel-button hotel-button--wide" type="submit">Перейти к оплате</button>
                                    @endif
                                </form>
                            </article>
                        @empty
                            <p class="hotel-muted-copy">Пока нет доступных услуг.</p>
                        @endforelse
                    </div>
                </section>
            @else
                <div class="hotel-notice hotel-notice--error" role="status">Бронирование отменено. Добавить новые услуги нельзя.</div>
            @endif

            <section class="hotel-panel service-orders" aria-labelledby="service-orders-title">
                <h2 class="hotel-section-title" id="service-orders-title">Оформленные услуги</h2>
                @include('services._orders', ['bookedServices' => $booking->bookedServices])
            </section>
        </div>
    </div>
</x-app-layout>
