import { closeUiModal, openUiModal } from '../ui/modal.js';

export function initReportFilterModal() {
    const modal = document.getElementById('reportFilterModal');
    const form = document.getElementById('reportFilterForm');

    if (!modal || !form) return;

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        const openButton = event.target.closest('[data-open-report-modal]');
        const closeButton = event.target.closest('[data-close-report-modal]');

        if (openButton) {
            modal.classList.add('is-open');
            openUiModal(modal, openButton);
            return;
        }

        if (closeButton) {
            modal.classList.remove('is-open');
            closeUiModal(modal);
        }
    });

    if (modal.dataset.openOnLoad === 'true') {
        modal.classList.add('is-open');
        openUiModal(modal);
        const firstInvalid = form.querySelector('[aria-invalid="true"]');
        if (firstInvalid instanceof HTMLElement) {
            firstInvalid.focus();
        }
    }
}
