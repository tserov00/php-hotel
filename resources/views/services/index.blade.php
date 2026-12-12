<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Личный кабинет</p>
                <h1 class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-50">Услуги для вашего проживания</h1>
            </div>
            <x-button variant="secondary" href="{{ route('bookings.mine') }}">Мои бронирования</x-button>
        </div>
    </x-slot>

    <div class="px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-7xl">
            @if (session('status'))
                <div class="mb-4 rounded-xl border p-4 text-sm border-green-300 bg-green-50 text-green-800 dark:border-green-800 dark:bg-green-950 dark:text-green-200" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-xl border p-4 text-sm border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-950 dark:text-red-200" role="alert">
                    <p>Не удалось выполнить действие с услугой.</p>
                    <ul class="mt-2 list-disc ps-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm mb-6 p-6" aria-labelledby="service-booking-title">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Бронирование №{{ $booking->id }}</p>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50" id="service-booking-title">{{ $booking->room?->roomType?->name ?? 'Комната' }}</h2>
                    </div>
                    @if ($booking->status === \App\Enums\BookingStatus::confirmed)
                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold bg-green-50 text-green-700">Подтверждено</span>
                    @else
                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">Отменено</span>
                    @endif
                </div>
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
                        <dt class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Ночей</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ $nights }}</dd>
                    </div>
                </dl>
            </section>

            @if ($booking->status === \App\Enums\BookingStatus::confirmed)
                <section class="mb-8" aria-labelledby="service-catalog-title">
                    <div class="mb-5">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50" id="service-catalog-title">Добавьте удобства к поездке</h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Питание оформляется на всех гостей и весь срок проживания. Для остальных услуг укажите нужное количество.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @forelse ($services as $service)
                            @php
                                $isPrevious = old('service_id') == $service->id;
                                $isMealPlan = $service->isMealPlan();
                                $quantity = $serviceQuantities[$service->id];

                                if (!$isMealPlan && $isPrevious) {
                                    $quantity = max(1, (int) old('quantity', 1));
                                }
                            @endphp

                            <article class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm flex flex-col gap-4 p-6">
                                <div class="flex items-start justify-between gap-4">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50">{{ $service->name }}</h3>
                                </div>
                                <p class="text-sm leading-relaxed text-gray-600 dark:text-gray-300">{{ $service->description }}</p>
                                <div class="grid gap-1">
                                    <strong class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-50">{{ number_format((float) $service->price_per_unit, 2, ',', ' ') }}</strong>
                                    <span class="mt-1 text-sm text-gray-600 dark:text-gray-300">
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

                                <form class="mt-auto grid gap-4 border-t border-gray-200 dark:border-gray-700 pt-4" method="POST" action="{{ route('services.store', $booking->id) }}"
                                    x-data="{ quantity: {{ $quantity }} }">
                                    @csrf
                                    <input type="hidden" name="service_id" value="{{ $service->id }}">

                                    @if ($isMealPlan)
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Для {{ $booking->guests_count }} гостей на {{ $nights }} ноч.</p>
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Всего приёмов пищи: {{ $quantity }}.</p>
                                    @else
                                        <div class="min-w-0">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200" for="quantity-{{ $service->id }}">Количество</label>
                                            <input class="
                                                mt-2 block w-full rounded-xl border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm
                                                focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/25 dark:border-gray-600 dark:bg-gray-700
                                                dark:text-white
                                            " id="quantity-{{ $service->id }}" name="quantity" type="number"
                                                min="1" max="4294967295" step="1" required value="{{ $quantity }}" x-model.number="quantity">
                                        </div>
                                    @endif

                                    <div class="flex flex-wrap items-baseline justify-between gap-2 text-gray-900 dark:text-gray-50 [&_strong]:text-xl" x-cloak>
                                        <span>Итого</span>
                                        <strong x-text="new Intl.NumberFormat('ru-RU', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format({{ (float) $service->price_per_unit }} * quantity)"></strong>
                                    </div>
                                    @if ($isMealPlan && $hasMealPlan)
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Пакет питания уже оформлен. До даты заезда его можно изменить в списке заказов ниже.</p>
                                    @else
                                        <x-button class="w-full" type="submit">Перейти к оплате</x-button>
                                    @endif
                                </form>
                            </article>
                        @empty
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Пока нет доступных услуг.</p>
                        @endforelse
                    </div>
                </section>
            @else
                <div class="mb-4 rounded-xl border p-4 text-sm border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-950 dark:text-red-200" role="status">Бронирование отменено. Добавить новые услуги нельзя.</div>
            @endif

            <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm mb-6 p-6" aria-labelledby="service-orders-title">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50" id="service-orders-title">Оформленные услуги</h2>
                @include('services._orders', ['bookedServices' => $booking->bookedServices])
            </section>
        </div>
    </div>
</x-app-layout>
