export function initDashboard() {
    const periodSelect = document.getElementById('dashboard-period-select');
    periodSelect?.addEventListener('change', () => {
        periodSelect.form?.submit();
    });

    const printBtn = document.getElementById('dashboard-print-btn');
    printBtn?.addEventListener('click', () => {
        window.print();
    });

    const chart = document.getElementById('monthly-trend-chart');
    if (!chart) return;

    let trendData = [];
    try {
        trendData = JSON.parse(chart.dataset.trend || '[]');
    } catch {
        trendData = [];
    }

    const periodCode = chart.dataset.periodCode || '';
    const buttons = chart.querySelectorAll('.month-bar-btn');
    if (!buttons.length || !trendData.length) return;

    const resetBtn = document.getElementById('kpi-reset-yearly-btn');
    const summaryPanel = document.getElementById('kpi-summary-panel');
    let yearlySnapshot = null;
    try {
        yearlySnapshot = summaryPanel ? JSON.parse(summaryPanel.dataset.yearlySummary || 'null') : null;
    } catch {
        yearlySnapshot = null;
    }

    const fullMonthNames = {
        Jan: 'Januari', Feb: 'Februari', Mar: 'Maret', Apr: 'April',
        Mei: 'Mei', Jun: 'Juni', Jul: 'Juli', Agu: 'Agustus',
        Sep: 'September', Okt: 'Oktober', Nov: 'November', Des: 'Desember',
    };

    const fmt = (n) => Number(n || 0).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const fmtPct = (n) => Number(n || 0).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });

    const setActiveBar = (activeIdx) => {
        buttons.forEach((other, otherIdx) => {
            const isActive = otherIdx === activeIdx;
            other.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            other.classList.toggle('bg-tertiary-container/35', isActive);
            other.classList.toggle('border-tertiary/40', isActive);
            other.classList.toggle('border-b-4', isActive);
            other.classList.toggle('border-b-tertiary', isActive);
            other.classList.toggle('border-transparent', !isActive);
            other.classList.toggle('hover:bg-surface-container-low/60', !isActive);

            const totalSpan = other.querySelector('.month-bar-total');
            const stackDiv = other.querySelector('.month-bar-stack');
            const labelSpan = other.querySelector('.month-bar-label');
            const row = trendData[otherIdx];

            if (totalSpan && row) {
                totalSpan.textContent = fmt(row.total) + (isActive ? '*' : '');
                totalSpan.classList.toggle('font-semibold', isActive);
                totalSpan.classList.toggle('text-tertiary', isActive);
                totalSpan.classList.toggle('text-on-surface-variant', !isActive);
            }
            if (stackDiv) {
                stackDiv.classList.toggle('ring-2', isActive);
                stackDiv.classList.toggle('ring-tertiary', isActive);
                stackDiv.classList.toggle('ring-offset-1', isActive);
            }
            if (labelSpan) {
                labelSpan.classList.toggle('font-semibold', isActive);
                labelSpan.classList.toggle('text-tertiary', isActive);
                labelSpan.classList.toggle('text-on-surface-variant', !isActive);
            }
        });
    };

    const setScopeCard = (prefix, value, total, monthName) => {
        const valEl = document.getElementById(`kpi-${prefix}-value`);
        const subEl = document.getElementById(`kpi-${prefix}-sub`);
        if (!valEl || !subEl) return;

        if (prefix === 's3' && Number(value) <= 0) {
            valEl.className = 'text-[22px] leading-7 font-semibold text-on-surface-variant';
            valEl.textContent = 'Belum dikirim';
            subEl.textContent = `Menunggu data ${monthName} ${periodCode}`;
        } else {
            valEl.className = 'text-[28px] leading-9 font-bold tracking-[-0.02em] text-on-surface tabular-nums';
            valEl.textContent = `${fmt(value)} tCO2e`;
            const pct = total > 0 ? (value / total) * 100 : 0;
            subEl.textContent = `${fmtPct(pct)}% dari total ${monthName}`;
        }
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const idx = Number(btn.dataset.monthIndex);
            const item = trendData[idx];
            if (!item) return;

            setActiveBar(idx);
            resetBtn?.classList.remove('hidden');

            const monthName = fullMonthNames[item.label] || item.label;
            const total = Number(item.total || 0);

            document.getElementById('kpi-total-label').textContent = `Total bulan ${monthName}`;
            document.getElementById('kpi-total-value').textContent = `${fmt(total)} tCO2e`;

            const prev = idx > 0 ? trendData[idx - 1] : null;
            const totalSub = document.getElementById('kpi-total-sub');
            if (prev && Number(prev.total) > 0) {
                const diffPct = ((total - Number(prev.total)) / Number(prev.total)) * 100;
                const prevName = fullMonthNames[prev.label] || prev.label;
                totalSub.textContent = diffPct < 0
                    ? `Turun ${fmtPct(Math.abs(diffPct))}% dari ${prevName}`
                    : `Naik ${fmtPct(diffPct)}% dari ${prevName}`;
            } else {
                totalSub.textContent = `Periode ${monthName} ${periodCode}`;
            }

            document.getElementById('kpi-s1-label').textContent = `Scope 1 · Bulan ${monthName}`;
            document.getElementById('kpi-s2-label').textContent = `Scope 2 · Bulan ${monthName}`;
            document.getElementById('kpi-s3-label').textContent = `Scope 3 · Bulan ${monthName}`;

            setScopeCard('s1', Number(item.scope1 || 0), total, monthName);
            setScopeCard('s2', Number(item.scope2 || 0), total, monthName);
            setScopeCard('s3', Number(item.scope3 || 0), total, monthName);
        });
    });

    resetBtn?.addEventListener('click', () => {
        if (!yearlySnapshot) return;
        setActiveBar(-1);
        resetBtn.classList.add('hidden');

        document.getElementById('kpi-total-label').textContent = yearlySnapshot.total_label;
        document.getElementById('kpi-total-value').textContent = yearlySnapshot.total_value;
        document.getElementById('kpi-total-sub').textContent = yearlySnapshot.total_sub;

        document.getElementById('kpi-s1-label').textContent = yearlySnapshot.s1_label;
        document.getElementById('kpi-s1-value').textContent = yearlySnapshot.s1_value;
        document.getElementById('kpi-s1-sub').textContent = yearlySnapshot.s1_sub;

        document.getElementById('kpi-s2-label').textContent = yearlySnapshot.s2_label;
        document.getElementById('kpi-s2-value').textContent = yearlySnapshot.s2_value;
        document.getElementById('kpi-s2-sub').textContent = yearlySnapshot.s2_sub;

        document.getElementById('kpi-s3-label').textContent = yearlySnapshot.s3_label;
        const s3Val = document.getElementById('kpi-s3-value');
        if (s3Val) {
            s3Val.className = Number(yearlySnapshot.s3_total) > 0
                ? 'text-[28px] leading-9 font-bold tracking-[-0.02em] text-on-surface tabular-nums'
                : 'text-[22px] leading-7 font-semibold text-on-surface-variant';
            s3Val.textContent = yearlySnapshot.s3_value;
        }
        document.getElementById('kpi-s3-sub').textContent = yearlySnapshot.s3_sub;
    });
}
