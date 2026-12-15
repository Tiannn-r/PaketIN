import { closeUiModal, openUiModal } from './modal.js';

export function initConfirmDialogs() {
    const dialog = document.getElementById('uiConfirmDialog');
    if (!dialog) return;

    const titleEl = dialog.querySelector('#uiConfirmDialogTitle');
    const bodyEl = dialog.querySelector('[data-confirm-body]');
    const acceptBtn = dialog.querySelector('[data-confirm-accept]');

    let pendingForm = null;

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (!form.hasAttribute('data-confirm-message') || form.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();
        pendingForm = form;

        if (titleEl) {
            titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi tindakan';
        }
        if (bodyEl) {
            bodyEl.textContent = form.dataset.confirmMessage;
        }
        if (acceptBtn) {
            acceptBtn.textContent = form.dataset.confirmLabel || 'Lanjutkan';
            acceptBtn.disabled = false;
        }

        openUiModal(dialog, event.submitter || document.activeElement);
    });

    if (acceptBtn) {
        acceptBtn.addEventListener('click', () => {
            if (!pendingForm) return;
            const formToSubmit = pendingForm;
            pendingForm = null;
            acceptBtn.disabled = true;
            formToSubmit.dataset.confirmed = 'true';
            closeUiModal(dialog);
            formToSubmit.submit();
        });
    }
}
