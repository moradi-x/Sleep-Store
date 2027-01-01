@extends('home.layouts.app')

@section('title', 'فراموشی رمز عبور | هرمس')

@section('content')

    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/home/auth.css') }}">
    @endpush

    <div class="auth-page" dir="rtl">
        <div class="auth-card">

            <a href="{{ route('login') }}" class="auth-back-home">
                <i class="bi bi-arrow-right"></i>
                <span>بازگشت به صفحه ورود</span>
            </a>

            <h1>فراموشی رمز عبور</h1>
            {{-- <p>شماره موبایلت را وارد کن تا کد تأیید دریافت کنی.</p> --}}

            {{-- مرحله اول: درخواست کد --}}
            <form method="POST" action="{{ route('password.requestOtp') }}" id="forgot-password-request-form">
                @csrf

                <label for="phone">شماره موبایل</label>

                <input type="tel" id="phone" name="phone" placeholder="09123456789" inputmode="numeric"
                    autocomplete="tel" maxlength="11" dir="ltr">

                <small class="field-error" data-error-for="phone"></small>

                <button type="submit">دریافت کد تأیید</button>
            </form>

            {{-- مرحله دوم: تأیید کد و تغییر رمز --}}
            <form method="POST" action="{{ route('password.reset') }}" id="forgot-password-reset-form" hidden>
                @csrf

                <input type="hidden" name="phone" id="reset-phone">

                <label for="code">کد تأیید</label>

                <input type="text" id="code" name="code" inputmode="numeric" maxlength="6"
                    placeholder="کد ۶ رقمی" dir="ltr">

                <small class="field-error" data-error-for="code"></small>


                <div id="otp-timer"
                    style="margin-top: 12px; text-align: center; font-size: 12px; color: var(--auth-muted);">
                    زمان باقی‌مانده: 02:00
                </div>

                <button type="button" id="resend-otp-button" disabled>
                    ارسال مجدد کد
                </button>


                <label for="password">رمز عبور جدید</label>

                <input type="password" id="password" name="password" autocomplete="new-password"
                    placeholder="حداقل ۸ کاراکتر">

                <small class="field-error" data-error-for="password"></small>

                <label for="password_confirmation">تکرار رمز عبور جدید</label>

                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                    placeholder="تکرار رمز عبور">

                <small class="field-error" data-error-for="password_confirmation"></small>

                <button type="submit">تغییر رمز عبور</button>
            </form>

        </div>
    </div>
    <script>
    window.loginUrl = @json(route('login'));
</script>

    @push('scripts')
        <script src="{{ asset('assets/js/home/auth.js') }}"></script>
    @endpush

@endsection
