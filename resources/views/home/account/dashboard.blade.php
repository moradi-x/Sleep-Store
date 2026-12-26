
@extends('home.account.layouts.app')

@section('account-content')

<div class="account-dashboard">

    {{-- Welcome --}}
    <div class="account-welcome">
        <div>
            <span>پنل کاربری هرمس</span>
            <h1>
                سلام،
                {{ auth()->user()->first_name ?: 'کاربر عزیز' }}
                عزیز!
            </h1>
            <p>به حساب کاربری خودت خوش آمدی.</p>
        </div>

        <div class="account-welcome__icon">
            <i class="bi bi-stars"></i>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="account-summary">

        <div class="account-summary__card">
            <div class="account-summary__icon">
                <i class="bi bi-bag-check"></i>
            </div>
            <div>
                <span>تعداد سفارش‌ها</span>
                <strong>۰</strong>
            </div>
        </div>

        <div class="account-summary__card">
            <div class="account-summary__icon">
                <i class="bi bi-truck"></i>
            </div>
            <div>
                <span>سفارش‌های در جریان</span>
                <strong>۰</strong>
            </div>
        </div>

        <div class="account-summary__card">
            <div class="account-summary__icon">
                <i class="bi bi-geo-alt"></i>
            </div>
            <div>
                <span>وضعیت نشانی</span>
                <strong>
                    {{ auth()->user()->address ? 'ثبت شده' : 'ثبت نشده' }}
                </strong>
            </div>
        </div>

    </div>

    {{-- Quick Access --}}
    <div class="account-section">

        <div class="account-section__heading">
            <h2>دسترسی سریع</h2>
            <p>بخش مورد نظرت را انتخاب کن.</p>
        </div>

        <div class="account-shortcuts">

            <a href="{{ url('/account/profile') }}" class="account-shortcut">
                <i class="bi bi-person-vcard"></i>
                <strong>اطلاعات حساب کاربری</strong>
                <span>مشاهده و ویرایش اطلاعات</span>
                <i class="bi bi-arrow-left"></i>
            </a>

            <a href="{{ url('/account/address') }}" class="account-shortcut">
                <i class="bi bi-geo-alt"></i>
                <strong>نشانی من</strong>
                <span>مدیریت نشانی تحویل سفارش</span>
                <i class="bi bi-arrow-left"></i>
            </a>

            <a href="{{ url('/account/orders') }}" class="account-shortcut">
                <i class="bi bi-bag"></i>
                <strong>سفارش‌های من</strong>
                <span>مشاهده و پیگیری سفارش‌ها</span>
                <i class="bi bi-arrow-left"></i>
            </a>

        </div>

    </div>

    {{-- Latest Orders --}}
    <div class="account-section account-latest-orders">

        <div class="account-section__heading">
            <h2>آخرین سفارش‌ها</h2>
            <a href="{{ url('/account/orders') }}">مشاهده همه</a>
        </div>

        <div class="account-empty">
            <i class="bi bi-bag-x"></i>
            <strong>هنوز سفارشی ثبت نکرده‌ای</strong>
            <p>بعد از ثبت اولین سفارش، اطلاعات آن را اینجا مشاهده می‌کنی.</p>
            <a href="{{ url('/products') }}">مشاهده محصولات</a>
        </div>

    </div>

</div>

@endsection
