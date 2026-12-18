
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       مدیریت ویژگی‌های محصول
    ===================================== */

    const categorySelect = document.getElementById('category_id');
    const featuresContainer = document.getElementById('product-features-container');

    if (categorySelect && featuresContainer) {

        const categoryFeatures = window.productCategoryFeatures || {};
        const selectedFeatures = window.selectedProductFeatures || {};

        function renderFeatures() {
            const categoryId = categorySelect.value;
            const features = categoryFeatures[categoryId] || [];

            featuresContainer.innerHTML = '';

            if (features.length === 0) {
                const message = document.createElement('p');

                message.className = 'text-muted mb-0';
                message.textContent = categoryId
                    ? 'برای این دسته‌بندی ویژگی‌ای تعریف نشده است.'
                    : 'برای نمایش ویژگی‌ها، دسته‌بندی محصول را انتخاب کن.';

                featuresContainer.appendChild(message);
                return;
            }

            features.forEach(function (feature) {
                const wrapper = document.createElement('div');
                wrapper.className = 'col-12 col-md-6 col-lg-4';

                const label = document.createElement('label');
                label.className = 'form-label';
                label.textContent = feature.name;

                const input = document.createElement('input');
                input.type = 'text';
                input.name = `features[${feature.id}]`;
                input.className = 'form-control';
                input.placeholder = `مقدار ${feature.name} را وارد کن`;
                input.value = selectedFeatures[feature.id] || '';

                wrapper.appendChild(label);
                wrapper.appendChild(input);

                featuresContainer.appendChild(wrapper);
            });
        }

        categorySelect.addEventListener('change', function () {
            renderFeatures();
        });

        renderFeatures();
    }


    /* =====================================
   جداکننده سه‌رقمی قیمت واریشن
===================================== */

    function formatPrice(value) {
        const digits = String(value).replace(/[^\d]/g, '');

        if (!digits) return '';

        return digits.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    // فرمت قیمت‌های قبلی هنگام بارگذاری صفحه
    document.querySelectorAll('.variant-price-field').forEach(function (input) {
        input.value = formatPrice(input.value);
    });

    // فرمت خودکار هنگام تایپ
    document.addEventListener('input', function (event) {
        if (!event.target.matches('.variant-price-field')) return;

        const input = event.target;
        const oldPosition = input.selectionStart;
        const oldValue = input.value;

        const digitsBeforeCursor = oldValue
            .slice(0, oldPosition)
            .replace(/[^\d]/g, '').length;

        input.value = formatPrice(oldValue);

        let newPosition = 0;
        let digitCount = 0;

        while (newPosition < input.value.length && digitCount < digitsBeforeCursor) {
            if (/\d/.test(input.value[newPosition])) {
                digitCount++;
            }
            newPosition++;
        }

        input.setSelectionRange(newPosition, newPosition);
    });

    /* =====================================
       پیش‌نمایش تصویر اصلی
    ===================================== */

    const mainImageInput = document.getElementById('main_image');
    const mainImagePreview = document.getElementById('main-image-preview');

    if (mainImageInput && mainImagePreview) {

        mainImageInput.addEventListener('change', function () {

            mainImagePreview.innerHTML = '';

            const file = this.files[0];

            if (!file) return;

            if (!file.type.startsWith('image/')) {
                showMessage('فایل انتخاب‌شده تصویر معتبر نیست.');
                this.value = '';
                return;
            }

            const image = document.createElement('img');

            image.src = URL.createObjectURL(file);
            image.alt = 'پیش‌نمایش تصویر اصلی';

            image.onload = function () {
                URL.revokeObjectURL(image.src);
            };

            mainImagePreview.appendChild(image);
        });
    }


    /* =====================================
       پیش‌نمایش و حذف تصاویر انتخاب‌شده گالری
    ===================================== */

    const galleryInput = document.getElementById('gallery_images');
    const galleryPreview = document.getElementById('gallery-images-preview');

    if (galleryInput && galleryPreview) {

        let selectedGalleryFiles = [];

        function renderGalleryPreview() {

            galleryPreview.innerHTML = '';

            selectedGalleryFiles.forEach(function (file, index) {

                const wrapper = document.createElement('div');
                wrapper.className = 'product-gallery-item';

                const image = document.createElement('img');
                image.className = 'product-gallery-thumbnail';
                image.alt = 'پیش‌نمایش تصویر گالری';

                const imageUrl = URL.createObjectURL(file);
                image.src = imageUrl;

                image.onload = function () {
                    URL.revokeObjectURL(imageUrl);
                };

                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'product-gallery-delete-btn';
                removeButton.dataset.removePreview = index;
                removeButton.title = 'حذف تصویر';
                removeButton.innerHTML = '<i class="bi bi-trash"></i>';

                wrapper.appendChild(image);
                wrapper.appendChild(removeButton);

                galleryPreview.appendChild(wrapper);
            });
        }

        galleryInput.addEventListener('change', function () {

            const files = Array.from(this.files);

            if (files.length > 20) {
                showMessage('حداکثر می‌توانی ۲۰ تصویر در هر بار انتخاب کنی.');
                this.value = '';
                selectedGalleryFiles = [];
                renderGalleryPreview();
                return;
            }

            if (files.some(file => !file.type.startsWith('image/'))) {
                showMessage('همه فایل‌های انتخاب‌شده باید تصویر باشند.');
                this.value = '';
                selectedGalleryFiles = [];
                renderGalleryPreview();
                return;
            }

            selectedGalleryFiles = files;
            renderGalleryPreview();
        });

        galleryPreview.addEventListener('click', function (event) {

            const button = event.target.closest('[data-remove-preview]');

            if (!button) return;

            const index = Number(button.dataset.removePreview);

            selectedGalleryFiles.splice(index, 1);

            // به‌روزرسانی فایل‌های واقعی input
            const dataTransfer = new DataTransfer();

            selectedGalleryFiles.forEach(function (file) {
                dataTransfer.items.add(file);
            });

            galleryInput.files = dataTransfer.files;

            renderGalleryPreview();
        });
    }


    /* =====================================
       حذف فوری تصاویر گالری ذخیره‌شده
    ===================================== */

    document.addEventListener('click', async function (event) {

        const button = event.target.closest('[data-delete-gallery]');

        if (!button) return;

        const imageCard = button.closest('[data-gallery-item]');

        if (!imageCard) return;

        let confirmed = true;

        if (typeof Swal !== 'undefined') {

            const result = await Swal.fire({
                icon: 'warning',
                title: 'حذف تصویر گالری',
                text: 'آیا از حذف این تصویر مطمئن هستی؟',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف شود',
                cancelButtonText: 'انصراف',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d'
            });

            confirmed = result.isConfirmed;
        } else {
            confirmed = confirm('از حذف این تصویر مطمئن هستی؟');
        }

        if (!confirmed) return;

        const url = button.dataset.url;

        const tokenInput = document.querySelector(
            '.product-form-page form input[name="_token"]'
        );

        const csrfToken = tokenInput ? tokenInput.value : '';

        if (!csrfToken) {
            showMessage('توکن امنیتی فرم پیدا نشد. صفحه را دوباره بارگذاری کن.');
            return;
        }

        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        try {

            const response = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('حذف تصویر با خطا مواجه شد.');
            }

            // حذف کارت از صفحه بعد از موفقیت سرور
            imageCard.remove();

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'حذف شد',
                    text: 'تصویر گالری با موفقیت حذف شد.',
                    confirmButtonColor: '#315f43',
                    confirmButtonText: 'تأیید'
                });
            }

        } catch (error) {

            button.disabled = false;
            button.innerHTML = '<i class="bi bi-trash"></i>';

            showMessage(error.message || 'حذف تصویر انجام نشد.');
        }
    });


    /* =====================================
       مدیریت ردیف‌های واریشن
    ===================================== */

    const addVariantButton = document.getElementById('add-product-variant');
    const variantsContainer = document.getElementById('product-variants-container');
    const variantTemplate = document.getElementById('product-variant-template');

    if (addVariantButton && variantsContainer && variantTemplate) {

        let variantIndex = 0;

        variantsContainer.querySelectorAll('.variant-form-row').forEach(function (row) {
            const index = Number(row.dataset.index);

            if (Number.isInteger(index) && index >= variantIndex) {
                variantIndex = index + 1;
            }
        });

        addVariantButton.addEventListener('click', function () {

            const html = variantTemplate.innerHTML.replace(
                /__INDEX__/g,
                variantIndex
            );

            variantsContainer.insertAdjacentHTML('beforeend', html);

            variantIndex++;
        });

        variantsContainer.addEventListener('click', function (event) {

            const removeButton = event.target.closest('.product-remove-variant-btn');

            if (!removeButton) return;

            const row = removeButton.closest('.variant-form-row');

            if (!row) return;

            // فقط ردیف‌های تازه اضافه‌شده حذف می‌شوند.
            if (row.querySelector('input[name*="[id]"]')) {
                return;
            }

            row.remove();
        });
    }
    /* =====================================
       ارسال فرم محصول و سپس تصاویر
    ===================================== */

    const productForm = document.querySelector('.product-form-page form');

    if (!productForm) return;

    productForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        const submitButton = productForm.querySelector('button[type="submit"]');

        if (submitButton && submitButton.disabled) return;

        const originalButtonText = submitButton
            ? submitButton.innerHTML
            : '';

        try {

            // بررسی فیلدهای اجباری به ترتیب فرم
            const frontErrors = {};

            const nameInput = productForm.elements.namedItem('name');

            if (!nameInput || !nameInput.value.trim()) {
                frontErrors.name = ['وارد کردن نام محصول الزامی است.'];
            }

            if (!categorySelect || !categorySelect.value) {
                frontErrors.category_id = ['انتخاب دسته‌بندی الزامی است.'];
            }

            if (
                mainImageInput &&
                mainImageInput.files.length === 0 &&
                mainImageInput.dataset.hasMainImage !== '1'
            ) {
                frontErrors.main_image = ['انتخاب تصویر اصلی محصول الزامی است.'];
            }

            // بررسی قیمت و موجودی تمام واریشن‌ها
            const variantRows = document.querySelectorAll(
                '#product-variants-container .variant-form-row'
            );

            variantRows.forEach(function (row, position) {

                const index = row.dataset.index ?? position;

                const priceInput = row.querySelector(
                    'input[name^="variants["][name$="[price]"]'
                );

                const stockInput = row.querySelector(
                    'input[name^="variants["][name$="[stock]"]'
                );

                if (!priceInput || !priceInput.value.replace(/[^\d]/g, '')) {
                    frontErrors[`variants.${index}.price`] = [
                        'وارد کردن قیمت واریشن الزامی است.'
                    ];
                }

                if (!stockInput || stockInput.value.trim() === '') {
                    frontErrors[`variants.${index}.stock`] = [
                        'وارد کردن موجودی واریشن الزامی است.'
                    ];
                }
            });
            // اگر خطایی وجود داشت، نمایش بده و ارسال را متوقف کن
            if (Object.keys(frontErrors).length > 0) {
                showValidationErrors(frontErrors);
                throw new Error('validation-handled');
            }

            // ادامه ارسال فرم
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = 'در حال ثبت اطلاعات...';
            }
            // مرحله اول: ارسال اطلاعات محصول بدون فایل‌ها
            const productData = new FormData(productForm);

            productData.delete('main_image');
            productData.delete('images[]');

            // حذف کاما از قیمت واریشن‌ها قبل از ارسال به لاراول
            productForm.querySelectorAll('.variant-price-field').forEach(function (input) {
                productData.set(
                    input.name,
                    input.value.replace(/[^\d]/g, '')
                );
            });

            const productResponse = await fetch(productForm.action, {
                method: 'POST',
                body: productData,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            const productResult = await productResponse.json();

            if (!productResponse.ok) {

                if (productResult.errors) {
                    showValidationErrors(productResult.errors);
                    throw new Error('validation-handled');
                }

                throw new Error(productResult.message || 'ثبت اطلاعات با خطا مواجه شد.');
            }

            const imageRoutes = productResult.image_routes;

            if (!imageRoutes) {
                throw new Error('مسیرهای ارسال تصاویر از سرور دریافت نشد.');
            }

            // مرحله دوم: ارسال تصویر اصلی
            if (mainImageInput && mainImageInput.files.length > 0) {

                if (submitButton) {
                    submitButton.innerHTML = 'در حال ارسال تصویر اصلی...';
                }

                const mainImageData = new FormData();

                mainImageData.append('_token', productData.get('_token'));
                mainImageData.append('main_image', mainImageInput.files[0]);

                await uploadImages(imageRoutes.main, mainImageData);
            }

            // مرحله سوم: ارسال تصاویر گالری
            if (galleryInput && galleryInput.files.length > 0) {

                if (submitButton) {
                    submitButton.innerHTML = 'در حال ارسال تصاویر گالری...';
                }

                const galleryData = new FormData();

                galleryData.append('_token', productData.get('_token'));

                Array.from(galleryInput.files).forEach(function (file) {
                    galleryData.append('images[]', file);
                });

                await uploadImages(imageRoutes.gallery, galleryData);
            }

            // پایان عملیات
            window.location.href = productResult.redirect_url;

        } catch (error) {

            if (error.message !== 'validation-handled') {
                showMessage(error.message || 'در انجام عملیات خطایی رخ داد.');
            }

            if (submitButton) {
                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonText;
            }
        }
    });


    /* =====================================
       ارسال فایل به ProductImageController
    ===================================== */

    async function uploadImages(url, formData) {

        const response = await fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        });

        // کنترلر فعلی در موفقیت redirect می‌کند.
        if (response.redirected && response.ok) {
            return;
        }

        const contentType = response.headers.get('content-type') || '';

        if (contentType.includes('application/json')) {

            const result = await response.json();

            if (!response.ok) {
                throw new Error(getErrorMessage(result));
            }

            return;
        }

        if (!response.ok) {
            throw new Error('ارسال تصاویر با خطا مواجه شد.');
        }
    }


    /* =====================================
       دریافت پیام خطاهای اعتبارسنجی
    ===================================== */


    /* =====================================
       نمایش خطاهای اعتبارسنجی زیر فیلدها
    ===================================== */


  
