document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       منوی عملیات محصولات
    ===================================== */

    function closeAllActionMenus(exceptMenu = null) {
        document.querySelectorAll('.product-actions-menu').forEach(function (menu) {
            if (menu !== exceptMenu) {
                menu.hidden = true;

                const button = menu.parentElement.querySelector('.product-actions-toggle');

                if (button) {
                    button.setAttribute('aria-expanded', 'false');
                }
            }
        });
    }

    document.querySelectorAll('.product-actions-toggle').forEach(function (button) {

        button.addEventListener('click', function (event) {
            event.stopPropagation();

            const menu = button.parentElement.querySelector('.product-actions-menu');

            if (!menu) return;

            const shouldOpen = menu.hidden;

            closeAllActionMenus();

            menu.hidden = !shouldOpen;
            button.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
        });

    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.product-actions-dropdown')) {
            closeAllActionMenus();
        }
    });


    /* =====================================
       پنجره مشاهده رنگ‌های محصول
    ===================================== */

    const variantsModal = document.getElementById('productVariantsModal');
    const variantsModalBody = document.getElementById('productVariantsModalBody');
    const variantsProductName = document.getElementById('productVariantsModalProductName');

    function closeVariantsModal() {
        if (!variantsModal) return;

        variantsModal.hidden = true;
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.product-variants-view-btn').forEach(function (button) {

        button.addEventListener('click', function () {

            if (!variantsModal || !variantsModalBody) return;

            closeAllActionMenus();

            let variants = [];

            try {
                variants = JSON.parse(button.dataset.variants || '[]');
            } catch (error) {
                console.error('خطا در خواندن اطلاعات رنگ‌های محصول:', error);
                return;
            }

            variantsModalBody.innerHTML = '';

            if (variantsProductName) {
                variantsProductName.textContent = button.dataset.productName || '';
            }




            variants.forEach(function (variant) {
                const item = document.createElement('div');
                item.className = 'product-variant-modal-item';

                const color = document.createElement('span');
                color.className = 'product-variant-modal-color';
                color.textContent = variant.color || 'بدون رنگ';

                const sku = document.createElement('span');
                sku.className = 'product-variant-modal-sku';
                sku.textContent = 'کد: ' + (variant.sku || '—');
                sku.title = variant.sku || '';

                const price = document.createElement('span');
                price.className = 'product-variant-modal-price';
                price.append(document.createTextNode(variant.price || '0'));

                const priceUnit = document.createElement('small');
                priceUnit.textContent = ' تومان';
                price.appendChild(priceUnit);

                const stock = document.createElement('span');
                stock.className = 'product-variant-modal-stock';

                if (Number(variant.stock) > 0) {
                    stock.textContent = 'موجودی: ' + Number(variant.stock).toLocaleString('fa-IR');
                } else {
                    stock.textContent = 'ناموجود';
                    stock.classList.add('no-stock');
                }

                item.append(color, sku, price, stock);
                variantsModalBody.appendChild(item);
            });

            variantsModal.hidden = false;
            document.body.style.overflow = 'hidden';

        });

    });

    if (variantsModal) {
        variantsModal.querySelectorAll('[data-close-variants]').forEach(function (element) {
            element.addEventListener('click', closeVariantsModal);
        });
    }

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeAllActionMenus();
            closeVariantsModal();
        }

    });


    /* =====================================
       تأیید حذف محصول
    ===================================== */

    document.querySelectorAll('.product-delete-form').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            if (typeof Swal === 'undefined') {
                if (confirm('آیا از حذف این محصول مطمئن هستید؟')) {
                    HTMLFormElement.prototype.submit.call(form);
                }
                return;
            }

            Swal.fire({
                title: 'حذف محصول',
                text: 'آیا از حذف این محصول مطمئن هستید؟ تصاویر و اطلاعات وابسته آن نیز حذف خواهند شد.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف شود',
                cancelButtonText: 'انصراف',
                confirmButtonColor: '#c34d4d',
                cancelButtonColor: '#6c757d',
                reverseButtons: true
            }).then(function (result) {

                if (result.isConfirmed) {
                    HTMLFormElement.prototype.submit.call(form);
                }

            });

        });

    });



});


document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.product-status-toggle').forEach(function (input) {

        input.addEventListener('change', async function () {

            const isActive = input.dataset.status === '1';
            const requestedStatus = input.checked;
            const productName = input.dataset.productName || 'این محصول';

            let confirmed = false;

            if (typeof Swal !== 'undefined') {
                const result = await Swal.fire({
                    title: 'تغییر وضعیت محصول',
                    text: requestedStatus
                        ? `آیا می‌خواهی محصول «${productName}» فعال شود؟`
                        : `آیا می‌خواهی محصول «${productName}» غیرفعال شود؟`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'بله، تغییر بده',
                    cancelButtonText: 'انصراف',
                    confirmButtonColor: '#315f43',
                    cancelButtonColor: '#888',
                    reverseButtons: true
                });

                confirmed = result.isConfirmed;
            } else {
                confirmed = confirm(
                    requestedStatus
                        ? 'آیا محصول فعال شود؟'
                        : 'آیا محصول غیرفعال شود؟'
                );
            }

            if (!confirmed) {
                input.checked = isActive;
                return;
            }

            input.disabled = true;

            try {
                const response = await fetch(input.dataset.url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': input.dataset.csrf,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'تغییر وضعیت محصول انجام نشد.');
                }

                const newStatus = Boolean(result.is_active);

                input.checked = newStatus;
                input.dataset.status = newStatus ? '1' : '0';

                // به‌روزرسانی آمار کارت‌ها
                if (isActive !== newStatus) {
                    const activeElement = document.getElementById('active-products-count');
                    const inactiveElement = document.getElementById('inactive-products-count');

                    if (activeElement && inactiveElement) {
                        let activeCount = Number(activeElement.textContent.replace(/,/g, ''));
                        let inactiveCount = Number(inactiveElement.textContent.replace(/,/g, ''));

                        if (newStatus) {
                            activeCount++;
                            inactiveCount--;
                        } else {
                            activeCount--;
                            inactiveCount++;
                        }

                        activeElement.textContent = activeCount.toLocaleString('en-US');
                        inactiveElement.textContent = inactiveCount.toLocaleString('en-US');
                    }
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: result.message,
                        showConfirmButton: false,
                        timer: 2000
                    });
                }

            } catch (error) {

                input.checked = isActive;

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'خطا',
                        text: error.message || 'در تغییر وضعیت محصول مشکلی رخ داد.',
                        icon: 'error',
                        confirmButtonText: 'متوجه شدم',
                        confirmButtonColor: '#315f43'
                    });
                } else {
                    alert(error.message);
                }

            } finally {
                input.disabled = false;
            }

        });

    });

});
