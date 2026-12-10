// Light/dark: follow the system unless the footer toggle has stored a choice.
const root = document.documentElement;
const media = window.matchMedia('(prefers-color-scheme: dark)');

function apply() {
    const stored = localStorage.getItem('theme');
    const dark = stored ? stored === 'dark' : media.matches;
    root.classList.toggle('dark', dark);
}

apply();
media.addEventListener('change', apply);

document.addEventListener('click', (event) => {
    if (event.target.closest('[data-theme-toggle]')) {
        localStorage.setItem('theme', root.classList.contains('dark') ? 'light' : 'dark');
        apply();
    }
});

// Copy-link button on a session page.
document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-copy]');
    if (!button) return;
    await navigator.clipboard.writeText(button.dataset.copy);
    const label = button.textContent;
    button.textContent = 'Copied';
    setTimeout(() => (button.textContent = label), 1500);
});
