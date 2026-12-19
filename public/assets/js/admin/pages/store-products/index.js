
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

            stockCurrentValue.textContent = currentStock.toLocaleString('fa-IR');

            stockQuantity.value = '';
            stockQuantity.focus();
        });

        addStockForm.addEventListener('submit', function (event) {

            const quantity = Number(stockQuantity.value);

            if (!Number.isInteger(quantity) || quantity < 1) {
                event.preventDefault();

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'تعداد نامعتبر',
                        text: 'لطفاً تعداد معتبر و بیشتر از صفر وارد کنید.',
                        confirmButtonText: 'متوجه شدم',
                        confirmButtonColor: '#315f43'
                    });
                } else {
                    alert('لطفاً تعداد معتبر و بیشتر از صفر وارد کنید.');
                }
            }
        });
    }


    // =====================================
    // فعال و غیرفعال کردن محصول
    // =====================================

    document.querySelectorAll('.store-product-status-form').forEach(function (form) {

        form.addEventListener('submit', async function (event) {

            event.preventDefault();

            const button = form.querySelector('button[type="submit"]');

            if (!button) return;

            const isDeactivating = button.classList.contains('deactivate');

            const confirmAction = async function () {

                button.disabled = true;

                try {

                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                            'X-HTTP-Method-Override': 'PATCH',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'تغییر وضعیت محصول انجام نشد.');
                    }

                    if (typeof Swal !== 'undefined') {
                        await Swal.fire({
                            icon: 'success',
                            title: 'انجام شد',
                            text: result.message,
                            confirmButtonText: 'باشه',
                            confirmButtonColor: '#315f43'
                        });
                    }

                    window.location.reload();

                } catch (error) {

                    button.disabled = false;

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطا',
                            text: error.message || 'ارتباط با سرور برقرار نشد.',
                            confirmButtonText: 'متوجه شدم',
                            confirmButtonColor: '#315f43'
                        });
                    } else {
                        alert(error.message || 'ارتباط با سرور برقرار نشد.');
                    }
                }
            };

            if (typeof Swal !== 'undefined') {

                Swal.fire({
                    icon: 'question',
                    title: isDeactivating ? 'غیرفعال کردن محصول' : 'فعال کردن محصول',
                    text: isDeactivating
                        ? 'آیا از غیرفعال کردن این محصول مطمئن هستید؟'
                        : 'آیا می‌خواهید این محصول دوباره فعال شود؟',
                    showCancelButton: true,
                    confirmButtonText: 'بله، ادامه بده',
                    cancelButtonText: 'انصراف',
                    confirmButtonColor: '#315f43',
                    cancelButtonColor: '#8b9690'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        confirmAction();
                    }
                });

            } else {

                if (confirm(isDeactivating
                    ? 'از غیرفعال کردن محصول مطمئن هستید؟'
                    : 'محصول فعال شود؟')) {
                    confirmAction();
                }
            }

        });

    });

});
