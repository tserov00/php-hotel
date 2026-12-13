<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Hotel</p>
                <h1 class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-50">Доступные типы комнат</h1>
            </div>
            <x-button variant="secondary"
                :href="route('search.index', ['check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString(), 'guests' => $guests])"
            >
                Изменить поиск
            </x-button>
        </div>
    </x-slot>

    <main class="px-4 py-10 sm:px-6 lg:px-8" data-booking-results data-selected-room-type="{{ auth()->check() ? $selectedRoomTypeId : '' }}">
        <div class="mx-auto w-full max-w-7xl">
            @if ($errors->any())
                <div class="mb-4 rounded-xl border p-4 text-sm border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-950 dark:text-red-200" role="alert">
                    <ul class="mt-2 list-disc ps-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (auth()->check() && $selectedRoomTypeId && ! $roomTypes->contains('id', $selectedRoomTypeId))
                <div class="mb-4 rounded-xl border p-4 text-sm border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-950 dark:text-red-200" role="alert">
                    Выбранный номер уже недоступен на эти даты. Выберите другой вариант.
                </div>
            @endif

            <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm mb-8 flex flex-wrap gap-x-8 gap-y-4 p-5">
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Заезд</p>
                    <p class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ $checkIn->format('d.m.Y') }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Выезд</p>
                    <p class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ $checkOut->format('d.m.Y') }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Гостей</p>
                    <p class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ $guests }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Ночей</p>
                    <p class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ $nights }}</p>
                </div>
            </section>

            @if ($roomTypes->isEmpty())
                <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm px-6 py-14 text-center">
                    <div class="
                        mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-indigo-50 text-indigo-600
                        dark:bg-indigo-900 dark:text-indigo-200 [&_svg]:h-14 [&_svg]:w-14
                    ">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9v11.25h13.5V9M9 20.25v-6h6v6" />
                        </svg>
                    </div>
                    <h2 class="mt-5 text-xl font-semibold text-gray-900 dark:text-gray-50">Подходящих комнат не найдено</h2>
                    <p class="mx-auto mt-2 max-w-lg text-sm text-gray-600 dark:text-gray-300">
                        Попробуйте изменить даты поездки или количество гостей.
                    </p>
                    <x-button
                        :href="route('search.index', ['check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString(), 'guests' => $guests])"
                        class="mt-6"
                    >
                        Изменить параметры
                    </x-button>
                </section>
            @else
                <div class="mb-5">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">Найдено вариантов: {{ $roomTypes->count() }}</h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Цена указана за одну ночь.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($roomTypes as $roomType)
                        <article class="flex flex-col overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm">
                            @if (filled($roomType->photo_path))
                                <img
                                    src="{{ asset($roomType->photo_path) }}"
                                    alt="{{ $roomType->name }}"
                                    class="flex h-56 w-full items-center justify-center object-cover"
                                >
                            @else
                                <div class="flex h-56 w-full items-center justify-center bg-gray-100 text-gray-400 dark:bg-gray-700 dark:text-gray-500 [&_svg]:h-14 [&_svg]:w-14">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9v11.25h13.5V9M9 20.25v-6h6v6" />
                                    </svg>
                                </div>
                            @endif

                            <div class="flex flex-1 flex-col p-6">
                                <div class="flex items-start justify-between gap-4">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50">{{ $roomType->name }}</h3>
                                    <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold bg-green-50 text-green-700">Доступен</span>
                                </div>

                                @if ($roomType->description)
                                    <p class="mt-3 text-sm leading-6 text-gray-600 dark:text-gray-300">{{ $roomType->description }}</p>
                                @endif

                                <dl class="mt-5 grid gap-4 border-t border-gray-200 dark:border-gray-700 pt-5 mb-5 sm:grid-cols-2">
                                    <div>
                                        <dt class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Вместимость</dt>
                                        <dd class="mt-1 font-semibold text-gray-900 dark:text-gray-50">До {{ $roomType->capacity }} гостей</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Площадь</dt>
                                        <dd class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ $roomType->area }} м²</dd>
                                    </div>
                                </dl>

                                <div class="mt-auto flex flex-wrap items-center justify-between gap-4 border-t border-gray-200 dark:border-gray-700 pt-5">
                                    <div>
                                        <p class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Цена за ночь</p>
                                        <p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-50">{{ number_format((float) $roomType->price_per_night, 2, ',', ' ') }}</p>
                                    </div>
                                    @auth
                                        <x-button
                                            type="button"
                                            aria-haspopup="dialog"
                                            aria-controls="booking-confirmation"
                                            data-booking-open
                                            data-room-type-id="{{ $roomType->id }}"
                                            data-room-name="{{ $roomType->name }}"
                                            data-total-price="{{ number_format((float) $totalPrices[$roomType->id], 2, ',', ' ') }}"
                                            data-total-cents="{{ \Brick\Math\BigDecimal::of($totalPrices[$roomType->id])->multipliedBy(100)->toInt() }}"
                                        >
                                            Забронировать
                                        </x-button>
                                    @else
                                        <x-button
                                            :href="route('bookings.prepare', ['room_type_id' => $roomType->id, 'check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString(), 'guests_count' => $guests])"
                                        >
                                            Забронировать
                                        </x-button>
                                    @endauth
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </main>

    @auth
        @if ($roomTypes->isNotEmpty())
            <x-booking-confirmation :check-in="$checkIn" :check-out="$checkOut" :guests="$guests" :nights="$nights" :services="$services" :service-quantities="$serviceQuantities" :selected-services="$selectedServices" />
        @endif
    @endauth
</x-app-layout>
