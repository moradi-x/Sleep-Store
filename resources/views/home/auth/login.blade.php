@extends('home.layouts.app')

@section('title', 'ورود به حساب کاربری | هرمس')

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

            <h1>ورود به حساب کاربری</h1>
            <p>برای ورود به حساب خود شماره موبایل و رمز عبورت را وارد کن.</p>

            <form method="POST" action="{{ route('login.password') }}">
                @csrf

                <label for="phone">شماره موبایل</label>

                <input type="tel" id="phone" name="phone"
                    value="{{ old('phone') }}"
                    placeholder="09123456789"
                    inputmode="numeric"
                    autocomplete="tel"
                    maxlength="11" dir="ltr">

                @error('phone')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                <label for="password">رمز عبور</label>

                <input type="password" id="password" name="password"
                    placeholder="رمز عبور"
                    autocomplete="current-password">

                @error('password')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                <button type="submit">ورود به حساب کاربری</button>
            </form>

            <div class="auth-links">

                <a href="{{ route('password.request') }}">
                    رمز عبورت را فراموش کرده‌ای؟
                </a>

                <a href="{{ route('register') }}">
                    هنوز حساب کاربری نداری؟ ثبت‌نام کن
                </a>

            </div>

        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('assets/js/home/auth.js') }}"></script>
    @endpush

@endsection