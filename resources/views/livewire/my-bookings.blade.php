<x-page>
    <x-slot name="header">
        <div>
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Личный кабинет</p>
                <h1 class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-50">Мои бронирования</h1>
            </div>
        </div>
    </x-slot>

    <section class="px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-5xl">
            @if (session('status'))
                <div class="mb-4 rounded-xl border p-4 text-sm border-green-300 bg-green-50 text-green-800 dark:border-green-800 dark:bg-green-950 dark:text-green-200" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->has('booking'))
                <div class="mb-4 rounded-xl border p-4 text-sm border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-950 dark:text-red-200" role="alert">
                    {{ $errors->first('booking') }}
                </div>
            @endif

            @if ($bookings->isEmpty())
                <section class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm px-6 py-14 text-center">
                    <div class="
                        mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-indigo-50 text-indigo-600
                        dark:bg-indigo-900 dark:text-indigo-200 [&_svg]:h-14 [&_svg]:w-14
                    ">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9v11.25h13.5V9M9 20.25v-6h6v6" />
                        </svg>
                    </div>
                    <h2 class="mt-5 text-xl font-semibold text-gray-900 dark:text-gray-50">У вас пока нет бронирований</h2>
                    <p class="mx-auto mt-2 max-w-lg text-sm text-gray-600 dark:text-gray-300">
                        Найдите подходящую комнату и оформите бронирование — здесь появится информация о вашей поездке.
                    </p>
                    <a href="{{ route('search.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                              border-transparent bg-indigo-600 text-white hover:bg-indigo-700 mt-6">Найти комнату</a>
                </section>
            @else
                <div class="mb-5">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-50">Всего бронирований: {{ $bookings->count() }}</h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Здесь отображаются ваши поездки и их текущий статус.</p>
                </div>

                <div class="grid gap-5">
                    @foreach ($bookings as $booking)
                        <article class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm">
                            <div class="grid gap-5 p-5 sm:p-6">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-gray-300">Бронирование №{{ $booking->id }}</p>
                                        <h3 class="mt-1 text-lg font-semibold text-gray-900 dark:text-gray-50">
                                            {{ $booking->room?->roomType?->name ?? 'Комната' }}
                                        </h3>
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                            @if ($booking->room)
                                                Комната {{ $booking->room->number }}, этаж {{ $booking->room->floor }}
                                            @else
                                                Номер комнаты не указан
                                            @endif
                                        </p>
                                    </div>

                                    @if ($booking->status === \App\Enums\BookingStatus::confirmed)
                                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold bg-green-50 text-green-700">Подтверждено</span>
                                    @else
                                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">Отменено</span>
                                    @endif
                                </div>

                                <dl class="mt-5 grid gap-4 border-t border-gray-200 dark:border-gray-700 pt-5 grid-cols-2 lg:grid-cols-4">
                                    <div>
                                        <dt class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Заезд</dt>
                                        <dd class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ \Illuminate\Support\Carbon::parse($booking->check_in)->format('d.m.Y') }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Выезд</dt>
                                        <dd class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ \Illuminate\Support\Carbon::parse($booking->check_out)->format('d.m.Y') }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Гостей</dt>
                                        <dd class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ $booking->guests_count }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Стоимость</dt>
                                        <dd class="mt-1 font-semibold text-gray-900 dark:text-gray-50">{{ number_format((float) ($booking->payment?->amount ?? 0), 2, ',', ' ') }}</dd>
                                    </div>
                                </dl>

                                @if ($booking->comment)
                                    <p class="border-t border-gray-200 dark:border-gray-700 pt-4 text-sm text-gray-600 dark:text-gray-300 [&_strong]:text-gray-900 dark:[&_strong]:text-gray-50">
                                        <strong>Комментарий:</strong>
                                        {{ $booking->comment }}
                                    </p>
                                @endif

                                <div class="flex flex-wrap justify-end gap-3 border-t border-gray-200 dark:border-gray-700 pt-4">
                                    <a href="{{ route('services.index', $booking->id) }}"
                                       class="inline-flex items-center justify-center rounded-xl border font-semibold min-h-11 px-4 py-2.5 text-sm
                                              border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Услуги @if ($booking->booked_services_count > 0) ({{ $booking->booked_services_count }}) @endif</a>
                                    @if ($booking->status === \App\Enums\BookingStatus::confirmed && !$booking->hasCheckInStarted())
                                        <button type="button" wire:click="cancelBooking({{ $booking->id }})"
                                                wire:confirm="Отменить бронирование и все активные услуги с возвратом платежей?"
                                                class="inline-flex items-center justify-center rounded-xl border font-semibold disabled:opacity-60 min-h-11 px-4 py-2.5 text-sm
                                                       border-transparent bg-red-600 text-white hover:bg-red-700">Отменить бронирование</button>
                                    @elseif ($booking->status === \App\Enums\BookingStatus::confirmed)
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Отмена недоступна с даты заезда.</p>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-page>
