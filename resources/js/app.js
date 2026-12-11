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
