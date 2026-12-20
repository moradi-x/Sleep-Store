
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const form = document.getElementById('store-sale-form');

    if (!form) return;

    const searchInput = document.getElementById('store-sale-product-search');
    const searchResults = document.getElementById('store-sale-search-results');
    const cartItems = document.getElementById('store-sale-cart-items');
    const cartEmpty = document.getElementById('store-sale-cart-empty');
    const itemsCount = document.getElementById('store-sale-items-count');
    const summaryCount = document.getElementById('store-sale-summary-count');
    const subtotalElement = document.getElementById('store-sale-subtotal');
    const finalAmountElement = document.getElementById('store-sale-final-amount');
    const discountInput = document.getElementById('store-sale-discount');
    const submitButton = document.getElementById('store-sale-submit');

    const searchUrl = form.dataset.searchUrl;

    let cart = [];
    let searchTimer = null;
    let requestController = null;
    let isSubmitting = false;

    // نمایش تمام اعداد به انگلیسی
    const numberFormatter = new Intl.NumberFormat('en-US');

    function formatNumber(value) {
        return numberFormatter.format(Math.round(Number(value) || 0));
    }

    function formatMoney(value) {
        return formatNumber(value) + ' تومان';
    }

    // تبدیل اعداد فارسی و عربی به انگلیسی و حذف جداکننده‌ها
    function parseNumber(value) {
        const normalized = String(value ?? '')
            .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
            .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit))
            .replace(/,/g, '')
            .replace(/٬/g, '')
            .trim();

        if (normalized === '') {
            return NaN;
        }

        return Number(normalized);
    }

    // جداکننده سه‌رقمی با حفظ موقعیت نشانگر تایپ
    function formatGroupedInput(input) {
        const cursor = input.selectionStart ?? input.value.length;

        const digitsBeforeCursor = input.value
            .slice(0, cursor)
            .replace(/[^0-9۰-۹٠-٩]/g, '').length;

        const numericValue = parseNumber(input.value);

        if (!Number.isFinite(numericValue)) return;

        const formatted = formatNumber(numericValue);

        input.value = formatted;

        let digitCount = 0;
        let newCursor = digitsBeforeCursor === 0 ? 0 : formatted.length;

        for (let i = 0; i < formatted.length && digitsBeforeCursor > 0; i++) {
            if (/[0-9]/.test(formatted[i])) {
                digitCount++;

                if (digitCount >= digitsBeforeCursor) {
                    newCursor = i + 1;
                    break;
                }
            }
        }

        input.setSelectionRange(newCursor, newCursor);
    }

    function showSearchMessage(message) {
        searchResults.replaceChildren();

        const element = document.createElement('div');
        element.className = 'store-sale-search-message';
        element.textContent = message;

        searchResults.appendChild(element);
        searchResults.classList.add('show');
    }

    function hideSearchResults() {
        searchResults.classList.remove('show');
    }

    function createSearchResult(product) {
        const result = document.createElement('div');
        result.className = 'store-sale-search-result';

        const info = document.createElement('div');
        info.className = 'store-sale-search-result-info';

        const name = document.createElement('strong');
        name.textContent = product.name;

        const details = document.createElement('span');
        details.textContent =
            'کد: ' + product.code +
            ' | موجودی: ' + formatNumber(product.stock);

        const price = document.createElement('strong');
        price.className = 'store-sale-search-result-price';
        price.textContent = formatMoney(product.selling_price);

        info.append(name, details);
        result.append(info, price);

        result.addEventListener('click', function () {
            addProduct(product);
            searchInput.value = '';
            hideSearchResults();
            searchInput.focus();
        });

        return result;
    }

    async function searchProducts(keyword) {
        if (!searchUrl) {
            showSearchMessage('آدرس جستجوی محصولات مشخص نشده است.');
            return;
        }

        if (requestController) {
            requestController.abort();
        }

        requestController = new AbortController();

        showSearchMessage('در حال جستجوی محصولات...');

        try {
            const url = new URL(searchUrl, window.location.origin);
            url.searchParams.set('q', keyword);

            const response = await fetch(url.toString(), {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: requestController.signal
            });

            if (!response.ok) {
                throw new Error('جستجوی محصولات با خطا مواجه شد.');
            }

            const result = await response.json();

            if (searchInput.value.trim() !== keyword) return;

            searchResults.replaceChildren();

            if (!result.products || result.products.length === 0) {
                showSearchMessage('محصولی با این مشخصات پیدا نشد.');
                return;
            }

            result.products.forEach(function (product) {
                const existing = cart.find(
                    item => item.id === Number(product.id)
                );

                const element = createSearchResult(product);

                if (existing) {
                    const detail = element.querySelector(
                        '.store-sale-search-result-info span'
                    );

                    detail.textContent += ' | قبلاً به فاکتور اضافه شده';
                }

                searchResults.appendChild(element);
            });

            searchResults.classList.add('show');

        } catch (error) {
            if (error.name === 'AbortError') return;

            showSearchMessage('دریافت محصولات با خطا مواجه شد.');
            console.error(error);
        }
    }

    function addProduct(product) {
        const productId = Number(product.id);

        const existing = cart.find(
            item => item.id === productId
        );

        if (existing) {
            if (existing.quantity >= existing.stock) {
                showSearchMessage(
                    'تمام موجودی این محصول در فاکتور قرار گرفته است.'
                );
                return;
            }

            existing.quantity++;
            renderCart();
            return;
        }

        cart.push({
            id: productId,
            name: String(product.name),
            code: String(product.code),
            stock: Number(product.stock),
            sellingPrice: Number(product.selling_price),
            quantity: 1
        });

        renderCart();
    }

    function createCartItem(item, index) {
        const wrapper = document.createElement('div');
        wrapper.className = 'store-sale-cart-item';
        wrapper.dataset.productId = item.id;

        const header = document.createElement('div');
        header.className = 'store-sale-cart-item-header';

        const productInfo = document.createElement('div');
        productInfo.className = 'store-sale-cart-item-info';

        const name = document.createElement('strong');
        name.className = 'store-sale-cart-item-name';
        name.textContent = item.name;

        const code = document.createElement('span');
        code.className = 'store-sale-cart-item-meta';
        code.textContent =
            'کد محصول: ' + item.code +
            ' | موجودی: ' + formatNumber(item.stock);

        productInfo.append(name, code);

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'store-sale-remove-item';
        removeButton.title = 'حذف محصول';
        removeButton.setAttribute('aria-label', 'حذف ' + item.name);
        removeButton.innerHTML = '<i class="bi bi-trash"></i>';

        removeButton.addEventListener('click', function () {
            cart = cart.filter(
                product => product.id !== item.id
            );

            renderCart();
        });

        header.append(productInfo, removeButton);

        const fields = document.createElement('div');
        fields.className = 'store-sale-cart-item-fields';

        // تعداد محصول
        const quantityField = createCartField(
            'تعداد',
            item.quantity,
            'number',
            1,
            item.stock
        );

        quantityField.input.name = `items[${index}][quantity]`;
        quantityField.input.value = item.quantity;
        quantityField.input.dataset.field = 'quantity';
        quantityField.input.required = true;

        quantityField.input.addEventListener('input', function () {
            const value = this.value.trim();

            // اگر تعداد پاک شود، مقدار خلاصه هم صفر می‌شود
            if (value === '') {
                item.quantity = 0;

                this.setCustomValidity('تعداد را وارد کنید.');

                updateTotals();
                updateItemTotal(wrapper, item);
                return;
            }

            const quantity = parseNumber(value);

            if (!Number.isInteger(quantity) || quantity < 1) {
                item.quantity = 0;

                this.setCustomValidity(
                    'تعداد باید حداقل یک عدد باشد.'
                );

                updateTotals();
                updateItemTotal(wrapper, item);
                return;
            }

            if (quantity > item.stock) {
                this.value = item.stock;
                item.quantity = item.stock;
            } else {
                item.quantity = quantity;
            }

            this.setCustomValidity('');

            updateTotals();
            updateItemTotal(wrapper, item);
        });

        // قیمت فروش هر عدد
        const priceField = createCartField(
            'قیمت فروش هر عدد (تومان)',
            item.sellingPrice,
            'number',
            0,
            null
        );

        priceField.input.type = 'text';
        priceField.input.inputMode = 'numeric';
        priceField.input.autocomplete = 'off';
        priceField.input.name = `items[${index}][selling_price]`;
        priceField.input.value = formatNumber(item.sellingPrice);
        priceField.input.dataset.field = 'selling_price';
        priceField.input.required = true;
        priceField.input.spellcheck = false;

        priceField.input.addEventListener('input', function () {
            const value = this.value.trim();

            // اگر قیمت پاک شود، مبلغ محصول صفر می‌شود
            if (value === '') {
                item.sellingPrice = 0;

                this.setCustomValidity('قیمت فروش را وارد کنید.');

                updateTotals();
                updateItemTotal(wrapper, item);
                return;
            }

            const price = parseNumber(value);

            if (!Number.isFinite(price) || price < 0) {
                item.sellingPrice = 0;

                this.setCustomValidity('قیمت فروش معتبر نیست.');

                updateTotals();
                updateItemTotal(wrapper, item);
                return;
            }

            this.setCustomValidity('');
            item.sellingPrice = price;

            formatGroupedInput(this);

            updateTotals();
            updateItemTotal(wrapper, item);
        });

        // موجودی فعلی
        const stockField = createCartField(
            'موجودی فعلی',
            formatNumber(item.stock),
            'text'
        );

        stockField.input.disabled = true;
        stockField.input.value = formatNumber(item.stock);

        fields.append(
            quantityField.container,
            priceField.container,
            stockField.container
        );

        // شناسه محصول
        const hiddenProductId = document.createElement('input');
        hiddenProductId.type = 'hidden';
        hiddenProductId.name = `items[${index}][store_product_id]`;
        hiddenProductId.value = item.id;

        // مبلغ کل محصول
        const total = document.createElement('div');
        total.className = 'store-sale-cart-item-total';

        const totalLabel = document.createElement('span');
        totalLabel.textContent = 'مبلغ این محصول';

        const totalValue = document.createElement('strong');
        totalValue.className = 'store-sale-item-total-value';
        totalValue.textContent = formatMoney(
            item.quantity * item.sellingPrice
        );

        total.append(totalLabel, totalValue);

        wrapper.append(
            header,
            fields,
            hiddenProductId,
            total
        );

        return wrapper;
    }

    function createCartField(labelText, value, type, min, max) {
        const container = document.createElement('div');
        container.className = 'store-sale-cart-field';

        const label = document.createElement('label');
        label.textContent = labelText;

        const input = document.createElement('input');
        input.type = type;
        input.value = value;

        if (min !== undefined && min !== null) {
            input.min = min;
        }

        if (max !== undefined && max !== null) {
            input.max = max;
        }

        container.append(label, input);

        return {
            container,
            input
        };
    }

    function updateItemTotal(wrapper, item) {
        const total = wrapper.querySelector(
            '.store-sale-item-total-value'
        );

        if (total) {
            total.textContent = formatMoney(
                item.quantity * item.sellingPrice
            );
        }
    }

    function renderCart() {
        cartItems.replaceChildren();

        cart.forEach(function (item, index) {
            cartItems.appendChild(
                createCartItem(item, index)
            );
        });

        cartEmpty.style.display =
            cart.length === 0 ? 'flex' : 'none';

        updateTotals();
    }

    function updateTotals() {
        const subtotal = cart.reduce(function (sum, item) {
            return sum + (
                item.quantity * item.sellingPrice
            );
        }, 0);

        const totalCount = cart.reduce(function (sum, item) {
            return sum + item.quantity;
        }, 0);

        const discountValue = discountInput.value.trim();

        const rawDiscount = discountValue === ''
            ? 0
            : parseNumber(discountValue);

        const discount = Number.isFinite(rawDiscount)
            ? rawDiscount
            : 0;

        const finalAmount = Math.max(
            0,
            subtotal - discount
        );

        subtotalElement.textContent = formatNumber(subtotal);
        finalAmountElement.textContent = formatNumber(finalAmount);
        summaryCount.textContent = formatNumber(totalCount);
        itemsCount.textContent = formatNumber(cart.length) + ' محصول';

        const discountInvalid =
            !Number.isFinite(rawDiscount) ||
            discount < 0 ||
            discount > subtotal;

        discountInput.setCustomValidity(
            discountInvalid
                ? 'تخفیف باید بین صفر و مبلغ کل فاکتور باشد.'
                : ''
        );

        const hasInvalidItem = cart.some(function (item) {
            return (
                !Number.isInteger(item.quantity) ||
                item.quantity < 1 ||
                item.quantity > item.stock ||
                !Number.isFinite(item.sellingPrice) ||
                item.sellingPrice < 0 ||
                item.sellingPrice === 0
            );
        });

        submitButton.disabled =
            cart.length === 0 ||
            discountInvalid ||
            hasInvalidItem ||
            isSubmitting;
    }

    // جستجوی محصولات
    searchInput.addEventListener('input', function () {
        const keyword = this.value.trim();

        clearTimeout(searchTimer);

        if (requestController) {
            requestController.abort();
        }

        if (keyword.length === 0) {
            hideSearchResults();
            return;
        }

        searchTimer = setTimeout(function () {
            searchProducts(keyword);
        }, 300);
    });

    // تنظیم فیلد تخفیف برای نمایش اعداد انگلیسی و جداکننده سه‌رقمی
    discountInput.type = 'text';
    discountInput.inputMode = 'numeric';
    discountInput.autocomplete = 'off';

    if (discountInput.value.trim() !== '') {
        const initialDiscount = parseNumber(discountInput.value);

        if (Number.isFinite(initialDiscount) && initialDiscount >= 0) {
            discountInput.value = formatNumber(initialDiscount);
        }
    }

    // تغییر تخفیف
    discountInput.addEventListener('input', function () {
        const value = this.value.trim();

        if (value === '') {
            this.setCustomValidity('');
            updateTotals();
            return;
        }

        const discount = parseNumber(value);

        if (Number.isFinite(discount) && discount >= 0) {
            this.setCustomValidity('');
            formatGroupedInput(this);
        }

        updateTotals();
    });

    // بستن نتایج جستجو با کلیک بیرون از آن
    document.addEventListener('click', function (event) {
        if (
            !searchResults.contains(event.target) &&
            event.target !== searchInput
        ) {
            hideSearchResults();
        }
    });

    // ثبت فاکتور
    form.addEventListener('submit', function (event) {
        updateTotals();

        if (cart.length === 0 || !form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            return;
        }

        if (isSubmitting) {
            event.preventDefault();
            return;
        }

        // تبدیل قیمت‌ها به عدد ساده قبل از ارسال به سرور
        cartItems.querySelectorAll(
            '[data-field="selling_price"]'
        ).forEach(function (input) {
            input.value = String(parseNumber(input.value));
        });

        // تبدیل تخفیف به عدد ساده قبل از ارسال به سرور
        discountInput.value = String(
            discountInput.value.trim() === ''
                ? 0
                : parseNumber(discountInput.value)
        );

        isSubmitting = true;
        submitButton.disabled = true;

        submitButton.innerHTML =
            '<span class="spinner-border spinner-border-sm"></span> در حال ثبت فاکتور...';
    });

    renderCart();
});
