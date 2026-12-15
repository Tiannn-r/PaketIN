import { closeUiModal, openUiModal } from '../ui/modal.js';

function formatRupiah(angka) {
    return 'Rp' + new Intl.NumberFormat('id-ID').format(Number(angka || 0));
}

export function initPackageCreateModal() {
    const modal = document.getElementById('packageCreateModal');
    const form = document.getElementById('packageCreateForm');
    const customerSelect = document.getElementById('idPelanggan');

    if (!modal || !form || !customerSelect) return;

    const estimasiUrl = form.dataset.estimasiUrl;
    const csrfInput = form.querySelector('input[name="_token"]');
    const kotaInput = document.getElementById('kotaTujuan');
    const beratInput = document.getElementById('beratPaket');
    const codCheckbox = document.getElementById('cekCod');
    const nilaiCodInput = document.getElementById('nilaiCod');
    const zonaManualBox = document.getElementById('zonaManualBox');
    const zonaManualMessage = document.getElementById('zonaManualMessage');
    const zonaManualSelect = document.getElementById('zonaManual');

    const zonaLabel = document.getElementById('estimasiZonaLabel');
    const emptyText = document.getElementById('estimasiEmptyText');
    const detailGrid = document.getElementById('estimasiDetail');
    const beratEl = document.getElementById('estimasiBerat');
    const ongkirEl = document.getElementById('estimasiOngkir');
    const biayaCodEl = document.getElementById('estimasiBiayaCod');
    const totalEl = document.getElementById('estimasiTotal');

    let debounceTimer = null;
    let requestSequence = 0;

    function resetEstimasiState(message = 'Isi kota tujuan dan berat paket untuk melihat perkiraan zona serta ongkir sebelum menyimpan.') {
        if (zonaLabel) zonaLabel.textContent = 'Menunggu data';
        if (emptyText) {
            emptyText.textContent = message;
            emptyText.classList.remove('hidden');
        }
        if (detailGrid) detailGrid.classList.add('hidden');
    }

    function getSelectedLayanan() {
        const checked = form.querySelector('input[name="layanan"]:checked');
        return checked ? checked.value : 'Reguler';
    }

    async function fetchEstimasi() {
        if (!estimasiUrl || !csrfInput) return;

        const kota = (kotaInput?.value || '').trim();
        const berat = Number.parseFloat(beratInput?.value || '');
        const zonaManual = zonaManualSelect?.value || '';

        if ((kota === '' && zonaManual === '') || !Number.isFinite(berat) || berat <= 0) {
            resetEstimasiState();
            return;
        }

        const currentSeq = ++requestSequence;
        if (zonaLabel) zonaLabel.textContent = 'Menghitung...';

        try {
            const response = await fetch(estimasiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfInput.value,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    kota_tujuan: kota,
                    berat,
                    layanan: getSelectedLayanan(),
                    status_pembayaran: Boolean(codCheckbox?.checked),
                    nilai_cod: codCheckbox?.checked && nilaiCodInput?.value ? Number.parseInt(nilaiCodInput.value, 10) : null,
                    zona_manual: zonaManual || null,
                }),
            });

            if (currentSeq !== requestSequence) return;

            if (!response.ok) {
                resetEstimasiState('Periksa kembali berat atau pilihan layanan untuk menghitung ongkir.');
                return;
            }

            const result = await response.json();

            if (result.perlu_zona_manual) {
                if (zonaManualBox) zonaManualBox.hidden = false;
                if (zonaManualMessage && result.message) zonaManualMessage.textContent = result.message;
                if (zonaLabel) zonaLabel.textContent = 'Pilih zona manual';
                if (emptyText) {
                    emptyText.textContent = 'Pilih zona manual di atas untuk menampilkan perkiraan ongkir.';
                    emptyText.classList.remove('hidden');
                }
                if (detailGrid) detailGrid.classList.add('hidden');
                return;
            }

            if (zonaManualBox && !result.status_zona_manual) {
                zonaManualBox.hidden = true;
                if (zonaManualSelect) zonaManualSelect.value = '';
            }

            if (zonaLabel) {
                zonaLabel.textContent = `Zona ${result.zona} - ${result.nama_zona}` + (result.status_zona_manual ? ' (manual)' : '');
            }
            if (emptyText) emptyText.classList.add('hidden');
            if (detailGrid) detailGrid.classList.remove('hidden');

            if (beratEl) beratEl.textContent = `${result.berat_bulat} kg`;
            if (ongkirEl) ongkirEl.textContent = formatRupiah(result.ongkir);
            if (biayaCodEl) biayaCodEl.textContent = result.biaya_cod > 0 ? formatRupiah(result.biaya_cod) : '-';
            if (totalEl) totalEl.textContent = formatRupiah(result.total_loket);
        } catch {
            if (currentSeq !== requestSequence) return;
            resetEstimasiState('Gagal mengambil perkiraan biaya. Coba lagi sesaat.');
        }
    }

    function scheduleEstimasi() {
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(fetchEstimasi, 400);
    }

    [kotaInput, beratInput, nilaiCodInput].forEach((el) => {
        if (el) el.addEventListener('input', scheduleEstimasi);
    });

    [zonaManualSelect].forEach((el) => {
        if (el) el.addEventListener('change', scheduleEstimasi);
    });

    form.querySelectorAll('input[name="layanan"]').forEach((radio) => {
        radio.addEventListener('change', scheduleEstimasi);
    });

    form.addEventListener('paket:estimate-change', scheduleEstimasi);

    function focusFirstInvalid() {
        const invalid = form.querySelector('[aria-invalid="true"]');
        if (invalid && typeof invalid.focus === 'function') {
            invalid.focus();
        }
    }

    function openModal(button = null, preserveValues = false) {
        if (!preserveValues) {
            form.reset();
            customerSelect.value = customerSelect.dataset.selected || '';
            if (codCheckbox) codCheckbox.dispatchEvent(new Event('change'));
            if (zonaManualBox) zonaManualBox.hidden = true;
            resetEstimasiState();
        }

        modal.classList.add('is-open');
        openUiModal(modal, button);

        if (preserveValues) {
            focusFirstInvalid();
            fetchEstimasi();
        }
    }

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        const openButton = event.target.closest('[data-open-package-create]');
        const closeButton = event.target.closest('[data-close-package-create]');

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
        openModal(null, true);
    }
}
