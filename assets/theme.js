const themeStorageKey = 'm2l-theme';
let savedTheme = 'light';

try {
    savedTheme = localStorage.getItem(themeStorageKey) === 'dark' ? 'dark' : 'light';
} catch (error) {
    console.error('Impossible de lire la préférence de thème.', error);
}

document.documentElement.dataset.theme = savedTheme;

const updateThemeToggleLabels = () => {
    const isDark = document.documentElement.dataset.theme === 'dark';

    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.setAttribute('aria-pressed', String(isDark));
        toggle.textContent = `Mode sombre : ${isDark ? 'activé' : 'désactivé'}`;
    });
};

updateThemeToggleLabels();
document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const themeToggle = event.target.closest('[data-theme-toggle]');
    if (!themeToggle) {
        return;
    }

    const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = nextTheme;
    updateThemeToggleLabels();

    try {
        localStorage.setItem(themeStorageKey, nextTheme);
    } catch (error) {
        console.error("Impossible d'enregistrer la préférence de thème.", error);
    }
});
