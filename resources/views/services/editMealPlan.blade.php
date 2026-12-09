<x-app-layout>
    <x-slot name="header">
        <div class="hotel-page-header">
            <div>
                <p class="hotel-eyebrow">Бронирование №{{ $booking->id }}</p>
                <h1 class="hotel-page-title">Изменение питания</h1>
            </div>
            <a class="hotel-button hotel-button--secondary"
                href="{{ auth()->user()->hasRole('admin') ? route('bookings.show', $booking->id) : route('services.index', $booking->id) }}">
                Вернуться к заказам
            </a>
        </div>
    </x-slot>

    <div class="hotel-page">
        <div class="hotel-container hotel-container--narrow">
            @if ($errors->any())
                <div class="hotel-notice hotel-notice--error" role="alert">
                    <p>Не удалось изменить питание.</p>
                    <ul class="hotel-alert__list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="hotel-panel service-booking" aria-labelledby="current-meal-plan-title">
                <p class="hotel-booking-card__number">Текущий пакет питания</p>
                <h2 class="hotel-section-title" id="current-meal-plan-title">{{ $bookedService->service->name }}</h2>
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
                        <dt class="hotel-card__meta-label">Стоимость пакета</dt>
                        <dd class="hotel-card__meta-value">{{ number_format((float) $bookedService->price_per_unit * $bookedService->quantity, 2, ',', ' ') }}</dd>
                    </div>
                </dl>
            </section>

            @if ($booking->hasCheckInStarted())
                <div class="hotel-notice hotel-notice--error" role="status">Дата заезда уже наступила. Изменить питание нельзя.</div>
            @elseif ($booking->status === \App\Enums\BookingStatus::canceled || $bookedService->status === \App\Enums\BookedServiceStatus::canceled)
                <div class="hotel-notice hotel-notice--error" role="status">Бронирование или заказ питания отменён. Изменить питание нельзя.</div>
            @elseif ($mealPlans->isEmpty())
                <p class="hotel-muted-copy">Других пакетов питания пока нет.</p>
            @else
                <section class="hotel-panel service-booking">
                    <form class="service-change-form" method="POST" action="{{ route('services.mealPlan.update', $bookedService->id) }}">
                        @csrf
                        @method('PUT')

                        <fieldset class="meal-plan-options">
                            <legend class="hotel-section-title">Выберите новый пакет</legend>
                            @foreach ($mealPlans as $mealPlan)
                                <label class="meal-plan-option">
                                    <input type="radio" name="service_id" value="{{ $mealPlan->id }}" required @checked(old('service_id') == $mealPlan->id)>
                                    <span class="meal-plan-option__body">
                                        <strong class="hotel-room-card__title">{{ $mealPlan->name }}</strong>
                                        <span class="hotel-muted-copy">{{ $mealPlan->description }}</span>
                                        <span class="hotel-muted-copy">Всего приёмов пищи: {{ $serviceQuantities[$mealPlan->id] }}</span>
                                        <strong class="hotel-price__value">{{ number_format((float) $mealPlan->price_per_unit * $serviceQuantities[$mealPlan->id], 2, ',', ' ') }}</strong>
                                        <span class="hotel-muted-copy">Полная стоимость на всех гостей и весь период проживания</span>
                                    </span>
                                </label>
                            @endforeach
                        </fieldset>

                        <p class="hotel-muted-copy">Вы перейдёте на страницу оплаты полной стоимости нового пакета. После успешной оплаты предыдущий платёж будет возвращён, а питание изменено. Изменение доступно только до даты заезда.</p>
                        <button class="hotel-button hotel-button--wide" type="submit">Перейти к оплате нового пакета</button>
                    </form>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
