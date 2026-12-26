document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.auth-card form').forEach(function (form) {
        form.addEventListener('submit', function () {
            const button = form.querySelector('button[type="submit"], button:not([type])');

            if (button) {
                button.disabled = true;
                button.style.opacity = '0.7';
                button.style.cursor = 'wait';
                button.textContent = 'لطفاً صبر کنید...';
            }
        });
    });
});