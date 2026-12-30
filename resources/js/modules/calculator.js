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

    // Close buttons & backdrop click for all <dialog> elements in Calculator
    document.querySelectorAll('[data-close-dialog]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById(btn.dataset.closeDialog)?.close();
        });
    });

    const wireBackdropClose = (dialog) => {
        if (!dialog) return;
        dialog.addEventListener('click', (e) => {
            if (e.target === dialog) {
                dialog.close();
            }
        });
    };

    const modal = document.getElementById('add-entry-modal');
    const confirmModal = document.getElementById('confirm-action-modal');
    wireBackdropClose(modal);
    wireBackdropClose(confirmModal);

    // Confirmation dialog for Delete & Finalize forms
    if (confirmModal) {
        const titleEl = document.getElementById('confirm-modal-title');
        const msgEl = document.getElementById('confirm-modal-message');
        const acceptBtn = document.getElementById('confirm-modal-accept');
        let pendingForm = null;

        document.querySelectorAll('form[data-confirm-message]').forEach((form) => {
            form.addEventListener('submit', (e) => {
                if (form.dataset.confirmed === 'true') return;
                e.preventDefault();
                pendingForm = form;

                if (titleEl) titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi Tindakan';
                if (msgEl) msgEl.textContent = form.dataset.confirmMessage || '';
                if (acceptBtn) {
                    acceptBtn.textContent = form.dataset.confirmButton || 'Ya, Lanjutkan';
                    const isDanger = form.dataset.confirmVariant !== 'primary';
                    acceptBtn.classList.toggle('bg-error', isDanger);
                    acceptBtn.classList.toggle('text-on-error', isDanger);
                    acceptBtn.classList.toggle('bg-primary', !isDanger);
                    acceptBtn.classList.toggle('hover:bg-primary-hover', !isDanger);
                    acceptBtn.classList.toggle('text-on-primary', !isDanger);
                }
                confirmModal.showModal();
            });
        });

        acceptBtn?.addEventListener('click', () => {
            if (!pendingForm) return;
            pendingForm.dataset.confirmed = 'true';
            confirmModal.close();
            pendingForm.submit();
        });
    }

    if (!modal) return;

    const form = document.getElementById('entry-modal-form');
    const methodInput = document.getElementById('entry-form-method');
    const modalTitle = document.getElementById('entry-modal-title');
    const submitBtn = document.getElementById('entry-modal-submit');
    const storeUrl = modal.dataset.storeUrl || '';
    const categorySlug = modal.dataset.categorySlug || '';
    const categoryName = modal.dataset.categoryName || '';
    const defaultStart = modal.dataset.defaultStart || '';
    const defaultEnd = modal.dataset.defaultEnd || '';
    const lockedPrefix = modal.dataset.lockedPrefix || '';
    const maxDay = Number(modal.dataset.maxDay || 31);
    const openOnLoad = modal.dataset.openOnLoad === 'true';

    const titleInput = document.getElementById('title');
    const factorSelect = document.getElementById('factor_id');
    const customFactorInput = document.getElementById('custom_factor');
    const startInput = document.getElementById('period_start');
    const endInput = document.getElementById('period_end');
    const liveValueEl = document.getElementById('emission-live-value');

    const numVal = (id, fallback = 0) => {
        const el = document.getElementById(id);
        if (!el || el.value === '') return fallback;
        const parsed = Number(el.value);
        return Number.isFinite(parsed) ? parsed : fallback;
    };

    const fmtId = (n) => Number(n || 0).toLocaleString('id-ID', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    const updateLivePreview = () => {
        if (!liveValueEl) return;
        const selectedOption = factorSelect?.options[factorSelect.selectedIndex];
        const defaultFactor = Number(selectedOption?.dataset.factor || 0);
        const unit = (selectedOption?.dataset.unit || '').toLowerCase();
        const customRaw = customFactorInput?.value ?? '';
        const factor = customRaw !== '' && Number.isFinite(Number(customRaw))
            ? Number(customRaw)
            : defaultFactor;

        let effectiveQty = 0;
        if (categorySlug === 'transportasi-distribusi') {
            effectiveQty = numVal('weight_ton') * numVal('distance_km');
        } else if (categorySlug === 'perjalanan-bisnis') {
            effectiveQty = numVal('trip_count') * numVal('avg_distance_km') * numVal('people_count', 1);
        } else if (categorySlug === 'perjalanan-karyawan') {
            effectiveQty = numVal('employee_count') * (numVal('one_way_distance_km') * 2) * numVal('work_days_per_year', 240) * (1 - (numVal('wfh_percentage', 0) / 100));
        } else if (categorySlug === 'barang-jasa-dibeli' || categorySlug === 'limbah-operasional') {
            effectiveQty = unit === 'kg' ? numVal('quantity') / 1000 : numVal('quantity');
        } else {
            effectiveQty = numVal('quantity');
        }

        const co2e = Math.max(0, effectiveQty * factor);
        liveValueEl.textContent = `${fmtId(co2e)} tCO2e`;
    };

    // Wire live preview on all numeric/factor inputs inside the modal
    form?.querySelectorAll('input[type="number"], select').forEach((el) => {
        el.addEventListener('input', updateLivePreview);
        el.addEventListener('change', updateLivePreview);
    });

    // Open modal in CREATE mode
    const openCreateMode = () => {
        if (form) {
            form.action = storeUrl;
            form.reset();
        }
        if (methodInput) methodInput.value = 'POST';
        if (modalTitle) modalTitle.textContent = `Tambah Data ${categoryName}`;
        if (submitBtn) submitBtn.textContent = 'Simpan Data';
        if (startInput) startInput.value = defaultStart;
        if (endInput) endInput.value = defaultEnd;
        updateLivePreview();
        modal.showModal();
    };

    document.getElementById('open-add-entry-btn')?.addEventListener('click', openCreateMode);

    // Open modal in EDIT mode
    document.querySelectorAll('[data-edit-entry]').forEach((btn) => {
        btn.addEventListener('click', () => {
            let payload = null;
            try {
                payload = JSON.parse(btn.dataset.editEntry || '{}');
            } catch {
                return;
            }
            if (!payload || !payload.url) return;

            if (form) {
                form.action = payload.url;
                form.reset();
            }
            if (methodInput) methodInput.value = 'PUT';
            if (modalTitle) modalTitle.textContent = `Ubah Data ${categoryName}`;
            if (submitBtn) submitBtn.textContent = 'Simpan Perubahan';

            if (titleInput) titleInput.value = payload.title || '';
            if (factorSelect && payload.factor_id) factorSelect.value = String(payload.factor_id);

            const qtyInput = document.getElementById('quantity');
            if (qtyInput) qtyInput.value = payload.quantity ?? '';

            const meta = payload.metadata || {};
            Object.entries(meta).forEach(([key, val]) => {
                const target = document.getElementById(key);
                if (target && val !== null && val !== undefined) target.value = String(val);
            });

            if (startInput) startInput.value = payload.period_start || defaultStart;
            if (endInput) endInput.value = payload.period_end || defaultEnd;

            updateLivePreview();
            modal.showModal();
        });
    });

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

    updateLivePreview();
    if (openOnLoad) {
        modal.showModal();
    }
}
