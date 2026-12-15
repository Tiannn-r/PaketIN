export function initPagination() {
    document.querySelectorAll('[data-pagination]').forEach((container) => {
        const itemsContainer = container.querySelector('[data-page-items]');
        const controls = container.querySelector('[data-pagination-controls]');

        if (!itemsContainer || !controls) return;

        const items = Array.from(itemsContainer.children).filter((item) =>
            item.hasAttribute('data-page-item')
        );

        const pageSizeValue = Number.parseInt(container.dataset.pageSize, 10);
        const pageSize = Number.isInteger(pageSizeValue) && pageSizeValue > 0 ? pageSizeValue : 10;

        if (items.length <= pageSize) {
            controls.hidden = true;
            return;
        }

        let currentPage = 1;
        const totalPages = Math.ceil(items.length / pageSize);

        function createButton(label, page, active = false, disabled = false, ariaLabel = null) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'table-pagination__button';
            button.textContent = String(label);
            button.disabled = disabled;
            if (ariaLabel) {
                button.setAttribute('aria-label', ariaLabel);
            }

            if (active) {
                button.classList.add('is-active');
                button.setAttribute('aria-current', 'page');
            }

            button.addEventListener('click', () => {
                if (disabled || page === currentPage) return;
                currentPage = page;
                renderPagination();
            });

            return button;
        }

        function renderPagination() {
            const start = (currentPage - 1) * pageSize;
            const end = Math.min(start + pageSize, items.length);

            items.forEach((item, index) => {
                item.hidden = index < start || index >= end;
            });

            const info = document.createElement('span');
            info.className = 'table-pagination__info';
            info.textContent = `Menampilkan ${start + 1}–${end} dari ${items.length} data`;

            const navigation = document.createElement('div');
            navigation.className = 'table-pagination__controls';
            navigation.appendChild(createButton('‹', currentPage - 1, false, currentPage === 1, 'Halaman sebelumnya'));

            const lastVisible = Math.min(currentPage + 1, totalPages);

            for (let page = currentPage; page <= lastVisible; page++) {
                navigation.appendChild(createButton(page, page, page === currentPage, false, `Halaman ${page}`));
            }

            if (lastVisible < totalPages) {
                const dots = document.createElement('span');
                dots.className = 'table-pagination__ellipsis';
                dots.textContent = '...';
                navigation.appendChild(dots);
            }

            navigation.appendChild(createButton('›', currentPage + 1, false, currentPage === totalPages, 'Halaman berikutnya'));
            controls.replaceChildren(info, navigation);
        }

        renderPagination();
    });
}
