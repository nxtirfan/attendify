(() => {
    const STORAGE_KEY = 'color-scheme';
    const metaEl = document.querySelector('meta[name="color-scheme"]');
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

    function readStoredScheme() {
        try {
            const val = localStorage.getItem(STORAGE_KEY);
            return val === 'light' || val === 'dark' ? val : 'light dark';
        } catch (_) {
            return metaEl?.content === 'light' || metaEl?.content === 'dark' ? metaEl.content : 'light dark';
        }
    }

    function writeStoredScheme(scheme) {
        try {
            if (scheme === 'light' || scheme === 'dark') {
                localStorage.setItem(STORAGE_KEY, scheme);
            } else {
                localStorage.removeItem(STORAGE_KEY);
            }
        } catch (_) {}
    }

    function applyMeta(scheme) {
        if (metaEl) {
            metaEl.setAttribute('content', scheme);
        }
    }

    function describeScheme(scheme) {
        if (scheme === 'light') return 'Terang';
        if (scheme === 'dark') return 'Gelap';
        return 'Sistem (' + (mediaQuery.matches ? 'Gelap' : 'Terang') + ')';
    }

    function syncControls(scheme) {
        const label = describeScheme(scheme);
        for (const group of document.querySelectorAll('[data-theme-control]')) {
            const hint = group.querySelector('[data-theme-hint]');
            if (hint) hint.textContent = label;
            for (const btn of group.querySelectorAll('[data-theme-value]')) {
                const active = btn.dataset.themeValue === scheme;
                btn.setAttribute('aria-pressed', String(active));
                btn.classList.toggle('is-active', active);
            }
        }
    }

    let currentScheme = readStoredScheme();
    applyMeta(currentScheme);
    syncControls(currentScheme);

    document.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-theme-value]');
        if (!btn) return;
        const nextScheme = btn.dataset.themeValue;
        if (nextScheme !== 'light' && nextScheme !== 'dark' && nextScheme !== 'light dark') return;
        currentScheme = nextScheme;
        writeStoredScheme(currentScheme);
        applyMeta(currentScheme);
        syncControls(currentScheme);
    });

    mediaQuery.addEventListener('change', () => {
        syncControls(readStoredScheme());
    });

    window.addEventListener('storage', (event) => {
        if (event.key !== STORAGE_KEY) return;
        currentScheme = readStoredScheme();
        applyMeta(currentScheme);
        syncControls(currentScheme);
    });
})();
