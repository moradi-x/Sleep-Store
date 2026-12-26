
@extends('home.account.layouts.app')

@section('account-content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/home/account/profile.css') }}">
@endpush

<div class="account-profile">

    <div class="profile-heading">
        <div>
            {{-- <span class="profile-eyebrow">حساب کاربری هرمس</span> --}}
            <h1>اطلاعات حساب کاربری</h1>
            <p>اطلاعات شخصی و امنیت حساب خود را مدیریت کنید.</p>
        </div>

        <div class="profile-heading__icon">
            <i class="bi bi-person-vcard"></i>
        </div>
    </div>

    @if (session('success'))
        <div class="profile-alert profile-alert--success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="profile-alert profile-alert--error">
            <i class="bi bi-exclamation-circle"></i>
            لطفاً خطاهای فرم را بررسی کنید.
        </div>
    @endif

    <section class="profile-card">

        <form action="{{ route('account.profile.update') }}" method="POST">
            @csrf
            @method('PATCH')

            {{-- اطلاعات شخصی --}}
            <div class="profile-section-heading">
                <i class="bi bi-person"></i>
                <div>
                    <h2>اطلاعات شخصی</h2>
                    <p>مشخصات اصلی حساب کاربری شما</p>
                </div>
            </div>

            <div class="profile-form-grid">

                <div class="profile-field">
                    <label for="first_name">نام</label>
                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        value="{{ old('first_name', $user->first_name) }}"
                        placeholder="نام"
                        required
                    >
                    @error('first_name')
                        <small class="profile-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="profile-field">
                    <label for="last_name">نام خانوادگی</label>
                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        value="{{ old('last_name', $user->last_name) }}"
                        placeholder="نام خانوادگی"
                        required
                    >
                    @error('last_name')
                        <small class="profile-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="profile-field">
                    <label for="phone">شماره موبایل</label>
                    <div class="profile-input-icon profile-phone-readonly">
                        <i class="bi bi-phone"></i>
                        <input
                            type="tel"
                            id="phone"
                            value="{{ $user->phone }}"
                            dir="ltr"
                            disabled
                        >
                        <span class="profile-phone-lock">
                            <i class="bi bi-lock-fill"></i>
                        </span>
                    </div>
                </div>

            </div>

            {{-- تغییر رمز عبور --}}
            <div class="profile-section-heading profile-section-heading--password">
                <i class="bi bi-shield-lock"></i>
                <div>
                    <h2>تغییر رمز عبور</h2>
                    <p>در صورت تمایل به تغییر رمز، هر سه فیلد زیر را تکمیل کنید.</p>
                </div>
            </div>

            <div class="profile-form-grid">

                <div class="profile-field">
                    <label for="current_password">رمز عبور فعلی</label>
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        placeholder="رمز فعلی"
                        autocomplete="current-password"
                    >
                    @error('current_password')
                        <small class="profile-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="profile-field">
                    <label for="password">رمز عبور جدید</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="حداقل ۸ کاراکتر"
                        autocomplete="new-password"
                    >
                    @error('password')
                        <small class="profile-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="profile-field">
                    <label for="password_confirmation">تکرار رمز جدید</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="تکرار رمز جدید"
                        autocomplete="new-password"
                    >
                </div>

            </div>

            <div class="profile-form-footer">
                <button type="submit" class="profile-submit">
                    <i class="bi bi-check2"></i>
                    ذخیره تغییرات
                </button>
            </div>

        </form>

    </section>

</div>

@endsection
