@props(['checkIn', 'checkOut', 'guests', 'nights'])

<dialog
    id="booking-confirmation"
    class="
        m-auto max-h-[calc(100dvh_-_2rem)] w-[calc(100%_-_2rem)] max-w-lg overflow-y-auto rounded-[1.25rem]
        border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-0 text-gray-900
        dark:text-gray-50 shadow-2xl backdrop:bg-slate-900/[.65] backdrop:backdrop-blur-sm
    "
    aria-labelledby="booking-dialog-title"
    aria-describedby="booking-dialog-description"
    data-booking-dialog
>
    <form
        class="p-5 min-[481px]:p-8"
        method="GET"
        action="{{ route('checkout.show') }}"
        data-booking-form
    >
        <input type="hidden" name="room_type_id" value="">
        <input type="hidden" name="check_in" value="{{ $checkIn->toDateString() }}">
        <input type="hidden" name="check_out" value="{{ $checkOut->toDateString() }}">
        <input type="hidden" name="guests_count" value="{{ $guests }}">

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

        <div class="
            mt-6 flex flex-wrap items-baseline justify-between gap-x-4 gap-y-2 [&_span]:text-sm
            [&_span]:text-gray-600 dark:[&_span]:text-gray-300 [&_strong]:text-[1.75rem]
            [&_strong]:font-semibold
        ">
            <span>Итого за проживание</span>
            <strong data-booking-total></strong>
        </div>

        <p id="booking-dialog-description" class="mt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
            После подтверждения вы перейдёте на страницу оплаты. Бронирование появится только после успешной оплаты.
        </p>

        <div class="mt-7 flex flex-col-reverse justify-end gap-3 border-t border-gray-200 dark:border-gray-700 pt-5 min-[481px]:flex-row">
            <x-button variant="secondary" type="button" data-booking-close>Отмена</x-button>
            <x-button type="submit" data-booking-confirm>Подтвердить</x-button>
        </div>
    </form>
</dialog>
