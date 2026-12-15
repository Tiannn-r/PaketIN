export function initUiToasts() {
    document.querySelectorAll('[data-ui-toast]').forEach((toast) => {
        const closeBtn = toast.querySelector('[data-ui-toast-close]');
        const duration = Number.parseInt(toast.dataset.toastDuration || '5000', 10);

        function dismiss() {
            toast.classList.add('opacity-0');
            window.setTimeout(() => {
                toast.remove();
            }, 160);
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', dismiss);
        }

        if (Number.isFinite(duration) && duration > 0) {
            window.setTimeout(dismiss, duration);
        }
    });
}
