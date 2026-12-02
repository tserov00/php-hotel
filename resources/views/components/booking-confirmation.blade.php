@props(['checkIn', 'checkOut', 'guests', 'nights'])

<dialog
    id="booking-confirmation"
    class="booking-dialog"
    aria-labelledby="booking-dialog-title"
    aria-describedby="booking-dialog-description"
    data-booking-dialog
>
    <form
        class="booking-dialog__content"
        method="POST"
        action="{{ route('bookings.store') }}"
        data-booking-form
        data-success-url="{{ route('bookings.mine') }}"
    >
        @csrf
        <input type="hidden" name="room_type_id" value="">
        <input type="hidden" name="check_in" value="{{ $checkIn->toDateString() }}">
        <input type="hidden" name="check_out" value="{{ $checkOut->toDateString() }}">
        <input type="hidden" name="guests_count" value="{{ $guests }}">
        <input type="hidden" name="payment_method" value="card">

        <div class="booking-dialog__header">
            <div>
                <p class="hotel-eyebrow">Ваше бронирование</p>
                <h2 id="booking-dialog-title" class="booking-dialog__title">Подтвердите поездку</h2>
            </div>
            <button type="button" class="booking-dialog__close" aria-label="Закрыть" data-booking-close>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>

        <p class="booking-dialog__room" data-booking-room-name></p>

        <dl class="booking-dialog__summary">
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

        <div class="booking-dialog__total">
            <span>Итого за проживание</span>
            <strong data-booking-total></strong>
        </div>

        <p id="booking-dialog-description" class="booking-dialog__description">
            Оплата картой. Нажмите «Подтвердить», чтобы оплатить и оформить бронирование.
        </p>
        <p class="hotel-notice hotel-notice--error booking-dialog__error" data-booking-error role="alert" tabindex="-1" hidden></p>

        <div class="booking-dialog__actions">
            <button type="button" class="hotel-button hotel-button--secondary" data-booking-close>Отмена</button>
            <button type="submit" class="hotel-button" data-booking-confirm>Подтвердить</button>
        </div>
    </form>
</dialog>
