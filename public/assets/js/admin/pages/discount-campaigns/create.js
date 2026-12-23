
(function () {
    'use strict';

    const el = {
        form: document.getElementById('campaign-create-form'),

        startDate: document.getElementById('campaign-start-date'),
        endDate: document.getElementById('campaign-end-date'),
        startHidden: document.getElementById('campaign-starts-at'),
        endHidden: document.getElementById('campaign-ends-at'),
        duration: document.getElementById('campaign-duration-value'),

        discountType: document.getElementById('campaign-discount-type'),
        discountValue: document.getElementById('campaign-discount-value'),
        discountSuffix: document.getElementById('campaign-discount-suffix'),
        maxDiscount: document.getElementById('campaign-max-discount'),

        activate: document.getElementById('campaign-activate'),

        search: document.getElementById('campaign-search'),
        searchClear: document.getElementById('campaign-search-clear'),
        searchDropdown: document.getElementById('campaign-search-dropdown'),
        productSuggestions: document.getElementById('campaign-product-suggestions'),

        selectedCount: document.getElementById('campaign-selected-count'),
        clearSelection: document.getElementById('campaign-clear-selection'),
        warningFilter: document.getElementById('campaign-warning-filter'),

        categoryModal: document.getElementById('campaign-category-modal'),
        categoryToggle: document.getElementById('campaign-category-toggle'),
        categoryConfirm: document.getElementById('campaign-category-confirm'),
        categoryList: document.getElementById('campaign-category-list'),

        selectedCategories: document.getElementById('campaign-selected-categories'),
        summaryDiscount: document.getElementById('campaign-summary-discount'),
        summaryDates: document.getElementById('campaign-summary-dates'),

        previewCount: document.getElementById('campaign-preview-product-count'),
        previewBody: document.getElementById('campaign-preview-products-body'),

        selectedList: document.getElementById('campaign-selected-list'),
        selectedEmpty: document.getElementById('campaign-selected-empty'),
        validationMessage: document.getElementById('campaign-validation-message')
    };


    const state = {
        products: Array.isArray(window.campaignProducts)
            ? window.campaignProducts
            : [],

        categories: Array.isArray(window.campaignCategories)
            ? window.campaignCategories
            : [],

        // محصولات انتخاب‌شده دستی
        manualProducts: new Set(),

        // دسته‌بندی‌های انتخاب‌شده
        selectedCategories: new Set(),

        // محصولات حذف‌شده از دسته‌بندی
        excludedProducts: new Set(),

        // تخفیف اختصاصی تنوع‌ها
        variantOverrides: new Map(),

        // محصولات بازشده در پیش‌نمایش
        expandedProducts: new Set()
    };
    // --------------------------------------------------
    // ابزارهای عمومی
    // --------------------------------------------------

    function toEnglishDigits(value) {
        return String(value ?? '')
            .replace(/[۰-۹]/g, d => String('۰۱۲۳۴۵۶۷۸۹'.indexOf(d)))
            .replace(/[٠-٩]/g, d => String('٠١٢٣٤٥٦٧٨٩'.indexOf(d)));
    }

    function getRawNumber(value) {
        return toEnglishDigits(value).replace(/[^\d]/g, '');
    }

    function formatNumber(value) {
        const number = String(value ?? '');

        return number.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    function formatMoney(value) {
        return new Intl.NumberFormat('fa-IR').format(
            Math.max(0, Math.round(Number(value) || 0))
        );
    }

    function getProductId(product) {
        return String(product.id);
    }

    function findProduct(id) {
        return state.products.find(
            product => getProductId(product) === String(id)
        );
    }

    function getSelectedProductIds() {
        const ids = new Set(state.manualProducts);

        state.selectedCategories.forEach(categoryId => {
            getCategoryTreeIds(categoryId).forEach(id => {
                state.products.forEach(product => {
                    if (String(product.category_id) === id) {
                        const productId = getProductId(product);

                        if (!state.excludedProducts.has(productId)) {
                            ids.add(productId);
                        }
                    }
                });
            });
        });

        return [...ids].filter(id => findProduct(id));
    }

   function getCategoryTreeIds(categoryId) {
    const ids = new Set();

    function collect(id) {
        id = String(id);

        if (ids.has(id)) return;

        ids.add(id);

        const category = state.categories.find(
            item => String(item.id) === id
        );

        if (Array.isArray(category?.children)) {
            category.children.forEach(child => {
                collect(child.id);
            });
        }
    }

    collect(categoryId);

    return ids;
}

    function getCategoryName(id) {
        for (const category of state.categories) {
            if (String(category.id) === String(id)) {
                return category.name;
            }

            const child = category.children?.find(
                item => String(item.id) === String(id)
            );

            if (child) return child.name;
        }

        return '';
    }

    function getCategoryPath(id) {
        const categoryId = String(id);

        for (const category of state.categories) {
            if (String(category.id) === categoryId) {
                return category.name;
            }

            const child = category.children?.find(
                item => String(item.id) === categoryId
            );

            if (child) {
                return `${category.name} / ${child.name}`;
            }
        }

        return getCategoryName(categoryId) || `دسته ${categoryId}`;
    }

    function getProductVariants(product) {
        return Array.isArray(product.variants)
            ? product.variants
            : [];
    }

    // --------------------------------------------------
    // محاسبه تخفیف
    // --------------------------------------------------

    function calculateDiscount(price, type, value, maxDiscount = null) {
        price = Number(price) || 0;
        value = Number(value) || 0;

        if (price <= 0 || value <= 0) return 0;

        let discount = 0;

        if (type === 'percent') {
            // ابتدا محاسبه درصد تخفیف
            discount = Math.round(price * value / 100);

            // سپس اعمال سقف تخفیف
            if (maxDiscount !== null && maxDiscount !== '') {
                const max = Number(String(maxDiscount).replace(/,/g, ''));

                if (max > 0) {
                    discount = Math.min(discount, max);
                }
            }
        } else {
            // تخفیف مبلغ ثابت
            discount = value;
        }

        return Math.min(price, Math.max(0, discount));
    }

    window.testCalculateDiscount = calculateDiscount;

    function getCommonDiscount() {
        return {
            type: el.discountType?.value || 'percent',
            value: Number(getRawNumber(el.discountValue?.value || '')) || 0,
            max: el.discountType?.value === 'percent'
                ? Number(getRawNumber(el.maxDiscount?.value || '')) || null
                : null
        };
    }

    function getVariantOverride(variantId) {
        return state.variantOverrides.get(String(variantId)) || null;
    }

    function getEffectiveDiscount(product, variant) {
        const variantOverride = getVariantOverride(variant.id);

        if (variantOverride) {
            return variantOverride;
        }

        return getCommonDiscount();
    }
    function getVariantFinalPrice(product, variant) {
        const price = Number(variant.price) || 0;
        const discount = getEffectiveDiscount(product, variant);

        const amount = calculateDiscount(
            price,
            discount.type,
            discount.value,
            discount.max
        );

        return {
            price,
            discount: amount,
            finalPrice: Math.max(0, price - amount)
        };
    }

    // --------------------------------------------------
    // مدیریت تخفیف مشترک
    // --------------------------------------------------

    function handleDiscountValueInput() {
        if (!el.discountValue) return;

        let value = getRawNumber(el.discountValue.value);

        value = value.replace(/^0+(?=\d)/, '');

        if (el.discountType?.value === 'percent' && value) {
            value = String(Math.min(Number(value), 100));
        }

        el.discountValue.value = formatNumber(value);

        renderPreview();
        updateSummary();
    }

    function handleMaxDiscountInput() {
        if (!el.maxDiscount) return;

        const value = getRawNumber(el.maxDiscount.value);

        el.maxDiscount.value = formatNumber(value);

        renderPreview();
        updateSummary();
    }

    function updateDiscountType() {
        const isFixed = el.discountType?.value === 'fixed';

        if (el.discountSuffix) {
            el.discountSuffix.textContent = isFixed ? 'تومان' : '٪';
        }

        const wrapper = el.maxDiscount?.closest(
            '.campaign-max-discount-field'
        );

        if (wrapper) {
            wrapper.style.display = isFixed ? 'none' : '';
        }

        if (isFixed && el.maxDiscount) {
            el.maxDiscount.value = '';
        }

        handleDiscountValueInput();
    }

    // --------------------------------------------------
    // تاریخ و زمان
    // --------------------------------------------------

    function formatDateTime(date) {
        const pad = number => String(number).padStart(2, '0');

        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}:00`;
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

    function parseDate(value) {
        if (!value) return null;

        const parts = value.trim().split(/\s+/);
        const dateParts = parts[0].split('-').map(Number);
        const timeParts = (parts[1] || '00:00').split(':').map(Number);

        if (dateParts.length !== 3) return null;

        const date = new Date(
            dateParts[0],
            dateParts[1] - 1,
            dateParts[2],
            timeParts[0] || 0,
            timeParts[1] || 0,
            timeParts[2] || 0
        );

        return isNaN(date.getTime()) ? null : date;
    }

    function updateDuration(start, end) {
        if (!el.duration) return false;

        if (end <= start) {
            el.duration.textContent =
                'تاریخ پایان باید بعد از تاریخ شروع باشد';

            el.duration.style.color = '#dc3545';

            return false;
        }

        const totalMinutes = Math.floor(
            (end.getTime() - start.getTime()) / 60000
        );

        const days = Math.floor(totalMinutes / 1440);
        const hours = Math.floor((totalMinutes % 1440) / 60);
        const minutes = totalMinutes % 60;

        el.duration.textContent =
            `${days} روز و ${hours} ساعت و ${minutes} دقیقه`;

        el.duration.style.color = '';

        return true;
    }

    function updateDurationFromInputs() {
        const start = parseDate(el.startHidden?.value);
        const end = parseDate(el.endHidden?.value);

        if (!start || !end) {
            if (el.duration) {
                el.duration.textContent = 'محاسبه نشده';
            }

            return;
        }

        updateDuration(start, end);
        updateSummary();
    }

    function setSchedule(start, end) {
        const pad = number => String(number).padStart(2, '0');

        function setDate(input, hidden, date) {
            if (!input) return;

            input.value =
                `${toJalali(date)} ${pad(date.getHours())}:${pad(date.getMinutes())}`;

            if (hidden) {
                hidden.value = formatDateTime(date);
            }

            input.dispatchEvent(new Event('change', {
                bubbles: true
            }));
        }

        setDate(el.startDate, el.startHidden, start);
        setDate(el.endDate, el.endHidden, end);

        updateDuration(start, end);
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
                const day = start.getDay();
                const daysUntilThursday = (4 - day + 7) % 7;

                end.setDate(
                    start.getDate() + daysUntilThursday + 1
                );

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

        document.querySelectorAll('.campaign-shortcuts button')
            .forEach(button => {
                button.classList.toggle(
                    'is-active',
                    button.dataset.shortcut === type
                );
            });
    }

    function restoreOldDates() {
        function restore(input, value) {
            const date = parseDate(value);

            if (!input || !date) return;

            const pad = number => String(number).padStart(2, '0');

            input.value =
                `${toJalali(date)} ${pad(date.getHours())}:${pad(date.getMinutes())}`;
        }

        restore(el.startDate, el.startHidden?.value);
        restore(el.endDate, el.endHidden?.value);
    }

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

    // --------------------------------------------------
    // انتخاب محصولات
    // --------------------------------------------------

    function addManualProduct(id) {
        id = String(id);

        state.manualProducts.add(id);
        state.excludedProducts.delete(id);

        renderPreview();
    }

    function removeProduct(id) {
        id = String(id);

        state.manualProducts.delete(id);

        const categoryProducts = getCategoryProductIds();

        if (categoryProducts.has(id)) {
            state.excludedProducts.add(id);
        }

        renderPreview();
    }

    function getCategoryProductIds() {
        const ids = new Set();

        state.selectedCategories.forEach(categoryId => {
            const categoryIds = getCategoryTreeIds(categoryId);

            state.products.forEach(product => {
                if (categoryIds.has(String(product.category_id))) {
                    ids.add(getProductId(product));
                }
            });
        });

        return ids;
    }

    function clearSelection() {
        state.manualProducts.clear();
        state.selectedCategories.clear();
        state.excludedProducts.clear();
        state.variantOverrides.clear();
        state.expandedProducts.clear();

        el.categoryList?.querySelectorAll(
            '.campaign-category-checkbox'
        ).forEach(input => {
            input.checked = false;
        });

        renderPreview();
    }

    // --------------------------------------------------
    // جستجوی محصول
    // --------------------------------------------------

    function renderSuggestions() {
        if (!el.searchDropdown || !el.productSuggestions) return;

        const query = (el.search?.value || '')
            .trim()
            .toLowerCase();

        el.productSuggestions.innerHTML = '';

        if (!query) {
            el.searchDropdown.classList.remove('show');
            return;
        }

        const products = state.products.filter(product =>
            String(product.name || '').toLowerCase().includes(query)
        );

        if (!products.length) {
            const empty = document.createElement('div');

            empty.className = 'campaign-suggestion-item';
            empty.textContent = 'محصولی پیدا نشد';

            el.productSuggestions.appendChild(empty);
        }

        products.forEach(product => {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'campaign-suggestion-item';

            const selected = getSelectedProductIds().includes(
                getProductId(product)
            );

            button.textContent =
                `${product.name}${selected ? ' (انتخاب شده)' : ''}`;

            button.disabled = selected;

            button.addEventListener('click', () => {
                addManualProduct(getProductId(product));

                el.search.value = '';
                el.searchDropdown.classList.remove('show');
            });

            el.productSuggestions.appendChild(button);
        });

        el.searchDropdown.classList.add('show');
    }

    // --------------------------------------------------
    // مودال دسته‌بندی
    // --------------------------------------------------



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


    function setupCategoryModal() {
        el.categoryList?.querySelectorAll(
            '.campaign-category-checkbox'
        ).forEach(checkbox => {
            checkbox.checked = state.selectedCategories.has(
                String(checkbox.value)
            );

            checkbox.addEventListener('change', () => {
                const id = String(checkbox.value);

                if (checkbox.checked) {
                    state.selectedCategories.add(id);
                } else {
                    state.selectedCategories.delete(id);
                }
            });
        });

        el.categoryConfirm?.addEventListener('click', () => {
            // با تغییر دسته‌بندی، استثناهای قبلی پاک می‌شوند
            state.excludedProducts.clear();

            renderPreview();
            closeCategoryModal();
        });

        el.categoryModal?.querySelectorAll(
            '[data-category-close]'
        ).forEach(button => {
            button.addEventListener('click', closeCategoryModal);
        });
    }

    // --------------------------------------------------
    // خلاصه حراج
    // --------------------------------------------------

    function updateSummary() {
        const discount = getCommonDiscount();

        if (el.summaryDiscount) {
            if (discount.value > 0) {
                el.summaryDiscount.textContent =
                    discount.type === 'percent'
                        ? `${formatNumber(discount.value)}٪`
                        : `${formatMoney(discount.value)} تومان`;
            } else {
                el.summaryDiscount.textContent = 'تعیین نشده';
            }
        }

        if (el.selectedCategories) {
            el.selectedCategories.innerHTML = '';

            if (!state.selectedCategories.size) {
                const empty = document.createElement('span');

                empty.className = 'campaign-summary-empty';
                empty.textContent = 'هنوز دسته‌بندی انتخاب نشده است';

                el.selectedCategories.appendChild(empty);
            } else {
                state.selectedCategories.forEach(id => {
                    const badge = document.createElement('span');

                    badge.className = 'campaign-category-badge';
                    badge.textContent = getCategoryPath(id);

                    el.selectedCategories.appendChild(badge);
                });
            }
        }

        if (el.summaryDates) {
            const start = parseDate(el.startHidden?.value);
            const end = parseDate(el.endHidden?.value);

            if (start && end) {
                el.summaryDates.textContent =
                    `${toJalali(start)} تا ${toJalali(end)}`;
            } else {
                el.summaryDates.textContent =
                    'تاریخ شروع تا تاریخ پایان';
            }
        }
    }

    // --------------------------------------------------
    // ساخت ردیف‌های پیش‌نمایش
    // --------------------------------------------------

    function createCell(text, className = '') {
        const td = document.createElement('td');

        td.textContent = text;

        if (className) {
            td.className = className;
        }

        return td;
    }

    function createProductRow(product) {
        const productId = getProductId(product);
        const variants = getProductVariants(product);

        const row = document.createElement('tr');
        row.className = 'campaign-preview-product-row';

        const nameCell = createCell(product.name || 'محصول بدون نام');

        const variantCell = createCell('', 'campaign-variant-count-cell');

        const variantBadge = document.createElement('span');
        variantBadge.className = 'campaign-variant-count';
        variantBadge.textContent = `${variants.length} رنگ`;

        variantCell.appendChild(variantBadge);

        const productDiscount = getCommonDiscount();

        const discountCell = createCell(
            productDiscount.type === 'percent'
                ? `${productDiscount.value || 0}٪`
                : `${formatMoney(productDiscount.value)} تومان`
        );

        const actionCell = document.createElement('td');

        const toggle = document.createElement('button');

        toggle.type = 'button';
        toggle.className = 'campaign-variant-toggle';

        const expanded = state.expandedProducts.has(productId);

        toggle.innerHTML = expanded
            ? '<i class="bi bi-chevron-up"></i> بستن رنگ‌ها'
            : '<i class="bi bi-palette"></i> مشاهده رنگ‌ها';

        toggle.addEventListener('click', () => {
            if (expanded) {
                state.expandedProducts.delete(productId);
            } else {
                state.expandedProducts.add(productId);
            }

            renderPreview();
        });

        actionCell.appendChild(toggle);
        const remove = document.createElement('button');

        remove.type = 'button';
        remove.className = 'campaign-product-remove';
        remove.innerHTML = '<i class="bi bi-trash"></i> حذف';

        remove.addEventListener('click', () => {
            removeProduct(productId);
        });

        actionCell.appendChild(remove);

        row.append(
            nameCell,
            variantCell,
            discountCell,
            actionCell
        );

        return row;
    }

    // --------------------------------------------------
    // پیش‌نمایش تنوع‌ها
    // --------------------------------------------------

    function createVariantDetailsRow(product) {
        const row = document.createElement('tr');

        row.className = 'campaign-variant-details-row';

        const cell = document.createElement('td');

        cell.colSpan = 4;

        const wrapper = document.createElement('div');

        wrapper.className = 'campaign-variants-wrapper';

        const variants = getProductVariants(product);

        if (!variants.length) {
            const empty = document.createElement('p');

            empty.className = 'campaign-variants-empty';
            empty.textContent = 'این محصول تنوعی ندارد.';

            wrapper.appendChild(empty);
        } else {
            variants.forEach(variant => {
                wrapper.appendChild(
                    createVariantRow(product, variant)
                );
            });
        }

        cell.appendChild(wrapper);
        row.appendChild(cell);


        return row;
    }


    function createVariantRow(product, variant) {
        const box = document.createElement('div');
        box.className = 'campaign-variant-item';

        const colorName = variant.color?.name || 'بدون رنگ';

        const header = document.createElement('div');
        header.className = 'campaign-variant-info';

        const name = document.createElement('strong');
        name.className = 'campaign-variant-name';
        name.textContent = colorName;

        // قیمت قبل از تخفیف
        const price = document.createElement('span');
        price.className = 'campaign-variant-price';

        const priceLabel = document.createElement('span');
        priceLabel.textContent = 'قیمت: ';

        const priceValue = document.createElement('strong');
        priceValue.className = 'campaign-variant-price-value';

        price.append(priceLabel, priceValue);

        // قیمت بعد از تخفیف
        const finalPrice = document.createElement('span');
        finalPrice.className = 'campaign-variant-final-price';

        const finalPriceLabel = document.createElement('span');
        finalPriceLabel.textContent = 'قیمت با تخفیف: ';

        const finalPriceValue = document.createElement('strong');
        finalPriceValue.className = 'campaign-variant-final-price-value';

        finalPrice.append(finalPriceLabel, finalPriceValue);

        header.append(name, price, finalPrice);

        // تنظیمات تخفیف اختصاصی
        const controls = document.createElement('div');
        controls.className = 'campaign-variant-discount-controls';

        const label = document.createElement('label');
        label.textContent = 'نوع تخفیف اختصاصی';

        const type = document.createElement('select');
        type.className = 'campaign-variant-discount-type';

        [
            { value: 'percent', label: 'درصدی' },
            { value: 'fixed', label: 'مبلغ ثابت' }
        ].forEach(optionData => {
            const option = document.createElement('option');
            option.value = optionData.value;
            option.textContent = optionData.label;
            type.appendChild(option);
        });

        const existingOverride = getVariantOverride(variant.id);

        type.value = existingOverride?.type || 'percent';

        const value = document.createElement('input');
        value.type = 'text';
        value.inputMode = 'numeric';
        value.placeholder = 'مقدار تخفیف';
        value.className = 'campaign-variant-discount-value';


        const valueWrapper = document.createElement('div');
        valueWrapper.className = 'campaign-variant-discount-value-wrapper';

        const unit = document.createElement('span');
        unit.className = 'campaign-variant-discount-unit';

        function updateDiscountUnit() {
            unit.textContent = type.value === 'percent' ? '٪' : 'تومان';
        }

        valueWrapper.append(value, unit);

        value.value = existingOverride
            ? formatNumber(existingOverride.value)
            : '';

        updateDiscountUnit();

        const max = document.createElement('input');
        max.type = 'text';
        max.inputMode = 'numeric';
        max.placeholder = 'سقف تخفیف (تومان)';
        max.className = 'campaign-variant-max-discount';

        max.value = existingOverride?.max
            ? formatNumber(existingOverride.max)
            : '';

        const status = document.createElement('small');
        status.className = 'campaign-variant-discount-status';

        function updateVariantDisplay() {
            const override = getVariantOverride(variant.id);
            const priceInfo = getVariantFinalPrice(product, variant);

            priceValue.textContent =
                `${formatMoney(priceInfo.price)} تومان`;

            finalPriceValue.textContent =
                `${formatMoney(priceInfo.finalPrice)} تومان`;

            status.textContent = override
                ? 'تخفیف اختصاصی برای این تنوع فعال است.'
                : 'این رنگ از تخفیف مشترک حراج استفاده می‌کند.';
        }

        function updateMaxVisibility() {
            max.style.display =
                type.value === 'percent' ? '' : 'none';
        }

        function saveOverride() {
            const rawValue = getRawNumber(value.value);
            const rawMax = getRawNumber(max.value);

            value.value = formatNumber(rawValue);
            max.value = formatNumber(rawMax);

            const id = String(variant.id);

            if (!rawValue) {
                state.variantOverrides.delete(id);
            } else {
                let numericValue = Number(rawValue);

                if (type.value === 'percent' && numericValue > 100) {
                    numericValue = 100;
                    value.value = '100';
                }

                state.variantOverrides.set(id, {
                    type: type.value,
                    value: numericValue,
                    max: type.value === 'percent' && rawMax
                        ? Number(rawMax)
                        : null
                });
            }

            // فقط قیمت و وضعیت همین تنوع به‌روزرسانی می‌شود
            // تا هنگام تایپ، فیلد از بین نرود.
            updateVariantDisplay();
        }

        type.addEventListener('change', () => {
            if (type.value === 'fixed') {
                max.value = '';
            }

            updateMaxVisibility();
            updateDiscountUnit();
            saveOverride();
        });

        value.addEventListener('input', saveOverride);
        max.addEventListener('input', saveOverride);

        updateMaxVisibility();
        updateVariantDisplay();

        controls.append(
            label,
            type,
            valueWrapper,
            max
        );

        box.append(
            header,
            controls,
            status
        );

        return box;
    }


    // --------------------------------------------------
    // رندر پیش‌نمایش
    // --------------------------------------------------

    function renderPreview() {
        if (!el.previewBody) return;

        const selectedIds = getSelectedProductIds();

        el.previewBody.innerHTML = '';

        if (el.selectedCount) {
            el.selectedCount.textContent =
                `${formatNumber(selectedIds.length)} محصول`;
        }

        if (el.previewCount) {
            el.previewCount.textContent =
                `${formatNumber(selectedIds.length)} محصول`;
        }

        if (el.selectedEmpty) {
            el.selectedEmpty.style.display =
                selectedIds.length ? 'none' : '';
        }

        if (el.selectedList) {
            el.selectedList.style.display = 'none';
        }

        if (!selectedIds.length) {
            const row = document.createElement('tr');

            const cell = document.createElement('td');

            cell.colSpan = 4;
            cell.className = 'campaign-preview-empty';

            cell.textContent =
                'ابتدا دسته‌بندی یا محصول موردنظر را انتخاب کنید.';

            row.appendChild(cell);
            el.previewBody.appendChild(row);

            updateSummary();

            return;
        }

        selectedIds.forEach(id => {
            const product = findProduct(id);

            if (!product) return;

            el.previewBody.appendChild(
                createProductRow(product)
            );

            if (state.expandedProducts.has(id)) {
                el.previewBody.appendChild(
                    createVariantDetailsRow(product)
                );
            }
        });

        updateSummary();
    }

    // --------------------------------------------------
    // اعتبارسنجی فرم
    // --------------------------------------------------

    function validateForm() {


        return true;
    }

    // --------------------------------------------------
    // آماده‌سازی اطلاعات برای بک‌اند
    // --------------------------------------------------

    function prepareFormData() {
        const form = el.form;

        if (!form) return false;

        let container = document.getElementById(
            'campaign-generated-fields'
        );

        if (!container) {
            container = document.createElement('div');
            container.id = 'campaign-generated-fields';
            form.appendChild(container);
        }

        container.innerHTML = '';

        const common = getCommonDiscount();

        function addHidden(name, value) {
            const input = document.createElement('input');

            input.type = 'hidden';
            input.name = name;
            input.value = value;

            container.appendChild(input);
        }

        // محصولات انتخاب‌شده
        getSelectedProductIds().forEach((id, index) => {
            const productDiscount = common;

            addHidden(`products[${index}][product_id]`, id);

            addHidden(
                `products[${index}][discount_type]`,
                productDiscount.type
            );

            addHidden(
                `products[${index}][discount_value]`,
                productDiscount.value
            );

            if (productDiscount.max && productDiscount.type === 'percent') {
                addHidden(
                    `products[${index}][max_discount_amount]`,
                    productDiscount.max
                );
            }
        });

        // دسته‌بندی‌ها
        [...state.selectedCategories].forEach((id, index) => {
            addHidden(
                `categories[${index}][category_id]`,
                id
            );

            addHidden(
                `categories[${index}][discount_type]`,
                common.type
            );

            addHidden(
                `categories[${index}][discount_value]`,
                common.value
            );

            if (common.max && common.type === 'percent') {
                addHidden(
                    `categories[${index}][max_discount_amount]`,
                    common.max
                );
            }
        });

        // تخفیف‌های اختصاصی تنوع‌ها
        let variantIndex = 0;

        const selectedProductIds = new Set(
            getSelectedProductIds().map(String)
        );

        state.variantOverrides.forEach((override, variantId) => {
            const variant = state.products
                .flatMap(product => getProductVariants(product))
                .find(item => String(item.id) === String(variantId));

            if (!variant) return;

            const parentProduct = state.products.find(product =>
                getProductVariants(product).some(item =>
                    String(item.id) === String(variantId)
                )
            );

            if (!parentProduct || !selectedProductIds.has(getProductId(parentProduct))) {
                return;
            }
            addHidden(
                `variant_overrides[${variantIndex}][product_variant_id]`,
                variantId
            );

            addHidden(
                `variant_overrides[${variantIndex}][discount_type]`,
                override.type
            );

            addHidden(
                `variant_overrides[${variantIndex}][discount_value]`,
                override.value
            );

            if (override.type === 'percent' && override.max) {
                addHidden(
                    `variant_overrides[${variantIndex}][max_discount_amount]`,
                    override.max
                );
            }

            variantIndex++;
        });

        // اطمینان از ذخیره مقدار عددی فیلدهای اصلی
        if (el.discountValue) {
            el.discountValue.value = common.value;
        }

        if (el.maxDiscount) {
            el.maxDiscount.value = common.max || '';
        }

        return true;
    }

    let isSubmitting = false;

    function submitCampaign() {
        if (!el.form || isSubmitting) return;

        if (!validateForm()) return;

        if (typeof el.form.requestSubmit === 'function') {
            el.form.requestSubmit();
        } else {
            el.form.dispatchEvent(
                new Event('submit', {
                    bubbles: true,
                    cancelable: true
                })
            );
        }
    }

    // --------------------------------------------------
    // رویدادها
    // --------------------------------------------------

    function bindEvents() {
        document.querySelectorAll('[data-shortcut]')
            .forEach(button => {
                button.addEventListener('click', () => {
                    handleShortcut(button.dataset.shortcut);
                });
            });

        el.discountValue?.addEventListener(
            'input',
            handleDiscountValueInput
        );

        el.maxDiscount?.addEventListener(
            'input',
            handleMaxDiscountInput
        );

        el.discountType?.addEventListener(
            'change',
            updateDiscountType
        );

        el.startDate?.addEventListener(
            'change',
            () => setTimeout(updateDurationFromInputs, 100)
        );

        el.endDate?.addEventListener(
            'change',
            () => setTimeout(updateDurationFromInputs, 100)
        );

        el.startHidden?.addEventListener(
            'change',
            updateDurationFromInputs
        );

        el.endHidden?.addEventListener(
            'change',
            updateDurationFromInputs
        );

        el.search?.addEventListener('input', renderSuggestions);

        el.searchClear?.addEventListener('click', () => {
            if (el.search) el.search.value = '';

            renderSuggestions();
        });

        document.addEventListener('click', event => {
            if (
                !el.searchDropdown?.contains(event.target) &&
                !el.search?.contains(event.target)
            ) {
                el.searchDropdown?.classList.remove('show');
            }
        });

        el.clearSelection?.addEventListener(
            'click',
            clearSelection
        );

        el.categoryToggle?.addEventListener(
            'click',
            openCategoryModal
        );

        el.warningFilter?.addEventListener('change', () => {
            // فیلتر هشدار در مرحله بعد پیاده‌سازی می‌شود.
        });

        el.activate?.addEventListener('click', event => {
            event.preventDefault();
            submitCampaign();
        });

        el.form?.addEventListener('submit', event => {
            if (isSubmitting) {
                event.preventDefault();
                return;
            }

            if (!validateForm() || !prepareFormData()) {
                event.preventDefault();
                return;
            }

            isSubmitting = true;
        });
    }

    // --------------------------------------------------
    // راه‌اندازی
    // --------------------------------------------------

    function init() {
        if (!el.form) return;

        initDatepicker();
        restoreOldDates();

        updateDiscountType();
        handleDiscountValueInput();
        handleMaxDiscountInput();

        setupCategoryModal();
        bindEvents();

        updateDurationFromInputs();
        renderPreview();
    }

    document.addEventListener('DOMContentLoaded', init);

})();
