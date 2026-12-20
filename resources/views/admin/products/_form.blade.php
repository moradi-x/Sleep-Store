@php
    $product = $product ?? null;

    $selectedCategoryId = old('category_id', $product?->category_id);

    $selectedFeatures = old('features', $product ? $product->features->pluck('pivot.value', 'id')->toArray() : []);
@endphp

<div class="product-info-mobile-layout">
    {{-- اطلاعات اصلی محصول --}}
    <div class="product-main-info-row">
        {{-- نام محصول --}}
        <div class="col-12 col-md-6 col-lg-4">
            <label for="name" class="form-label">
                نام محصول <span class="text-danger">*</span>
            </label>

            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $product?->name) }}" placeholder="مثلاً تشک طبی فنری مدل...">

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- دسته‌بندی --}}
        <div class="col-12 col-md-6 col-lg-4">
            <label for="category_id" class="form-label">
                دسته‌بندی <span class="text-danger">*</span>
            </label>

            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">انتخاب دسته‌بندی</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $selectedCategoryId === (string) $category->id)>
                        {{ $category->parent_id ? '— ' : '' }}{{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- برند --}}
        <div class="col-12 col-md-6 col-lg-4">
            <label for="brand_id" class="form-label">برند</label>

            <select name="brand_id" id="brand_id" class="form-select @error('brand_id') is-invalid @enderror">
                <option value="">بدون برند</option>

                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" @selected((string) old('brand_id', $product?->brand_id) === (string) $brand->id)>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>

            @error('brand_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    {{-- توضیحات و وضعیت محصول --}}
    <div class="product-description-row">

        {{-- توضیح کوتاه --}}
        <div class="product-description-field">
            <label for="short_description" class="form-label">توضیح کوتاه</label>

            <textarea name="short_description" id="short_description" rows="5" maxlength="500"
                class="form-control @error('short_description') is-invalid @enderror" placeholder="توضیح مختصر درباره محصول...">{{ old('short_description', $product?->short_description) }}</textarea>

            @error('short_description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- توضیحات کامل --}}
        <div class="product-description-field">
            <label for="description" class="form-label">توضیحات کامل</label>

            <textarea name="description" id="description" rows="5"
                class="form-control @error('description') is-invalid @enderror" placeholder="توضیحات کامل محصول...">{{ old('description', $product?->description) }}</textarea>

            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- وضعیت محصول --}}
        <div class="product-description-field">
            <label class="form-label">وضعیت محصول</label>

            <input type="hidden" name="is_active" value="0">

            <label class="category-switch">
                <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $product?->is_active ?? true))>

                <span class="category-switch-slider"></span>
                <span class="category-switch-label">محصول فعال باشد</span>
            </label>

            @error('is_active')
                <small class="category-field-error">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>
{{-- ویژگی‌ها --}}
<div class="card mb-4 product-features-card">
    <div class="card-header">
        <h6 class="mb-0">ویژگی‌های محصول</h6>
    </div>

    <div class="card-body">
        <div id="product-features-container" class="row g-3">
            <div class="col-12"></div>
        </div>

        @error('features')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror

        @foreach ($errors->getMessages() as $key => $messages)
            @if (str_starts_with($key, 'features.'))
                <div class="text-danger small mt-1">{{ $messages[0] }}</div>
            @endif
        @endforeach
    </div>
</div>

@php
    $variantRows = old(
        'variants',
        $product
            ? $product->variants
                ->map(
                    fn($variant) => [
                        'id' => $variant->id,
                        'color_id' => $variant->color_id,
                        'price' => $variant->price,
                        'stock' => $variant->stock,
                        'sku' => $variant->sku,
                    ],
                )
                ->toArray()
            : [],
    );
@endphp

