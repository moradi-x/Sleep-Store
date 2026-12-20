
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

            const previousStatus = toggle.dataset.status === '1';
            const newStatus = toggle.checked;

            toggle.checked = previousStatus;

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

                const finalStatus = Number(result.is_active) === 1;

                toggle.checked = finalStatus;
                toggle.dataset.status = finalStatus ? '1' : '0';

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

                Swal.fire({
                    icon: 'success',
                    title: 'انجام شد',
                    text: result.message,
                    confirmButtonColor: '#315f43'
                });

            } catch (error) {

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


    // =====================================
    // منوی سه نقطه - خارج از جدول
    // =====================================

    const dropdowns = document.querySelectorAll('.store-product-actions-dropdown');

    let activeMenu = null;
    let activeButton = null;
    let menuPlaceholder = null;

    function closeProductMenu() {

        if (!activeMenu) return;

        activeMenu.classList.remove('show');

        if (menuPlaceholder && menuPlaceholder.parentNode) {
            menuPlaceholder.parentNode.insertBefore(activeMenu, menuPlaceholder);
            menuPlaceholder.remove();
        }

        activeMenu.removeAttribute('style');

        if (activeButton) {
            activeButton.setAttribute('aria-expanded', 'false');
        }

        activeMenu = null;
        activeButton = null;
        menuPlaceholder = null;
    }

    function openProductMenu(button, menu) {

        closeProductMenu();

        menuPlaceholder = document.createComment('menu-placeholder');
        menu.parentNode.insertBefore(menuPlaceholder, menu);

        document.body.appendChild(menu);

        activeMenu = menu;
        activeButton = button;

        menu.classList.add('show');

        menu.style.position = 'fixed';
        menu.style.display = 'block';
        menu.style.visibility = 'hidden';
        menu.style.zIndex = '99999';
        menu.style.margin = '0';

        const buttonRect = button.getBoundingClientRect();
        const menuRect = menu.getBoundingClientRect();

        const margin = 10;
        const gap = 6;

        let left = buttonRect.right - menuRect.width;
        let top = buttonRect.bottom + gap;

        if (left < margin) {
            left = margin;
        }

        if (left + menuRect.width > window.innerWidth - margin) {
            left = window.innerWidth - menuRect.width - margin;
        }

        if (top + menuRect.height > window.innerHeight - margin) {
            top = buttonRect.top - menuRect.height - gap;
        }

        if (top < margin) {
            top = Math.max(margin, window.innerHeight - menuRect.height - margin);
        }

        menu.style.left = left + 'px';
        menu.style.top = top + 'px';
        menu.style.right = 'auto';
        menu.style.visibility = 'visible';

        button.setAttribute('aria-expanded', 'true');
    }

    dropdowns.forEach(function (dropdown) {

        const button = dropdown.querySelector('.store-product-more-btn');
        const menu = dropdown.querySelector('.store-product-actions-menu');

        if (!button || !menu) return;

        // جلوگیری از اجرای هم‌زمان Bootstrap و منوی سفارشی
        button.removeAttribute('data-bs-toggle');

        button.addEventListener('click', function (event) {

            event.preventDefault();
            event.stopPropagation();

            if (activeMenu === menu) {
                closeProductMenu();
                return;
            }

            openProductMenu(button, menu);
        });

        menu.addEventListener('click', function (event) {
            event.stopPropagation();
        });

    });

    document.addEventListener('click', function () {
        closeProductMenu();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeProductMenu();
        }
    });

    window.addEventListener('resize', closeProductMenu);
    window.addEventListener('scroll', closeProductMenu, true);

});
