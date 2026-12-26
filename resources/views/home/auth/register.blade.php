
@extends('home.layouts.app')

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
            <p>برای ثبت‌نام، شماره موبایلت را وارد کن.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.requestOtp') }}">
                @csrf

                <label for="phone">شماره موبایل</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="09123456789"
                    required
                    dir="ltr"
                >

                <button type="submit">دریافت کد تأیید</button>
            </form>

            <p>
                قبلاً ثبت‌نام کرده‌ای؟
                <a href="{{ route('login') }}">وارد شو</a>
            </p>

        </div>
    </div>

    <script src="{{ asset('assets/js/home/auth.js') }}"></script>

@endsection
