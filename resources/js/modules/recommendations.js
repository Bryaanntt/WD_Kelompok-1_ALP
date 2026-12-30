export function initRecommendations() {
    const list = document.getElementById('recommendations-list');
    if (!list) return;

    const storageKey = list.dataset.storageKey;
    if (!storageKey) return;

    const savedCountEl = document.getElementById('saved-count');
    const savedFilterBtn = document.getElementById('saved-filter-btn');
    let savedIds = [];

    try {
        savedIds = JSON.parse(localStorage.getItem(storageKey) || '[]');
    } catch {
        savedIds = [];
    }

    let showingSavedOnly = false;

    const syncUI = () => {
        if (savedCountEl) savedCountEl.textContent = savedIds.length;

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
            if (savedIds.includes(id)) {
                savedIds = savedIds.filter((item) => item !== id);
            } else {
                savedIds.push(id);
            }
            localStorage.setItem(storageKey, JSON.stringify(savedIds));
            syncUI();
        });
    });

    if (savedFilterBtn) {
        savedFilterBtn.addEventListener('click', () => {
            showingSavedOnly = !showingSavedOnly;
            savedFilterBtn.classList.toggle('bg-primary', showingSavedOnly);
            savedFilterBtn.classList.toggle('text-on-primary', showingSavedOnly);
            savedFilterBtn.classList.toggle('text-on-surface-variant', !showingSavedOnly);
            syncUI();
        });
    }

    syncUI();
}
