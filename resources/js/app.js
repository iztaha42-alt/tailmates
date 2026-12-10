// Filter rails are collapsible on phones and always open on desktop.
const desktop = window.matchMedia('(min-width: 1024px)');
const syncRails = () => {
    if (desktop.matches) {
        document.querySelectorAll('details[data-open-desktop]').forEach((d) => (d.open = true));
    }
};
syncRails();
desktop.addEventListener('change', syncRails);

// Ask before destructive actions.
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});