function showValidationErrors(errors) {

    clearValidationErrors();

    const invalidFields = [];

    Object.entries(errors).forEach(function ([key, messages]) {

        let fieldName = key.replace(/\.(\d+)/g, '[$1]');
        fieldName = fieldName.replace(/\.(\w+)/g, '[$1]');

        let field = Array.from(productForm.elements).find(function (element) {
            return element.name === fieldName;
        });

        if (!field && (key === 'images' || key.startsWith('images.'))) {
            field = galleryInput;
        }

        if (!field) {
            console.log('فیلد خطادار پیدا نشد:', key, fieldName);
            return;
        }

        // تعیین اولویت نمایش خطا
        let priority = 2;

        if (/^variants\.\d+\.(price|stock)$/.test(key)) {
            priority = 1;
        }

        if (key === 'main_image') {
            priority = 3;
        }

        invalidFields.push({
            field: field,
            message: Array.isArray(messages) ? messages[0] : messages,
            priority: priority
        });
    });

    // مرتب‌سازی بر اساس اولویت
    invalidFields.sort(function (a, b) {
        return a.priority - b.priority;
    });

    invalidFields.forEach(function (item) {

        item.field.classList.add('is-invalid');

        const error = document.createElement('div');
        error.className = 'invalid-feedback js-validation-error d-block';
        error.textContent = item.message;

        item.field.insertAdjacentElement('afterend', error);
    });

    if (invalidFields.length > 0) {

        const firstInvalidField = invalidFields[0].field;

        setTimeout(function () {
            firstInvalidField.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            firstInvalidField.focus({
                preventScroll: true
            });
        }, 150);
    }
}


    /* =====================================
       پاک کردن خطا بعد از اصلاح فیلد
    ===================================== */

    function clearValidationErrors() {

        productForm.querySelectorAll('.js-validation-error').forEach(function (error) {
            error.remove();
        });

        productForm.querySelectorAll('.is-invalid').forEach(function (field) {
            field.classList.remove('is-invalid');
        });
    }


    // با تغییر مقدار فیلد، خطای همان فیلد پاک شود.
    productForm.addEventListener('input', function (event) {

        if (!event.target.matches('input, textarea, select')) return;

        event.target.classList.remove('is-invalid');

        const error = event.target.nextElementSibling;

        if (error && error.classList.contains('js-validation-error')) {
            error.remove();
        }
    });

    productForm.addEventListener('change', function (event) {

        if (!event.target.matches('input, textarea, select')) return;

        event.target.classList.remove('is-invalid');

        const error = event.target.nextElementSibling;

        if (error && error.classList.contains('js-validation-error')) {
            error.remove();
        }
    });



    /* =====================================
       نمایش پیام
    ===================================== */

    function showMessage(message) {

        if (typeof Swal !== 'undefined') {

            Swal.fire({
                icon: 'error',
                title: 'خطا',
                text: message,
                confirmButtonText: 'متوجه شدم',
                confirmButtonColor: '#315f43'
            });

        } else {
            alert(message);
        }
    }

});


