
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', init);

    const el = {};
    const state = {
        products: [],
        categories: [],
        manualProducts: new Set(),
        selectedCategories: new Set(),
        excludedProducts: new Set(),
        productOverrides: new Map(),
        variantOverrides: new Map(),
        expandedProducts: new Set()
    };

    const editData = window.campaignEditData || {};

    function init() {
        el.form = document.getElementById('campaign-create-form');

        if (!el.form) return;

        cacheElements();
        loadInitialData();

        initDatepicker();
        restoreDates();

        updateDuration();
        updateSummary();
        updateShortcutStatus();

        bindEvents();
        setupCategoryModal();

        updateDiscountType();
        updateDuration();
        renderPreview();
        updateSummary();
        updateShortcutStatus();

        console.log('Discount campaign edit initialized');
    }

    function cacheElements() {
        const ids = [
            'campaign-start-date',
            'campaign-end-date',
            'campaign-starts-at',
            'campaign-ends-at',
            'campaign-duration-value',
            'campaign-discount-type',
            'campaign-discount-value',
            'campaign-discount-suffix',
            'campaign-max-discount',
            'campaign-activate',
            'campaign-search',
            'campaign-search-clear',
            'campaign-search-dropdown',
            'campaign-product-suggestions',
            'campaign-selected-count',
            'campaign-clear-selection',
            'campaign-category-modal',
            'campaign-category-toggle',
            'campaign-category-confirm',
            'campaign-category-list',
            'campaign-selected-categories',
            'campaign-summary-discount',
            'campaign-summary-dates',
            'campaign-preview-product-count',
            'campaign-preview-products-body',
            'campaign-selected-empty',
            'campaign-validation-message'
        ];

        ids.forEach(id => {
            const key = id.replace('campaign-', '').replace(/-([a-z])/g, (_, c) => c.toUpperCase());
            el[key] = document.getElementById(id);
        });

        el.startHidden = document.getElementById('campaign-starts-at');
el.endHidden = document.getElementById('campaign-ends-at');
el.duration = document.getElementById('campaign-duration-value');

el.previewBody = document.getElementById('campaign-preview-products-body');
el.previewCount = document.getElementById('campaign-preview-product-count');

        el.startHidden = document.getElementById('campaign-starts-at');
        el.endHidden = document.getElementById('campaign-ends-at');
        el.duration = document.getElementById('campaign-duration-value');
    }

    // -----------------------------------------
    // بارگذاری اطلاعات اولیه ویرایش
    // -----------------------------------------

    function loadInitialData() {
        state.products = Array.isArray(window.campaignProducts)
            ? window.campaignProducts
            : [];

        state.categories = Array.isArray(window.campaignCategories)
            ? window.campaignCategories
            : [];

        state.manualProducts = new Set(
            (editData.manualProducts || []).map(String)
        );

        state.selectedCategories = new Set(
            (editData.selectedCategories || []).map(String)
        );

        Object.entries(editData.productOverrides || {}).forEach(([id, item]) => {
            state.productOverrides.set(String(id), normalizeDiscount(item));
        });

        Object.entries(editData.variantOverrides || {}).forEach(([id, item]) => {
            state.variantOverrides.set(String(id), normalizeDiscount(item));
        });

        // چک‌باکس‌های دسته‌بندی باید با اطلاعات دیتابیس هماهنگ شوند.
        document.querySelectorAll('.campaign-category-checkbox').forEach(input => {
            input.checked = state.selectedCategories.has(String(input.value));
        });

        console.log('Products:', state.products.length);
        console.log('Categories:', state.categories.length);
        console.log('Manual products:', [...state.manualProducts]);
        console.log('Selected categories:', [...state.selectedCategories]);
    }

    function normalizeDiscount(item = {}) {
        return {
            type: item.type || 'percent',
            value: Number(item.value) || 0,
            max: item.max !== null && item.max !== ''
                ? Number(item.max)
                : null
        };
    }

    // -----------------------------------------
    // ابزارهای عمومی
    // -----------------------------------------

    function englishDigits(value) {
        return String(value ?? '')
            .replace(/[۰-۹]/g, d => String('۰۱۲۳۴۵۶۷۸۹'.indexOf(d)))
            .replace(/[٠-٩]/g, d => String('٠١٢٣٤٥٦٧٨٩'.indexOf(d)));
    }

    function rawNumber(value) {
        return englishDigits(value).replace(/[^\d]/g, '');
    }

    function formatNumber(value) {
        return String(value ?? '').replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    function money(value) {
        return new Intl.NumberFormat('fa-IR').format(
            Math.max(0, Math.round(Number(value) || 0))
        );
    }

    function productId(product) {
        return String(product.id);
    }

    function findProduct(id) {
        return state.products.find(p => productId(p) === String(id));
    }

    function variantsOf(product) {
        return Array.isArray(product.variants) ? product.variants : [];
    }

    // -----------------------------------------
    // دسته‌بندی و محصولات انتخاب‌شده
    // -----------------------------------------

    function getCategoryTreeIds(categoryId) {
        const ids = new Set();

        function walk(categories) {
            (categories || []).forEach(category => {
                if (String(category.id) === String(categoryId)) {
                    collect(category);
                } else {
                    walk(category.children);
                }
            });
        }

        function collect(category) {
            ids.add(String(category.id));
            (category.children || []).forEach(collect);
        }

        walk(state.categories);

        if (!ids.size) ids.add(String(categoryId));

        return ids;
    }

    function getSelectedProductIds() {
        const ids = new Set(state.manualProducts);

        state.selectedCategories.forEach(categoryId => {
            const categoryIds = getCategoryTreeIds(categoryId);

            state.products.forEach(product => {
                if (categoryIds.has(String(product.category_id))) {
                    ids.add(productId(product));
                }
            });
        });

        state.excludedProducts.forEach(id => ids.delete(id));

        return [...ids].filter(id => findProduct(id));
    }

    function getCategoryProductIds() {
        const ids = new Set();

        state.selectedCategories.forEach(categoryId => {
            const categoryIds = getCategoryTreeIds(categoryId);

            state.products.forEach(product => {
                if (categoryIds.has(String(product.category_id))) {
                    ids.add(productId(product));
                }
            });
        });

        return ids;
    }

    function getCategoryName(id) {
        function search(categories, parent = '') {
            for (const category of categories || []) {
                if (String(category.id) === String(id)) {
                    return parent
                        ? `${parent} / ${category.name}`
                        : category.name;
                }

                const result = search(category.children, category.name);
                if (result) return result;
            }

            return '';
        }

        return search(state.categories) || `دسته ${id}`;
    }

    function addManualProduct(id) {
        id = String(id);

        state.manualProducts.add(id);
        state.excludedProducts.delete(id);

        renderPreview();
    }

    function removeProduct(id) {
        id = String(id);

        state.manualProducts.delete(id);

        if (getCategoryProductIds().has(id)) {
            state.excludedProducts.add(id);
        }

        renderPreview();
    }

    function clearSelection() {
        state.manualProducts.clear();
        state.selectedCategories.clear();
        state.excludedProducts.clear();
        state.productOverrides.clear();
        state.variantOverrides.clear();
        state.expandedProducts.clear();

        document.querySelectorAll('.campaign-category-checkbox').forEach(input => {
            input.checked = false;
        });

        renderPreview();
    }

    // -----------------------------------------
    // تخفیف‌ها
    // -----------------------------------------

    function getCommonDiscount() {
        return {
            type: el.discountType?.value || 'percent',
            value: Number(rawNumber(el.discountValue?.value)) || 0,
            max: el.discountType?.value === 'percent'
                ? Number(rawNumber(el.maxDiscount?.value)) || null
                : null
        };
    }

    function getEffectiveDiscount(product, variant) {
        return state.variantOverrides.get(String(variant.id))
            || getCommonDiscount();
    }

    function calculateDiscount(price, discount) {
        price = Number(price) || 0;

        if (price <= 0 || discount.value <= 0) return 0;

        let amount = discount.type === 'percent'
            ? Math.round(price * discount.value / 100)
            : discount.value;

        if (
            discount.type === 'percent' &&
            discount.max !== null &&
            discount.max > 0
        ) {
            amount = Math.min(amount, discount.max);
        }

        return Math.min(price, Math.max(0, amount));
    }

    function getFinalPrice(product, variant) {
        const price = Number(variant.price) || 0;
        const discount = getEffectiveDiscount(product, variant);
        const amount = calculateDiscount(price, discount);

        return {
            price,
            discount: amount,
            finalPrice: Math.max(0, price - amount)
        };
    }

    function updateDiscountType() {
        const fixed = el.discountType?.value === 'fixed';

        if (el.discountSuffix) {
            el.discountSuffix.textContent = fixed ? 'تومان' : '٪';
        }

        const wrapper = el.maxDiscount?.closest(
            '.campaign-max-discount-field'
        );

        if (wrapper) {
            wrapper.style.display = fixed ? 'none' : '';
        }

        if (fixed && el.maxDiscount) {
            el.maxDiscount.value = '';
        }

        handleDiscountInput();
    }

    function handleDiscountInput() {
        if (!el.discountValue) return;

        let value = rawNumber(el.discountValue.value);

        if (el.discountType?.value === 'percent' && value) {
            value = String(Math.min(Number(value), 100));
        }

        el.discountValue.value = formatNumber(value);

        renderPreview();
        updateSummary();
    }

    function handleMaxDiscountInput() {
        if (!el.maxDiscount) return;

        el.maxDiscount.value = formatNumber(rawNumber(el.maxDiscount.value));

        renderPreview();
        updateSummary();
    }

    // -----------------------------------------
    // تاریخ و زمان
    // -----------------------------------------

    function parseDate(value) {
        if (!value) return null;

        const parts = String(value).trim().split(/\s+/);
        const dateParts = parts[0].split('-').map(Number);
        const timeParts = (parts[1] || '00:00').split(':').map(Number);

        if (dateParts.length !== 3 || dateParts.some(Number.isNaN)) {
            return null;
        }

        const date = new Date(
            dateParts[0],
            dateParts[1] - 1,
            dateParts[2],
            timeParts[0] || 0,
            timeParts[1] || 0,
            timeParts[2] || 0
        );

        return Number.isNaN(date.getTime()) ? null : date;
    }

    function toJalali(date) {
        const formatter = new Intl.DateTimeFormat(
            'en-u-ca-persian-nu-latn',
            {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            }
        );

        const values = {};

        formatter.formatToParts(date).forEach(part => {
            if (part.type !== 'literal') {
                values[part.type] = part.value;
            }
        });

        return `${values.year}/${values.month}/${values.day}`;
    }

    function formatDateTime(date) {
        const pad = n => String(n).padStart(2, '0');

        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}:00`;
    }

    function restoreDates() {
        function restore(input, hidden) {
            const date = parseDate(hidden?.value);

            if (!input || !date) return;

            const pad = n => String(n).padStart(2, '0');

            input.value =
                `${toJalali(date)} ${pad(date.getHours())}:${pad(date.getMinutes())}`;
        }

        restore(el.startDate, el.startHidden);
        restore(el.endDate, el.endHidden);
    }

    function updateDuration() {
        const start = parseDate(el.startHidden?.value);
        const end = parseDate(el.endHidden?.value);

        if (!el.duration) return;

        if (!start || !end) {
            el.duration.textContent = 'تاریخ نامعتبر است';
            return;
        }

        if (end <= start) {
            el.duration.textContent = 'تاریخ پایان باید بعد از شروع باشد';
            el.duration.style.color = '#dc3545';
            return;
        }

        el.duration.style.color = '';

        const minutes = Math.floor((end - start) / 60000);
        const days = Math.floor(minutes / 1440);
        const hours = Math.floor((minutes % 1440) / 60);
        const remaining = minutes % 60;

        el.duration.textContent =
            `${days} روز و ${hours} ساعت و ${remaining} دقیقه`;
    }

    function setSchedule(start, end) {
        const pad = n => String(n).padStart(2, '0');

        function set(input, hidden, date) {
            if (!date) return;

            if (input) {
                input.value =
                    `${toJalali(date)} ${pad(date.getHours())}:${pad(date.getMinutes())}`;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }

            if (hidden) {
                hidden.value = formatDateTime(date);
                hidden.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        set(el.startDate, el.startHidden, start);
        set(el.endDate, el.endHidden, end);

        updateDuration();
        updateSummary();
    }

    function handleShortcut(type) {
        const start = new Date();
        const end = new Date(start);

        switch (type) {
            case 'tonight':
                end.setHours(23, 59, 0, 0);
                break;

            case 'weekend': {
                const days = (4 - start.getDay() + 7) % 7;
                end.setDate(start.getDate() + days + 1);
                end.setHours(23, 59, 0, 0);
                break;
            }

            case '7days':
                end.setDate(end.getDate() + 7);
                break;

            case '30days':
                end.setDate(end.getDate() + 30);
                break;

            default:
                return;
        }

        setSchedule(start, end);

        updateShortcutStatus(type);
    }

    function updateShortcutStatus(activeType = null) {
        if (!activeType) {
            const start = parseDate(el.startHidden?.value);
            const end = parseDate(el.endHidden?.value);

            if (start && end) {
                const shortcuts = ['tonight', 'weekend', '7days', '30days'];

                for (const type of shortcuts) {
                    const expectedEnd = new Date(start);

                    switch (type) {
                        case 'tonight':
                            expectedEnd.setHours(23, 59, 0, 0);
                            break;

                        case 'weekend': {
                            const days = (4 - start.getDay() + 7) % 7;
                            expectedEnd.setDate(start.getDate() + days + 1);
                            expectedEnd.setHours(23, 59, 0, 0);
                            break;
                        }

                        case '7days':
                            expectedEnd.setDate(expectedEnd.getDate() + 7);
                            break;

                        case '30days':
                            expectedEnd.setDate(expectedEnd.getDate() + 30);
                            break;
                    }

                    // مقایسه تا دقت یک دقیقه
                    if (
                        Math.abs(
                            Math.floor(end.getTime() / 60000) -
                            Math.floor(expectedEnd.getTime() / 60000)
                        ) <= 1
                    ) {
                        activeType = type;
                        break;
                    }
                }
            }
        }

        document.querySelectorAll('[data-shortcut]').forEach(button => {
            button.classList.toggle(
                'is-active',
                activeType !== null && button.dataset.shortcut === activeType
            );
        });
    }

    // -----------------------------------------
    // رندر محصولات
    // -----------------------------------------

    function createCell(value, className = '') {
        const td = document.createElement('td');
        td.textContent = value;

        if (className) td.className = className;

        return td;
    }

    function createProductRow(product) {
        const id = productId(product);
        const variants = variantsOf(product);

        const row = document.createElement('tr');
        row.className = 'campaign-preview-product-row';

        row.appendChild(createCell(product.name || 'محصول بدون نام'));

        const variantCell = createCell('', 'campaign-variant-count-cell');
        const badge = document.createElement('span');

        badge.className = 'campaign-variant-count';
        badge.textContent = `${variants.length} تنوع`;

        variantCell.appendChild(badge);
        row.appendChild(variantCell);

        const discount = state.productOverrides.get(id)
            || getCommonDiscount();

        row.appendChild(createCell(
            discount.type === 'percent'
                ? `${discount.value}٪`
                : `${money(discount.value)} تومان`
        ));

        const actions = document.createElement('td');

        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'campaign-variant-toggle';

        const expanded = state.expandedProducts.has(id);

        toggle.textContent = expanded ? 'بستن تنوع‌ها' : 'مشاهده تنوع‌ها';

        toggle.addEventListener('click', () => {
            expanded
                ? state.expandedProducts.delete(id)
                : state.expandedProducts.add(id);

            renderPreview();
        });

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'campaign-product-remove';
        remove.textContent = 'حذف';

        remove.addEventListener('click', () => removeProduct(id));

        actions.append(toggle, remove);
        row.appendChild(actions);

        return row;
    }

   
function createVariantRow(product, variant) {
    const box = document.createElement('div');
    box.className = 'campaign-variant-item';

    const header = document.createElement('div');
    header.className = 'campaign-variant-info';

    const name = document.createElement('strong');
    name.textContent = variant.color?.name || variant.name || 'بدون نام';

    const price = document.createElement('span');
    price.className = 'campaign-variant-original-price';

    const final = document.createElement('span');
    final.className = 'campaign-variant-final-price';

    header.append(name, price, final);

    const controls = document.createElement('div');
    controls.className = 'campaign-variant-discount-controls';

    const type = document.createElement('select');
    type.className = 'campaign-variant-discount-type';

    [
        ['percent', 'درصدی'],
        ['fixed', 'مبلغ ثابت']
    ].forEach(([value, label]) => {
        const option = document.createElement('option');
        option.value = value;
        option.textContent = label;
        type.appendChild(option);
    });

    const existing = state.variantOverrides.get(String(variant.id));

    type.value = existing?.type || 'percent';

    const value = document.createElement('input');
    value.type = 'text';
    value.inputMode = 'numeric';
    value.placeholder = 'مقدار تخفیف';
    value.className = 'campaign-variant-discount-value';
    value.value = existing ? formatNumber(existing.value) : '';

    const max = document.createElement('input');
    max.type = 'text';
    max.inputMode = 'numeric';
    max.placeholder = 'سقف تخفیف';
    max.className = 'campaign-variant-max-discount';
    max.value = existing?.max ? formatNumber(existing.max) : '';

    const status = document.createElement('small');
    status.className = 'campaign-variant-discount-status';

    function updateDisplay() {
        const info = getFinalPrice(product, variant);

        price.textContent = `قیمت: ${money(info.price)} تومان`;
        final.textContent = `قیمت با تخفیف: ${money(info.finalPrice)} تومان`;

        status.textContent = state.variantOverrides.has(String(variant.id))
            ? 'تخفیف اختصاصی فعال است'
            : 'استفاده از تخفیف محصول یا حراج';
    }

    function save() {
        let raw = rawNumber(value.value);
        const rawMax = rawNumber(max.value);

        if (type.value === 'percent' && Number(raw) > 100) {
            raw = '100';
        }

        value.value = formatNumber(raw);
        max.value = formatNumber(rawMax);

        if (!raw || Number(raw) <= 0) {
            state.variantOverrides.delete(String(variant.id));
        } else {
            state.variantOverrides.set(String(variant.id), {
                type: type.value,
                value: Number(raw),
                max: type.value === 'percent' && rawMax
                    ? Number(rawMax)
                    : null
            });
        }

        max.style.display = type.value === 'percent' ? '' : 'none';

        updateDisplay();
    }

    type.addEventListener('change', () => {
        if (type.value === 'fixed') max.value = '';
        save();
    });

    value.addEventListener('input', save);
    max.addEventListener('input', save);

    max.style.display = type.value === 'percent' ? '' : 'none';

    controls.append(type, value, max);
    box.append(header, controls, status);

    updateDisplay();

    return box;
}


    function createVariantDetailsRow(product) {
        const row = document.createElement('tr');
        row.className = 'campaign-variant-details-row';

        const cell = document.createElement('td');
        cell.colSpan = 4;

        const wrapper = document.createElement('div');
        wrapper.className = 'campaign-variants-wrapper';

        const variants = variantsOf(product);

        if (!variants.length) {
            const empty = document.createElement('p');
            empty.className = 'campaign-variants-empty';
            empty.textContent = 'این محصول تنوعی ندارد.';
            wrapper.appendChild(empty);
        } else {
            variants.forEach(variant => {
                wrapper.appendChild(createVariantRow(product, variant));
            });
        }

        cell.appendChild(wrapper);
        row.appendChild(cell);

        return row;
    }

    function renderPreview() {
        if (!el.previewBody) return;

        const ids = getSelectedProductIds();

        el.previewBody.innerHTML = '';

        if (el.selectedCount) {
            el.selectedCount.textContent = `${ids.length} محصول`;
        }

        if (el.previewCount) {
            el.previewCount.textContent = `${ids.length} محصول`;
        }

        if (el.selectedEmpty) {
            el.selectedEmpty.style.display = ids.length ? 'none' : '';
        }

        if (!ids.length) {
            const row = document.createElement('tr');
            const cell = createCell(
                'ابتدا دسته‌بندی یا محصول موردنظر را انتخاب کنید.'
            );

            cell.colSpan = 4;
            cell.className = 'campaign-preview-empty';

            row.appendChild(cell);
            el.previewBody.appendChild(row);

            updateSummary();
            return;
        }

        ids.forEach(id => {
            const product = findProduct(id);

            if (!product) return;

            el.previewBody.appendChild(createProductRow(product));

            if (state.expandedProducts.has(id)) {
                el.previewBody.appendChild(createVariantDetailsRow(product));
            }
        });


        updateSummary();
    }

    // -----------------------------------------
    // جستجوی محصول
    // -----------------------------------------

    function renderSuggestions() {
        if (!el.searchDropdown || !el.productSuggestions) return;

        const query = (el.search?.value || '').trim().toLowerCase();

        el.productSuggestions.innerHTML = '';

        if (!query) {
            el.searchDropdown.classList.remove('show');
            return;
        }

        const results = state.products.filter(product =>
            String(product.name || '').toLowerCase().includes(query)
        );

        if (!results.length) {
            const empty = document.createElement('div');
            empty.className = 'campaign-suggestion-item';
            empty.textContent = 'محصولی پیدا نشد';
            el.productSuggestions.appendChild(empty);
        }

        results.forEach(product => {
            const id = productId(product);
            const selected = getSelectedProductIds().includes(id);

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'campaign-suggestion-item';
            button.textContent = product.name + (selected ? ' (انتخاب شده)' : '');
            button.disabled = selected;

            button.addEventListener('click', () => {
                addManualProduct(id);
                el.search.value = '';
                el.searchDropdown.classList.remove('show');
            });

            el.productSuggestions.appendChild(button);
        });

        el.searchDropdown.classList.add('show');
    }

    // -----------------------------------------
    // مودال دسته‌بندی
    // -----------------------------------------

    function setupCategoryModal() {
        if (!el.categoryList) return;

        el.categoryList.querySelectorAll('.campaign-category-checkbox')
            .forEach(input => {
                input.checked = state.selectedCategories.has(String(input.value));

                input.addEventListener('change', () => {
                    const id = String(input.value);

                    if (input.checked) {
                        state.selectedCategories.add(id);
                    } else {
                        state.selectedCategories.delete(id);
                    }
                });
            });

        el.categoryConfirm?.addEventListener('click', () => {
            state.excludedProducts.clear();
            renderPreview();
            closeCategoryModal();
        });

        el.categoryModal?.querySelectorAll('[data-category-close]')
            .forEach(button => button.addEventListener('click', closeCategoryModal));
    }

    function openCategoryModal() {
        if (!el.categoryModal) return;

        el.categoryModal.classList.add('is-open');
        el.categoryModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeCategoryModal() {
        if (!el.categoryModal) return;

        el.categoryModal.classList.remove('is-open');
        el.categoryModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    // -----------------------------------------
    // خلاصه حراج
    // -----------------------------------------

    function updateSummary() {
        const discount = getCommonDiscount();

        if (el.summaryDiscount) {
            el.summaryDiscount.textContent = discount.value > 0
                ? discount.type === 'percent'
                    ? `${discount.value}٪`
                    : `${money(discount.value)} تومان`
                : 'تعیین نشده';
        }

        if (el.selectedCategories) {
            el.selectedCategories.innerHTML = '';

            if (!state.selectedCategories.size) {
                const empty = document.createElement('span');
                empty.textContent = 'هنوز دسته‌بندی انتخاب نشده است';
                el.selectedCategories.appendChild(empty);
            } else {
                state.selectedCategories.forEach(id => {
                    const badge = document.createElement('span');
                    badge.className = 'campaign-category-badge';
                    badge.textContent = getCategoryName(id);
                    el.selectedCategories.appendChild(badge);
                });
            }
        }

        if (el.summaryDates) {
            const start = parseDate(el.startHidden?.value);
            const end = parseDate(el.endHidden?.value);

            el.summaryDates.textContent = start && end
                ? `${toJalali(start)} تا ${toJalali(end)}`
                : 'تاریخ شروع تا تاریخ پایان';
        }
    }

    // -----------------------------------------
    // ارسال فرم
    // -----------------------------------------

    function validateForm() {
        const start = parseDate(el.startHidden?.value);
        const end = parseDate(el.endHidden?.value);

        if (!start || !end) {
            alert('لطفاً تاریخ شروع و پایان حراج را مشخص کنید.');
            return false;
        }

        if (end <= start) {
            alert('تاریخ پایان باید بعد از تاریخ شروع باشد.');
            return false;
        }

        if (!getSelectedProductIds().length) {
            alert('لطفاً حداقل یک محصول یا دسته‌بندی انتخاب کنید.');
            return false;
        }

        const discount = getCommonDiscount();

        if (discount.value <= 0) {
            alert('مقدار تخفیف مشترک را مشخص کنید.');
            return false;
        }

        if (discount.type === 'percent' && discount.value > 100) {
            alert('درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.');
            return false;
        }

        return true;
    }

    function prepareFormData() {
        const form = el.form;

        if (!form) return false;

        let container = document.getElementById('campaign-generated-fields');

        if (!container) {
            container = document.createElement('div');
            container.id = 'campaign-generated-fields';
            form.appendChild(container);
        }

        container.innerHTML = '';

        function addHidden(name, value) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value ?? '';
            container.appendChild(input);
        }

        const common = getCommonDiscount();
        const selectedIds = getSelectedProductIds();

        selectedIds.forEach((id, index) => {
            const discount = state.productOverrides.get(id) || common;

            addHidden(`products[${index}][product_id]`, id);
            addHidden(`products[${index}][discount_type]`, discount.type);
            addHidden(`products[${index}][discount_value]`, discount.value);

            if (discount.type === 'percent' && discount.max) {
                addHidden(
                    `products[${index}][max_discount_amount]`,
                    discount.max
                );
            }
        });

        [...state.selectedCategories].forEach((id, index) => {
            addHidden(`categories[${index}][category_id]`, id);
            addHidden(`categories[${index}][discount_type]`, common.type);
            addHidden(`categories[${index}][discount_value]`, common.value);

            if (common.type === 'percent' && common.max) {
                addHidden(
                    `categories[${index}][max_discount_amount]`,
                    common.max
                );
            }
        });

        let variantIndex = 0;

        state.variantOverrides.forEach((discount, variantId) => {
            const parent = state.products.find(product =>
                variantsOf(product).some(v => String(v.id) === String(variantId))
            );

            if (!parent || !selectedIds.includes(productId(parent))) return;

            addHidden(
                `variant_overrides[${variantIndex}][product_variant_id]`,
                variantId
            );

            addHidden(
                `variant_overrides[${variantIndex}][discount_type]`,
                discount.type
            );

            addHidden(
                `variant_overrides[${variantIndex}][discount_value]`,
                discount.value
            );

            if (discount.type === 'percent' && discount.max) {
                addHidden(
                    `variant_overrides[${variantIndex}][max_discount_amount]`,
                    discount.max
                );
            }

            variantIndex++;
        });

        if (el.discountValue) {
            el.discountValue.value = common.value;
        }

        if (el.maxDiscount) {
            el.maxDiscount.value = common.max || '';
        }

        return true;
    }

    // -----------------------------------------
    // رویدادها
    // -----------------------------------------

    function bindEvents() {
        document.querySelectorAll('[data-shortcut]').forEach(button => {
            button.addEventListener('click', () => {
                handleShortcut(button.dataset.shortcut);
            });
        });

        el.discountValue?.addEventListener('input', handleDiscountInput);
        el.maxDiscount?.addEventListener('input', handleMaxDiscountInput);
        el.discountType?.addEventListener('change', updateDiscountType);

        el.startDate?.addEventListener('change', () => {
            setTimeout(() => {
                updateDuration();
                updateSummary();
                updateShortcutStatus();
            }, 100);
        });

        el.endDate?.addEventListener('change', () => {
            setTimeout(() => {
                updateDuration();
                updateSummary();
                updateShortcutStatus();
            }, 100);
        });

        el.startHidden?.addEventListener('change', updateDuration);
        el.endHidden?.addEventListener('change', updateDuration);

        el.search?.addEventListener('input', renderSuggestions);

        el.searchClear?.addEventListener('click', () => {
            if (el.search) el.search.value = '';
            renderSuggestions();
        });

        el.clearSelection?.addEventListener('click', clearSelection);
        el.categoryToggle?.addEventListener('click', openCategoryModal);

        document.addEventListener('click', event => {
            if (
                !el.searchDropdown?.contains(event.target) &&
                !el.search?.contains(event.target)
            ) {
                el.searchDropdown?.classList.remove('show');
            }
        });

        el.activate?.addEventListener('click', event => {
            event.preventDefault();

            if (!validateForm()) return;
            if (!prepareFormData()) return;

            el.form.submit();
        });

        el.form.addEventListener('submit', event => {
            if (!validateForm() || !prepareFormData()) {
                event.preventDefault();
            }
        });
    }

    // -----------------------------------------
    // راه‌اندازی تاریخ‌نگار
    // -----------------------------------------

    function initDatepicker() {
        if (!window.jalaliDatepicker) {
            console.error('JalaliDatepicker بارگذاری نشده است.');
            return;
        }

        window.jalaliDatepicker.startWatch({
            date: true,
            time: true,
            hasSecond: false,
            autoShow: true,
            autoHide: true,
            hideAfterChange: false,
            hideAfterChangeWithTime: false,
            persianDigits: true,
            targetValueInput: 'attr',
            targetValueType: 'attr',
            separatorChars: {
                date: '/',
                between: ' ',
                time: ':',
                targetDate: '-',
                targetBetween: ' ',
                targetTime: ':'
            }
        });
    }

})();
