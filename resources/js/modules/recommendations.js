export function initRecommendations() {
    const list = document.getElementById('recommendations-list');
    if (!list) return;

    const storageKey = list.dataset.storageKey;
    if (!storageKey) return;

    const metaKey = `${storageKey}_meta`;
    const savedCountEl = document.getElementById('saved-count');
    const savedFilterBtn = document.getElementById('saved-filter-btn');
    const summaryBanner = document.getElementById('saved-summary-banner');
    const summaryCount = document.getElementById('saved-summary-count');
    const summaryTotal = document.getElementById('saved-summary-total');

    let savedIds = [];
    let savedMeta = {};

    try {
        savedIds = JSON.parse(localStorage.getItem(storageKey) || '[]');
        savedMeta = JSON.parse(localStorage.getItem(metaKey) || '{}');
    } catch {
        savedIds = [];
        savedMeta = {};
    }

    const fmtId = (n) => Number(n || 0).toLocaleString('id-ID', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    // If redirected from a scope tab with ?saved=1, activate saved filter automatically
    const params = new URLSearchParams(window.location.search);
    let showingSavedOnly = params.get('saved') === '1';

    const syncUI = () => {
        if (savedCountEl) savedCountEl.textContent = savedIds.length;

        const totalReduction = savedIds.reduce((sum, id) => {
            const val = Number(savedMeta[id] || 0);
            return sum + (Number.isFinite(val) ? val : 0);
        }, 0);

        if (summaryBanner && summaryCount && summaryTotal) {
            summaryBanner.classList.toggle('hidden', savedIds.length === 0);
            summaryCount.textContent = savedIds.length;
            summaryTotal.textContent = `-${fmtId(totalReduction)} tCO2e/thn`;
        }

        if (savedFilterBtn) {
            savedFilterBtn.classList.toggle('bg-primary', showingSavedOnly);
            savedFilterBtn.classList.toggle('text-on-primary', showingSavedOnly);
            savedFilterBtn.classList.toggle('text-on-surface-variant', !showingSavedOnly);
        }

        document.querySelectorAll('[data-save-plan]').forEach((btn) => {
            const id = btn.dataset.recId;
            const isSaved = savedIds.includes(id);
            btn.classList.toggle('bg-tertiary', isSaved);
            btn.classList.toggle('hover:bg-tertiary-hover', isSaved);
            btn.classList.toggle('bg-primary', !isSaved);
            btn.classList.toggle('hover:bg-primary-hover', !isSaved);

            const label = btn.querySelector('[data-save-label]');
            if (label) {
                label.textContent = isSaved ? 'Rencana Diterapkan' : 'Terapkan Rencana';
            }
        });

        document.querySelectorAll('[data-rec-card]').forEach((card) => {
            if (!showingSavedOnly) {
                card.classList.remove('hidden');
            } else {
                card.classList.toggle('hidden', !savedIds.includes(card.dataset.recId));
            }
        });
    };

    document.querySelectorAll('[data-save-plan]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.recId;
            const card = btn.closest('[data-rec-card]');
            const reduction = Number(card?.dataset.recReduction || 0);

            if (savedIds.includes(id)) {
                savedIds = savedIds.filter((item) => item !== id);
                delete savedMeta[id];
            } else {
                savedIds.push(id);
                savedMeta[id] = reduction;
            }

            localStorage.setItem(storageKey, JSON.stringify(savedIds));
            localStorage.setItem(metaKey, JSON.stringify(savedMeta));
            syncUI();
        });
    });

    if (savedFilterBtn) {
        savedFilterBtn.addEventListener('click', () => {
            // If currently on a single-scope tab, navigate to "Semua" with ?saved=1 so all saved items show
            if (savedFilterBtn.dataset.isFiltered === 'true' && savedFilterBtn.dataset.allUrl) {
                window.location.href = `${savedFilterBtn.dataset.allUrl}?saved=1`;
                return;
            }
            showingSavedOnly = !showingSavedOnly;
            syncUI();
        });
    }

    syncUI();
}