{{-- تنوع رنگ‌های محصول --}}
<div class="card mb-4 product-variants-card">

    <div class="card-header variant-card-header">
        <h6 class="variant-card-title">تنوع رنگ‌های محصول</h6>

        <button type="button" class="product-add-variant-btn" id="add-product-variant">
            <i class="bi bi-plus-lg"></i>
            افزودن رنگ
        </button>
    </div>

    <div class="card-body">

        <div id="product-variants-container">

            {{-- رنگ‌های ذخیره‌شده --}}
            @foreach ($variantRows as $index => $variant)
                <div class="variant-form-row" data-index="{{ $index }}">

                    @if (!empty($variant['id']))
                        <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant['id'] }}">
                    @endif

                    <div class="row g-3 variant-fields-row">

                        {{-- رنگ --}}
                        <div class="col-12 col-md-4">
                            <label class="form-label">رنگ محصول</label>

                            <select name="variants[{{ $index }}][color_id]" class="form-select">
                                <option value="">بدون رنگ</option>

                                @foreach ($colors as $color)
                                    <option value="{{ $color->id }}" @selected((string) ($variant['color_id'] ?? '') === (string) $color->id)>
                                        {{ $color->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- قیمت --}}
                        <div class="col-12 col-md-4">
                            <label class="form-label">
                                قیمت این رنگ (تومان) <span class="text-danger">*</span>
                            </label>

                            <input type="text" inputmode="numeric" name="variants[{{ $index }}][price]"
                                class="form-control variant-price-field" value="{{ $variant['price'] ?? '' }}"
                                placeholder="مثلاً 1,250,000" autocomplete="off">
                        </div>

                        {{-- موجودی --}}
                        <div class="col-12 col-md-4">
                            <label class="form-label">
                                موجودی این رنگ <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="variants[{{ $index }}][stock]" class="form-control"
                                min="0" step="1" value="{{ $variant['stock'] ?? '' }}"
                                placeholder="تعداد موجودی">
                        </div>
                    </div>

                    {{-- کد اختصاصی رنگ --}}
                    <div class="variant-sku-row">
                        <label class="form-label">کد اختصاصی این رنگ</label>

                        <input type="text" class="form-control variant-sku-field"
                            value="{{ $variant['sku'] ?? 'پس از ثبت تولید می‌شود' }}" readonly>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- خطای کلی تنوع رنگ‌ها --}}
        <div id="variant-form-error" class="text-danger small mt-2">
            @error('variants')
                <div>{{ $message }}</div>
            @enderror

            {{-- خطاهای مربوط به هر رنگ --}}
            @foreach ($errors->getMessages() as $key => $messages)
                @if (str_starts_with($key, 'variants.'))
                    <div class="mt-1">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ $messages[0] }}
                    </div>
                @endif
            @endforeach
        </div>

        <p class="text-muted small mb-0">
            هر رنگ فقط یک‌بار برای هر محصول قابل ثبت است.
            کد اختصاصی هر رنگ به‌صورت خودکار تولید می‌شود و قابل ویرایش نیست.
            برای ناموجود کردن یک رنگ، موجودی آن را صفر کن.
        </p>
    </div>

</div>

{{-- قالب رنگ جدید --}}
<template id="product-variant-template">

    <div class="variant-form-row" data-new-variant="true" data-index="__INDEX__">

        <div class="variant-row-toolbar">
            <button type="button" class="product-remove-variant-btn" title="حذف رنگ">
                <i class="bi bi-dash-lg"></i>
                حذف رنگ
            </button>
        </div>

        <div class="row g-3 variant-fields-row">

            {{-- رنگ --}}
            <div class="col-12 col-md-4">
                <label class="form-label">رنگ محصول</label>

                <select name="variants[__INDEX__][color_id]" class="form-select">
                    <option value="">بدون رنگ</option>

                    @foreach ($colors as $color)
                        <option value="{{ $color->id }}">
                            {{ $color->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- قیمت --}}
            <div class="col-12 col-md-4">
                <label class="form-label">قیمت این رنگ (تومان) <span class="text-danger">*</span></label>

                <input type="text" inputmode="numeric" name="variants[__INDEX__][price]"
                    class="form-control variant-price-field" placeholder="مثلاً 1,250,000" autocomplete="off">
            </div>

            {{-- موجودی --}}
            <div class="col-12 col-md-4">
                <label class="form-label">موجودی این رنگ <span class="text-danger">*</span></label>

                <input type="number" name="variants[__INDEX__][stock]" class="form-control" min="0"
                    step="1" placeholder="تعداد موجودی">
            </div>
        </div>

        {{-- کد اختصاصی رنگ --}}
        <div class="variant-sku-row">
            <label class="form-label">کد اختصاصی این رنگ</label>

            <input type="text" class="form-control variant-sku-field" value="پس از ثبت تولید می‌شود" readonly>
        </div>
    </div>
