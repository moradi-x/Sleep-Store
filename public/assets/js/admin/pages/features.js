
document.addEventListener('DOMContentLoaded', function () {
    const deleteForms = document.querySelectorAll('.feature-delete-form');

    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            Swal.fire({
                title: 'حذف ویژگی',
                text: 'آیا از حذف این ویژگی اطمینان دارید؟ مقادیر و ارتباط‌های آن نیز حذف می‌شوند.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف شود',
                cancelButtonText: 'انصراف',
                confirmButtonColor: '#A0443D',
                cancelButtonColor: '#788276',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        });
    });

    const editForm = document.querySelector('#feature-edit-form');

if (editForm) {
    editForm.addEventListener('submit', function (event) {
        event.preventDefault();

        Swal.fire({
            title: 'تأیید ویرایش',
            text: 'آیا از ذخیره تغییرات این ویژگی اطمینان دارید؟',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'بله، ذخیره شود',
            cancelButtonText: 'انصراف',
            confirmButtonColor: ' rgb(49, 95, 67) ',
            cancelButtonColor: '#788276',
            reverseButtons: true
        }).then(function (result) {
            if (result.isConfirmed) {
                HTMLFormElement.prototype.submit.call(editForm);
            }
        });
    });
}
});
