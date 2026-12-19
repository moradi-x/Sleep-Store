
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // افزایش موجودی محصول
    // =====================================

    const addStockModal = document.getElementById('addStockModal');
    const addStockForm = document.getElementById('addStockForm');
    const stockProductName = document.getElementById('stockProductName');
    const stockCurrentValue = document.getElementById('stockCurrentValue');
    const stockQuantity = document.getElementById('stockQuantity');

    if (addStockModal && addStockForm) {

        addStockModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            if (!button) return;

            addStockForm.action = button.dataset.stockUrl || '';
            stockProductName.textContent = button.dataset.productName || '';

            const currentStock = Number(button.dataset.currentStock || 0);
            stockCurrentValue.textContent = currentStock.toLocaleString('en-US');

            stockQuantity.value = '';

            const purchasePrice = document.getElementById('stockPurchasePrice');

            if (purchasePrice) {
                purchasePrice.value = '';
            }
        });

        addStockForm.addEventListener('submit', function (event) {
            const quantity = Number(stockQuantity.value);

            if (!Number.isInteger(quantity) || quantity < 1) {
                event.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: 'تعداد نامعتبر',
                    text: 'لطفاً تعداد معتبر و بیشتر از صفر وارد کنید.',
                    confirmButtonText: 'متوجه شدم',
                    confirmButtonColor: '#315f43'
                });
            }
        });
    }


    // =====================================
    // تغییر وضعیت محصول و به‌روزرسانی آمار
    // =====================================

    document.querySelectorAll('.product-status-toggle').forEach(function (toggle) {

        toggle.addEventListener('change', async function () {

            // وضعیت قبلی ذخیره‌شده در دیتابیس
            const previousStatus = toggle.dataset.status === '1';

            // وضعیت جدید انتخاب‌شده
            const newStatus = toggle.checked;

            // بازگرداندن موقت سوییچ به وضعیت قبلی
            toggle.checked = previousStatus;

            // تأیید تغییر وضعیت
            const confirmation = await Swal.fire({
                icon: 'question',
                title: newStatus ? 'فعال کردن محصول' : 'غیرفعال کردن محصول',
                text: newStatus
                    ? 'آیا می‌خواهید این محصول فعال شود؟'
                    : 'آیا از غیرفعال کردن این محصول مطمئن هستید؟',
                showCancelButton: true,
                confirmButtonText: 'بله، ادامه بده',
                cancelButtonText: 'انصراف',
                confirmButtonColor: '#315f43',
                cancelButtonColor: '#8b9690'
            });

            if (!confirmation.isConfirmed) return;

            toggle.disabled = true;

            try {

                // ارسال درخواست به سرور
                const response = await fetch(toggle.dataset.url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': toggle.dataset.csrf,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'تغییر وضعیت انجام نشد.');
                }

                // وضعیت نهایی تأییدشده توسط سرور
                const finalStatus = Number(result.is_active) === 1;

                toggle.checked = finalStatus;
                toggle.dataset.status = finalStatus ? '1' : '0';

                // =====================================
                // به‌روزرسانی کارت‌های آماری
                // =====================================

                const activeCount = document.getElementById('active-products-count');
                const inactiveCount = document.getElementById('inactive-products-count');

                if (previousStatus !== finalStatus && activeCount && inactiveCount) {

                    function parseNumber(value) {
                        return Number(
                            value
                                .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
                                .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit))
                                .replace(/[^\d]/g, '')
                        ) || 0;
                    }

                    let active = parseNumber(activeCount.textContent);
                    let inactive = parseNumber(inactiveCount.textContent);

                    if (finalStatus) {
                        active++;
                        inactive = Math.max(0, inactive - 1);
                    } else {
                        active = Math.max(0, active - 1);
                        inactive++;
                    }

                    activeCount.textContent = active.toLocaleString('en-US');
                    inactiveCount.textContent = inactive.toLocaleString('en-US');
                }

                // پیام موفقیت
                Swal.fire({
                    icon: 'success',
                    title: 'انجام شد',
                    text: result.message,
                    confirmButtonColor: '#315f43'
                });

            } catch (error) {

                // بازگرداندن سوییچ در صورت خطا
                toggle.checked = previousStatus;

                Swal.fire({
                    icon: 'error',
                    title: 'خطا',
                    text: error.message || 'ارتباط با سرور برقرار نشد.',
                    confirmButtonColor: '#315f43'
                });

            } finally {

                toggle.disabled = false;

            }

        });

    });


    // =====================================
    // حذف محصول
    // =====================================

    document.querySelectorAll('.store-product-delete-form').forEach(function (form) {

        form.addEventListener('submit', async function (event) {

            event.preventDefault();

            const confirmation = await Swal.fire({
                icon: 'warning',
                title: 'حذف محصول',
                text: 'آیا از حذف این محصول مطمئن هستید؟',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف شود',
                cancelButtonText: 'انصراف',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#8b9690'
            });

            if (confirmation.isConfirmed) {
                form.submit();
            }

        });

    });

});
