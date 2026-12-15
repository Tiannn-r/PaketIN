import { closeUiModal, openUiModal } from '../ui/modal.js';

export function initTarifModal() {
    const modal = document.getElementById('tarifModal');
    const form = document.getElementById('tarifForm');

    if (!modal || !form) return;

    const title = document.getElementById('tarifModalTitle');
    const description = document.getElementById('tarifModalDescription');
    const zona = document.getElementById('tarifZona');
    const tarif = document.getElementById('tarifPerKg');

    function openTarifModal(button, preserveValues = false) {
        if (!preserveValues) {
            form.reset();
            zona.value = button.dataset.tarifZona;
            tarif.value = button.dataset.tarif;
        }

        title.textContent = 'Ubah Tarif';
        if (description) {
            description.textContent = `Zona ${button.dataset.tarifZona} - ${button.dataset.namaZona}`;
        }
        form.action = button.dataset.updateUrl;
        modal.classList.add('is-open');
        openUiModal(modal, button);

        if (preserveValues) {
            const firstInvalid = form.querySelector('[aria-invalid="true"]');
            if (firstInvalid instanceof HTMLElement) {
                firstInvalid.focus();
            }
        }
    }

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        const openButton = event.target.closest('[data-open-tarif-modal]');
        const closeButton = event.target.closest('[data-close-tarif-modal]');

        if (openButton) {
            openTarifModal(openButton);
            return;
        }

        if (closeButton) {
            modal.classList.remove('is-open');
            closeUiModal(modal);
        }
    });

    if (modal.dataset.openOnLoad === 'true') {
        const oldZona = zona.value;
        const editButton = Array.from(document.querySelectorAll('[data-tarif-zona]')).find(
            (button) => button.dataset.tarifZona === oldZona
        );
        if (editButton) openTarifModal(editButton, true);
    }
}
