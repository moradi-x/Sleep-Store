
@extends('admin.layouts.app')

@section('title', 'ویرایش محصول حضوری')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/store-products/form.css') }}">
@endpush

@section('content')

<div class="container-fluid store-product-form-page" dir="rtl">

    <div class="store-product-form-header">
        <div>
            <h4>ویرایش محصول حضوری</h4>
            <p>ویرایش اطلاعات محصول «{{ $storeProduct->name }}»</p>
        </div>

        <a href="{{ route('admin.store-products.index') }}" class="store-product-back-btn">
            <i class="bi bi-arrow-right"></i>
            بازگشت به محصولات
        </a>
    </div>

    <form action="{{ route('admin.store-products.update', $storeProduct) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="store-product-form-card">

            <div class="store-product-form-card-header">
                <i class="bi bi-pencil-square"></i>
                <div>
                    <h5>اطلاعات محصول</h5>
                    <span>مشخصات و قیمت‌های محصول را ویرایش کنید.</span>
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
                            value="{{ old('name', $storeProduct->name) }}"
                            placeholder="نام محصول"
                            class="@error('name') is-invalid @enderror"
                            required
                        >
                        @error('name')
                            <small class="store-product-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="store-product-form-field">
                        <label for="code">کد محصول <span>*</span></label>
                        <input
                            type="text"
                            id="code"
                            name="code"
                            value="{{ old('code', $storeProduct->code) }}"
                            placeholder="کد محصول"
                            dir="ltr"
                            class="@error('code') is-invalid @enderror"
                            required
                        >
                        @error('code')
                            <small class="store-product-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="store-product-form-field">
                        <label for="purchase_price">قیمت خرید هر عدد (تومان) <span>*</span></label>
                        <input
                            type="number"
                            id="purchase_price"
                            name="purchase_price"
                            value="{{ old('purchase_price', $storeProduct->purchase_price) }}"
                            min="0"
                            step="0.01"
                            required
                            class="@error('purchase_price') is-invalid @enderror"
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
                            value="{{ old('selling_price', $storeProduct->selling_price) }}"
                            min="0"
                            step="0.01"
                            required
                            class="@error('selling_price') is-invalid @enderror"
                        >
                        @error('selling_price')
                            <small class="store-product-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="store-product-form-field">
                        <label for="stock">موجودی فعلی</label>
                        <input
                            type="number"
                            id="stock"
                            value="{{ $storeProduct->stock }}"
                            disabled
                        >
                        <small class="text-muted">برای تغییر موجودی از گزینه «افزایش موجودی» استفاده کنید.</small>
                    </div>

                    <div class="store-product-form-field">
                        <label for="is_active">وضعیت محصول</label>
                        <select
                            id="is_active"
                            name="is_active"
                            class="@error('is_active') is-invalid @enderror"
                        >
                            <option value="1" @selected(old('is_active', (string) (int) $storeProduct->is_active) == '1')>فعال</option>
                            <option value="0" @selected(old('is_active', (string) (int) $storeProduct->is_active) == '0')>غیرفعال</option>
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
                        >{{ old('description', $storeProduct->description) }}</textarea>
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
                    ذخیره تغییرات
                </button>
            </div>

        </div>
    </form>

</div>

@endsection
