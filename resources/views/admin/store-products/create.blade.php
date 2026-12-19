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

        <form action="{{ route('admin.store-products.store') }}" method="POST" id="store-product-create-form" novalidate>
            @csrf

            <div class="store-product-form-card">

                <div class="store-product-form-card-header">
                    <div>
                        <h5>اطلاعات محصول</h5>
                        <span>مشخصات اصلی کالای فروش حضوری</span>
                    </div>
                </div>

                <div class="store-product-form-card-body">

                    <div class="store-product-form-grid">

                        <div class="store-product-form-field">
                            <label for="name">نام محصول <span>*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                placeholder="مثلاً پتو دونفره مدل بهار" class="@error('name') is-invalid @enderror">
                            @error('name')
                                <small class="store-product-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="store-product-form-field">
                            <label for="category_id">دسته‌بندی محصول <span>*</span></label>

                            <select id="category_id" name="category_id" class="@error('category_id') is-invalid @enderror">
                                <option value="">انتخاب دسته‌بندی</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                        {{ $category->parent ? $category->parent->name . ' / ' : '' }}{{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('category_id')
                                <small class="store-product-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="store-product-form-field">
                            <label for="purchase_price">قیمت خرید هر عدد (تومان) <span>*</span></label>
                            <input type="text" id="purchase_price" name="purchase_price"
                                value="{{ old('purchase_price') }}" inputmode="decimal" dir="ltr" autocomplete="off"
                                placeholder="مثلاً 1,250,000" class="@error('purchase_price') is-invalid @enderror"
                                data-price-format>
                            @error('purchase_price')
                                <small class="store-product-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="store-product-form-field">
                            <label for="selling_price">قیمت فروش پیشنهادی (تومان) <span>*</span></label>
                            <input type="text" id="selling_price" name="selling_price"
                                value="{{ old('selling_price') }}" inputmode="decimal" dir="ltr" autocomplete="off"
                                placeholder="مثلاً 1,500,000" class="@error('selling_price') is-invalid @enderror"
                                data-price-format>
                            @error('selling_price')
                                <small class="store-product-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="store-product-form-field">
                            <label for="stock">موجودی اولیه (عدد) <span>*</span></label>
                            <input type="number" id="stock" name="stock" value="{{ old('stock') }}" min="0"
                                step="1" placeholder="مثلاً 20" class="@error('stock') is-invalid @enderror">
                            @error('stock')
                                <small class="store-product-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="store-product-form-field">
                            <label for="code">کد محصول</label>
                            <input type="text" id="code" value="E-1000 به بعد" dir="ltr"
                                class="store-product-code-preview" readonly tabindex="-1">
                            <small class="store-product-field-hint">
                                کد محصول هنگام ثبت به‌صورت خودکار ساخته می‌شود.
                            </small>
                        </div>

                       <div class="store-product-form-field store-product-status-field">
    <input type="hidden" name="is_active" value="0">

    <label>وضعیت محصول</label>

    <label class="category-switch product-status-switch">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            {{ old('is_active', 1) == 1 ? 'checked' : '' }}
        >

        <span class="category-switch-slider"></span>

        <span class="category-switch-label">
            <i class="bi bi-check-circle-fill"></i>
            فعال باشد
        </span>
    </label>
</div>

                        <div class="store-product-form-field full-width">
                            <label for="description">توضیحات محصول</label>
                            <textarea id="description" name="description" rows="4" placeholder="توضیحات تکمیلی محصول، رنگ، سایز یا مدل..."
                                class="@error('description') is-invalid @enderror">{{ old('description') }}</textarea>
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

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/store-products/form.js') }}"></script>
@endpush
