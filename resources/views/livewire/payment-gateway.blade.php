<x-page>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Платёжный шлюз</p>
                <h1 class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-50">Оплата заказа</h1>
            </div>
            @isset($expiresAt)
                <div class="inline-flex w-fit items-center gap-3 rounded-xl bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-900 dark:bg-indigo-950 dark:text-indigo-100">
                    <span class="text-lg font-semibold tabular-nums" role="timer" aria-label="Осталось на оплату"
                          wire:ignore data-hold-timer="{{ $expiresAt->getTimestampMs() - now()->getTimestampMs() }}">
                        {{ gmdate('i:s', max(0, $expiresAt->timestamp - time())) }}
                    </span>
                </div>
            @endisset
        </div>
    </x-slot>

    <section class="px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-5xl">
            <div class="mb-4 rounded-xl border p-4 text-sm border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-950 dark:text-red-200" role="alert" tabindex="-1" data-payment-errors @if (!$errors->any()) hidden @endif>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="grid items-start gap-6 md:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)]">
                <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm" aria-labelledby="checkout-order-title">
                    @if ($roomType->photo_path)
                        <img
                            src="{{ asset($roomType->photo_path) }}"
                            alt="{{ $roomType->name }}"
                            class="h-60 w-full object-cover"
                        >
                    @endif

                    <div class="p-6 md:p-8">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Ваш заказ</p>
                        <h2 id="checkout-order-title" class="mt-3 text-[1.375rem] font-semibold text-gray-900 dark:text-gray-50">{{ $service?->name ?? $roomType->name }}</h2>
                        @if ($service)
                            <p class="mt-4 text-sm leading-relaxed [overflow-wrap:anywhere] text-gray-600 dark:text-gray-300">{{ $service->description }}</p>
                            <p class="mt-4 text-sm leading-relaxed [overflow-wrap:anywhere] text-gray-600 dark:text-gray-300">Бронирование №{{ $booking->id }} · {{ $roomType->name }}</p>
                        @endif

                        <dl class="
                            mt-6 grid grid-cols-2 gap-5 border-y border-gray-200 dark:border-gray-700 py-6 [&_dt]:text-sm
                            [&_dt]:text-gray-500 dark:[&_dt]:text-gray-400 [&_dd]:mt-1.5 [&_dd]:font-semibold
                            [&_dd]:text-gray-900 dark:[&_dd]:text-gray-50
                        ">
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

                        @isset($bookingOrder)
                            <dl class="mt-5 space-y-3 border-b border-gray-200 pb-5 text-sm dark:border-gray-700">
                                <div class="flex justify-between gap-4">
                                    <dt>Проживание</dt>
                                    <dd class="whitespace-nowrap font-semibold">{{ number_format((float) (string) $bookingOrder['booking_amount'], 2, ',', ' ') }}</dd>
                                </div>
                                @foreach ($bookingOrder['services'] as $item)
                                    <div class="flex justify-between gap-4">
                                        <dt>{{ $item['service']->name }} · {{ $item['quantity'] }} ед.</dt>
                                        <dd class="whitespace-nowrap font-semibold">{{ number_format((float) (string) $item['amount'], 2, ',', ' ') }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        @endisset

                        @if ($comment)
                            <p class="mt-4 text-sm leading-relaxed [overflow-wrap:anywhere] text-gray-600 dark:text-gray-300">{{ $comment }}</p>
                        @endif

                        @if ($checkoutDescription)
                            <p class="mt-4 text-sm leading-relaxed [overflow-wrap:anywhere] text-gray-600 dark:text-gray-300">
                                {{ $checkoutDescription }}
                            </p>
                        @endif
                    </div>
                </section>

                <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-6 md:p-8" aria-labelledby="checkout-payment-title">
                    <div class="flex items-center justify-between">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl border border-gray-200 dark:border-gray-700 text-indigo-600 [&_svg]:h-7 [&_svg]:w-7" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <rect x="3" y="5" width="18" height="14" rx="3" />
                                <path d="M3 10h18M7 15h4" />
                            </svg>
                        </div>
                    </div>

                    <h2 id="checkout-payment-title" class="mt-3 text-[1.375rem] font-semibold text-gray-900 dark:text-gray-50">Оплата картой</h2>

                    <div class="
                        my-6 grid gap-1.5 border-y border-gray-200 dark:border-gray-700 py-6 [&_span]:text-[0.8125rem]
                        [&_span]:text-gray-500 dark:[&_span]:text-gray-400 [&_strong]:text-[2rem] [&_strong]:font-semibold
                        [&_strong]:[overflow-wrap:anywhere] [&_strong]:text-gray-900 dark:[&_strong]:text-gray-50
                    ">
                        <span>Итого к оплате</span>
                        <strong>{{ number_format((float) $amount, 2, ',', ' ') }}</strong>
                    </div>

                    <form wire:submit="pay" autocomplete="off" data-payment-form>
                        <div wire:ignore class="mb-6 grid gap-4">
                            <div class="min-w-0">
                                <label for="checkout-card-number" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Номер карты</label>
                                <input
                                    id="checkout-card-number"
                                    type="text"
                                    class="
                                        mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                                        focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                                        dark:text-white
                                    "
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

                            <div class="grid grid-cols-2 gap-4">
                                <div class="min-w-0">
                                    <label for="checkout-card-expiry" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Срок действия</label>
                                    <input
                                        id="checkout-card-expiry"
                                        type="text"
                                        class="
                                            mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                                            focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                                            dark:text-white
                                        "
                                        autocomplete="off"
                                        inputmode="numeric"
                                        minlength="5"
                                        maxlength="5"
                                        pattern="(0[1-9]|1[0-2])/[0-9]{2}"
                                        placeholder="ММ/ГГ"
                                        title="Введите срок действия в формате ММ/ГГ, например 09/29"
                                        data-card-expiry
                                        data-min-expiry="{{ now()->format('Y-m') }}"
                                        required
                                    >
                                </div>
                                <div class="min-w-0">
                                    <label for="checkout-card-cvc" class="block text-sm font-medium text-gray-700 dark:text-gray-200">CVC</label>
                                    <input
                                        id="checkout-card-cvc"
                                        type="password"
                                        class="
                                            mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                                            focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                                            dark:text-white
                                        "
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

                        <button type="submit" wire:loading.attr="disabled"
                                class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-12 px-6 py-2.5
                                       border-transparent bg-indigo-600 text-white hover:bg-indigo-700 w-full">{{ $errors->has('payment') ? 'Повторить оплату' : 'Оплатить' }}</button>
                    </form>

                    <a href="{{ $backUrl }}"
                       class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                              border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700 w-full mt-5">{{ $backLabel }}</a>
                </section>
            </div>
        </div>
    </section>
</x-page>
