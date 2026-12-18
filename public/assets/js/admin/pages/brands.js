
document.addEventListener('DOMContentLoaded', function () {

    // ==============================
    // Logo File Name & Preview
    // ==============================

    const logoInput = document.getElementById('logo');
    const fileNameBox = document.getElementById('brand-file-name');
    const previewImage = document.getElementById('brand-logo-preview-image');
    const placeholder = document.getElementById('brand-logo-placeholder');

    if (logoInput) {
        logoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) return;

            if (file.type !== 'image/webp') {
                alert('لطفاً فقط فایل با فرمت WebP انتخاب کنید.');
                this.value = '';
                fileNameBox.textContent = 'فایلی انتخاب نشده است.';
                fileNameBox.classList.remove('has-file');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('حجم لوگو نباید بیشتر از ۲ مگابایت باشد.');
                this.value = '';
                fileNameBox.textContent = 'فایلی انتخاب نشده است.';
                fileNameBox.classList.remove('has-file');
                return;
            }

            if (fileNameBox) {
                fileNameBox.textContent = 'فایل انتخاب‌شده: ' + file.name;
                fileNameBox.classList.add('has-file');
            }

            if (previewImage) {
                const reader = new FileReader();

                reader.onload = function (event) {
                    previewImage.src = event.target.result;
                    previewImage.style.display = 'block';

                    if (placeholder) {
                        placeholder.style.display = 'none';
                    }
                };

                reader.readAsDataURL(file);
            }
        });
    }

  // ==============================
// Edit Confirmation
// ==============================

const editForm = document.getElementById('brand-edit-form');

if (editForm) {
    editForm.addEventListener('submit', function (event) {
        event.preventDefault();

        Swal.fire({
            title: 'ویرایش برند',
            text: 'آیا از ذخیره تغییرات این برند اطمینان دارید؟',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'بله، ذخیره شود',
            cancelButtonText: 'انصراف',
            confirmButtonColor: ' rgb(49, 95, 67) ',
            cancelButtonColor: '#A0A99D',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                HTMLFormElement.prototype.submit.call(editForm);
            }
        });
    });
}

    // ==============================
    // Delete Confirmation
    // ==============================

    document.addEventListener('submit', function (event) {

        const form = event.target.closest('.brand-delete-form');

        if (!form) return;

        event.preventDefault();

        Swal.fire({
            title: 'حذف برند',
            text: 'آیا از حذف این برند اطمینان دارید؟',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'بله، حذف شود',
            cancelButtonText: 'انصراف',
            confirmButtonColor: ' rgb(49, 95, 67) ',
            cancelButtonColor: '#A0A99D',
            reverseButtons: true
        }).then((result) => {

            if (result.isConfirmed) {
                HTMLFormElement.prototype.submit.call(form);
            }

        });

    });

});
