
document.addEventListener('DOMContentLoaded', function () {

    // هماهنگ‌سازی انتخابگر رنگ و کد HEX
    const colorPicker = document.getElementById('color-picker');
    const hexInput = document.getElementById('hex_code');

    if (colorPicker && hexInput) {

        colorPicker.addEventListener('input', function () {
            hexInput.value = colorPicker.value.toUpperCase();
        });

        hexInput.addEventListener('input', function () {
            const value = hexInput.value.trim();

            if (/^#[0-9A-Fa-f]{6}$/.test(value)) {
                colorPicker.value = value;
            }
        });

        hexInput.addEventListener('blur', function () {
            const value = hexInput.value.trim();

            if (/^#[0-9A-Fa-f]{6}$/.test(value)) {
                hexInput.value = value.toUpperCase();
            }
        });
    }

    // تأیید حذف رنگ
    document.querySelectorAll('.color-delete-form').forEach(function (form) {

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const colorName = form.dataset.colorName || 'این رنگ';

            if (typeof Swal === 'undefined') {
                if (confirm(`آیا از حذف «${colorName}» مطمئن هستید؟`)) {
                    HTMLFormElement.prototype.submit.call(form);
                }
                return;
            }

            Swal.fire({
                title: 'حذف رنگ',
                text: `آیا از حذف رنگ «${colorName}» مطمئن هستید؟`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف شود',
                cancelButtonText: 'انصراف',
                reverseButtons: true,
                confirmButtonColor: '#C45D51',
                cancelButtonColor: ' rgb(49, 95, 67) '
            }).then(function (result) {
                if (result.isConfirmed) {
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        });

    });

});
