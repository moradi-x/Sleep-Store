
@extends('admin.layouts.app')

@section('title', 'مشاهده محصول')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/product/product-show.css') }}">
@endpush

@section('content')
<div class="container-fluid product-show-page">

    {{-- سربرگ --}}
    <div class="product-show-header">
        <div class="product-show-heading">
            <h4>مشاهده محصول</h4>
            <p>جزئیات و مشخصات {{ $product->name }}</p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="product-show-back-btn">
            <i class="bi bi-arrow-right"></i>
            بازگشت به محصولات
        </a>
    </div>

    {{-- اطلاعات محصول --}}
    <div class="product-show-card">

        <div class="product-show-card-header">
            <i class="bi bi-box-seam"></i>
            <h6>اطلاعات محصول</h6>
        </div>

        <div class="product-show-card-body">

            <div class="product-show-info-grid">

                <div class="product-show-info-item">
                    <span class="product-show-info-label">نام محصول</span>
                    <strong class="product-show-info-value">{{ $product->name }}</strong>
                </div>

                <div class="product-show-info-item">
                    <span class="product-show-info-label">دسته‌بندی</span>
                    <strong class="product-show-info-value">
                        {{ $product->category?->name ?? 'ثبت نشده' }}
                    </strong>
                </div>

                <div class="product-show-info-item">
                    <span class="product-show-info-label">برند</span>
                    <strong class="product-show-info-value">
                        {{ $product->brand?->name ?? 'بدون برند' }}
                    </strong>
                </div>

                <div class="product-show-info-item">
                    <span class="product-show-info-label">وضعیت محصول</span>
                    <span class="product-show-status {{ $product->is_active ? 'active' : 'inactive' }}">
                        <i class="bi {{ $product->is_active ? 'bi-check-circle' : 'bi-eye-slash' }}"></i>
                        {{ $product->is_active ? 'فعال' : 'غیرفعال' }}
                    </span>
                </div>

            </div>

            @if ($product->short_description)
                <div class="product-show-description">
                    <span class="product-show-description-label">توضیحات کوتاه</span>
                    <p class="product-show-description-text">
                        {{ $product->short_description }}
                    </p>
                </div>
            @endif

            @if ($product->description)
                <div class="product-show-description">
                    <span class="product-show-description-label">توضیحات کامل</span>
                    <p class="product-show-description-text">
                        {!! nl2br(e($product->description)) !!}
                    </p>
                </div>
            @endif

        </div>
    </div>

    {{-- ویژگی‌های محصول --}}
    <div class="product-show-card">

        <div class="product-show-card-header">
            <i class="bi bi-list-check"></i>
            <h6>ویژگی‌های محصول</h6>
        </div>

        <div class="product-show-card-body">

            @if ($product->features->isNotEmpty())

                <div class="product-show-features">

                    @foreach ($product->features as $feature)

                        <div class="product-show-feature">
                            <span class="product-show-feature-name">
                                {{ $feature->name }}
                            </span>

                            <strong class="product-show-feature-value">
                                {{ $feature->pivot->value }}
                            </strong>
                        </div>

                    @endforeach

                </div>

            @else

                <div class="product-show-empty">
                    ویژگی‌ای برای این محصول ثبت نشده است.
                </div>

            @endif

        </div>
    </div>

    {{-- تنوع رنگ --}}
    <div class="product-show-card">

        <div class="product-show-card-header">
            <i class="bi bi-palette"></i>
            <h6>رنگ‌ها، قیمت و موجودی</h6>
        </div>

        <div class="product-show-card-body">

            @if ($product->variants->isNotEmpty())

                <div class="product-show-variants">

                    @foreach ($product->variants as $variant)

                        <div class="product-show-variant">

                            <div class="product-show-variant-color">
                                <i class="bi bi-circle-fill"></i>
                                {{ $variant->color?->name ?? 'بدون رنگ' }}
                            </div>

                            <div class="product-show-variant-detail">
                                <span>قیمت</span>
                                <strong>
                                    {{ number_format((int) $variant->price) }}
                                    تومان
                                </strong>
                            </div>

                            <div class="product-show-variant-detail">
                                <span>موجودی</span>
                                <strong class="product-show-stock {{ $variant->stock > 0 ? 'available' : 'unavailable' }}">
                                    {{ $variant->stock > 0
                                        ? number_format($variant->stock) . ' عدد'
                                        : 'ناموجود'
                                    }}
                                </strong>
                            </div>

                            <div class="product-show-variant-detail">
                                <span>کد اختصاصی رنگ</span>
                                <strong>{{ $variant->sku }}</strong>
                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="product-show-empty">
                    هنوز رنگی برای این محصول ثبت نشده است.
                </div>

            @endif

        </div>
    </div>

    {{-- تصاویر محصول --}}
    <div class="product-show-card">

        <div class="product-show-card-header">
            <i class="bi bi-images"></i>
            <h6>تصاویر محصول</h6>
        </div>

        <div class="product-show-card-body">

            <div class="product-show-images-layout">

                {{-- تصویر اصلی --}}
                <div class="product-show-image-section">
                    <span class="product-show-info-label">تصویر اصلی</span>

                    @if ($product->main_image)
                        <img
                            src="{{ asset('storage/' . $product->main_image) }}"
                            alt="{{ $product->name }}"
                            class="product-show-main-image"
                        >
                    @else
                        <div class="product-show-empty">
                            تصویر اصلی ثبت نشده است.
                        </div>
                    @endif
                </div>

                {{-- گالری --}}
                <div class="product-show-image-section">
                    <span class="product-show-info-label">گالری تصاویر</span>

                    @if ($product->images->isNotEmpty())

                        <div class="product-show-gallery">

                            @foreach ($product->images as $image)
                                <img
                                    src="{{ asset('storage/' . $image->image) }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                >
                            @endforeach

                        </div>

                    @else

                        <div class="product-show-empty">
                            تصویر دیگری در گالری ثبت نشده است.
                        </div>

                    @endif
                </div>

            </div>

         

        </div>
    </div>

    {{-- دکمه بازگشت پایین صفحه --}}
    <div class="product-show-footer">
        <a href="{{ route('admin.products.index') }}" class="product-show-back-btn">
            <i class="bi bi-arrow-right"></i>
            بازگشت به محصولات
        </a>
    </div>

</div>
@endsection
