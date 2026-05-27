document.addEventListener('DOMContentLoaded', () => {
    initTabs();
    initCopyCode();
});

function initTabs() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const cards = document.querySelectorAll('.exchange-card');
    const emptyState = document.getElementById('empty-state');

    if (!tabButtons.length || !cards.length) {
        return;
    }

    const setActiveTab = (activeKey) => {
        let visibleCount = 0;

        tabButtons.forEach((btn) => {
            const isActive = btn.dataset.tab === activeKey;
            btn.classList.toggle('bg-primary', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('text-zinc-400', !isActive);
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });

        cards.forEach((card) => {
            const show = card.dataset.category === activeKey;
            card.classList.toggle('hidden-card', !show);
            if (show) {
                visibleCount++;
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    };

    tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => setActiveTab(btn.dataset.tab));
    });

    setActiveTab(tabButtons[0].dataset.tab);
}

function initCopyCode() {
    const toast = document.getElementById('toast');
    let toastTimeout;

    document.querySelectorAll('.copy-code').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const code = btn.dataset.code;
            if (!code) {
                return;
            }

            try {
                await navigator.clipboard.writeText(code);
            } catch {
                const textarea = document.createElement('textarea');
                textarea.value = code;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
            }

            if (toast) {
                clearTimeout(toastTimeout);
                toast.classList.add('show');
                toastTimeout = setTimeout(() => toast.classList.remove('show'), 2000);
            }
        });
    });
}
