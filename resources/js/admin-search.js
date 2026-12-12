document.addEventListener('input', (event) => {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || !input.matches('[data-admin-search]')) return;

    const container = input.closest('[data-admin-table]');
    const rows = container.querySelectorAll('tbody tr');
    const query = normalizeSearchText(input.value);
    let found = 0;

    for (const row of rows) {
        // Последний столбец содержит кнопки действий, а не данные записи.
        const matches = Array.from(row.cells).slice(0, -1).some((cell) => {
            return normalizeSearchText(cell.textContent).includes(query);
        });
        row.hidden = !matches;

        if (!row.hidden) found++;
    }

    container.querySelector('[data-admin-search-count]').textContent = query ? `Найдено: ${found} из ${rows.length}` : '';
    container.querySelector('[data-admin-search-empty]').hidden = found !== 0;
});

function normalizeSearchText(text) {
    // Пробелы в имени или сумме и написание е/ё не мешают поиску.
    return text.toLocaleLowerCase('ru-RU').replace(/ё/g, 'е').replace(/\s+/g, '');
}
