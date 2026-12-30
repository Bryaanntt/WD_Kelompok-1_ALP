export function initCalculator() {
    const periodForm = document.getElementById('calculator-period-form');
    const monthSelect = document.getElementById('period-month-select');
    const yearSelect = document.getElementById('period-year-select');
    const hiddenPeriod = document.getElementById('period-hidden-input');

    if (periodForm && monthSelect && yearSelect && hiddenPeriod) {
        const submitPeriod = () => {
            hiddenPeriod.value = `${yearSelect.value}-${monthSelect.value}`;
            periodForm.submit();
        };

        monthSelect.addEventListener('change', submitPeriod);
        yearSelect.addEventListener('change', submitPeriod);
    }

    const modal = document.getElementById('add-entry-modal');
    if (!modal) return;

    const lockedPrefix = modal.dataset.lockedPrefix || '';
    const maxDay = Number(modal.dataset.maxDay || 31);
    const openOnLoad = modal.dataset.openOnLoad === 'true';
    const startInput = document.getElementById('period_start');
    const endInput = document.getElementById('period_end');

    const lockToSelectedMonth = (input, fallbackDay) => {
        if (!input || !lockedPrefix) return;

        input.addEventListener('change', () => {
            const parts = (input.value || '').split('-');
            let day = Number(parts[2] || fallbackDay);
            if (!Number.isFinite(day) || day < 1) day = 1;
            if (day > maxDay) day = maxDay;
            input.value = lockedPrefix + String(day).padStart(2, '0');

            if (startInput && endInput && endInput.value < startInput.value) {
                endInput.value = startInput.value;
            }
        });
    };

    lockToSelectedMonth(startInput, 1);
    lockToSelectedMonth(endInput, maxDay);

    if (openOnLoad) {
        modal.showModal();
    }
}
