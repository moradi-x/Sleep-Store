document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const tableBody = document.getElementById('discountTableBody');

    if (!tableBody) return;

    const parentRows = Array.from(
        tableBody.querySelectorAll('[data-page-row]')
    );

    const childRows = Array.from(
        tableBody.querySelectorAll('[data-child-row]')
    );

    const info = document.getElementById('discountPaginationInfo');
    const controls = document.getElementById('discountPaginationControls');

    const perPage = 10;
    let currentPage = 1;

    const totalPages = Math.ceil(parentRows.length / perPage);

    function closeAllGroups() {
        childRows.forEach(function (row) {
            row.hidden = true;
        });

        tableBody.querySelectorAll('.product-toggle').forEach(function (button) {
            button.setAttribute('aria-expanded', 'false');
        });
    }

    function toggleGroup(groupId, button) {
        const isOpen = button.getAttribute('aria-expanded') === 'true';

        const relatedRows = childRows.filter(function (row) {
            return row.dataset.childRow === groupId;
        });

        relatedRows.forEach(function (row) {
            row.hidden = isOpen;
        });

        button.setAttribute('aria-expanded', String(!isOpen));
    }

    tableBody.addEventListener('click', function (event) {
        const button = event.target.closest('.product-toggle');

        if (!button) return;

        const parentRow = button.closest('[data-group]');

        if (!parentRow) return;

        toggleGroup(parentRow.dataset.group, button);
    });

    function renderPagination() {
        closeAllGroups();

        const start = (currentPage - 1) * perPage;
        const end = Math.min(start + perPage, parentRows.length);

        parentRows.forEach(function (row, index) {
            row.style.display =
                index >= start && index < end ? '' : 'none';
        });

        childRows.forEach(function (row) {
            const parent = parentRows.find(function (parentRow) {
                return parentRow.dataset.group === row.dataset.childRow;
            });

            if (!parent || parent.style.display === 'none') {
                row.hidden = true;
            }
        });

        if (info) {
            info.textContent = parentRows.length
                ? `نمایش ${start + 1} تا ${end} از ${parentRows.length} مورد`
                : 'موردی برای نمایش وجود ندارد';
        }

        if (!controls) return;

        controls.innerHTML = '';

        if (totalPages <= 1) return;

        function createButton(label, disabled, callback, active = false) {
            const button = document.createElement('button');

            button.type = 'button';
            button.textContent = label;
            button.disabled = disabled;

            if (active) {
                button.classList.add('active');
            }

            button.addEventListener('click', callback);

            controls.appendChild(button);
        }

        createButton('قبلی', currentPage === 1, function () {
            if (currentPage > 1) {
                currentPage--;
                renderPagination();
            }
        });

        for (let page = 1; page <= totalPages; page++) {
            const pageNumber = page;

            createButton(
                String(page),
                false,
                function () {
                    currentPage = pageNumber;
                    renderPagination();
                },
                page === currentPage
            );
        }

        createButton('بعدی', currentPage === totalPages, function () {
            if (currentPage < totalPages) {
                currentPage++;
                renderPagination();
            }
        });
    }

    renderPagination();
});