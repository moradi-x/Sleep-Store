
document.addEventListener('DOMContentLoaded', function () {
    const scopeInputs = document.querySelectorAll('input[name="sale_scope"]');
    const productSelect = document.getElementById('product_id');
    const variantField = document.getElementById('variantField');
    const variantSelect = document.getElementById('product_variant_id');

    const discountType = document.getElementById('discount_type');
    const discountValue = document.getElementById('discount_value');
    const discountSuffix = document.getElementById('discountSuffix');
    const discountHelp = document.getElementById('discountHelp');

    if (!productSelect || !variantSelect) return;

    function getScope() {
        return document.querySelector('input[name="sale_scope"]:checked')?.value || 'product';
    }

    function updateVariants() {
        const selectedOption = productSelect.options[productSelect.selectedIndex];

        variantSelect.innerHTML = '';

        if (!selectedOption || !selectedOption.value) {
            variantSelect.add(new Option('ابتدا یک محصول انتخاب کنید', ''));
            return;
        }

        let variants = [];

        try {
            variants = JSON.parse(selectedOption.dataset.variants || '[]');
        } catch (error) {
            console.error('خطا در خواندن تنوع‌های محصول:', error);
        }

        variantSelect.add(new Option('انتخاب تنوع محصول', ''));

        if (!variants.length) {
            variantSelect.add(new Option('این محصول تنوعی ندارد', ''));
            return;
        }

        variants.forEach(function (variant) {
            const price = Number(variant.price).toLocaleString('en-US');
            const stock = Number(variant.stock).toLocaleString('en-US');

            const label = `${variant.color} | کد ${variant.sku} | ${price} تومان | موجودی ${stock}`;

            variantSelect.add(new Option(label, variant.id));
        });

        const oldVariantId = variantSelect.dataset.selectedVariant || '';

        if (oldVariantId) {
            variantSelect.value = oldVariantId;
        }
    }

    function updateScope() {
        const isVariant = getScope() === 'variant';

        variantField.hidden = !isVariant;
        variantSelect.disabled = !isVariant;
        variantSelect.required = isVariant;

        if (isVariant) {
            updateVariants();
        } else {
            variantSelect.value = '';
        }
    }

    function updateDiscountType() {
        if (discountType.value === 'percent') {
            discountSuffix.textContent = 'درصد';
            discountHelp.textContent = 'حداکثر تخفیف درصدی ۱۰۰ درصد است.';
            discountValue.max = '100';
            discountValue.placeholder = 'مثلاً ۲۰';
        } else {
            discountSuffix.textContent = 'تومان';
            discountHelp.textContent = 'مبلغ تخفیف باید کمتر از قیمت اصلی محصول باشد.';
            discountValue.removeAttribute('max');
            discountValue.placeholder = 'مثلاً ۵۰۰۰۰۰';
        }
    }

    scopeInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            variantSelect.dataset.selectedVariant = '';
            updateScope();
        });
    });

    productSelect.addEventListener('change', function () {
        variantSelect.dataset.selectedVariant = '';
        updateVariants();
    });

    discountType.addEventListener('change', updateDiscountType);

    const form = document.getElementById('productSaleForm');

    if (form) {
        form.addEventListener('submit', function () {
            if (getScope() === 'variant') {
                productSelect.disabled = true;
            } else {
                variantSelect.disabled = true;
            }
        });
    }

    updateScope();
    updateDiscountType();
});
