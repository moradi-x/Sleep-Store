@extends('home.layouts.app')

@section('title', 'ثبت‌نام | هرمس')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/home/auth.css') }}">
    @endpush

    <div class="auth-page" dir="rtl">
        <div class="auth-card">

            <a href="{{ url('/') }}" class="auth-back-home">
                <i class="bi bi-arrow-right"></i>
                <span>بازگشت به صفحه اصلی</span>
            </a>

            <h1>ساخت حساب کاربری</h1>
            {{-- <p>برای ثبت‌نام، شماره موبایلت را وارد کن.</p> --}}

            {{-- مرحله اول: درخواست کد --}}
            <form id="register-request-form" method="POST" action="{{ route('register.requestOtp') }}">

                @csrf

                <label for="phone">شماره موبایل</label>

                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="09123456789"
                    inputmode="numeric" autocomplete="tel" maxlength="11" dir="ltr">

                <small class="field-error" data-error-for="phone"></small>

                <button type="submit">دریافت کد تأیید</button>
            </form>

            {{-- مرحله دوم: تأیید کد --}}
            <form id="register-verify-form" method="POST" action="{{ route('register.verifyOtp') }}" hidden>

                @csrf

                <input type="hidden" name="phone" id="register-phone">

                <label for="register-code">کد تأیید</label>

                <div class="otp-code-wrapper">

                    <input type="text" id="register-code" name="code" placeholder="کد ۶ رقمی" inputmode="numeric"
                        autocomplete="one-time-code" maxlength="6" dir="ltr">

                    <p id="register-otp-timer"></p>

                    <button type="button" id="register-resend-button" disabled>
                        ارسال مجدد کد
                    </button>

                </div>

                <small class="field-error" data-error-for="code"></small>
                <small class="field-error" data-error-for="phone"></small>

                <label for="register-password">رمز عبور</label>

                <input type="password" id="register-password" name="password" placeholder="حداقل ۸ کاراکتر"
                    autocomplete="new-password">

                <small class="field-error" data-error-for="password"></small>

                <label for="register-password-confirmation">تکرار رمز عبور</label>

                <input type="password" id="register-password-confirmation" name="password_confirmation"
                    placeholder="تکرار رمز عبور" autocomplete="new-password">

                <small class="field-error" data-error-for="password_confirmation"></small>


                <button type="submit">تأیید و ساخت حساب</button>

            

            </form>

            <p>
                قبلاً ثبت‌نام کرده‌ای؟
                <a href="{{ route('login') }}">وارد شو</a>
            </p>

        </div>
    </div>

    <script src="{{ asset('assets/js/home/auth.js') }}"></script>
@endsection
