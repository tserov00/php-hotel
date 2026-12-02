const initializedDialogs = new WeakSet();

function initializeBookingDialog() {
    const results = document.querySelector('[data-booking-results]');
    const dialog = document.querySelector('[data-booking-dialog]');

    if (!results || !dialog || initializedDialogs.has(dialog)) return;
    initializedDialogs.add(dialog);

    const form = dialog.querySelector('[data-booking-form]');
    const confirmButton = form.querySelector('[data-booking-confirm]');
    const closeButtons = dialog.querySelectorAll('[data-booking-close]');
    const errorMessage = form.querySelector('[data-booking-error]');
    const openButtons = results.querySelectorAll('[data-booking-open]');
    let submitting = false;

    function openBooking(button) {
        if (submitting) return;

        form.elements.namedItem('room_type_id').value = button.dataset.roomTypeId;
        form.dataset.authUrl = button.dataset.authUrl;
        dialog.querySelector('[data-booking-room-name]').textContent = button.dataset.roomName;
        dialog.querySelector('[data-booking-total]').textContent = button.dataset.totalPrice;
        errorMessage.hidden = true;
        dialog.showModal();
        document.body.classList.add('is-modal-open');
    }

    openButtons.forEach((button) => {
        button.addEventListener('click', () => openBooking(button));
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', () => dialog.close());
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog && !submitting) dialog.close();
    });

    dialog.addEventListener('cancel', (event) => {
        if (submitting) event.preventDefault();
    });

    dialog.addEventListener('close', () => {
        document.body.classList.remove('is-modal-open');
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (submitting) return;

        submitting = true;
        confirmButton.disabled = true;
        closeButtons.forEach((button) => { button.disabled = true; });
        confirmButton.textContent = 'Бронируем…';
        form.setAttribute('aria-busy', 'true');
        errorMessage.hidden = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
            });

            if (response.status === 401 || response.status === 419) {
                window.location.assign(form.dataset.authUrl);
                return;
            }

            if (response.redirected) {
                window.location.assign(response.url);
                return;
            }

            if (response.ok) {
                window.location.assign(form.dataset.successUrl);
                return;
            }

            const result = await response.json().catch(() => ({}));
            errorMessage.textContent = Object.values(result.errors ?? {}).flat().join(' ')
                || 'Не удалось создать бронирование. Попробуйте ещё раз.';
            errorMessage.hidden = false;
            errorMessage.focus();
        } catch {
            errorMessage.textContent = 'Не удалось отправить запрос. Проверьте соединение и попробуйте ещё раз.';
            errorMessage.hidden = false;
            errorMessage.focus();
        } finally {
            submitting = false;
            confirmButton.disabled = false;
            closeButtons.forEach((button) => { button.disabled = false; });
            confirmButton.textContent = 'Подтвердить';
            form.removeAttribute('aria-busy');
        }
    });

    const selectedButton = Array.from(openButtons).find(
        (button) => button.dataset.roomTypeId === results.dataset.selectedRoomType,
    );
    if (selectedButton) openBooking(selectedButton);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeBookingDialog);
} else {
    initializeBookingDialog();
}

document.addEventListener('livewire:navigated', initializeBookingDialog);
document.addEventListener('livewire:navigating', () => {
    const dialog = document.querySelector('[data-booking-dialog]');
    if (dialog?.open) dialog.close();
});
