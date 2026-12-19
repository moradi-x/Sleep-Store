
@extends('admin.layouts.app')

@section('title', 'ثبت فاکتور جدید')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/store-sales/create.css') }}">
@endpush

@section('content')

<div class="container-fluid store-sale-create-page" dir="rtl">

    {{-- سربرگ --}}
    <div class="store-sale-create-header">
        <div>
            <h4>ثبت فاکتور جدید</h4>
            <p>محصولات موردنظر را انتخاب و فاکتور فروش را ثبت کنید.</p>
        </div>

        <a href="{{ route('admin.store-sales.index') }}" class="store-sale-back-btn">
            <i class="bi bi-arrow-right"></i>
            بازگشت به فاکتورها
        </a>
    </div>

    {{-- خطاهای اعتبارسنجی --}}
    @if ($errors->any())
        <div class="alert alert-danger store-sale-errors">
            <i class="bi bi-exclamation-circle-fill ms-2"></i>
            <div>
                <strong>ثبت فاکتور با خطا مواجه شد:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

   <form
    action="{{ route('admin.store-sales.store') }}"
    method="POST"
    id="store-sale-form"
    data-search-url="{{ route('admin.store-sales.search-products') }}"
>
        @csrf

        <div class="store-sale-create-layout">

            {{-- بخش انتخاب محصولات --}}
            <div class="store-sale-products-section">

                <div class="store-sale-section-card">

                    <div class="store-sale-section-heading">
                        <div>
                            <i class="bi bi-search"></i>
                            <h5>انتخاب محصولات</h5>
                        </div>
                        <span>نام یا کد محصول را جستجو کنید</span>
                    </div>

                    <div class="store-sale-search-wrapper">
                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            id="store-sale-product-search"
                            placeholder="نام یا کد محصول..."
                            autocomplete="off"
                        >

                        <div
                            id="store-sale-search-results"
                            class="store-sale-search-results"
                        ></div>
                    </div>

                    <div class="store-sale-search-hint">
                        <i class="bi bi-info-circle"></i>
                        فقط محصولات فعال دارای موجودی نمایش داده می‌شوند.
                    </div>

                </div>

                {{-- سبد محصولات --}}
                <div class="store-sale-section-card store-sale-cart-card">

                    <div class="store-sale-section-heading">
                        <div>
                            <i class="bi bi-cart3"></i>
                            <h5>اقلام فاکتور</h5>
                        </div>

                        <span id="store-sale-items-count">۰ محصول</span>
                    </div>

                    <div class="store-sale-cart-wrapper">

                        <div class="store-sale-cart-empty" id="store-sale-cart-empty">
                            <i class="bi bi-cart-x"></i>
                            <strong>هنوز محصولی اضافه نشده است</strong>
                            <span>برای شروع، محصول موردنظر را جستجو و انتخاب کنید.</span>
                        </div>

                        <div class="store-sale-cart-items" id="store-sale-cart-items">
                            {{-- محصولات با JavaScript اضافه می‌شوند --}}
                        </div>

                    </div>

                </div>

            </div>

            {{-- خلاصه فاکتور --}}
            <div class="store-sale-summary-section">

                <div class="store-sale-section-card store-sale-summary-card">

                    <div class="store-sale-section-heading">
                        <div>
                            <i class="bi bi-calculator"></i>
                            <h5>خلاصه فاکتور</h5>
                        </div>
                    </div>

                    <div class="store-sale-summary-content">

                        <div class="store-sale-summary-row">
                            <span>تعداد اقلام</span>
                            <strong id="store-sale-summary-count">۰</strong>
                        </div>

                        <div class="store-sale-summary-row">
                            <span>جمع مبلغ محصولات</span>
                            <strong>
                                <span id="store-sale-subtotal">۰</span>
                                <small>تومان</small>
                            </strong>
                        </div>

                        <div class="store-sale-discount-field">
                            <label for="store-sale-discount">تخفیف کل فاکتور</label>

                            <div>
                                <input
                                    type="number"
                                    id="store-sale-discount"
                                    name="discount_amount"
                                    min="0"
                                    step="1"
                                    value="{{ old('discount_amount', 0) }}"
                                >
                                <span>تومان</span>
                            </div>
                        </div>

                        <div class="store-sale-summary-final">
                            <span>مبلغ نهایی قابل پرداخت</span>

                            <strong>
                                <span id="store-sale-final-amount">۰</span>
                                <small>تومان</small>
                            </strong>
                        </div>

                        <div class="store-sale-summary-note">
                            <i class="bi bi-info-circle"></i>
                            موجودی محصولات پس از ثبت موفق فاکتور به‌صورت خودکار کاهش می‌یابد.
                        </div>

                        <button
                            type="submit"
                            id="store-sale-submit"
                            class="store-sale-submit-btn"
                            disabled
                        >
                            <i class="bi bi-check-circle"></i>
                            ثبت نهایی فاکتور
                        </button>

                        <a
                            href="{{ route('admin.store-sales.index') }}"
                            class="store-sale-cancel-btn"
                        >
                            انصراف
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/store-sales/create.js') }}"></script>
@endpush
