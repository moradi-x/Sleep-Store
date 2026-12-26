@extends('home.account.layouts.app')

@section('account-content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/home/account/address.css') }}">
    @endpush

    <div class="account-address" dir="rtl">

        <div class="address-heading">
            <div>
                {{-- <span class="address-eyebrow">حساب کاربری هرمس</span> --}}
                <h1>نشانی من</h1>
                <p>نشانی محل دریافت سفارش‌های خود را مدیریت کنید.</p>
            </div>

            <div class="address-heading__icon">
                <i class="bi bi-geo-alt"></i>
            </div>
        </div>

        @if (session('success'))
            <div class="address-alert address-alert--success">
                <i class="bi bi-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="address-alert address-alert--error">
                <i class="bi bi-exclamation-circle"></i>
                لطفاً اطلاعات واردشده را بررسی کنید.
            </div>
        @endif

        @if ($address && !old('edit_address'))
            {{-- نمایش نشانی ثبت‌شده --}}

            <section class="address-card">

                <div class="address-card__header">
                    <div class="address-card__title">
                        <span class="address-card__icon">
                            <i class="bi bi-house-door"></i>
                        </span>
                        <div>
                            <h2>نشانی محل دریافت سفارش</h2>
                            <span>نشانی ثبت‌شده شما</span>
                        </div>
                    </div>

                    <span class="address-status">
                        <i class="bi bi-check-circle-fill"></i>
                        ثبت‌شده
                    </span>
                </div>

                <div class="address-details">

                    <div class="address-detail">
                        <span>نام گیرنده</span>
                        <strong>{{ $address->recipient_name }}</strong>
                    </div>

                    <div class="address-detail">
                        <span>شماره موبایل</span>
                        <strong dir="ltr">{{ $address->recipient_phone }}</strong>
                    </div>

                    <div class="address-detail">
                        <span>استان</span>
                        <strong>{{ $address->province }}</strong>
                    </div>

                    <div class="address-detail">
                        <span>شهر</span>
                        <strong>{{ $address->city }}</strong>
                    </div>

                    <div class="address-detail">
                        <span>کد پستی</span>
                        <strong dir="ltr">{{ $address->postal_code }}</strong>
                    </div>

                    <div class="address-detail">
                        <span>پلاک</span>
                        <strong>{{ $address->plaque ?: '—' }}</strong>
                    </div>

                    <div class="address-detail">
                        <span>واحد</span>
                        <strong>{{ $address->unit ?: '—' }}</strong>
                    </div>

                    <div class="address-detail address-detail--full">
                        <span>آدرس کامل</span>
                        <strong>{{ $address->address }}</strong>
                    </div>

                </div>

                <div class="address-card__footer">

                    <button type="button" class="address-edit-btn"
                        onclick="document.getElementById('address-form-section').scrollIntoView({behavior:'smooth'}); document.getElementById('address-form-section').classList.add('address-form--visible');">
                        <i class="bi bi-pencil-square"></i>
                        ویرایش نشانی
                    </button>

                    <form action="{{ route('account.address.destroy') }}" method="POST" class="address-delete-form">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="address-delete-btn">
                            <i class="fa fa-trash"></i>
                            حذف نشانی
                        </button>
                    </form>

                </div>
            </section>
        @else
            <section class="address-empty">
                <div class="address-empty__icon">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <h2>هنوز نشانی ثبت نکرده‌اید</h2>
                <p>برای دریافت سفارش‌ها، ابتدا نشانی خود را ثبت کنید.</p>
            </section>
        @endif

        {{-- فرم افزودن یا ویرایش نشانی --}}

        <section class="address-form-card {{ !$address || old('edit_address') ? 'address-form--visible' : '' }}"
            id="address-form-section">

            <div class="address-form-heading">
                <div class="address-form-heading__icon">
                    <i class="bi bi-{{ $address ? 'pencil-square' : 'plus-circle' }}"></i>
                </div>

                <div>
                    <h2>{{ $address ? 'ویرایش نشانی' : 'افزودن نشانی جدید' }}</h2>
                    <p>اطلاعات محل دریافت سفارش خود را وارد کنید.</p>
                </div>
            </div>

            <form action="{{ route('account.address.store') }}" method="POST">
                @csrf

                <input type="hidden" name="edit_address" value="1">

                <div class="address-form-grid">

                    <div class="address-field">
                        <label for="recipient_name">نام و نام خانوادگی گیرنده <span>*</span></label>
                        <input type="text" id="recipient_name" name="recipient_name"
                            value="{{ old('recipient_name', $address->recipient_name ?? auth()->user()->first_name . ' ' . auth()->user()->last_name) }}"
                            placeholder="نام گیرنده" required>
                        @error('recipient_name')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="address-field">
                        <label for="recipient_phone">شماره موبایل گیرنده <span>*</span></label>
                        <input type="tel" id="recipient_phone" name="recipient_phone"
                            value="{{ old('recipient_phone', $address->recipient_phone ?? auth()->user()->phone) }}"
                            placeholder="09xxxxxxxxx" dir="ltr" required>
                        @error('recipient_phone')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="address-field">
                        <label for="province">استان <span>*</span></label>
                        <select id="province" name="province" required>
                            <option value="">انتخاب استان</option>
                        </select>
                        @error('province')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="address-field">
                        <label for="city">شهر <span>*</span></label>
                        <select id="city" name="city" required disabled>
                            <option value="">ابتدا استان را انتخاب کنید</option>
                        </select>
                        @error('city')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="address-field">
                        <label for="postal_code">کد پستی <span>*</span></label>
                        <input type="text" id="postal_code" name="postal_code"
                            value="{{ old('postal_code', $address->postal_code ?? '') }}" placeholder="کد پستی ۱۰ رقمی"
                            dir="ltr" required>
                        @error('postal_code')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="address-field">
                        <label for="plaque">پلاک</label>
                        <input type="text" id="plaque" name="plaque"
                            value="{{ old('plaque', $address->plaque ?? '') }}" placeholder="شماره پلاک">
                        @error('plaque')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="address-field">
                        <label for="unit">واحد</label>
                        <input type="text" id="unit" name="unit"
                            value="{{ old('unit', $address->unit ?? '') }}" placeholder="شماره واحد">
                        @error('unit')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="address-field address-field--full">
                        <label for="address">آدرس کامل <span>*</span></label>
                        <textarea id="address" name="address" rows="3" placeholder="خیابان، کوچه، بن‌بست و سایر جزئیات نشانی..."
                            required>{{ old('address', $address->address ?? '') }}</textarea>
                        @error('address')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="address-form-footer">
                    <button type="submit" class="address-submit-btn">
                        <i class="bi bi-check2"></i>
                        {{ $address ? 'ذخیره تغییرات' : 'ثبت نشانی' }}
                    </button>
                </div>

            </form>
        </section>

    </div>


    <div id="address-old-values" data-province="{{ old('province', $address->province ?? '') }}"
        data-city="{{ old('city', $address->city ?? '') }}" hidden>
    </div>
    @push('scripts')
        <script src="{{ asset('assets/js/home/address.js') }}" defer></script>
    @endpush
@endsection
