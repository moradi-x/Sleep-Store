
document.addEventListener('DOMContentLoaded', function () {

    const form = document.querySelector(
    '#store-product-create-form, #store-product-edit-form'
);

    if (!form) return;

    const priceInputs = form.querySelectorAll('[data-price-format]');

    // تبدیل ارقام فارسی و عربی به انگلیسی
    function normalizeDigits(value) {
        return value
            .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
            .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit));
    }

    // حذف جداکننده‌ها و کاراکترهای غیرمجاز
    function cleanPrice(value) {
        value = normalizeDigits(value);

        value = value.replace(/[,\u066C\u060C\s]/g, '');
        value = value.replace(/[^0-9.]/g, '');

        const parts = value.split('.');

        if (parts.length > 2) {
            value = parts.shift() + '.' + parts.join('');
        }

        return value;
    }

    // افزودن جداکننده سه‌رقمی
    function formatPrice(value) {
        value = cleanPrice(value);

        if (value === '') return '';

        const parts = value.split('.');
        const integerPart = parts[0];
        const decimalPart = parts.length > 1 ? '.' + parts[1] : '';

        const formattedInteger = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');

        return formattedInteger + decimalPart;
    }

    // قالب‌بندی هنگام نمایش و تایپ
    priceInputs.forEach(function (input) {

        input.value = formatPrice(input.value);

        input.addEventListener('input', function () {
            input.value = formatPrice(input.value);
        });

        input.addEventListener('blur', function () {
            input.value = formatPrice(input.value);
        });

    });

    // حذف جداکننده‌ها قبل از ارسال فرم
    form.addEventListener('submit', function () {

        priceInputs.forEach(function (input) {
            input.value = cleanPrice(input.value);
        });

    });

});
