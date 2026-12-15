<x-page>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Бронирование №{{ $booking->id }}</p>
                <h1 class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-50">Изменение питания</h1>
            </div>
            <a href="{{ auth()->user()->hasRole('admin') ? route('bookings.show', $booking->id) : route('services.index', $booking->id) }}"
               class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                      border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Вернуться к заказам</a>
        </div>
    </x-slot>

    <div class="px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-5xl">
            @if ($errors->any())
                <div class="mb-4 rounded-xl border p-4 text-sm border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-950 dark:text-red-200" role="alert">
                    <p>Не удалось изменить питание.</p>
                    <ul class="mt-2 list-disc ps-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm mb-6 p-6" aria-labelledby="current-meal-plan-title">
                <p class="text-sm text-gray-600 dark:text-gray-300">Текущий пакет питания</p>
                <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50" id="current-meal-plan-title">{{ $bookedService->service->name }}</h2>
                <dl class="mt-5 grid grid-cols-2 gap-4 border-t border-gray-200 dark:border-gray-700 pt-5 sm:grid-cols-4">
                    <div>
                        <dt class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Заезд</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ \Carbon\Carbon::parse($booking->check_in)->format('d.m.Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Выезд</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ \Carbon\Carbon::parse($booking->check_out)->format('d.m.Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Гостей</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ $booking->guests_count }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Стоимость пакета</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ number_format((float) $bookedService->price_per_unit * $bookedService->quantity, 2, ',', ' ') }}</dd>
                    </div>
                </dl>
            </section>

            @if ($booking->hasCheckInStarted())
                <div class="mb-4 rounded-xl border p-4 text-sm border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-950 dark:text-red-200" role="status">Дата заезда уже наступила. Изменить питание нельзя.</div>
            @elseif ($booking->status === \App\Enums\BookingStatus::canceled || $bookedService->status === \App\Enums\BookedServiceStatus::canceled)
                <div class="mb-4 rounded-xl border p-4 text-sm border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-950 dark:text-red-200" role="status">Бронирование или заказ питания отменён. Изменить питание нельзя.</div>
            @elseif ($mealPlans->isEmpty())
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Других пакетов питания пока нет.</p>
            @else
                <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm mb-6 p-6">
                    <form class="grid gap-5" wire:submit="checkout">

                        <fieldset class="grid gap-5 [&_legend]:mb-4">
                            <legend class="text-xl font-semibold text-gray-900 dark:text-gray-50">Выберите новый пакет</legend>
                            @foreach ($mealPlans as $mealPlan)
                                <label class="
                                    flex cursor-pointer items-start gap-4 rounded-xl border border-gray-200 dark:border-gray-700 p-5
                                    focus-within:!border-indigo-600 has-[:checked]:!border-indigo-600 [&_input]:mt-1 [&_input]:shrink-0
                                    [&_input]:text-indigo-600
                                ">
                                    <input type="radio" name="service_id" wire:model="serviceId" value="{{ $mealPlan->id }}" required>
                                    <span class="grid min-w-0 gap-1">
                                        <strong class="text-lg font-semibold text-gray-900 dark:text-gray-50">{{ $mealPlan->name }}</strong>
                                        <span class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ $mealPlan->description }}</span>
                                        <span class="mt-1 text-sm text-gray-600 dark:text-gray-300">Всего приёмов пищи: {{ $serviceQuantities[$mealPlan->id] }}</span>
                                        <strong class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-50">{{ number_format((float) $mealPlan->price_per_unit * $serviceQuantities[$mealPlan->id], 2, ',', ' ') }}</strong>
                                        <span class="mt-1 text-sm text-gray-600 dark:text-gray-300">Полная стоимость на всех гостей и весь период проживания</span>
                                    </span>
                                </label>
                            @endforeach
                        </fieldset>

                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Вы перейдёте на страницу оплаты полной стоимости нового пакета. После успешной оплаты предыдущий платёж будет возвращён, а питание изменено. Изменение доступно только до даты заезда.</p>
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-11 px-4 py-2.5 text-sm
                                       border-transparent bg-indigo-600 text-white hover:bg-indigo-700 w-full">Перейти к оплате нового пакета</button>
                    </form>
                </section>
            @endif
        </div>
    </div>
</x-page>
