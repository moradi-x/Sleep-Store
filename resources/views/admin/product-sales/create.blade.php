
@extends('admin.layouts.app')

@section('title', 'ایجاد حراج جدید')

@section('content')
<div class="product-sale-form-page">

    <div class="product-sale-form-header">
        <div>
            <h1>ایجاد حراج جدید</h1>
            <p>اطلاعات حراج و تخفیف موردنظر را وارد کنید.</p>
        </div>

        <a href="{{ route('admin.product-sales.index') }}" class="product-sale-back-btn">
            <i class="bi bi-arrow-right"></i>
            بازگشت به حراج‌ها
        </a>
    </div>

    @if($errors->any())
        <div class="product-sale-errors">
            <i class="bi bi-exclamation-circle"></i>
            <div>
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <form action="{{ route('admin.product-sales.store') }}" method="POST" id="productSaleForm">
        @csrf

        <div class="product-sale-form-card">

            <div class="product-sale-section-heading">
                <span class="product-sale-section-icon">
                    <i class="bi bi-box-seam"></i>
                </span>
                <div>
                    <h3>انتخاب محصول</h3>
                    <p>مشخص کنید حراج روی کدام محصول اعمال شود.</p>
                </div>
            </div>

            <div class="product-sale-field">
                <label>محدوده حراج <span>*</span></label>

                <div class="product-sale-scope-options">
                    <label class="product-sale-scope-option">
                        <input type="radio" name="sale_scope" value="product"
                            {{ old('sale_scope', 'product') === 'product' ? 'checked' : '' }}>
                        <span>
                            <i class="bi bi-box-seam"></i>
                            <strong>کل محصول</strong>
                            <small>تمام تنوع‌های محصول شامل حراج می‌شوند.</small>
                        </span>
                    </label>

                    <label class="product-sale-scope-option">
                        <input type="radio" name="sale_scope" value="variant"
                            {{ old('sale_scope') === 'variant' ? 'checked' : '' }}>
                        <span>
                            <i class="bi bi-palette"></i>
                            <strong>تنوع مشخص</strong>
                            <small>فقط یک تنوع از محصول شامل حراج می‌شود.</small>
                        </span>
                    </label>
                </div>
            </div>

            <div class="product-sale-field">
                <label for="product_id">انتخاب محصول <span>*</span></label>

                <select id="product_id" name="product_id">
                    <option value="">انتخاب محصول</option>

                    @foreach($products as $product)
                        <option
                            value="{{ $product->id }}"
                            data-variants="{{ json_encode($product->variants->map(fn($variant) => [
                                'id' => $variant->id,
                                'color' => $variant->color->name ?? 'بدون رنگ',
                                'sku' => $variant->sku,
                                'price' => $variant->price,
                                'stock' => $variant->stock,
                            ]), JSON_UNESCAPED_UNICODE) }}"
                            @selected(old('product_id') == $product->id)
                        >
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="product-sale-field" id="variantField" hidden>
                <label for="product_variant_id">انتخاب تنوع <span>*</span></label>

                <select id="product_variant_id" name="product_variant_id" disabled>
                    <option value="">ابتدا یک محصول انتخاب کنید</option>
                </select>

                <small class="product-sale-field-help">
                    حراج فقط برای تنوع انتخاب‌شده اعمال خواهد شد.
                </small>
            </div>

        </div>

        <div class="product-sale-form-card">

            <div class="product-sale-section-heading">
                <span class="product-sale-section-icon">
                    <i class="bi bi-percent"></i>
                </span>
                <div>
                    <h3>تنظیم تخفیف</h3>
                    <p>نوع و مقدار تخفیف حراج را مشخص کنید.</p>
                </div>
            </div>

            <div class="product-sale-fields-grid">

                <div class="product-sale-field">
                    <label for="discount_type">نوع تخفیف <span>*</span></label>

                    <select name="discount_type" id="discount_type" required>
                        <option value="percent" @selected(old('discount_type', 'percent') === 'percent')>
                            درصدی
                        </option>
                        <option value="fixed" @selected(old('discount_type') === 'fixed')>
                            مبلغ ثابت
                        </option>
                    </select>
                </div>

                <div class="product-sale-field">
                    <label for="discount_value">مقدار تخفیف <span>*</span></label>

                    <div class="product-sale-input-with-suffix">
                        <input
                            type="number"
                            name="discount_value"
                            id="discount_value"
                            min="1"
                            value="{{ old('discount_value') }}"
                            placeholder="مثلاً ۲۰"
                            required
                        >
                        <span id="discountSuffix">درصد</span>
                    </div>

                    <small class="product-sale-field-help" id="discountHelp">
                        حداکثر تخفیف درصدی ۱۰۰ درصد است.
                    </small>
                </div>

            </div>

        </div>

        <div class="product-sale-form-card">

            <div class="product-sale-section-heading">
                <span class="product-sale-section-icon">
                    <i class="bi bi-calendar-range"></i>
                </span>
                <div>
                    <h3>زمان‌بندی حراج</h3>
                    <p>زمان شروع و پایان حراج را تعیین کنید.</p>
                </div>
            </div>

            <div class="product-sale-fields-grid">

                <div class="product-sale-field">
                    <label for="starts_at">تاریخ و ساعت شروع <span>*</span></label>
                    <input
                        type="datetime-local"
                        name="starts_at"
                        id="starts_at"
                        value="{{ old('starts_at') }}"
                        required
                    >
                </div>

                <div class="product-sale-field">
                    <label for="ends_at">تاریخ و ساعت پایان <span>*</span></label>
                    <input
                        type="datetime-local"
                        name="ends_at"
                        id="ends_at"
                        value="{{ old('ends_at') }}"
                        required
                    >
                </div>

            </div>

        </div>

        <div class="product-sale-form-card">

            <div class="product-sale-section-heading">
                <span class="product-sale-section-icon">
                    <i class="bi bi-toggles"></i>
                </span>
                <div>
                    <h3>وضعیت حراج</h3>
                    <p>می‌توانید حراج را فعال یا غیرفعال ثبت کنید.</p>
                </div>
            </div>

            <label class="product-sale-active-option">
                <input type="checkbox" name="is_active" value="1"
                    {{ old('is_active', '1') ? 'checked' : '' }}>
                <span>
                    <strong>حراج فعال باشد</strong>
                    <small>در صورت فعال بودن، حراج طبق زمان‌بندی اجرا خواهد شد.</small>
                </span>
            </label>

        </div>

        <div class="product-sale-form-footer">
            <a href="{{ route('admin.product-sales.index') }}" class="product-sale-cancel-btn">
                انصراف
            </a>

            <button type="submit" class="product-sale-submit-btn">
                <i class="bi bi-check-lg"></i>
                ثبت حراج
            </button>
        </div>

    </form>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin/pages/product-sales/form.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/js/admin/pages/product-sales/form.js') }}"></script>
@endpush
