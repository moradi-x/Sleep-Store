@extends('admin.layouts.app')

@section('title', 'ویرایش حراج')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/discount-campaigns/create.css') }}">
@endpush

@section('content')

    @php
        /*
        |--------------------------------------------------------------------------
        | اطلاعات اولیه حراج
        |--------------------------------------------------------------------------
        */

        $selectedCategoryIds = $discountCampaign->categories
            ->pluck('category_id')
            ->map(fn($id) => (string) $id)
            ->values();

        $selectedProductIds = $discountCampaign->products->pluck('product_id')->map(fn($id) => (string) $id)->values();

        // استخراج تمام زیرمجموعه‌های دسته‌بندی‌های انتخاب‌شده
        $categoryTreeIds = collect();

        $collectCategoryIds = function ($category) use (&$collectCategoryIds, $categoryTreeIds) {
            $categoryTreeIds->push((string) $category->id);

            foreach ($category->children as $child) {
                $collectCategoryIds($child);
            }
        };

        foreach ($categories as $category) {
            if ($selectedCategoryIds->contains((string) $category->id)) {
                $collectCategoryIds($category);
            }
        }

        // محصولاتی که مستقیماً انتخاب شده‌اند، نه از طریق دسته‌بندی
        $manualProductIds = $selectedProductIds
            ->reject(function ($productId) use ($products, $categoryTreeIds) {
                $product = $products->firstWhere('id', (int) $productId);

                return $product && $categoryTreeIds->contains((string) $product->category_id);
            })
            ->values();

        // تخفیف پیش‌فرض از اولین دسته یا محصول
        $firstCampaignTarget = $discountCampaign->categories->first() ?? $discountCampaign->products->first();

        $defaultDiscountType = old('discount_type', $firstCampaignTarget?->discount_type ?? 'percent');

        $defaultDiscountValue = old('discount_value', $firstCampaignTarget?->discount_value ?? '');

        $defaultMaxDiscount = old('max_discount_amount', $firstCampaignTarget?->max_discount_amount ?? '');

        // تخفیف اختصاصی تنوع‌ها
        $variantOverrides = $discountCampaign->variantOverrides->mapWithKeys(function ($override) {
            return [
                (string) $override->product_variant_id => [
                    'type' => $override->discount_type,
                    'value' => (int) $override->discount_value,
                    'max' => $override->max_discount_amount ? (int) $override->max_discount_amount : null,
                ],
            ];
        });
    @endphp

    <div class="campaign-page campaign-edit-page" dir="rtl">

        {{-- هدر صفحه --}}
        <div class="campaign-page-header">
            <div>
                <h1>ویرایش حراج</h1>
            </div>

            <a href="{{ route('admin.discount-campaigns.index') }}" class="btn btn-outline-secondary">

                <i class="bi bi-arrow-right"></i>
                بازگشت به حراج‌ها
            </a>
        </div>

        {{-- فرم ویرایش --}}
        <form id="campaign-create-form" method="POST"
            action="{{ route('admin.discount-campaigns.update', $discountCampaign) }}">

            @csrf
            @method('PUT')

            {{-- فیلدهای مخفی --}}
            <input type="hidden" name="starts_at" id="campaign-starts-at"
                value="{{ old('starts_at', $discountCampaign->starts_at?->format('Y-m-d H:i:s')) }}">

            <input type="hidden" name="ends_at" id="campaign-ends-at"
                value="{{ old('ends_at', $discountCampaign->ends_at?->format('Y-m-d H:i:s')) }}">

            <input type="hidden" name="is_active" value="{{ old('is_active', $discountCampaign->is_active ? 1 : 0) }}">

            <div class="campaign-layout">

                <main class="campaign-main">

                    {{-- اطلاعات حراج --}}
                    <section class="campaign-card campaign-info-card">

                        <div class="campaign-card-header">
                            <div class="campaign-card-heading">

                                <span class="campaign-card-icon">
                                    <i class="bi bi-tag"></i>
                                </span>

                                <div>
                                    <h2>اطلاعات حراج</h2>
                                    <p>عنوان و مقدار تخفیف حراج را مشخص کنید.</p>
                                </div>

                            </div>
                        </div>

                        <div class="campaign-card-body">

                            <div class="row g-3">

                                {{-- عنوان --}}
                                <div class="col-xl-3 col-md-6">
                                    <div class="campaign-field">

                                        <label for="campaign-title">
                                            عنوان حراج
                                        </label>

                                        <input type="text" id="campaign-title" name="title"
                                            value="{{ old('title', $discountCampaign->title) }}"
                                            placeholder="مثلاً حراج ویژه شب یلدا"
                                            class="@error('title') is-invalid @enderror">

                                        @error('title')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>
                                </div>

                                {{-- نوع تخفیف --}}
                                <div class="col-xl-3 col-md-6">
                                    <div class="campaign-field">

                                        <label for="campaign-discount-type">
                                            نوع تخفیف
                                        </label>

                                        <select id="campaign-discount-type" name="discount_type"
                                            class="@error('discount_type') is-invalid @enderror">

                                            <option value="percent" @selected($defaultDiscountType === 'percent')>
                                                درصدی
                                            </option>

                                            <option value="fixed" @selected($defaultDiscountType === 'fixed')>
                                                مبلغ ثابت
                                            </option>

                                        </select>

                                        @error('discount_type')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>
                                </div>

                                {{-- مقدار تخفیف --}}
                                <div class="col-xl-3 col-md-6">
                                    <div class="campaign-field">

                                        <label for="campaign-discount-value">
                                            مقدار تخفیف
                                        </label>

                                        <div class="campaign-input-with-suffix">

                                            <input type="text" inputmode="numeric" id="campaign-discount-value"
                                                name="discount_value" value="{{ $defaultDiscountValue }}"
                                                placeholder="مبلغ یا درصد تخفیف"
                                                class="@error('discount_value') is-invalid @enderror">

                                            <span id="campaign-discount-suffix">
                                                {{ $defaultDiscountType === 'fixed' ? 'تومان' : '٪' }}
                                            </span>

                                        </div>

                                        @error('discount_value')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>
                                </div>

                                {{-- سقف تخفیف --}}
                                <div class="col-xl-3 col-md-6">
                                    <div class="campaign-field campaign-max-discount-field">

                                        <label for="campaign-max-discount">
                                            سقف مبلغ تخفیف
                                        </label>

                                        <input type="text" inputmode="numeric" id="campaign-max-discount"
                                            name="max_discount_amount" value="{{ $defaultMaxDiscount }}"
                                            placeholder="مبلغ به تومان"
                                            class="@error('max_discount_amount') is-invalid @enderror">

                                        @error('max_discount_amount')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>
                                </div>

                            </div>
                        </div>
                    </section>

                    {{-- زمان‌بندی حراج --}}
                    <section class="campaign-card campaign-schedule-card">

                        <div class="campaign-card-header">

                            <div class="campaign-card-heading">

                                <span class="campaign-card-icon">
                                    <i class="bi bi-calendar-range"></i>
                                </span>

                                <div>
                                    <h2>زمان‌بندی حراج</h2>
                                    <p>تاریخ و ساعت شروع و پایان حراج را تعیین کنید.</p>
                                </div>

                            </div>

                        </div>

                        <div class="campaign-card-body">

                            <div class="campaign-shortcuts">

                                <span>انتخاب سریع:</span>

                                <button type="button" data-shortcut="tonight">
                                    تا امشب
                                </button>

                                <button type="button" data-shortcut="weekend">
                                    آخر هفته
                                </button>

                                <button type="button" data-shortcut="7days">
                                    ۷ روز
                                </button>

                                <button type="button" data-shortcut="30days">
                                    ۳۰ روز
                                </button>

                            </div>

                            <div class="campaign-form-grid">

                                {{-- تاریخ شروع --}}
                                <div class="campaign-field">

                                    <label for="campaign-start-date">
                                        تاریخ و ساعت شروع حراج
                                    </label>

                                    <input type="text" id="campaign-start-date" data-jdp
                                        data-jdp-target-value-input="#campaign-starts-at"
                                        data-jdp-target-value-type="gregorian" data-jdp-has-second="false"
                                        autocomplete="off"
                                        value="{{ old('starts_at', $discountCampaign->starts_at?->format('Y-m-d H:i:s')) }}"
                                        placeholder="انتخاب تاریخ و ساعت شروع"
                                        class="@error('starts_at') is-invalid @enderror">

                                    @error('starts_at')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- تاریخ پایان --}}
                                <div class="campaign-field">

                                    <label for="campaign-end-date">
                                        تاریخ و ساعت پایان حراج
                                    </label>

                                    <input type="text" id="campaign-end-date" data-jdp
                                        data-jdp-target-value-input="#campaign-ends-at"
                                        data-jdp-target-value-type="gregorian" data-jdp-has-second="false"
                                        autocomplete="off"
                                        value="{{ old('ends_at', $discountCampaign->ends_at?->format('Y-m-d H:i:s')) }}"
                                        placeholder="انتخاب تاریخ و ساعت پایان"
                                        class="@error('ends_at') is-invalid @enderror">

                                    @error('ends_at')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                            <div class="campaign-duration">

                                <i class="bi bi-clock"></i>

                                <span>مدت حراج:</span>

                                <strong id="campaign-duration-value">
                                    محاسبه نشده
                                </strong>

                            </div>

                        </div>
                    </section>

                    {{-- انتخاب محصولات --}}
                    <section class="campaign-card campaign-products-card">

                        <div class="campaign-card-body">

                            @error('categories')
                                <div class="alert alert-danger mt-3 mb-0">
                                    {{ $message }}
                                </div>
                            @enderror

                            @error('variant_overrides')
                                <div class="alert alert-danger mt-3 mb-0">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div id="campaign-product-selection-area">

                                {{-- خلاصه حراج --}}
                                <div class="campaign-preview-summary">

                                    <div class="campaign-preview-summary-header">

                                        <strong>خلاصه حراج</strong>

                                        <span>
                                            تنظیمات مشترک محصولات انتخاب‌شده
                                        </span>

                                    </div>

                                    <div class="campaign-preview-summary-content">

                                        <div class="campaign-preview-categories">

                                            <span class="campaign-summary-label">
                                                دسته‌بندی‌های انتخاب‌شده
                                            </span>

                                            <div id="campaign-selected-categories">

                                                <span class="campaign-summary-empty">
                                                    هنوز دسته‌بندی انتخاب نشده است
                                                </span>

                                            </div>

                                        </div>

                                        <div class="campaign-preview-discount">

                                            <span class="campaign-summary-label">
                                                تخفیف مشترک
                                            </span>

                                            <strong id="campaign-summary-discount">
                                                ۲۰٪
                                            </strong>

                                        </div>

                                        <div class="campaign-preview-dates">

                                            <span class="campaign-summary-label">
                                                بازه زمانی حراج
                                            </span>

                                            <strong id="campaign-summary-dates">
                                                تاریخ شروع تا تاریخ پایان
                                            </strong>

                                        </div>

                                    </div>
                                </div>

                                {{-- پیش‌نمایش محصولات --}}
                                <div class="campaign-products-preview">

                                    <div class="campaign-products-preview-header">

                                        <div class="campaign-products-header-right">

                                            <div class="campaign-products-selection-title">

                                                <strong>
                                                    انتخاب محصولات
                                                </strong>

                                                <p>
                                                    محصولات و رنگ‌های مشمول حراج را انتخاب کنید.
                                                </p>

                                            </div>

                                        </div>

                                        <div class="campaign-products-header-left">

                                            {{-- جستجوی محصولات --}}
                                            <div class="campaign-search-wrapper">

                                                <div class="campaign-search-box">

                                                    <i class="bi bi-search"></i>

                                                    <input type="text" id="campaign-search"
                                                        placeholder="نام محصول را وارد کنید..." autocomplete="off">

                                                    <button type="button" id="campaign-search-clear"
                                                        class="campaign-search-clear">

                                                        <i class="bi bi-x-lg"></i>

                                                    </button>

                                                </div>

                                                <div id="campaign-search-dropdown" class="campaign-search-dropdown">

                                                    <div id="campaign-category-suggestions"></div>

                                                    <div id="campaign-product-suggestions"></div>

                                                </div>

                                            </div>

                                            {{-- انتخاب دسته‌بندی --}}
                                            <div class="campaign-category-browser">

                                                <button type="button" id="campaign-category-toggle"
                                                    class="campaign-category-toggle">

                                                    <i class="bi bi-grid"></i>

                                                    انتخاب دسته‌بندی

                                                </button>

                                            </div>

                                        </div>

                                    </div>

                                    {{-- جدول محصولات --}}
                                    <div class="campaign-products-preview-table-wrapper">

                                        <table class="campaign-products-preview-table">

                                            <thead>
                                                <tr>
                                                    <th>نام محصول</th>
                                                    <th>تعداد رنگ</th>
                                                    <th>تخفیف</th>
                                                    <th>مشاهده رنگ‌ها</th>
                                                </tr>
                                            </thead>

                                            <tbody id="campaign-preview-products-body">

                                                <tr>
                                                    <td colspan="4" class="campaign-preview-empty">
                                                        ابتدا دسته‌بندی یا محصول موردنظر را انتخاب کنید.
                                                    </td>
                                                </tr>

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                                {{-- لیست محصولات انتخاب‌شده --}}
                                <div id="campaign-selected-list" class="campaign-selected-list">
                                </div>

                                @if ($errors->has('products'))
                                    <div id="campaign-products-error" class="campaign-products-error">

                                        <i class="bi bi-exclamation-circle"></i>

                                        {{ $errors->first('products') }}

                                    </div>
                                @endif

                            </div>

                        </div>

                    </section>

                </main>

            </div>

            {{-- دکمه‌های پایانی --}}
            <div id="campaign-validation-message"></div>

            <div class="campaign-bottom-actions">

                <a href="{{ route('admin.discount-campaigns.index') }}" class="campaign-cancel-button">

                    <i class="bi bi-x-circle"></i>

                    انصراف

                </a>

                <button type="button" id="campaign-activate" class="campaign-submit-button">

                    <i class="bi bi-check-circle"></i>

                    ذخیره تغییرات

                </button>

            </div>

        </form>

        <div class="campaign-toast-container"></div>

    </div>

    {{-- مودال انتخاب دسته‌بندی --}}
    <div id="campaign-category-modal" class="campaign-category-modal" aria-hidden="true">

        <div class="campaign-category-modal-backdrop" data-category-close>
        </div>

        <div class="campaign-category-modal-dialog" role="dialog" aria-modal="true"
            aria-labelledby="campaign-category-modal-title">

            <div class="campaign-category-modal-header">

                <div class="campaign-category-modal-heading">

                    <span class="campaign-category-modal-icon">
                        <i class="bi bi-grid"></i>
                    </span>

                    <div>
                        <h5 id="campaign-category-modal-title">
                            انتخاب دسته‌بندی
                        </h5>

                        <small>
                            دسته‌بندی‌های موردنظر را انتخاب کنید
                        </small>
                    </div>

                </div>

                <button type="button" class="campaign-category-modal-close" data-category-close aria-label="بستن">

                    <i class="bi bi-x-lg"></i>

                </button>

            </div>

            <div class="campaign-category-modal-body">

                <div id="campaign-category-list" class="campaign-category-list">

                    @foreach ($categories as $category)
                        <div class="campaign-category-item">

                            <label class="campaign-category-parent">

                                <input type="checkbox" class="campaign-category-checkbox" value="{{ $category->id }}"
                                    data-category-id="{{ $category->id }}">

                                <span>
                                    {{ $category->name }}
                                </span>

                            </label>

                            @if ($category->children->isNotEmpty())
                                <div class="campaign-category-children">

                                    @foreach ($category->children as $child)
                                        <label class="campaign-category-child">

                                            <input type="checkbox" class="campaign-category-checkbox"
                                                value="{{ $child->id }}" data-category-id="{{ $child->id }}"
                                                data-parent-id="{{ $category->id }}">

                                            <span>
                                                {{ $child->name }}
                                            </span>

                                        </label>
                                    @endforeach

                                </div>
                            @endif

                        </div>
                    @endforeach

                </div>

            </div>

            <div class="campaign-category-modal-footer">

                <button type="button" class="campaign-category-modal-cancel" data-category-close>

                    انصراف

                </button>

                <button type="button" class="campaign-category-modal-confirm" id="campaign-category-confirm">

                    تأیید انتخاب‌ها

                </button>

            </div>

        </div>

    </div>

    {{-- اسکرول به خطای محصولات --}}
    @if ($errors->has('products'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const errorBox = document.getElementById('campaign-products-error');

                if (errorBox) {
                    setTimeout(function() {
                        errorBox.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }, 300);
                }
            });
        </script>
    @endif

@endsection

@push('scripts')
    <script>
        window.campaignProducts = @json($products->values());
        window.campaignCategories = @json($categories->values());

        window.campaignEditData = {
            selectedCategories: @json($selectedCategoryIds),
            manualProducts: @json($manualProductIds),
            variantOverrides: @json($variantOverrides),
            productOverrides: {}
        };
    </script>

    <script
        src="{{ asset('assets/js/admin/pages/discount-campaigns/edit.js') }}?v={{ filemtime(public_path('assets/js/admin/pages/discount-campaigns/edit.js')) }}">
    </script>
@endpush
