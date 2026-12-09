document.addEventListener('input', (event) => {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || !input.matches('[data-card-number]')) return;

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
