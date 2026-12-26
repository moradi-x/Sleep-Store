@extends('home.layouts.app')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/home/account/layout.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/home/account/dashboard.css') }}">
    @endpush

    <div class="account-page" dir="rtl">

        <div class="account-container">

            {{-- Desktop Sidebar --}}
            <aside class="account-sidebar">

                <div class="account-user">
                    <div class="account-user__avatar">
                        <i class="bi bi-person"></i>
                    </div>

                    <div class="account-user__info">
                        <strong>
                            {{ auth()->user()->first_name ?: 'کاربر عزیز' }}
                            {{ auth()->user()->last_name }}
                        </strong>
                        <span>{{ auth()->user()->phone }}</span>
                    </div>
                </div>



                <nav class="account-menu">

                    <a href="{{ url('/account') }}" class="{{ request()->is('account') ? 'active' : '' }}">
                        <i class="bi bi-grid"></i>
                        <span>داشبورد</span>
                    </a>

                    <a href="{{ url('/account/profile') }}" class="{{ request()->is('account/profile') ? 'active' : '' }}">
                        <i class="bi bi-person"></i>
                        <span>اطلاعات حساب کاربری</span>
                    </a>

                    <a href="{{ url('/account/address') }}" class="{{ request()->is('account/address') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt"></i>
                        <span>نشانی من</span>
                    </a>

                    <a href="{{ url('/cart') }}" class="{{ request()->is('cart') ? 'active' : '' }}">
                        <i class="bi bi-cart3"></i>
                        <span>سبد خرید</span>
                    </a>

                    <a href="{{ url('/account/orders') }}" class="{{ request()->is('account/orders*') ? 'active' : '' }}">
                        <i class="bi bi-bag"></i>
                        <span>سفارش‌های من</span>
                    </a>

                    <a href="{{ url('/') }}" class="back-to-shop">
                        <i class="bi bi-house"></i>
                        <span>بازگشت به فروشگاه</span>
                    </a>

                    <form action="{{ route('account.logout') }}" method="POST" class="account-logout-form">
                        @csrf

                        <button type="submit" class="logout-btn">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>خروج از حساب</span>
                        </button>
                    </form>

                </nav>

            </aside>

            {{-- Main Content --}}
            <main class="account-main">

                {{-- Mobile Account Menu --}}
                <nav class="account-mobile-menu" aria-label="منوی حساب کاربری">

                    <a href="{{ url('/account') }}" class="{{ request()->is('account') ? 'active' : '' }}">
                        <i class="bi bi-grid"></i>
                        <span>داشبورد</span>
                    </a>

                    <a href="{{ url('/account/profile') }}"
                        class="{{ request()->is('account/profile') ? 'active' : '' }}">
                        <i class="bi bi-person"></i>
                        <span>اطلاعات حساب</span>
                    </a>

                    <a href="{{ url('/account/address') }}"
                        class="{{ request()->is('account/address') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt"></i>
                        <span>نشانی من</span>
                    </a>

                    <a href="{{ url('/account/orders') }}" class="{{ request()->is('account/orders*') ? 'active' : '' }}">
                        <i class="bi bi-bag"></i>
                        <span>سفارش‌ها</span>
                    </a>

                    <a href="{{ url('/cart') }}" class="{{ request()->is('cart') ? 'active' : '' }}">
                        <i class="bi bi-cart3"></i>
                        <span>سبد خرید</span>
                    </a>

                    <form action="{{ route('account.logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="logout-btn">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>خروج از حساب</span>
                        </button>
                    </form>

                </nav>

                @yield('account-content')

            </main>

        </div>

    </div>
@endsection
