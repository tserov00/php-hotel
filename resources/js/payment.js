function startHoldTimer() {
    const timer = document.querySelector('[data-hold-timer]');
    if (!timer || timer.dataset.started) return;

    timer.dataset.started = 'true';
    const deadline = Date.now() + Number(timer.dataset.holdTimer);
    const button = document.querySelector('[data-payment-form] button[type="submit"]');

    function updateTimer() {
        if (!timer.isConnected) return;

        const seconds = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
        const minutes = String(Math.floor(seconds / 60)).padStart(2, '0');
        timer.textContent = minutes + ':' + String(seconds % 60).padStart(2, '0');

        if (seconds === 0 && !button.disabled) {
            button.disabled = true;
            // GET проверит срок на сервере и вернёт гостя к результатам поиска.
            window.location.reload();
            return;
        }

        // Если оплата уже отправлена, ждём её результата.
        setTimeout(updateTimer, 1000);
    }

    updateTimer();
}

startHoldTimer();
document.addEventListener('livewire:navigated', startHoldTimer);

document.addEventListener('input', (event) => {
    const input = event.target;
    if (!(input instanceof HTMLInputElement)) return;

    if (input.matches('[data-card-cvc]')) {
        input.value = input.value.replace(/[^0-9]/g, '').slice(0, 3);
        return;
    }

    if (input.matches('[data-card-expiry]')) {
        const digitsBeforeCursor = input.value.slice(0, input.selectionStart ?? input.value.length).replace(/[^0-9]/g, '').length;
        const digits = input.value.replace(/[^0-9]/g, '').slice(0, 4);
        input.value = digits.length > 2 ? digits.slice(0, 2) + '/' + digits.slice(2) : digits;

        const cursor = Math.min(digitsBeforeCursor + (digitsBeforeCursor > 2 ? 1 : 0), input.value.length);
        input.setSelectionRange(cursor, cursor);
        input.setCustomValidity('');

        if (/^(0[1-9]|1[0-2])\/[0-9]{2}$/.test(input.value)) {
            const expiry = '20' + digits.slice(2) + '-' + digits.slice(0, 2);
            if (expiry < input.dataset.minExpiry) {
                input.setCustomValidity('Срок действия карты истёк.');
            }
        }

        return;
    }

    if (!input.matches('[data-card-number]')) return;

    const digitsBeforeCursor = input.value
        .slice(0, input.selectionStart ?? input.value.length)
        .replace(/[^0-9]/g, '')
        .length;
    const digits = input.value.replace(/[^0-9]/g, '').slice(0, 16);

    input.value = (digits.match(/.{1,4}/g) ?? []).join(' ');

    const spacesBeforeCursor = Math.floor(Math.max(0, digitsBeforeCursor - 1) / 4);
    const cursor = Math.min(digitsBeforeCursor + spacesBeforeCursor, input.value.length);
    input.setSelectionRange(cursor, cursor);
});
