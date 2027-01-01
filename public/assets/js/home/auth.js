
document.addEventListener('DOMContentLoaded', function () {

    // تبدیل ارقام فارسی و عربی به انگلیسی
    function convertToEnglishNumbers(value) {
        return value
            .replace(/[۰-۹]/g, function (digit) {
                return '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit);
            })
            .replace(/[٠-٩]/g, function (digit) {
                return '٠١٢٣٤٥٦٧٨٩'.indexOf(digit);
            });
    }

    // فقط ورود عدد در فیلدهای شماره موبایل
    document.querySelectorAll('input[name="phone"]').forEach(function (input) {
        input.addEventListener('input', function () {
            let value = convertToEnglishNumbers(this.value);
            this.value = value.replace(/[^0-9]/g, '').slice(0, 11);
        });
    });

    // تبدیل ارقام کد تأیید به انگلیسی
    document.querySelectorAll('input[name="code"]').forEach(function (input) {
        input.addEventListener('input', function () {
            let value = convertToEnglishNumbers(this.value);
            this.value = value.replace(/[^0-9]/g, '').slice(0, 6);
        });
    });

    // نمایش پیام با SweetAlert2
    function showMessage(icon, message) {
        if (typeof Swal !== 'undefined') {
            return Swal.fire({
                icon: icon,
                text: message,
                confirmButtonText: 'متوجه شدم'
            });
        }

        alert(message);
        return Promise.resolve();
    }

    // پاک کردن خطاهای قبلی فرم
    function clearFieldErrors(form) {
        form.querySelectorAll('.field-error').forEach(function (element) {
            element.textContent = '';
        });

        form.querySelectorAll('input').forEach(function (input) {
            input.classList.remove('is-invalid');
        });
    }

    // نمایش خطاهای اعتبارسنجی زیر فیلدها
    function showFieldErrors(form, errors) {
        Object.keys(errors).forEach(function (field) {
            const errorElement = form.querySelector(
                `[data-error-for="${field}"]`
            );

            const input = form.querySelector(`[name="${field}"]`);

            if (errorElement && errors[field]?.length) {
                errorElement.textContent = errors[field][0];
            }

            if (input) {
                input.classList.add('is-invalid');
            }
        });
    }

    // با تغییر مقدار فیلد، خطای همان فیلد پاک شود
    document.querySelectorAll('.auth-card input').forEach(function (input) {
        input.addEventListener('input', function () {
            this.classList.remove('is-invalid');

            const errorElement = this.form?.querySelector(
                `[data-error-for="${this.name}"]`
            );

            if (errorElement) {
                errorElement.textContent = '';
            }
        });
    });

    // ارسال فرم با AJAX
    async function sendForm(form) {
        clearFieldErrors(form);

        const button = form.querySelector(
            'button[type="submit"], button:not([type])'
        );

        const originalText = button ? button.textContent : '';

        if (button) {
            button.disabled = true;
            button.textContent = 'لطفاً صبر کنید...';
            button.style.opacity = '0.7';
            button.style.cursor = 'wait';
        }

        try {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.content;

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken || ''
                },
                body: new FormData(form)
            });

            let data;

            try {
                data = await response.json();
            } catch {
                throw new Error('پاسخ سرور قابل پردازش نیست. دوباره تلاش کنید.');
            }

            if (!response.ok) {
                const error = new Error(
                    data.message || 'درخواست شما انجام نشد.'
                );

                error.errors = data.errors || null;
                error.type = data.error || null;
                error.retryAfter = data.retry_after || 0;

                throw error;
            }

            return data;

        } finally {
            if (button) {
                button.disabled = false;
                button.textContent = originalText;
                button.style.opacity = '';
                button.style.cursor = '';
            }
        }
    }

    // ==========================================
    // فراموشی رمز عبور
    // ==========================================


    const requestForm = document.getElementById('forgot-password-request-form');
    const resetForm = document.getElementById('forgot-password-reset-form');

    const resendButton = document.getElementById('resend-otp-button');
    const timerElement = document.getElementById('otp-timer');

    let otpTimerInterval = null;


    function lockResendButton() {

        clearInterval(otpTimerInterval);

        if (resendButton) {
            resendButton.disabled = true;
        }

        if (timerElement) {
            timerElement.textContent =
                'به دلیل درخواست بیش از حد، لطفاً یک ساعت دیگر تلاش کنید.';

            timerElement.style.color = 'red';
        }
    }

    let remainingSeconds = 120;
    // اجرای تایمر دو دقیقه‌ای
    function startOtpTimer(duration = 120) {
        clearInterval(otpTimerInterval);

        remainingSeconds = Number(duration) || 120;

        if (resendButton) {
            resendButton.disabled = true;
        }

        function updateTimer() {
            const minutes = Math.floor(remainingSeconds / 60);
            const seconds = remainingSeconds % 60;

            if (timerElement) {
                timerElement.textContent =
                    'زمان باقی‌مانده: ' +
                    String(minutes).padStart(2, '0') + ':' +
                    String(seconds).padStart(2, '0');
            }
        }

        updateTimer();

        otpTimerInterval = setInterval(function () {
            remainingSeconds--;

            updateTimer();

            if (remainingSeconds <= 0) {
                clearInterval(otpTimerInterval);

                if (timerElement) {
                    timerElement.textContent =
                        'اکنون می‌توانید کد را مجدداً درخواست کنید.';
                }

                if (resendButton) {
                    resendButton.disabled = false;
                }
            }
        }, 1000);
    }

    // به‌روزرسانی نمایش تایمر
    function updateOtpTimer() {
        const minutes = Math.floor(remainingSeconds / 60);
        const seconds = remainingSeconds % 60;

        timerElement.textContent =
            'زمان باقی‌مانده: ' +
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');
    }

    if (requestForm && resetForm) {

        // مرحله اول: درخواست کد
        requestForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            try {
                const data = await sendForm(requestForm);

                document.getElementById('reset-phone').value =
                    requestForm.querySelector('input[name="phone"]').value;

                requestForm.hidden = true;
                resetForm.hidden = false;

                // startOtpTimer();
                startOtpTimer(data.expires_in);

                await showMessage(
                    'success',
                    data.message || 'کد تأیید با موفقیت درخواست شد.'
                );

                document.getElementById('code').focus();

            } catch (error) {
                if (error.errors) {
                    showFieldErrors(requestForm, error.errors);
                } else {
                    showMessage('error', error.message);
                }
            }
        });

        // ارسال مجدد کد
        if (resendButton) {
            resendButton.addEventListener('click', async function () {

                try {
                    const data = await sendForm(requestForm);

                    // startOtpTimer();
                    startOtpTimer(data.expires_in);

                    await showMessage(
                        'success',
                        data.message || 'کد تأیید مجدداً درخواست شد.'
                    );

                } catch (error) {

                    if (error.type === 'hourly_limit') {

                        lockResendButton();
                        return;
                    }

                    if (error.errors) {
                        showFieldErrors(requestForm, error.errors);
                    } else {
                        showMessage('error', error.message);
                    }
                }
            });
        }

        // مرحله دوم: تأیید کد و تغییر رمز
        resetForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            try {
                const data = await sendForm(resetForm);

                clearInterval(otpTimerInterval);

                await showMessage(
                    'success',
                    data.message || 'رمز عبور با موفقیت تغییر کرد.'
                );

                if (window.loginUrl) {
                    window.location.href = window.loginUrl;
                }

            } catch (error) {
                if (error.errors) {
                    showFieldErrors(resetForm, error.errors);
                } else {
                    showMessage('error', error.message);
                }
            }
        });
    }

    // ==========================================
    // ثبت‌نام مشتری
    // ==========================================

    const registerRequestForm = document.getElementById('register-request-form');
    const registerVerifyForm = document.getElementById('register-verify-form');

    const registerResendButton = document.getElementById('register-resend-button');
    const registerTimer = document.getElementById('register-otp-timer');

    let registerInterval = null;

    function startRegisterTimer(duration = 120) {
        clearInterval(registerInterval);

        let seconds = Number(duration) || 120;

        registerResendButton.disabled = true;
        registerTimer.style.color = '';

        function updateTimer() {
            const minutes = Math.floor(seconds / 60);
            const remaining = seconds % 60;

            registerTimer.textContent =
                'زمان باقی‌مانده: ' +
                String(minutes).padStart(2, '0') + ':' +
                String(remaining).padStart(2, '0');
        }

        updateTimer();

        registerInterval = setInterval(function () {
            seconds--;

            updateTimer();

            if (seconds <= 0) {
                clearInterval(registerInterval);

                registerResendButton.disabled = false;

                registerTimer.textContent =
                    'اکنون می‌توانید کد را مجدداً درخواست کنید.';
            }
        }, 1000);
    }

    function lockRegisterResend() {
        clearInterval(registerInterval);

        registerResendButton.disabled = true;

        registerTimer.textContent =
            'به دلیل درخواست بیش از حد، لطفاً بعداً دوباره تلاش کنید.';

        registerTimer.style.color = 'red';
    }

    if (registerRequestForm && registerVerifyForm) {

        // مرحله اول: درخواست کد
        registerRequestForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            try {
                const data = await sendForm(registerRequestForm);

                document.getElementById('register-phone').value =
                    registerRequestForm.querySelector('[name="phone"]').value;

                registerRequestForm.hidden = true;
                registerVerifyForm.hidden = false;

                // startRegisterTimer();
                startRegisterTimer(data.expires_in);

                await showMessage('success', data.message);

                document.getElementById('register-code').focus();

            } catch (error) {

                if (error.type === 'hourly_limit') {
                    await showMessage('error', error.message);
                } else if (error.errors) {
                    showFieldErrors(registerRequestForm, error.errors);
                } else {
                    showMessage('error', error.message);
                }
            }
        });

        // ارسال مجدد کد
        registerResendButton.addEventListener('click', async function () {
            registerResendButton.disabled = true;

            try {
                const data = await sendForm(registerRequestForm);

                // startRegisterTimer();
                startRegisterTimer(data.expires_in);

                await showMessage('success', data.message);

            } catch (error) {

                if (error.type === 'hourly_limit') {
                    lockRegisterResend();
                    return;
                }

                registerResendButton.disabled = false;

                showMessage('error', error.message);
            }
        });

        // مرحله دوم: تأیید کد و ساخت حساب
        registerVerifyForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            try {
                const data = await sendForm(registerVerifyForm);

                clearInterval(registerInterval);

                await showMessage('success', data.message);

                window.location.href = '/';

            } catch (error) {

                if (error.errors) {
                    showFieldErrors(registerVerifyForm, error.errors);
                } else {
                    showMessage('error', error.message);
                }
            }
        });
    }

});
