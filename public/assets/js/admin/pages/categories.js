
(function () {
    'use strict';

    /* حذف دسته‌بندی */
    document.addEventListener('submit', function (event) {
        const form = event.target.closest('.category-delete-form');

        if (!form) return;

        event.preventDefault();

        const categoryName = form.getAttribute('data-category-name') || 'این دسته‌بندی';

        Swal.fire({
            title: 'حذف دسته‌بندی',
            text: `آیا از حذف «${categoryName}» مطمئن هستید؟`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'بله، حذف شود',
            cancelButtonText: 'انصراف',
            reverseButtons: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                HTMLFormElement.prototype.submit.call(form);
            }
        });
    });

    /* تأیید ورود به صفحه ویرایش */
    document.addEventListener('click', function (event) {
        const link = event.target.closest('.category-edit-btn');

        if (!link) return;

        event.preventDefault();

        const categoryName = link.getAttribute('data-category-name') || 'این دسته‌بندی';

        Swal.fire({
            title: 'ویرایش دسته‌بندی',
            text: `آیا می‌خواهید دسته «${categoryName}» را ویرایش کنید؟`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'بله، ویرایش',
            cancelButtonText: 'انصراف',
            reverseButtons: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = link.href;
            }
        });
    });

    /* تأیید ذخیره تغییرات */
    document.addEventListener('submit', function (event) {
        const form = event.target;

        if (form.id !== 'category-edit-form') return;

        event.preventDefault();

        const nameInput = document.getElementById('name');
        const categoryName = nameInput ? nameInput.value.trim() : '';

        Swal.fire({
            title: 'ذخیره تغییرات',
            text: `آیا از ذخیره تغییرات دسته «${categoryName}» مطمئن هستید؟`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'بله، ذخیره کن',
            cancelButtonText: 'انصراف',
            reverseButtons: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                HTMLFormElement.prototype.submit.call(form);
            }
        });
    });

    /* پیش‌نمایش تصویر دسته‌بندی */
    function initCategoryImagePreview() {
        const imageInput = document.getElementById('image');
        const previewBox = document.getElementById('category-image-preview');

        if (!imageInput || !previewBox) return;

        let previewUrl = null;

        imageInput.addEventListener('change', function () {
            const file = this.files && this.files[0];

            if (!file) return;

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                this.value = '';

                Swal.fire({
                    title: 'فرمت نامعتبر',
                    text: 'فرمت تصویر باید JPG، PNG یا WebP باشد.',
                    icon: 'error',
                    confirmButtonText: 'متوجه شدم'
                });

                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                this.value = '';

                Swal.fire({
                    title: 'حجم تصویر زیاد است',
                    text: 'حداکثر حجم مجاز تصویر ۲ مگابایت است.',
                    icon: 'warning',
                    confirmButtonText: 'متوجه شدم'
                });

                return;
            }

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);

            let image = previewBox.querySelector('img');

            if (!image) {
                previewBox.innerHTML = '';

                image = document.createElement('img');
                image.id = 'category-preview-img';
                image.alt = 'پیش‌نمایش تصویر دسته‌بندی';

                previewBox.appendChild(image);
            }

            image.src = previewUrl;
        });
    }

    // اجرا حتی اگر DOM قبلاً بارگذاری شده باشد
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCategoryImagePreview);
    } else {
        initCategoryImagePreview();
    }

})();
