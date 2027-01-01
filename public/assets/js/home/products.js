document.addEventListener('DOMContentLoaded', function () {

    const filterForm = document.getElementById('productsFilterForm');

    if (!filterForm) return;

    let requestController = null;
    let debounceTimer = null;

    // ارسال درخواست AJAX
    async function loadProducts(url = null, updateHistory = true) {

        const params = new URLSearchParams(new FormData(filterForm));

        const requestUrl = url || (
            filterForm.action + '?' + params.toString()
        );

        if (requestController) {
            requestController.abort();
        }

        requestController = new AbortController();

        try {

            const response = await fetch(requestUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: requestController.signal
            });

            if (!response.ok) {
                throw new Error('خطا در دریافت محصولات');
            }

            const html = await response.text();

            const currentSection = document.querySelector('.products-content');

            if (currentSection) {
                currentSection.outerHTML = html;
            }

            if (updateHistory) {
                window.history.pushState({}, '', requestUrl);
            }

        } catch (error) {

            if (error.name !== 'AbortError') {
                console.error(error);
            }

        }
    }

    // تشخیص موبایل
    const isMobile = window.matchMedia('(max-width: 768px)');

    // اضافه کردن دکمه‌ها به پنجره هر فیلتر
    filtersSetup();

    function filtersSetup() {
        document.querySelectorAll('.products-sidebar .filter-dropdown').forEach(function (filter) {
            const content = filter.querySelector('.filter-dropdown__content');

            if (!content || content.querySelector('.filter-actions')) return;

            const actions = document.createElement('div');
            actions.className = 'filter-actions';

            actions.innerHTML = `
            <button type="button" class="filter-apply">مشاهده کالاها</button>
            <button type="button" class="filter-clear">حذف فیلتر</button>
        `;

            content.appendChild(actions);
        });
    }


// مدیریت پنجره فیلتر موبایل

const filters = document.querySelectorAll(
    '.products-sidebar .filter-dropdown'
);

const filterOverlay = document.createElement('div');
filterOverlay.className = 'filter-overlay';
document.body.appendChild(filterOverlay);

let activeFilter = null;
let activeContent = null;
let placeholder = null;

function closeAllFilters() {

    if (activeContent && placeholder) {

        activeContent.classList.remove('filter-popup-open');

        placeholder.parentNode.insertBefore(
            activeContent,
            placeholder
        );

        placeholder.remove();
    }

    if (activeFilter) {
        activeFilter.open = false;
    }

    activeFilter = null;
    activeContent = null;
    placeholder = null;

    filterOverlay.classList.remove('active');
    document.body.classList.remove('filter-is-open');

    updateActiveFilters();
}

filters.forEach(function (filter) {

    const summary = filter.querySelector('summary');

    summary.addEventListener('click', function (event) {

        // فقط موبایل
        if (!isMobile.matches) return;

        event.preventDefault();

        if (activeFilter === filter) {
            closeAllFilters();
            return;
        }

        // ابتدا پنجره قبلی بسته شود
        closeAllFilters();

        const content = filter.querySelector(
            '.filter-dropdown__content'
        );

        if (!content) return;

        activeFilter = filter;
        activeContent = content;

        placeholder = document.createComment(
            'filter-placeholder'
        );

        content.parentNode.insertBefore(
            placeholder,
            content
        );

        // حفظ ارتباط ورودی‌ها با فرم
        content.querySelectorAll('input, select, textarea')
            .forEach(function (input) {
                input.setAttribute(
                    'form',
                    'productsFilterForm'
                );
            });

        filter.open = true;

        content.classList.add('filter-popup-open');

        document.body.appendChild(content);

        filterOverlay.classList.add('active');
        document.body.classList.add('filter-is-open');

    });

});

// مشاهده کالاها
document.addEventListener('click', function (event) {

    const button = event.target.closest('.filter-apply');

    if (!button || !activeContent) return;

    closeAllFilters();
    loadProducts();

});

// حذف فیلتر
document.addEventListener('click', function (event) {

    const button = event.target.closest('.filter-clear');

    if (!button || !activeContent) return;

    activeContent.querySelectorAll(
        'input[type="checkbox"]'
    ).forEach(function (input) {
        input.checked = false;
    });

    activeContent.querySelectorAll(
        'input[type="number"]'
    ).forEach(function (input) {
        input.value = '';
    });

    closeAllFilters();
    loadProducts();

});

// بستن با کلیک روی پس‌زمینه
filterOverlay.addEventListener(
    'click',
    closeAllFilters
);

// بستن با Escape
document.addEventListener('keydown', function (event) {

    if (event.key === 'Escape') {
        closeAllFilters();
    }

});

// تغییر اندازه صفحه
isMobile.addEventListener('change', function () {
    closeAllFilters();
});
// مشخص کردن فیلترهای فعال
function updateActiveFilters() {
    filters.forEach(function (filter) {
        const content = filter === activeFilter
            ? activeContent
            : filter.querySelector('.filter-dropdown__content');

        if (!content) return;

        const hasValue = Array.from(
            content.querySelectorAll('input, select')
        ).some(function (input) {
            if (input.type === 'checkbox' || input.type === 'radio') {
                return input.checked;
            }

            return input.value.trim() !== '';
        });

        filter.classList.toggle('is-filter-active', hasValue);
    });
}

// هنگام تغییر گزینه‌ها
document.addEventListener('change', updateActiveFilters);

// هنگام باز شدن صفحه
updateActiveFilters();

// اعمال خودکار فیلترها در دسکتاپ
filterForm.addEventListener('change', function (event) {

    if (isMobile.matches) return;

    if (!event.target.matches('input, select')) return;

    updateActiveFilters();

    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(function () {
        loadProducts();
    }, 300);

});
window.addEventListener('popstate', function () {

    closeAllFilters();
    loadProducts(window.location.href, false);

});


});

document.addEventListener('DOMContentLoaded', function () {

    const toggleButtons = document.querySelectorAll('.category-toggle');

    toggleButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const parentItem = button.closest('.category-filter-item');
            const children = parentItem.querySelector('.category-children');

            const isOpen = !children.hidden;

            children.hidden = isOpen;

            button.setAttribute('aria-expanded', String(!isOpen));

            button.querySelector('span').textContent = isOpen ? '⌄' : '⌃';

        });

    });

});

document.addEventListener('DOMContentLoaded', function () {

    const clearButton = document.getElementById('clearFilters');

    if (!clearButton) return;

    clearButton.addEventListener('click', function () {
        const form = document.getElementById('productsFilterForm');

        if (!form) return;

        form.reset();

        window.location.href = form.action;
    });

});
