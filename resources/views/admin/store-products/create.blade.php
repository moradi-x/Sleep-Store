
@extends('admin.layouts.app')

@section('title', 'افزودن محصول حضوری')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/store-products/form.css') }}">
@endpush

@section('content')

<div class="container-fluid store-product-form-page" dir="rtl">

    <div class="store-product-form-header">
        <div>
            <h4>افزودن محصول حضوری</h4>
            <p>اطلاعات محصول و موجودی اولیه آن را ثبت کنید.</p>
        </div>

        <a href="{{ route('admin.store-products.index') }}" class="store-product-back-btn">
            <i class="bi bi-arrow-right"></i>
            بازگشت به محصولات
        </a>
    </div>

    <form action="{{ route('admin.store-products.store') }}" method="POST">
        @csrf

        <div class="store-product-form-card">

            <div class="store-product-form-card-header">
                <i class="bi bi-box-seam"></i>
                <div>
                    <h5>اطلاعات محصول</h5>
                    <span>مشخصات اصلی کالای فروش حضوری</span>
                </div>
            </div>

            <div class="store-product-form-card-body">

                <div class="store-product-form-grid">

                    <div class="store-product-form-field">
                        <label for="name">نام محصول <span>*</span></label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="مثلاً پتو دونفره مدل بهار"
                            class="@error('name') is-invalid @enderror"
                            required
                        >
                        @error('name')
                            <small class="store-product-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="store-product-form-field">
                        <label for="code">کد محصول</label>
                        <input
                            type="text"
                            id="code"
                            value="E-1000 به بعد"
                            dir="ltr"
                            class="store-product-code-preview"
                            readonly
                            tabindex="-1"
                        >
                        <small class="store-product-field-hint">
                            کد محصول هنگام ثبت به‌صورت خودکار ساخته می‌شود.
                        </small>
                    </div>

                    <div class="store-product-form-field">
                        <label for="purchase_price">قیمت خرید هر عدد (تومان) <span>*</span></label>
                        <input
                            type="number"
                            id="purchase_price"
                            name="purchase_price"
                            value="{{ old('purchase_price') }}"
                            min="0"
                            step="0.01"
                            placeholder="مثلاً 500000"
                            class="@error('purchase_price') is-invalid @enderror"
                            required
                        >
                        @error('purchase_price')
                            <small class="store-product-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="store-product-form-field">
                        <label for="selling_price">قیمت فروش پیشنهادی (تومان) <span>*</span></label>
                        <input
                            type="number"
                            id="selling_price"
                            name="selling_price"
                            value="{{ old('selling_price') }}"
                            min="0"
                            step="0.01"
                            placeholder="مثلاً 650000"
                            class="@error('selling_price') is-invalid @enderror"
                            required
                        >
                        @error('selling_price')
                            <small class="store-product-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="store-product-form-field">
                        <label for="stock">موجودی اولیه (عدد) <span>*</span></label>
                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            value="{{ old('stock', 0) }}"
                            min="0"
                            step="1"
                            placeholder="مثلاً 20"
                            class="@error('stock') is-invalid @enderror"
                            required
                        >
                        @error('stock')
                            <small class="store-product-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="store-product-form-field">
                        <label for="is_active">وضعیت محصول</label>
                        <select
                            id="is_active"
                            name="is_active"
                            class="@error('is_active') is-invalid @enderror"
                        >
                            <option value="1" @selected(old('is_active', '1') == '1')>فعال</option>
                            <option value="0" @selected(old('is_active') === '0')>غیرفعال</option>
                        </select>
                        @error('is_active')
                            <small class="store-product-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="store-product-form-field full-width">
                        <label for="description">توضیحات محصول</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="توضیحات تکمیلی محصول، رنگ، سایز یا مدل..."
                            class="@error('description') is-invalid @enderror"
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <small class="store-product-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

            </div>

            <div class="store-product-form-footer">
                <a href="{{ route('admin.store-products.index') }}" class="store-product-cancel-btn">
                    انصراف
                </a>

                <button type="submit" class="store-product-submit-btn">
                    <i class="bi bi-check-lg"></i>
                    ثبت محصول
                </button>
            </div>

        </div>
    </form>

</div>

@endsection
