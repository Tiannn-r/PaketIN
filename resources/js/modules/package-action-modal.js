import { closeUiModal, openUiModal } from '../ui/modal.js';

export function initPackageActionModals() {
    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        const openButton = event.target.closest('[data-open-package-modal]');
        const closeButton = event.target.closest('[data-close-package-modal]');

        if (openButton) {
            const modalId = openButton.getAttribute('data-open-package-modal');
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('is-open');
                openUiModal(modal, openButton);
            }
            return;
        }

        if (closeButton) {
            const modal = closeButton.closest('[data-package-action-modal]');
            if (modal) {
                modal.classList.remove('is-open');
                closeUiModal(modal);
            }
        }
    });
}
