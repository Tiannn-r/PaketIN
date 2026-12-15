import { closeUiModal, openUiModal } from '../ui/modal.js';

export function initCourierModal() {
    const modal = document.getElementById('courierModal');
    const form = document.getElementById('courierForm');

    if (!modal || !form) return;

    const title = document.getElementById('courierModalTitle');
    const description = document.getElementById('courierModalDescription');
    const note = document.getElementById('courierModalNote');
    const method = document.getElementById('courierMethod');
    const courierId = document.getElementById('courierId');
    const fields = {
        nama: document.getElementById('courierName'),
        telepon: document.getElementById('courierPhone'),
    };

    function openCourierModal(button = null, preserveValues = false) {
        if (!preserveValues) form.reset();

        const isEdit = button && button.dataset.updateUrl;

        if (isEdit) {
            title.textContent = 'Ubah Kurir';
            if (description) description.textContent = 'Perbarui informasi kurir.';
            if (note) note.hidden = true;
            form.action = button.dataset.updateUrl;
            method.disabled = false;
            method.value = 'PUT';
            courierId.value = button.dataset.kurirId;

            if (!preserveValues) {
                fields.nama.value = button.dataset.name || '';
                fields.telepon.value = button.dataset.phone || '';
            }
        } else {
            title.textContent = 'Tambah Kurir';
            if (description) description.textContent = 'Informasi kurir';
            if (note) note.hidden = false;
            form.action = form.dataset.storeUrl;
            method.disabled = true;
            courierId.value = '';
        }

        modal.classList.add('is-open');
        openUiModal(modal, button);

        if (preserveValues) {
            const invalid = form.querySelector('[aria-invalid="true"]');
            if (invalid && typeof invalid.focus === 'function') {
                invalid.focus();
            }
        }
    }

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        const openButton = event.target.closest('[data-open-courier-modal]');
        const closeButton = event.target.closest('[data-close-courier-modal]');

        if (openButton) {
            openCourierModal(openButton);
            return;
        }

        if (closeButton) {
            modal.classList.remove('is-open');
            closeUiModal(modal);
        }
    });

    if (modal.dataset.openOnLoad === 'true') {
        const oldId = courierId.value;
        const editButton = oldId
            ? Array.from(document.querySelectorAll('[data-kurir-id]')).find(
                  (button) => button.dataset.kurirId === oldId
              )
            : null;
        openCourierModal(editButton || null, true);
    }
}
