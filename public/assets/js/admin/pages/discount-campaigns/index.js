
(function () {
    'use strict';


    /* =========================================
       Campaign Delete Confirmation
    ========================================= */

    function initCampaignDelete() {

        document.addEventListener('submit', function (event) {

            const form = event.target.closest('.js-campaign-delete-form');

            if (!form) return;

            // جلوگیری از ارسال مستقیم فرم
            event.preventDefault();

            // جلوگیری از ثبت چندباره
            if (form.dataset.confirmed === 'true') return;

            const title = form.dataset.title || 'این حراج';

            if (typeof Swal === 'undefined') {
                alert('کتابخانه SweetAlert2 بارگذاری نشده است.');
                return;
            }

            Swal.fire({
                title: 'حذف حراج؟',

                html: `
                آیا از حذف حراج
                <strong>${escapeCampaignHtml(title)}</strong>
                اطمینان دارید؟
                <br>
             
            `,

                icon: 'warning',

                showCancelButton: true,

                confirmButtonText: 'بله، حذف کن',
                cancelButtonText: 'انصراف',

                reverseButtons: true,

                focusCancel: true,

                customClass: {
                    popup: 'swal-campaign-popup',
                    confirmButton: 'swal-campaign-confirm',
                    cancelButton: 'swal-campaign-cancel'
                },

                buttonsStyling: false,

                allowOutsideClick: true,
                allowEscapeKey: true

            }).then(function (result) {

                if (result.isConfirmed) {

                    form.dataset.confirmed = 'true';

                    form.submit();

                }

            });

        });

    }

    function escapeCampaignHtml(value) {
        return String(value).replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }


    function initCampaignActions() {

        let activeMenu = null;
        let activeTrigger = null;
        let placeholder = null;
        let originalParent = null;

        /**
         * بستن منوی فعال
         */
        function closeMenu(returnFocus = false) {

            if (!activeMenu) return;

            const menu = activeMenu;
            const trigger = activeTrigger;

            menu.classList.remove('is-open');
            menu.style.display = 'none';

            trigger?.setAttribute('aria-expanded', 'false');

            // بازگرداندن منو به محل اصلی خودش
            if (placeholder && placeholder.parentNode) {
                placeholder.parentNode.insertBefore(menu, placeholder);
                placeholder.remove();
            } else if (originalParent) {
                originalParent.appendChild(menu);
            }

            menu.removeAttribute('style');

            activeMenu = null;
            activeTrigger = null;
            placeholder = null;
            originalParent = null;

            if (returnFocus && trigger) {
                trigger.focus();
            }
        }

        /**
         * تعیین موقعیت منو نسبت به دکمه
         */
        function positionMenu(trigger, menu) {

            const rect = trigger.getBoundingClientRect();

            const viewportWidth = window.innerWidth;
            const viewportHeight = window.innerHeight;

            const gap = 6;
            const margin = 8;

            const menuWidth = menu.offsetWidth;
            const menuHeight = menu.offsetHeight;

            // در حالت RTL لبه راست منو با لبه راست دکمه تنظیم می‌شود
            let left = rect.right - menuWidth;
            let top = rect.bottom + gap;

            // اگر پایین صفحه فضای کافی نداشت، منو بالای دکمه باز شود
            if (top + menuHeight > viewportHeight - margin) {
                top = rect.top - menuHeight - gap;
            }

            // جلوگیری از خروج منو از محدوده افقی صفحه
            left = Math.max(
                margin,
                Math.min(left, viewportWidth - menuWidth - margin)
            );

            // جلوگیری از خروج منو از محدوده عمودی صفحه
            top = Math.max(
                margin,
                Math.min(top, viewportHeight - menuHeight - margin)
            );

            menu.style.left = `${left}px`;
            menu.style.top = `${top}px`;
        }

        /**
         * باز کردن منو
         */
        function openMenu(trigger, menu) {

            closeMenu();

            originalParent = menu.parentNode;

            // ذخیره محل اصلی منو
            placeholder = document.createComment('campaign-actions-menu');
            originalParent.insertBefore(placeholder, menu);

            // انتقال منو به body برای جلوگیری از برش توسط جدول
            document.body.appendChild(menu);

            activeMenu = menu;
            activeTrigger = trigger;

            menu.classList.add('is-open');

            menu.style.position = 'fixed';
            menu.style.display = 'block';
            menu.style.zIndex = '2147483647';
            menu.style.visibility = 'hidden';

            trigger.setAttribute('aria-expanded', 'true');

            // پس از محاسبه ابعاد، منو در محل درست نمایش داده می‌شود
            positionMenu(trigger, menu);

            menu.style.visibility = 'visible';
        }

        /**
         * کلیک روی دکمه سه‌نقطه
         * استفاده از delegation برای پشتیبانی از محتوای پویا
         */
        document.addEventListener('click', function (event) {

            const trigger = event.target.closest(
                '.campaign-actions-trigger'
            );

            if (trigger) {

                event.preventDefault();
                event.stopPropagation();

                const wrapper = trigger.closest('.campaign-actions');

                const menu = wrapper?.querySelector(
                    '.campaign-actions-menu'
                );

                if (!menu) return;

                if (activeMenu === menu) {
                    closeMenu();
                } else {
                    openMenu(trigger, menu);
                }

                return;
            }

            // کلیک روی فضای داخل منو نباید باعث بسته شدن آن شود
            if (activeMenu && activeMenu.contains(event.target)) {
                return;
            }

            // کلیک خارج از منو
            if (activeMenu) {
                closeMenu();
            }

        });

        /**
         * مدیریت کلیدهای صفحه‌کلید
         */
        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape' && activeMenu) {
                event.preventDefault();
                closeMenu(true);
                return;
            }

            // بستن منو با Tab و انتقال فوکوس به بیرون
            if (event.key === 'Tab' && activeMenu) {
                const menu = activeMenu;

                requestAnimationFrame(function () {
                    if (
                        activeMenu === menu &&
                        !menu.contains(document.activeElement)
                    ) {
                        closeMenu();
                    }
                });
            }

        });

        /**
         * تغییر اندازه صفحه
         */
        window.addEventListener('resize', function () {
            if (activeMenu && activeTrigger) {
                positionMenu(activeTrigger, activeMenu);
            }
        });

        /**
         * اسکرول صفحه
         */
        window.addEventListener('scroll', function () {
            if (activeMenu && activeTrigger) {
                closeMenu();
            }
        }, true);

        /**
         * جلوگیری از باقی ماندن منوی باز هنگام خروج صفحه
         */
        window.addEventListener('pagehide', function () {
            closeMenu();
        });

    }

    initCampaignDelete();
    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initCampaignActions
        );
    } else {
        initCampaignActions();
    }

})();
