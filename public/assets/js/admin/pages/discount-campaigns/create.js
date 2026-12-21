
(() => {
    'use strict';

    const $ = (selector, parent = document) =>
        parent.querySelector(selector);

    const $$ = (selector, parent = document) =>
        [...parent.querySelectorAll(selector)];

    const state = {
        selectedProducts: new Set(),
        selectedCategories: new Set(),
        products: [],
        categories: [],
        allProducts: false,
        warningOnly: false,
        activeModal: null,
    };

    const el = {
        categoryToggle: $('#campaign-category-toggle'),
        title: $('#campaign-title'),
        discountType: $('#campaign-discount-type'),
        discountValue: $('#campaign-discount-value'),
        discountSuffix: $('#campaign-discount-suffix'),
        maxDiscount: $('#campaign-max-discount'),

        startDate: $('#campaign-start-date'),
        startTime: $('#campaign-start-time'),
        endDate: $('#campaign-end-date'),
        endTime: $('#campaign-end-time'),
        dateError: $('#campaign-date-error'),
        duration: $('#campaign-duration-value'),

        description: $('#campaign-description'),
        banner: $('#campaign-banner'),

        allProducts: $('#campaign-all-products'),
        search: $('#campaign-search'),
        searchClear: $('#campaign-search-clear'),
        searchDropdown: $('#campaign-search-dropdown'),
        categorySuggestions: $('#campaign-category-suggestions'),
        productSuggestions: $('#campaign-product-suggestions'),

        categoryList: $('.campaign-category-list'),
        selectedList: $('#campaign-selected-list'),
        selectedEmpty: $('#campaign-selected-empty'),
        warningFilter: $('#campaign-warning-filter'),

        checkTitle: $('#campaign-check-title'),
        checkDiscount: $('#campaign-check-discount'),
        checkSchedule: $('#campaign-check-schedule'),
        checkProducts: $('#campaign-check-products'),

        summaryProducts: $('#campaign-summary-products'),
        summaryVariants: $('#campaign-summary-variants'),
        summaryWarnings: $('#campaign-summary-warnings'),

        validationMessage: $('#campaign-validation-message'),
        saveDraft: $('#campaign-save-draft'),
        activate: $('#campaign-activate'),

        activateModal: $('#campaign-activate-modal'),
        deleteModal: $('#campaign-delete-modal'),
        confirmActivate: $('#campaign-confirm-activate'),
        confirmDelete: $('#campaign-confirm-delete'),
    };

    // دریافت اطلاعات از Blade
    const productsData = window.campaignProducts || [];
    const categoriesData = window.campaignCategories || [];

    state.products = Array.isArray(productsData) ? productsData : [];

    // تبدیل دسته‌بندی‌های تو در تو به آرایه قابل جستجو
    function flattenCategories(categories, parentId = null) {
        const result = [];

        categories.forEach(category => {
            const item = {
                ...category,
                parent_id: category.parent_id ?? parentId,
            };

            result.push(item);

            if (Array.isArray(category.children)) {
                result.push(
                    ...flattenCategories(category.children, item.id)
                );
            }
        });

        return result;
    }

    state.categories = flattenCategories(
        Array.isArray(categoriesData) ? categoriesData : []
    );

    const numberFormat = new Intl.NumberFormat('fa-IR');

    function toEnglishDigits(value) {
        return String(value ?? '')
            .replace(/[۰-۹]/g, digit =>
                String('۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
            )
            .replace(/[٠-٩]/g, digit =>
                String('٠١٢٣٤٥٦٧٨٩'.indexOf(digit))
            );
    }

    function number(value) {
        const parsed = Number(toEnglishDigits(value));
        return Number.isFinite(parsed) ? parsed : 0;
    }

    function showToast(message, type = 'success') {
        const container = $('.campaign-toast-container');

        if (!container) {
            console.info(message);
            return;
        }

        const toast = document.createElement('div');
        toast.className = `campaign-toast campaign-toast-${type}`;
        toast.textContent = message;

        container.appendChild(toast);

        setTimeout(() => toast.remove(), 3500);
    }

    function setText(element, value) {
        if (element) element.textContent = value;
    }

    function normalizeText(value) {
        return String(value ?? '')
            .toLocaleLowerCase('fa')
            .replace(/ي/g, 'ی')
            .replace(/ك/g, 'ک')
            .trim();
    }

    function getProductId(product) {
        return String(product.id ?? product.product_id ?? '');
    }

    function getProductName(product) {
        return String(
            product.name ??
            product.title ??
            'محصول بدون نام'
        );
    }

    function getCategoryId(category) {
        return String(category.id ?? category.category_id ?? '');
    }

    function getCategoryName(category) {
        return String(
            category.name ??
            category.title ??
            'دسته‌بندی'
        );
    }

    function getProductCategoryId(product) {
        return String(
            product.category_id ??
            product.category?.id ??
            ''
        );
    }

    function isProductSelected(product) {
        return state.selectedProducts.has(getProductId(product));
    }

    function isCategorySelected(category) {
        return state.selectedCategories.has(getCategoryId(category));
    }

    // پیدا کردن تمام زیرمجموعه‌های یک دسته‌بندی
    function getDescendantCategoryIds(categoryId) {
        const result = new Set([String(categoryId)]);
        let changed = true;

        while (changed) {
            changed = false;

            state.categories.forEach(category => {
                const parentId = String(category.parent_id ?? '');
                const id = getCategoryId(category);

                if (
                    result.has(parentId) &&
                    !result.has(id)
                ) {
                    result.add(id);
                    changed = true;
                }
            });
        }

        return result;
    }

    // فقط وضعیت انتخاب را تغییر می‌دهد؛ HTML قبلی پاک نمی‌شود
    function renderCategories() {
        if (!el.categoryList) return;

        $$('.campaign-category-checkbox', el.categoryList)
            .forEach(checkbox => {
                const id = String(
                    checkbox.dataset.categoryId || checkbox.value
                );

                const selected = state.selectedCategories.has(id);

                checkbox.checked = selected;

                const item = checkbox.closest(
                    '.campaign-category-item'
                );

                if (item) {
                    item.classList.toggle('is-selected', selected);
                }

                const label = checkbox.closest('label');

                if (label) {
                    label.classList.toggle('is-selected', selected);
                }
            });
    }

   function toggleCategoryMenu() {
    const modalElement = $('#campaign-category-modal');

    if (!modalElement) return;

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
    modal.show();
}

    function renderSelectedProducts() {
        if (!el.selectedList) return;

        el.selectedList.innerHTML = '';

        let selected = state.products.filter(isProductSelected);

        if (state.warningOnly) {
            selected = selected.filter(product => product.has_warning);
        }

        if (el.selectedEmpty) {
            el.selectedEmpty.hidden = selected.length > 0;
        }

        selected.forEach(product => {
            const row = document.createElement('div');
            row.className = 'campaign-selected-item';

            const name = document.createElement('span');
            name.className = 'campaign-selected-name';
            name.textContent = getProductName(product);

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'campaign-remove-product';
            remove.textContent = 'حذف';

            remove.addEventListener('click', () => {
                state.selectedProducts.delete(getProductId(product));

                renderSelectedProducts();
                updateSummary();
            });

            row.append(name, remove);
            el.selectedList.appendChild(row);
        });
    }

    // جستجوی محصولات و دسته‌بندی‌ها
    function renderSuggestions() {
        if (!el.searchDropdown || !el.search) return;

        const query = normalizeText(el.search.value);

        if (!query) {
            el.searchDropdown.hidden = true;

            if (el.productSuggestions) {
                el.productSuggestions.innerHTML = '';
            }

            if (el.categorySuggestions) {
                el.categorySuggestions.innerHTML = '';
            }

            return;
        }

        const products = state.products.filter(product =>
            normalizeText(getProductName(product)).includes(query)
        ).slice(0, 8);

        const categories = state.categories.filter(category =>
            normalizeText(getCategoryName(category)).includes(query)
        ).slice(0, 8);

        if (el.productSuggestions) {
            el.productSuggestions.innerHTML = '';

            products.forEach(product => {
                const button = document.createElement('button');

                button.type = 'button';
                button.textContent = getProductName(product);
                button.disabled = isProductSelected(product);

                button.addEventListener('click', () => {
                    state.selectedProducts.add(getProductId(product));

                    el.search.value = '';
                    el.searchDropdown.hidden = true;

                    renderSelectedProducts();
                    updateSummary();
                });

                el.productSuggestions.appendChild(button);
            });
        }

        if (el.categorySuggestions) {
            el.categorySuggestions.innerHTML = '';

            categories.forEach(category => {
                const button = document.createElement('button');

                button.type = 'button';
                button.textContent = getCategoryName(category);

                button.addEventListener('click', () => {
                    toggleCategory(category);

                    el.search.value = '';
                    el.searchDropdown.hidden = true;
                });

                el.categorySuggestions.appendChild(button);
            });
        }

        el.searchDropdown.hidden =
            products.length === 0 && categories.length === 0;

        if (el.searchDropdown.hidden) {
            const empty = document.createElement('div');
            empty.className = 'campaign-search-empty';
            empty.textContent = 'موردی پیدا نشد';

            el.searchDropdown.appendChild(empty);
            el.searchDropdown.hidden = false;
        }
    }

    // انتخاب یا لغو انتخاب دسته‌بندی
    function toggleCategory(category) {
        const id = getCategoryId(category);
        const descendants = getDescendantCategoryIds(id);

        if (state.selectedCategories.has(id)) {
            descendants.forEach(categoryId => {
                state.selectedCategories.delete(categoryId);
            });
        } else {
            descendants.forEach(categoryId => {
                state.selectedCategories.add(categoryId);
            });
        }

        syncProductsFromCategories();

        renderCategories();
        renderSelectedProducts();
        updateSummary();
    }

    function syncProductsFromCategories() {
        const categoryIds = new Set();

        state.selectedCategories.forEach(id => {
            getDescendantCategoryIds(id).forEach(childId => {
                categoryIds.add(childId);
            });
        });

        state.products.forEach(product => {
            const productId = getProductId(product);
            const categoryId = getProductCategoryId(product);

            if (categoryIds.has(categoryId)) {
                state.selectedProducts.add(productId);
            } else if (state.selectedCategories.size === 0) {
                state.selectedProducts.delete(productId);
            }
        });
    }

    function updateSummary() {
        const selectedCount = state.selectedProducts.size;

        setText(
            el.summaryProducts,
            numberFormat.format(
                state.allProducts ? state.products.length : selectedCount
            )
        );

        const variantCount = state.products
            .filter(isProductSelected)
            .reduce((total, product) => {
                return total + (product.variants?.length || 0);
            }, 0);

        setText(el.summaryVariants, numberFormat.format(variantCount));
        setText(el.summaryWarnings, '۰');

        setText(
            $('#campaign-selected-count'),
            numberFormat.format(
                state.allProducts ? state.products.length : selectedCount
            ) + ' محصول'
        );

        updateChecklist();
    }

    function updateChecklist() {
        const titleValid = !!el.title?.value.trim();

        const discountValid =
            number(el.discountValue?.value) > 0 &&
            (
                el.discountType?.value !== 'percent' ||
                number(el.discountValue?.value) <= 100
            );

        const scheduleValid = validateSchedule(false);

        const productsValid =
            state.allProducts ||
            state.selectedProducts.size > 0 ||
            state.selectedCategories.size > 0;

        const checks = [
            [el.checkTitle, titleValid],
            [el.checkDiscount, discountValid],
            [el.checkSchedule, scheduleValid],
            [el.checkProducts, productsValid],
        ];

        checks.forEach(([element, valid]) => {
            if (!element) return;

            element.classList.toggle('is-complete', valid);
            element.classList.toggle('is-pending', !valid);
        });
    }

    function updateDiscountType() {
        const isPercent = el.discountType?.value === 'percent';

        setText(el.discountSuffix, isPercent ? '٪' : 'تومان');

        if (el.discountValue) {
            el.discountValue.max = isPercent ? '100' : '';
        }

        const maxField = $('.campaign-max-discount-field');

        if (maxField) {
            maxField.hidden = !isPercent;
        }

        updateChecklist();
    }

    function parseDate(value) {
        const normalized = toEnglishDigits(value);

        const match = normalized.match(
            /^(\d{4})[/-](\d{1,2})[/-](\d{1,2})$/
        );

        if (!match) return null;

        const [, year, month, day] = match;

        if (typeof window.jalaali !== 'undefined') {
            const date = window.jalaali.toGregorian(
                Number(year),
                Number(month),
                Number(day)
            );

            return new Date(date.gy, date.gm - 1, date.gd);
        }

        return null;
    }

    function combineDateTime(dateValue, timeValue) {
        const date = parseDate(dateValue);

        if (!date) return null;

        const [hours, minutes] = (timeValue || '00:00').split(':');

        date.setHours(Number(hours), Number(minutes), 0, 0);

        return date;
    }

    function validateSchedule(showError = true) {
        const start = combineDateTime(
            el.startDate?.value,
            el.startTime?.value
        );

        const end = combineDateTime(
            el.endDate?.value,
            el.endTime?.value
        );

        const valid = !!start && !!end && end > start;

        if (el.dateError) {
            el.dateError.hidden = valid || !showError;

            if (!valid && showError) {
                el.dateError.textContent =
                    'تاریخ و ساعت پایان باید بعد از شروع باشد.';
            }
        }

        if (el.duration) {
            if (valid) {
                const hours = Math.ceil(
                    (end.getTime() - start.getTime()) / 3600000
                );

                el.duration.textContent =
                    numberFormat.format(hours) + ' ساعت';
            } else {
                el.duration.textContent = '—';
            }
        }

        return valid;
    }

    function toJalali(date) {
        if (typeof window.jalaali === 'undefined') return '';

        const result = window.jalaali.toJalaali(date);

        return [
            result.jy,
            String(result.jm).padStart(2, '0'),
            String(result.jd).padStart(2, '0'),
        ].join('/');
    }

    function setSchedule(start, end) {
        if (el.startDate) el.startDate.value = toJalali(start);

        if (el.startTime) {
            el.startTime.value =
                `${String(start.getHours()).padStart(2, '0')}:${String(start.getMinutes()).padStart(2, '0')}`;
        }

        if (el.endDate) el.endDate.value = toJalali(end);

        if (el.endTime) {
            el.endTime.value =
                `${String(end.getHours()).padStart(2, '0')}:${String(end.getMinutes()).padStart(2, '0')}`;
        }

        validateSchedule();
        updateChecklist();
    }

    function handleShortcut(type) {
        const now = new Date();
        const start = new Date(now);
        const end = new Date(now);

        start.setMinutes(0, 0, 0);

        switch (type) {
            case 'tonight':
                start.setHours(18);
                end.setHours(23, 59, 0, 0);
                break;

            case 'weekend': {
                const daysUntilFriday = (5 - now.getDay() + 7) % 7;

                start.setDate(now.getDate() + daysUntilFriday);
                start.setHours(0, 0, 0, 0);

                end.setDate(start.getDate() + 1);
                end.setHours(23, 59, 0, 0);
                break;
            }

            case '7days':
                end.setDate(end.getDate() + 7);
                end.setHours(23, 59, 0, 0);
                break;

            case '30days':
                end.setDate(end.getDate() + 30);
                end.setHours(23, 59, 0, 0);
                break;
        }

        setSchedule(start, end);
    }

    function validateCampaign() {
        const errors = [];

        if (!el.title?.value.trim()) {
            errors.push('عنوان حراج را وارد کنید.');
        }

        const discount = number(el.discountValue?.value);

        if (discount <= 0) {
            errors.push('مقدار تخفیف را وارد کنید.');
        }

        if (
            el.discountType?.value === 'percent' &&
            discount > 100
        ) {
            errors.push('درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.');
        }

        if (!validateSchedule()) {
            errors.push('زمان‌بندی حراج معتبر نیست.');
        }

        if (
            !state.allProducts &&
            state.selectedProducts.size === 0 &&
            state.selectedCategories.size === 0
        ) {
            errors.push('حداقل یک محصول یا دسته‌بندی انتخاب کنید.');
        }

        if (el.validationMessage) {
            el.validationMessage.textContent = errors.join(' ');
        }

        return errors;
    }

    function openModal(modal) {
        if (!modal) return;

        modal.hidden = false;
        modal.classList.add('is-open');
        state.activeModal = modal;
    }

    function closeModal(modal) {
        if (!modal) return;

        modal.hidden = true;
        modal.classList.remove('is-open');

        if (state.activeModal === modal) {
            state.activeModal = null;
        }
    }

    function collectPayload() {
        return {
            title: el.title?.value.trim() || '',
            discount_type: el.discountType?.value || 'percent',
            discount_value: number(el.discountValue?.value),
            max_discount_amount: number(el.maxDiscount?.value) || null,

            starts_at: combineDateTime(
                el.startDate?.value,
                el.startTime?.value
            ),

            ends_at: combineDateTime(
                el.endDate?.value,
                el.endTime?.value
            ),

            description: el.description?.value || '',

            all_products: state.allProducts,
            products: [...state.selectedProducts],
            categories: [...state.selectedCategories],
        };
    }

    function bindEvents() {
        // باز و بسته کردن منوی دسته‌بندی
        el.categoryToggle?.addEventListener('click', toggleCategoryMenu);

        el.title?.addEventListener('input', updateChecklist);

        el.discountType?.addEventListener('change', updateDiscountType);

        el.discountValue?.addEventListener('input', updateChecklist);

        [
            el.startDate,
            el.startTime,
            el.endDate,
            el.endTime,
        ].forEach(input => {
            input?.addEventListener('change', () => {
                validateSchedule();
                updateChecklist();
            });
        });

        // جستجو
        el.search?.addEventListener('input', renderSuggestions);
        el.search?.addEventListener('focus', renderSuggestions);

        el.searchClear?.addEventListener('click', () => {
            if (el.search) el.search.value = '';

            if (el.searchDropdown) {
                el.searchDropdown.hidden = true;
            }

            el.search?.focus();
        });

        // بستن نتایج با کلیک بیرون از جستجو
        document.addEventListener('click', event => {
            if (
                !event.target.closest('#campaign-search') &&
                !event.target.closest('#campaign-search-dropdown')
            ) {
                if (el.searchDropdown) {
                    el.searchDropdown.hidden = true;
                }
            }
        });

        // انتخاب دسته‌بندی از لیست اصلی
        el.categoryList?.addEventListener('change', event => {
            const checkbox = event.target.closest(
                '.campaign-category-checkbox'
            );

            if (!checkbox) return;

            const category = state.categories.find(
                item => getCategoryId(item) === String(checkbox.value)
            );

            if (category) {
                toggleCategory(category);
            }
        });

        // انتخاب تمام محصولات
        el.allProducts?.addEventListener('change', () => {
            state.allProducts = el.allProducts.checked;

            if (state.allProducts) {
                state.products.forEach(product => {
                    state.selectedProducts.add(getProductId(product));
                });
            }

            renderSelectedProducts();
            updateSummary();
        });

        // فیلتر هشدارها
        el.warningFilter?.addEventListener('change', () => {
            state.warningOnly = el.warningFilter.value === 'warning';
            renderSelectedProducts();
        });

        // انتخاب سریع زمان‌بندی
        $$('[data-shortcut]').forEach(button => {
            button.addEventListener('click', () => {
                handleShortcut(button.dataset.shortcut);
            });
        });

        // ذخیره پیش‌نویس
        el.saveDraft?.addEventListener('click', () => {
            const errors = validateCampaign();

            if (errors.length) {
                showToast(errors[0], 'error');
                return;
            }

            console.info('Campaign draft payload:', collectPayload());
            showToast('اطلاعات آماده ذخیره پیش‌نویس است.');
        });

        // فعال‌سازی
        el.activate?.addEventListener('click', () => {
            const errors = validateCampaign();

            if (errors.length) {
                showToast(errors[0], 'error');
                return;
            }

            openModal(el.activateModal);
        });

        el.confirmActivate?.addEventListener('click', () => {
            closeModal(el.activateModal);

            console.info(
                'Campaign activation payload:',
                collectPayload()
            );

            showToast('اطلاعات حراج آماده فعال‌سازی است.');
        });

        el.confirmDelete?.addEventListener('click', () => {
            closeModal(el.deleteModal);
            showToast(
                'عملیات حذف به بک‌اند متصل نشده است.',
                'error'
            );
        });

        $$('.campaign-modal-close, [data-modal-close]').forEach(button => {
            button.addEventListener('click', () => {
                closeModal(button.closest('.campaign-modal'));
            });
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && state.activeModal) {
                closeModal(state.activeModal);
            }
        });
    }

    function init() {
        renderCategories();
        renderSelectedProducts();
        updateDiscountType();
        updateSummary();
        bindEvents();

        console.info('Discount campaign UI initialized.');

        console.info('Products loaded:', state.products.length);
        console.info('Categories loaded:', state.categories.length);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
