@extends('admin.layouts.app')

@section('title', 'مشاهده محصول حضوری')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/store-products/show.css') }}">
@endpush

@section('content')

    <div class="container-fluid store-product-show-page" dir="rtl">

        {{-- سربرگ --}}
        <div class="store-product-show-header">
            <div>
                <h4>مشاهده محصول حضوری</h4>
                <p>جزئیات و مشخصات محصول {{ $storeProduct->name }}</p>
            </div>

            <a href="{{ route('admin.store-products.index') }}" class="store-product-show-back-btn">
                <i class="bi bi-arrow-right"></i>
                بازگشت به محصولات
            </a>
        </div>

        {{-- اطلاعات اصلی محصول --}}
        <div class="store-product-show-card">

            <div class="store-product-show-card-header">
                <i class="bi bi-box-seam"></i>
                <h6>اطلاعات محصول</h6>
            </div>

            <div class="store-product-show-card-body">

                <div class="store-product-show-grid">

                    <div class="store-product-show-item">
                        <span>نام محصول</span>
                        <strong>{{ $storeProduct->name }}</strong>
                    </div>

                    <div class="store-product-show-item">
    <span>دسته‌بندی محصول</span>

    <strong>
        @if ($storeProduct->category)
            {{ $storeProduct->category->parent
                ? $storeProduct->category->parent->name . ' / ' . $storeProduct->category->name
                : $storeProduct->category->name }}
        @else
            <span class="text-muted">بدون دسته‌بندی</span>
        @endif
    </strong>
</div>

                    <div class="store-product-show-item">
                        <span>کد محصول</span>
                        <strong class="product-code">{{ $storeProduct->code }}</strong>
                    </div>

                    <div class="store-product-show-item">
                        <span>وضعیت محصول</span>
                        <strong class="store-product-show-status {{ $storeProduct->is_active ? 'active' : 'inactive' }}">
                            <i class="bi {{ $storeProduct->is_active ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                            {{ $storeProduct->is_active ? 'فعال' : 'غیرفعال' }}
                        </strong>
                    </div>

                    <div class="store-product-show-item">
                        <span>موجودی فعلی</span>
                        <strong>{{ number_format($storeProduct->stock) }} عدد</strong>
                    </div>

                

                    <div class="store-product-show-item">
                        <span>تاریخ ثبت</span>
                        <strong>
                            {{ \Morilog\Jalali\Jalalian::fromDateTime($storeProduct->created_at)->format('%d %B %Y') }}
                        </strong>
                    </div>

                    <div class="store-product-show-item">
                        <span>آخرین ویرایش</span>
                        <strong>
                            {{ \Morilog\Jalali\Jalalian::fromDateTime($storeProduct->updated_at)->format('%d %B %Y') }}
                        </strong>
                    </div>

                </div>

                @if ($storeProduct->description)
                    <div class="store-product-show-description">
                        <span>توضیحات محصول</span>
                        <p>{!! nl2br(e($storeProduct->description)) !!}</p>
                    </div>
                @else
                    <div class="store-product-show-empty">
                        توضیحاتی برای این محصول ثبت نشده است.
                    </div>
                @endif

            </div>
        </div>

        {{-- اطلاعات مالی --}}
        <div class="store-product-show-card">

            <div class="store-product-show-card-header">
                <i class="bi bi-cash-stack"></i>
                <h6>اطلاعات قیمت محصول</h6>
            </div>

            <div class="store-product-show-card-body">

                <div class="store-product-show-price-grid">

                    <div class="store-product-show-price-item purchase">
                        <div class="price-icon">
                            <i class="bi bi-cart-dash"></i>
                        </div>
                        <div>
                            <span>قیمت خرید هر عدد</span>
                            <strong>{{ number_format((int) $storeProduct->purchase_price) }}</strong>
                            <small>تومان</small>
                        </div>
                    </div>

                    <div class="store-product-show-price-item selling">
                        <div class="price-icon">
                            <i class="bi bi-tag"></i>
                        </div>
                        <div>
                            <span>قیمت فروش پیشنهادی</span>
                            <strong>{{ number_format((int) $storeProduct->selling_price) }}</strong>
                            <small>تومان</small>
                        </div>
                    </div>

                </div>

            </div>
        </div>




        {{-- دکمه‌های پایین صفحه --}}
        <div class="store-product-show-footer">

            <a href="{{ route('admin.store-products.index') }}" class="store-product-show-back-btn">
                <i class="bi bi-arrow-right"></i>
                بازگشت به محصولات
            </a>


        </div>

    </div>

@endsection
