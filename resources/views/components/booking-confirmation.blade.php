@props(['checkIn', 'checkOut', 'guests', 'nights', 'services', 'serviceQuantities', 'selectedServices'])

@php
    $selectedMealPlan = $services->first(fn ($service) => $service->isMealPlan() && isset($selectedServices[$service->id]))?->id;
@endphp

<dialog
    id="booking-confirmation"
    class="
        m-auto max-h-[calc(100dvh_-_2rem)] w-[calc(100%_-_2rem)] max-w-lg overflow-hidden rounded-[1.25rem]
        border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-0 text-gray-900
        dark:text-gray-50 shadow-2xl backdrop:bg-slate-900/[.65] backdrop:backdrop-blur-sm
    "
    aria-labelledby="booking-dialog-title"
    aria-describedby="booking-dialog-description"
    data-booking-dialog
>
    <form
        class="flex max-h-[calc(100dvh_-_2rem)] flex-col"
        method="POST"
        action="{{ route('checkout.reserve') }}"
        data-booking-form
    >
        @csrf
        <input type="hidden" name="room_type_id" value="">
        <input type="hidden" name="check_in" value="{{ $checkIn->toDateString() }}">
        <input type="hidden" name="check_out" value="{{ $checkOut->toDateString() }}">
        <input type="hidden" name="guests_count" value="{{ $guests }}">

        <div class="min-h-0 overflow-y-auto p-5 min-[481px]:p-8" data-booking-scroll>
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Ваше бронирование</p>
                <h2 id="booking-dialog-title" class="mt-2 text-2xl font-semibold leading-snug">Подтвердите поездку</h2>
            </div>
            <button type="button" class="
                inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-gray-600
                dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus-visible:outline
                focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 [&_svg]:h-5
                [&_svg]:w-5
            " aria-label="Закрыть" data-booking-close>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>

        <p class="mt-5 text-lg font-medium" data-booking-room-name></p>

        <dl class="
            mt-5 grid grid-cols-2 gap-5 rounded-xl border border-gray-200 dark:border-gray-700 p-5
            [&_dt]:text-xs [&_dt]:text-gray-500 dark:[&_dt]:text-gray-400 [&_dd]:mt-1 [&_dd]:font-semibold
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
        </dl>

        <section class="mt-6 border-t border-gray-200 pt-5 dark:border-gray-700" aria-labelledby="booking-services-title">
            <h3 id="booking-services-title" class="text-lg font-semibold">Дополнительные услуги</h3>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Можно продолжить без услуг.</p>

            <fieldset class="mt-4 space-y-2">
                <legend class="mb-2 text-sm font-semibold">Питание на {{ $guests }} гостей и {{ $nights }} ночей</legend>
                <label class="flex items-center gap-3 rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                    <input type="radio" name="meal_plan" value="" data-no-meal-plan @checked(!$selectedMealPlan) class="text-indigo-600 focus:ring-indigo-600">
                    <span class="text-sm">Без питания</span>
                </label>
                @foreach ($services->filter(fn ($service) => $service->isMealPlan()) as $service)
                    <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700" data-service-row data-service-price="{{ \Brick\Math\BigDecimal::of($service->price_per_unit)->multipliedBy(100)->toInt() }}">
                        <label class="flex items-start gap-3">
                            <input type="radio" name="meal_plan" value="{{ $service->id }}" data-service-choice @checked($selectedMealPlan == $service->id) class="mt-1 text-indigo-600 focus:ring-indigo-600">
                            <span class="min-w-0 flex-1 text-sm">
                                <span class="block font-medium">{{ $service->name }}</span>
                                <span class="text-gray-600 dark:text-gray-300">{{ $serviceQuantities[$service->id] }} приёмов пищи · {{ number_format((float) $service->price_per_unit * $serviceQuantities[$service->id], 2, ',', ' ') }}</span>
                            </span>
                        </label>
                        <input type="hidden" name="services[{{ $service->id }}][id]" value="{{ $service->id }}" data-service-field @disabled($selectedMealPlan != $service->id)>
                        <input type="hidden" name="services[{{ $service->id }}][quantity]" value="{{ $serviceQuantities[$service->id] }}" data-service-field data-service-quantity @disabled($selectedMealPlan != $service->id)>
                    </div>
                @endforeach
            </fieldset>

            <div class="mt-4 space-y-3">
                @foreach ($services->reject(fn ($service) => $service->isMealPlan()) as $service)
                    <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700" data-service-row data-service-price="{{ \Brick\Math\BigDecimal::of($service->price_per_unit)->multipliedBy(100)->toInt() }}">
                        <label class="flex items-start gap-3">
                            <input type="checkbox" data-service-choice @checked(isset($selectedServices[$service->id])) class="mt-1 rounded text-indigo-600 focus:ring-indigo-600">
                            <span class="text-sm"><span class="block font-medium">{{ $service->name }}</span><span class="text-gray-600 dark:text-gray-300">{{ number_format((float) $service->price_per_unit, 2, ',', ' ') }} за единицу</span></span>
                        </label>
                        <input type="hidden" name="services[{{ $service->id }}][id]" value="{{ $service->id }}" data-service-field @disabled(!isset($selectedServices[$service->id]))>
                        <label class="mt-3 flex items-center justify-between gap-3 text-sm">
                            Количество — {{ $service->name }}
                            <input type="number" name="services[{{ $service->id }}][quantity]" value="{{ $selectedServices[$service->id] ?? 1 }}" min="1" max="4294967295" required data-service-field data-service-quantity @disabled(!isset($selectedServices[$service->id])) class="w-24 shrink-0 rounded-lg border-gray-300 bg-white text-gray-900 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        </label>
                    </div>
                @endforeach
            </div>
        </section>
        </div>

        <div class="shrink-0 border-t border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800 min-[481px]:px-8">
        <div class="
            flex flex-wrap items-baseline justify-between gap-x-4 gap-y-2 [&_span]:text-sm
            [&_span]:text-gray-600 dark:[&_span]:text-gray-300 [&_strong]:text-[1.75rem]
            [&_strong]:font-semibold
        ">
            <span>Итого за проживание и услуги</span>
            <strong data-booking-total></strong>
        </div>

        <p id="booking-dialog-description" class="mt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
            После подтверждения вы перейдёте на страницу оплаты. Бронирование появится только после успешной оплаты.
        </p>

        <div class="mt-4 flex flex-col-reverse justify-end gap-3 min-[481px]:flex-row">
            <x-button variant="secondary" type="button" data-booking-close>Отмена</x-button>
            <x-button type="submit" data-booking-confirm>Подтвердить</x-button>
        </div>
        </div>
    </form>
</dialog>
