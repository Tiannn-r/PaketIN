export function initClickableRows() {
    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        // Do not hijack clicks on interactive descendants
        if (event.target.closest('a, button, input, select, textarea, label, [role="button"]')) {
            return;
        }

        const row = event.target.closest('[data-row-href]');
        if (!row) return;

        const href = row.getAttribute('data-row-href');
        if (href) {
            window.location.href = href;
        }
    });
}
