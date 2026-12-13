const initializedDialogs = new WeakSet();

function initializeBookingDialog() {
    const results = document.querySelector('[data-booking-results]');
    const dialog = document.querySelector('[data-booking-dialog]');

    if (!results || !dialog || initializedDialogs.has(dialog)) return;
    initializedDialogs.add(dialog);

    const form = dialog.querySelector('[data-booking-form]');
    const closeButtons = dialog.querySelectorAll('[data-booking-close]');
    const openButtons = results.querySelectorAll('[data-booking-open]');
    const serviceRows = dialog.querySelectorAll('[data-service-row]');
    let activeRoomId = results.dataset.selectedRoomType;
    let roomTotalCents = 0;

    function updateTotal() {
        let total = roomTotalCents;
        for (const row of serviceRows) {
            const selected = row.querySelector('[data-service-choice]').checked;
            row.querySelectorAll('[data-service-field]').forEach((field) => { field.disabled = !selected; });
            if (selected) {
                total += Number(row.dataset.servicePrice) * Number(row.querySelector('[data-service-quantity]').value);
            }
        }
        dialog.querySelector('[data-booking-total]').textContent = (total / 100).toLocaleString('ru-RU', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    form.addEventListener('input', updateTotal);
    form.addEventListener('change', updateTotal);

    function openBooking(button) {
        if (activeRoomId && activeRoomId !== button.dataset.roomTypeId) {
            serviceRows.forEach((row) => {
                row.querySelector('[data-service-choice]').checked = false;
                const quantity = row.querySelector('input[type="number"]');
                if (quantity) quantity.value = 1;
            });
            dialog.querySelector('[data-no-meal-plan]').checked = true;
        }
        activeRoomId = button.dataset.roomTypeId;
        roomTotalCents = Number(button.dataset.totalCents);
        form.elements.namedItem('room_type_id').value = button.dataset.roomTypeId;
        dialog.querySelector('[data-booking-room-name]').textContent = button.dataset.roomName;
        updateTotal();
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
