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

document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.matches('[data-payment-form]')) return;

    event.preventDefault();

    const button = form.querySelector('button[type="submit"]');
    if (button.disabled || !form.reportValidity()) return;

    const errors = document.querySelector('[data-payment-errors]');
    errors.hidden = true;
    button.disabled = true;
    button.textContent = 'Оплата…';
    let redirecting = false;

    try {
        // Поля карты не имеют name, поэтому FormData их не включает.
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: new FormData(form),
        });

        if (!form.isConnected) return;

        if (response.status === 401) {
            form.reset();
            redirecting = true;
            window.location.assign(form.dataset.loginUrl);
            return;
        }

        if (response.status === 419) {
            showPaymentErrors(errors, ['Срок действия страницы истёк. Обновите страницу перед оплатой.']);
            return;
        }

        if (response.status === 422) {
            const result = await response.json();
            showPaymentErrors(errors, Object.values(result.errors).flat());
            return;
        }

        if (!response.ok) {
            showPaymentErrors(errors, ['Не удалось выполнить оплату. Попробуйте ещё раз.']);
            return;
        }

        const result = await response.json();
        form.reset();
        redirecting = true;
        window.location.assign(result.redirect);
    } catch {
        redirecting = false;
        showPaymentErrors(errors, ['Не удалось получить результат оплаты. Проверьте соединение и попробуйте ещё раз.']);
    } finally {
        if (!redirecting) {
            button.disabled = false;
            button.textContent = 'Повторить оплату';
        }
    }
});

function showPaymentErrors(container, messages) {
    const list = container.querySelector('ul');
    list.replaceChildren();

    for (const message of messages) {
        const item = document.createElement('li');
        item.textContent = message;
        list.append(item);
    }

    container.hidden = false;
    container.focus();
}
