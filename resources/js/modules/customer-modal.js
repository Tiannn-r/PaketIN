import { closeUiModal, openUiModal } from '../ui/modal.js';

export function initCustomerModal() {
    const modal = document.getElementById('customerModal');
    const form = document.getElementById('customerForm');

    if (!modal || !form) return;

    const title = document.getElementById('customerModalTitle');
    const description = document.getElementById('customerModalDescription');
    const method = document.getElementById('customerMethod');
    const customerId = document.getElementById('customerId');
    const fields = {
        nama: document.getElementById('customerName'),
        telepon: document.getElementById('customerPhone'),
        alamat: document.getElementById('customerAddress'),
        kota: document.getElementById('customerCity'),
    };
    const storeUrl = form.dataset.storeUrl;

    function openModal(button = null, preserveValues = false) {
        if (!preserveValues) form.reset();

        const isEdit = button && button.dataset.updateUrl;

        if (isEdit) {
            title.textContent = 'Ubah Pelanggan';
            if (description) description.textContent = 'Perbarui informasi pelanggan.';
            form.action = button.dataset.updateUrl;
            method.disabled = false;
            method.value = 'PUT';
            customerId.value = button.dataset.customerId;

            if (!preserveValues) {
                fields.nama.value = button.dataset.name || '';
                fields.telepon.value = button.dataset.phone || '';
                fields.alamat.value = button.dataset.address || '';
                fields.kota.value = button.dataset.city || '';
            }
        } else {
            title.textContent = 'Tambah Pelanggan';
            if (description) description.textContent = 'Masukkan informasi pelanggan.';
            form.action = storeUrl;
            method.disabled = true;
            method.value = 'PUT';
            customerId.value = '';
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

        const openButton = event.target.closest('[data-open-customer-modal]');
        const closeButton = event.target.closest('[data-close-customer-modal]');

        if (openButton) {
            openModal(openButton);
            return;
        }

        if (closeButton) {
            modal.classList.remove('is-open');
            closeUiModal(modal);
        }
    });

    if (modal.dataset.openOnLoad === 'true') {
        const oldId = customerId.value;
        const editButton = Array.from(document.querySelectorAll('[data-customer-id]')).find(
            (button) => button.dataset.customerId === oldId
        );
        openModal(editButton || null, true);
    }
}
