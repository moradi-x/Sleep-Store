
document.addEventListener('DOMContentLoaded', function () {
    const cancelForm = document.querySelector('.store-sale-cancel-form');

    if (!cancelForm) {
        return;
    }

    cancelForm.addEventListener('submit', function (event) {
        event.preventDefault();

        // جلوگیری از ارسال دوباره فرم
        if (cancelForm.dataset.submitting === 'true') {
            return;
        }

        // اگر SweetAlert2 بارگذاری نشده بود
        if (typeof Swal === 'undefined') {
            const confirmed = window.confirm(
                'آیا مطمئن هستید که می‌خواهید این فاکتور را لغو کنید؟ موجودی محصولات به انبار برمی‌گردد.'
            );

            if (confirmed) {
                cancelForm.dataset.submitting = 'true';
                cancelForm.submit();
            }

            return;
        }

        Swal.fire({
            title: 'لغو فاکتور؟',
            text: 'با لغو این فاکتور، موجودی تمام محصولات فروخته‌شده به انبار برمی‌گردد.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'بله، لغو شود',
            cancelButtonText: 'انصراف',
            confirmButtonColor: '#c14d45',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            focusCancel: true,
            customClass: {
                popup: 'store-sale-swal-popup'
            }
        }).then(function (result) {
            if (result.isConfirmed) {
                cancelForm.dataset.submitting = 'true';

                const submitButton = cancelForm.querySelector('button[type="submit"]');

                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm ms-1"></span> در حال لغو...';
                }

                cancelForm.submit();
            }
        });
    });
});