</template>

{{-- تصاویر محصول --}}
<div class="card mb-4 product-images-card">

    <div class="card-header">
        <h6 class="mb-0" style="color: #fff !important;">تصاویر محصول</h6>
    </div>

    <div class="card-body">

        <div class="product-images-row">

            {{-- تصویر اصلی --}}
            <div class="product-image-field">

                <label for="main_image" class="form-label">
                    تصویر اصلی محصول

                    @if (!$product?->main_image)
                        <span class="text-danger">*</span>
                    @endif
                </label>

                <input type="file" name="main_image" id="main_image" accept=".jpg,.jpeg,.png,.webp"
                    data-has-main-image="{{ $product?->main_image ? '1' : '0' }}"
                    class="form-control @error('main_image') is-invalid @enderror">

                <small class="text-muted d-block mt-2">
                    فرمت‌های مجاز: JPG، PNG و WebP | حداکثر حجم: ۵ مگابایت
                </small>

                @error('main_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if ($product?->main_image)
                    <div class="mt-3">
                        <p class="small text-muted mb-2">تصویر اصلی فعلی:</p>

                        <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}"
                            class="product-current-main-image">
                    </div>
                @endif

                <div id="main-image-preview" class="mt-3"></div>
            </div>

            {{-- تصاویر گالری --}}
            <div class="product-image-field">

                <label for="gallery_images" class="form-label">
                    تصاویر گالری محصول
                </label>

                <input type="file" name="images[]" id="gallery_images" accept=".jpg,.jpeg,.png,.webp" multiple
                    class="form-control @error('images') is-invalid @enderror">

                <small class="text-muted d-block mt-2">
                    می‌توانی چند تصویر انتخاب کنی. حداکثر ۲۰ تصویر در هر بار ارسال.
                </small>

                @error('images')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @error('images.*')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

                {{-- پیش‌نمایش تصاویر انتخاب‌شده --}}
                <div id="gallery-images-preview" class="product-gallery-grid mt-3"></div>

                {{-- تصاویر گالری فعلی --}}
                @if ($product && $product->images->isNotEmpty())
                    <div class="mt-4">
                        <p class="small text-muted mb-2">تصاویر گالری فعلی:</p>

                        <div id="current-gallery-images" class="product-gallery-grid">
                            @foreach ($product->images as $image)
                                <div class="product-gallery-item" data-gallery-item>
                                    <img src="{{ asset('storage/' . $image->image) }}" alt="تصویر گالری محصول"
                                        class="product-gallery-thumbnail">

                                    <button type="button" class="product-gallery-delete-btn" data-delete-gallery
                                        data-url="{{ route('admin.products.images.gallery.destroy', [$product, $image]) }}"
                                        title="حذف تصویر" aria-label="حذف تصویر">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- اطلاعات ویژگی‌های دسته‌بندی‌ها --}}
@php
    $categoryFeaturesData = [];

    foreach ($categories as $category) {
        $categoryFeaturesData[$category->id] = [];

        foreach ($category->features as $feature) {
            $categoryFeaturesData[$category->id][] = [
                'id' => $feature->id,
                'name' => $feature->name,
            ];
        }
    }
@endphp

<script>
    window.productCategoryFeatures = {{ Illuminate\Support\Js::from($categoryFeaturesData) }};
    window.selectedProductFeatures = {{ Illuminate\Support\Js::from($selectedFeatures) }};
</script>

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/product/product-form.js') }}"></script>
@endpush
