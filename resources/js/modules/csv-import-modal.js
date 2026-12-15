import { closeUiModal, openUiModal } from '../ui/modal.js';

export function initCsvImportModal() {
    const modal = document.querySelector('[data-csv-modal]');
    const openButton = document.querySelector('[data-open-csv-modal]');

    if (!modal || !openButton) return;

    const closeButton = modal.querySelector('[data-close-csv-modal]');

    openButton.addEventListener('click', () => {
        modal.classList.add('is-open');
        openUiModal(modal, openButton);
    });

    if (closeButton) {
        closeButton.addEventListener('click', () => {
            modal.classList.remove('is-open');
            closeUiModal(modal);
        });
    }

    if (modal.dataset.openOnLoad === 'true') {
        modal.classList.add('is-open');
        openUiModal(modal, openButton);
    }
}
