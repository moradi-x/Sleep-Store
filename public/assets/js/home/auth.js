document.addEventListener('DOMContentLoaded', function () {

    // فقط ورود عدد در فیلد شماره موبایل
    document.querySelectorAll('input[name="phone"]').forEach(function (input) {

        input.addEventListener('input', function () {
            let value = this.value;

            // تبدیل اعداد فارسی به انگلیسی
            value = value.replace(/[۰-۹]/g, function (digit) {
                return '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit);
            });

            // تبدیل اعداد عربی به انگلیسی
            value = value.replace(/[٠-٩]/g, function (digit) {
                return '٠١٢٣٤٥٦٧٨٩'.indexOf(digit);
            });

            // حذف کاراکترهای غیرعددی
            this.value = value.replace(/[^0-9]/g, '').slice(0, 11);
        });

    });


    // جلوگیری از ارسال چندباره فرم
    document.querySelectorAll('.auth-card form').forEach(function (form) {

        form.addEventListener('submit', function () {

            const button = form.querySelector('button[type="submit"], button:not([type])');

            if (button) {
                button.disabled = true;
                button.style.opacity = '0.7';
                button.style.cursor = 'wait';
                button.textContent = 'لطفاً صبر کنید...';
            }

        });

    });

});