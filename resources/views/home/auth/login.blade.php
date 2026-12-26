@extends('home.layouts.app')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/home/auth.css') }}">
    @endpush <div class="auth-page" dir="rtl">
        <div class="auth-card">
             <a href="{{ url('/') }}" class="auth-back-home">
        <i class="bi bi-arrow-right"></i>
        <span>بازگشت به صفحه اصلی</span>
    </a>
            <h1>ورود به حساب کاربری</h1>
            <p>برای ورود به حساب خود شماره موبایلت را وارد کن.</p>

            <form method="POST" action="{{ route('login.password') }}">
                @csrf

                <label for="phone">شماره موبایل</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="09123456789"
                    required>

                <label for="password">رمز عبور</label>
                <input type="password" id="password" name="password" placeholder="رمز عبور" required>

                <button type="submit">ورود</button>
            </form>

            <a href="{{ route('register') }}">هنوز حساب کاربری نداری؟ ثبت‌نام کن</a>
        </div>
    </div>
    <script src="{{ asset('assets/js/home/auth.js') }}"></script>
@endsection
