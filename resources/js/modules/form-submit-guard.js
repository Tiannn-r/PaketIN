export function initFormSubmitGuard() {
    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented) {
            return;
        }

        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-submit-guard')) {
            return;
        }

        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }

        form.dataset.submitting = 'true';

        const submitButton = form.querySelector('[data-submit-button], button[type="submit"]');
        if (submitButton instanceof HTMLButtonElement) {
            submitButton.disabled = true;
            const processingText = submitButton.dataset.processingText || 'Menyimpan...';
            submitButton.textContent = processingText;
        }
    });
}
