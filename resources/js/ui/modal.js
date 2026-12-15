const FOCUSABLE_SELECTOR = [
    'a[href]',
    'button:not([disabled])',
    'input:not([disabled]):not([type="hidden"])',
    'select:not([disabled])',
    'textarea:not([disabled])',
    '[tabindex]:not([tabindex="-1"])',
].join(', ');

const activeModalTriggers = new WeakMap();

function getFocusableElements(container) {
    return Array.from(container.querySelectorAll(FOCUSABLE_SELECTOR)).filter(
        (el) => !el.hasAttribute('hidden') && el.offsetParent !== null
    );
}

export function openUiModal(modal, trigger = null) {
    if (!modal) return;

    activeModalTriggers.set(modal, trigger || document.activeElement);
    modal.hidden = false;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-open');

    const dialog = modal.querySelector('[data-ui-modal-dialog]') || modal;
    const focusables = getFocusableElements(dialog);

    if (focusables.length > 0) {
        focusables[0].focus();
    } else {
        dialog.focus();
    }
}

export function closeUiModal(modal) {
    if (!modal) return;

    modal.classList.remove('is-open', 'flex');
    modal.classList.add('hidden');
    modal.setAttribute('aria-hidden', 'true');
    modal.hidden = true;

    const anyOpen = document.querySelector('[data-ui-modal]:not([hidden])');
    if (!anyOpen) {
        document.body.classList.remove('modal-open');
    }

    const trigger = activeModalTriggers.get(modal);
    if (trigger && typeof trigger.focus === 'function') {
        trigger.focus();
    }
}

export function initUiModals() {
    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        const openTrigger = event.target.closest('[data-ui-modal-open]');
        if (openTrigger) {
            const modalId = openTrigger.getAttribute('data-ui-modal-open');
            const modal = document.getElementById(modalId);
            openUiModal(modal, openTrigger);
            return;
        }

        const closeTrigger = event.target.closest('[data-ui-modal-close]');
        if (closeTrigger) {
            const modalId = closeTrigger.getAttribute('data-ui-modal-close');
            const modal = modalId
                ? document.getElementById(modalId)
                : closeTrigger.closest('[data-ui-modal]');
            closeUiModal(modal);
            return;
        }

        if (event.target.matches('[data-ui-modal]')) {
            closeUiModal(event.target);
        }
    });

    document.addEventListener('keydown', (event) => {
        const openModals = Array.from(
            document.querySelectorAll('[data-ui-modal]:not([hidden])')
        );
        if (openModals.length === 0) return;

        const topModal = openModals[openModals.length - 1];

        if (event.key === 'Escape') {
            event.preventDefault();
            closeUiModal(topModal);
            return;
        }

        if (event.key === 'Tab') {
            const dialog = topModal.querySelector('[data-ui-modal-dialog]') || topModal;
            const focusables = getFocusableElements(dialog);

            if (focusables.length === 0) {
                event.preventDefault();
                dialog.focus();
                return;
            }

            const first = focusables[0];
            const last = focusables[focusables.length - 1];

            if (event.shiftKey && (document.activeElement === first || document.activeElement === dialog)) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    document.querySelectorAll('[data-ui-modal][data-open-on-load="true"]').forEach((modal) => {
        openUiModal(modal);
    });
}
