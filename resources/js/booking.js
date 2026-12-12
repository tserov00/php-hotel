const initializedDialogs = new WeakSet();

function initializeBookingDialog() {
    const results = document.querySelector('[data-booking-results]');
    const dialog = document.querySelector('[data-booking-dialog]');

    if (!results || !dialog || initializedDialogs.has(dialog)) return;
    initializedDialogs.add(dialog);

    const form = dialog.querySelector('[data-booking-form]');
    const closeButtons = dialog.querySelectorAll('[data-booking-close]');
    const openButtons = results.querySelectorAll('[data-booking-open]');

    function openBooking(button) {
        form.elements.namedItem('room_type_id').value = button.dataset.roomTypeId;
        dialog.querySelector('[data-booking-room-name]').textContent = button.dataset.roomName;
        dialog.querySelector('[data-booking-total]').textContent = button.dataset.totalPrice;
        dialog.showModal();
        document.body.classList.add('overflow-y-hidden');
    }

    openButtons.forEach((button) => {
        button.addEventListener('click', () => openBooking(button));
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', () => dialog.close());
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });

    dialog.addEventListener('close', () => {
        document.body.classList.remove('overflow-y-hidden');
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
