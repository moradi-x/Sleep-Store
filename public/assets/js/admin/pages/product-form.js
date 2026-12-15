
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
       پیش‌نمایش تصاویر گالری
    ===================================== */

    const galleryInput = document.getElementById('gallery_images');
    const galleryPreview = document.getElementById('gallery-images-preview');

    if (galleryInput && galleryPreview) {

        galleryInput.addEventListener('change', function () {

            galleryPreview.innerHTML = '';

            const files = Array.from(this.files);

            if (files.length > 20) {
                showMessage('حداکثر می‌توانی ۲۰ تصویر در هر بار انتخاب کنی.');
                this.value = '';
                return;
            }

            files.forEach(function (file) {

                if (!file.type.startsWith('image/')) return;

                const image = document.createElement('img');

                image.src = URL.createObjectURL(file);
                image.alt = 'پیش‌نمایش تصویر گالری';

                image.onload = function () {
                    URL.revokeObjectURL(image.src);
                };

                galleryPreview.appendChild(image);
            });
        });
    }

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

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = 'در حال ثبت اطلاعات...';
            }

            // مرحله اول: ارسال اطلاعات محصول بدون فایل‌ها
            const productData = new FormData(productForm);

            productData.delete('main_image');
            productData.delete('images[]');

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
                throw new Error(getErrorMessage(productResult));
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
            if (typeof Swal !== 'undefined') {

                await Swal.fire({
                    icon: 'success',
                    title: 'موفقیت',
                    text: productResult.message || 'محصول با موفقیت ثبت شد.',
                    confirmButtonText: 'تأیید',
                    confirmButtonColor: '#315f43'
                });
            }

            window.location.href = productResult.redirect_url;

        } catch (error) {

            showMessage(error.message || 'در انجام عملیات خطایی رخ داد.');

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

    function getErrorMessage(result) {

        if (result.errors) {
            const messages = Object.values(result.errors).flat();
            return messages.join('\n');
        }

        return result.message || 'اطلاعات ارسالی معتبر نیست.';
    }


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
