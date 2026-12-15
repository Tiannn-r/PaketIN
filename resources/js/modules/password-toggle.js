export function initPasswordToggles() {
    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        const toggleButton = event.target.closest('[data-password-toggle]');
        if (!(toggleButton instanceof HTMLButtonElement)) return;

        const wrapper = toggleButton.closest('[data-password-wrapper]');
        const input = wrapper?.querySelector('[data-password-input]');
        if (!(input instanceof HTMLInputElement)) return;

        const isVisible = input.type === 'text';
        input.type = isVisible ? 'password' : 'text';

        const nextVisible = !isVisible;
        toggleButton.setAttribute('aria-pressed', nextVisible ? 'true' : 'false');
        toggleButton.setAttribute(
            'aria-label',
            nextVisible ? 'Sembunyikan password' : 'Tampilkan password'
        );

        const showIcon = toggleButton.querySelector('[data-icon-show]');
        const hideIcon = toggleButton.querySelector('[data-icon-hide]');
        if (showIcon) showIcon.classList.toggle('hidden', nextVisible);
        if (hideIcon) hideIcon.classList.toggle('hidden', !nextVisible);
    });
}
