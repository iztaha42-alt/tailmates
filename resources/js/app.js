import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

// Ask before destructive actions, using a Bootstrap modal instead of window.confirm.
const modalEl = document.getElementById('confirm-modal');
const modal = modalEl ? new bootstrap.Modal(modalEl) : null;
let pendingForm = null;

document.addEventListener('submit', (event) => {
    const form = event.target;
    const message = form.dataset.confirm;
    if (!message || form.dataset.confirmed === '1') {
        return;
    }
    event.preventDefault();

    if (!modal) {
        if (window.confirm(message)) {
            form.dataset.confirmed = '1';
            form.requestSubmit(event.submitter);
        }
        return;
    }

    pendingForm = form;
    modalEl.querySelector('[data-confirm-message]').textContent = message;
    modal.show();
});

modalEl?.querySelector('[data-confirm-ok]').addEventListener('click', () => {
    if (!pendingForm) return;
    pendingForm.dataset.confirmed = '1';
    modal.hide();
    pendingForm.submit();
});

modalEl?.addEventListener('hidden.bs.modal', () => {
    pendingForm = null;
});

// Motion: one law, rise and settle. Content is visible unless motion is welcome (see the head script);
// then sections marked data-reveal rise in as they enter the viewport, siblings a beat apart.
if (document.documentElement.classList.contains('motion-ok') && 'IntersectionObserver' in window) {
    const seen = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-in');
            seen.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px' });

    document.querySelectorAll('[data-reveal-group]').forEach((group) => {
        [...group.children].forEach((child, i) => {
            child.setAttribute('data-reveal', '');
            child.style.setProperty('--i', String(i % 8));
        });
    });
    document.querySelectorAll('[data-reveal]').forEach((el) => seen.observe(el));
} else {
    document.documentElement.classList.remove('motion-ok');
}
