export function initPackageCodToggle() {
    const checkbox = document.getElementById('cekCod');
    const field = document.getElementById('kolomNilaiCod');

    if (!checkbox || !field) return;

    function syncCodField() {
        const checked = checkbox.checked;
        field.hidden = !checked;
        checkbox.setAttribute('aria-checked', checked ? 'true' : 'false');
    }

    checkbox.addEventListener('change', () => {
        syncCodField();
        checkbox.dispatchEvent(new CustomEvent('paket:estimate-change', { bubbles: true }));
    });

    syncCodField();
}
