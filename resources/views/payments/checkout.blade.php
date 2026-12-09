<x-app-layout>
    <x-slot name="header">
        <div class="hotel-page-header">
            <div>
                <p class="hotel-eyebrow">Платёжный шлюз</p>
                <h1 class="hotel-page-title">Оплата заказа</h1>
            </div>
        </div>
    </x-slot>

    <section class="hotel-page">
        <div class="hotel-container checkout-container">
            <div class="hotel-notice hotel-notice--error" role="alert" tabindex="-1" data-payment-errors @if (!$errors->any()) hidden @endif>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="checkout-grid">
                <section class="hotel-panel checkout-order" aria-labelledby="checkout-order-title">
                    @if ($roomType->photo_path)
                        <img
                            src="{{ asset($roomType->photo_path) }}"
                            alt="{{ $roomType->name }}"
                            class="checkout-order__photo"
                        >
                    @endif

                    <div class="checkout-order__body">
                        <p class="hotel-eyebrow">Ваш заказ</p>
                        <h2 id="checkout-order-title" class="checkout-title">{{ $service?->name ?? $roomType->name }}</h2>
                        @if ($service)
                            <p class="checkout-copy">{{ $service->description }}</p>
                            <p class="checkout-copy">Бронирование №{{ $booking->id }} · {{ $roomType->name }}</p>
                        @endif

                        <dl class="checkout-details">
                            <div>
                                <dt>Заезд</dt>
                                <dd>{{ $checkIn->format('d.m.Y') }}</dd>
                            </div>
                            <div>
                                <dt>Выезд</dt>
                                <dd>{{ $checkOut->format('d.m.Y') }}</dd>
                            </div>
                            <div>
                                <dt>Гостей</dt>
                                <dd>{{ $guests }}</dd>
                            </div>
                            <div>
                                <dt>Ночей</dt>
                                <dd>{{ $nights }}</dd>
                            </div>
                            @if ($service)
                                <div>
                                    <dt>Количество</dt>
                                    <dd>{{ $quantity }}</dd>
                                </div>
                                <div>
                                    <dt>Цена за единицу</dt>
                                    <dd>{{ number_format((float) $service->price_per_unit, 2, ',', ' ') }}</dd>
                                </div>
                            @endif
                        </dl>

                        @if ($comment)
                            <p class="checkout-copy">{{ $comment }}</p>
                        @endif

                        <p class="checkout-copy">
                            {{ $checkoutDescription }}
                        </p>
                    </div>
                </section>

                <section class="hotel-panel checkout-payment" aria-labelledby="checkout-payment-title">
                    <div class="checkout-payment__heading">
                        <div class="checkout-payment__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <rect x="3" y="5" width="18" height="14" rx="3" />
                                <path d="M3 10h18M7 15h4" />
                            </svg>
                        </div>
                    </div>

                    <h2 id="checkout-payment-title" class="checkout-title">Оплата картой</h2>

                    <div class="checkout-total">
                        <span>Итого к оплате</span>
                        <strong>{{ number_format((float) $amount, 2, ',', ' ') }}</strong>
                    </div>

                    <form method="POST" action="{{ $paymentAction }}" autocomplete="off" data-payment-form data-login-url="{{ route('login') }}">
                        @csrf
                        @foreach ($paymentFields as $name => $value)
                            <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                        @endforeach

                        {{-- У демонстрационных полей нет name, поэтому их значения не отправляются с формой. --}}
                        <div class="checkout-card-fields">
                            <div class="hotel-field">
                                <label for="checkout-card-number" class="hotel-label">Номер карты</label>
                                <input
                                    id="checkout-card-number"
                                    type="text"
                                    class="hotel-input"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    minlength="19"
                                    maxlength="19"
                                    pattern="[0-9]{4}( [0-9]{4}){3}"
                                    placeholder="1234 5678 9012 3456"
                                    title="Введите ровно 16 цифр"
                                    data-card-number
                                    required
                                >
                            </div>

                            <div class="checkout-card-row">
                                <div class="hotel-field">
                                    <label for="checkout-card-expiry" class="hotel-label">Срок действия</label>
                                    <input
                                        id="checkout-card-expiry"
                                        type="month"
                                        class="hotel-input"
                                        autocomplete="off"
                                        min="{{ now()->format('Y-m') }}"
                                        required
                                    >
                                </div>
                                <div class="hotel-field">
                                    <label for="checkout-card-cvc" class="hotel-label">CVC</label>
                                    <input
                                        id="checkout-card-cvc"
                                        type="password"
                                        class="hotel-input"
                                        inputmode="numeric"
                                        autocomplete="off"
                                        minlength="3"
                                        maxlength="3"
                                        pattern="[0-9]{3}"
                                        placeholder="123"
                                        title="Введите ровно 3 цифры"
                                        data-card-cvc
                                        required
                                    >
                                </div>
                            </div>

                        </div>

                        <button type="submit" class="hotel-button hotel-button--wide hotel-button--large">
                            {{ $errors->has('payment') ? 'Повторить оплату' : 'Оплатить' }}
                        </button>
                    </form>

                    <a
                        href="{{ $backUrl }}"
                        class="hotel-button hotel-button--secondary hotel-button--wide checkout-back"
                    >
                        {{ $backLabel }}
                    </a>
                </section>
            </div>
        </div>
    </section>
</x-app-layout>
