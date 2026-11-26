<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Hotel</p>
            <h1 class="mt-1 text-2xl font-semibold text-gray-900 dark:text-white">Подтверждение бронирования</h1>
        </div>
    </x-slot>

    <main class="px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl">
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-200" role="alert">
                    <p class="font-semibold">Не удалось оформить бронирование:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('bookings.store') }}" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700 sm:p-8">
                @csrf

                <input type="hidden" name="room_type_id" value="{{ $roomType->id }}">
                <input type="hidden" name="check_in" value="{{ $checkIn }}">
                <input type="hidden" name="check_out" value="{{ $checkOut }}">
                <input type="hidden" name="guests_count" value="{{ $guestsCount }}">

                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ $roomType->name }}</h2>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                    Номер будет выбран автоматически: система назначит первый свободный номер этого типа на указанные даты.
                </p>

                <dl class="mt-6 grid gap-5 border-t border-gray-100 pt-6 sm:grid-cols-2 dark:border-gray-700">
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Заезд</dt>
                        <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ \Carbon\CarbonImmutable::parse($checkIn)->format('d.m.Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Выезд</dt>
                        <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ \Carbon\CarbonImmutable::parse($checkOut)->format('d.m.Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Гостей</dt>
                        <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ $guestsCount }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Цена за ночь</dt>
                        <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ number_format((float) $roomType->price_per_night, 2, ',', ' ') }}</dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Способ оплаты</label>
                    <select id="payment_method" name="payment_method" required class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @foreach ($paymentMethods as $paymentMethod)
                            <option value="{{ $paymentMethod->value }}" @selected(old('payment_method', 'card') === $paymentMethod->value)>
                                {{ $paymentMethod->value === 'card' ? 'Банковская карта' : 'Наличные' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-5">
                    <label for="comment" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Комментарий <span class="font-normal text-gray-500">(необязательно)</span></label>
                    <textarea id="comment" name="comment" rows="3" maxlength="5000" class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('comment') }}</textarea>
                </div>

                <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('search.results', ['check_in' => $checkIn, 'check_out' => $checkOut, 'guests' => $guestsCount]) }}" class="inline-flex items-center justify-center rounded-xl border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                        Вернуться к вариантам
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Подтвердить бронирование
                    </button>
                </div>
            </form>
        </div>
    </main>
</x-app-layout>
