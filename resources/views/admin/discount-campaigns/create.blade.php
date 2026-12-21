@extends('admin.layouts.app')

@section('title', 'ایجاد حراج جدید')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/discount-campaigns/create.css') }}">
@endpush

@section('content')
    <div class="campaign-page" dir="rtl">

        <div class="campaign-page-header">
            <div>
                <h1>ایجاد حراج جدید</h1>
                <p>محصولات موردنظر و شرایط حراج را مشخص کنید.</p>
            </div>

            <a href="{{ route('admin.discount-campaigns.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-right"></i>
                بازگشت به حراج‌ها
            </a>
        </div>

        <form id="campaign-create-form" method="POST" action="{{ route('admin.discount-campaigns.store') }}">

            @csrf

            {{-- فیلدهای مخفی برای اطلاعاتی که با جاوااسکریپت آماده می‌شوند --}}
            <input type="hidden" name="starts_at" id="campaign-starts-at" value="{{ old('starts_at') }}">

            <input type="hidden" name="ends_at" id="campaign-ends-at" value="{{ old('ends_at') }}">
            <input type="hidden" name="is_active" value="1">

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

                                <div class="col-xl-3 col-md-6">
                                    <div class="campaign-field">
                                        <label for="campaign-title">عنوان حراج</label>
                                        <input type="text" id="campaign-title" name="title" value="{{ old('title') }}"
                                            placeholder="مثلاً حراج ویژه شب یلدا"
                                            class="@error('title') is-invalid @enderror">

                                        @error('title')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-xl-3 col-md-6">
                                    <div class="campaign-field">
                                        <label for="campaign-discount-type">نوع تخفیف</label>

                                        <select id="campaign-discount-type" name="discount_type"
                                            class="@error('discount_type') is-invalid @enderror">
                                            <option value="percent" @selected(old('discount_type', 'percent') === 'percent')>
                                                درصدی
                                            </option>
                                            <option value="fixed" @selected(old('discount_type') === 'fixed')>
                                                مبلغ ثابت
                                            </option>
                                        </select>

                                        @error('discount_type')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-xl-3 col-md-6">
                                    <div class="campaign-field">
                                        <label for="campaign-discount-value">مقدار تخفیف</label>

                                        <div class="campaign-input-with-suffix">
                                            <input type="text" inputmode="numeric" id="campaign-discount-value"
                                                name="discount_value" value="{{ old('discount_value') }}"
                                                placeholder="مبلغ یا درصد تخفیف"
                                                class="@error('discount_value') is-invalid @enderror">

                                            <span id="campaign-discount-suffix">٪</span>
                                        </div>

                                        @error('discount_value')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-xl-3 col-md-6">
                                    <div class="campaign-field campaign-max-discount-field">
                                        <label for="campaign-max-discount">سقف مبلغ تخفیف</label>

                                        <input type="text" inputmode="numeric" id="campaign-max-discount"
                                            name="max_discount_amount" value="{{ old('max_discount_amount') }}"
                                            placeholder="مبلغ به تومان"
                                            class="@error('max_discount_amount') is-invalid @enderror">

                                        @error('max_discount_amount')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                            </div>
                        </div>
                    </section>

                    {{-- زمان‌بندی --}}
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
                                <button type="button" data-shortcut="tonight">تا امشب</button>
                                <button type="button" data-shortcut="weekend">آخر هفته</button>
                                <button type="button" data-shortcut="7days">۷ روز</button>
                                <button type="button" data-shortcut="30days">۳۰ روز</button>
                            </div>

                            <div class="campaign-form-grid">

                                {{-- تاریخ و ساعت شروع --}}
                                <div class="campaign-field">
                                    <label for="campaign-start-date">
                                        تاریخ و ساعت شروع حراج
                                    </label>

                                    <input type="text" id="campaign-start-date" data-jdp
                                        data-jdp-target-value-input="#campaign-starts-at"
                                        data-jdp-target-value-type="gregorian" data-jdp-has-second="false"
                                        autocomplete="off" placeholder="انتخاب تاریخ و ساعت شروع"
                                        class="@error('starts_at') is-invalid @enderror">

                                    @error('starts_at')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- تاریخ و ساعت پایان --}}
                                <div class="campaign-field">
                                    <label for="campaign-end-date">
                                        تاریخ و ساعت پایان حراج
                                    </label>

                                    <input type="text" id="campaign-end-date" data-jdp
                                        data-jdp-target-value-input="#campaign-ends-at"
                                        data-jdp-target-value-type="gregorian" data-jdp-has-second="false"
                                        autocomplete="off" placeholder="انتخاب تاریخ و ساعت پایان"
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

                        <div class="campaign-card-header">
                            <div class="campaign-card-heading">
                                <span class="campaign-card-icon">
                                    <i class="bi bi-box-seam"></i>
                                </span>
                                <div>
                                    <h2>انتخاب محصولات</h2>
                                    <p>محصولات و دسته‌بندی‌های مشمول حراج را انتخاب کنید.</p>
                                </div>
                            </div>
                        </div>

                        <div class="campaign-card-body">

                            <div class="campaign-top-selection-row">
                                <div class="campaign-search-wrapper">
                                    <label for="campaign-search">جستجوی محصول</label>

                                    <div class="campaign-search-box">
                                        <i class="bi bi-search"></i>

                                        <input type="text" id="campaign-search"
                                            placeholder="نام محصول را وارد کنید..." autocomplete="off">

                                        <button type="button" id="campaign-search-clear" class="campaign-search-clear">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>

                                    <div id="campaign-search-dropdown" class="campaign-search-dropdown">
                                        <div id="campaign-category-suggestions"></div>
                                        <div id="campaign-product-suggestions"></div>
                                    </div>
                                </div>

                                <div class="campaign-category-browser">
                                    <button type="button" id="campaign-category-toggle"
                                        class="campaign-category-toggle">
                                        <i class="bi bi-grid"></i>
                                        انتخاب دسته‌بندی
                                    </button>
                                </div>

                            </div>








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

                                <div class="campaign-selected-toolbar">
                                    <div>
                                        <strong>محصولات انتخاب‌شده</strong>
                                        <span id="campaign-selected-count">۰ محصول</span>
                                    </div>


                                </div>

                                <div class="campaign-preview-summary">

                                    <div class="campaign-preview-summary-header">
                                        <strong>خلاصه حراج</strong>
                                        <span>تنظیمات مشترک محصولات انتخاب‌شده</span>
                                    </div>

                                    <div class="campaign-preview-summary-content">

                                        <div class="campaign-preview-categories">
                                            <span class="campaign-summary-label">دسته‌بندی‌های انتخاب‌شده</span>
                                            <div id="campaign-selected-categories">
                                                <span class="campaign-summary-empty">هنوز دسته‌بندی انتخاب نشده است</span>
                                            </div>
                                        </div>

                                        <div class="campaign-preview-discount">
                                            <span class="campaign-summary-label">تخفیف مشترک</span>
                                            <strong id="campaign-summary-discount">۲۰٪</strong>
                                        </div>

                                        <div class="campaign-preview-dates">
                                            <span class="campaign-summary-label">بازه زمانی حراج</span>
                                            <strong id="campaign-summary-dates">تاریخ شروع تا تاریخ پایان</strong>
                                        </div>

                                    </div>
                                </div>

                                <div class="campaign-products-preview">

                                    <div class="campaign-products-preview-header">
                                        <div>
                                            <strong>پیش‌نمایش محصولات</strong>
                                            <p>محصولات و تنوع‌های مشمول حراج</p>
                                        </div>

                                        <span id="campaign-preview-product-count">۰ محصول</span>
                                    </div>

                                    <div class="campaign-products-preview-table-wrapper">
                                        <table class="campaign-products-preview-table">
                                            <thead>
                                                <tr>
                                                    <th>نام محصول</th>
                                                    <th>تعداد تنوع</th>
                                                    <th>تخفیف</th>
                                                    <th>مشاهده تنوع‌ها</th>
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

                                <div id="campaign-selected-list" class="campaign-selected-list"></div>

                                <div id="campaign-selected-empty" class="campaign-empty-state">
                                    <i class="bi bi-basket"></i>
                                    <strong>هنوز محصولی انتخاب نشده است</strong>
                                    <p>از جستجو یا دسته‌بندی‌ها محصولات موردنظر را انتخاب کنید.</p>
                                </div>

                                <div class="campaign-exclusion-hint">
                                    <i class="bi bi-info-circle"></i>
                                    محصولات انتخاب‌شده در این بخش مشمول حراج خواهند شد.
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

            {{-- دکمه پایانی فرم --}}
            <div class="campaign-bottom-bar">
                <div id="campaign-validation-message"></div>

                <div class="campaign-bottom-actions">
                    <button type="button" id="campaign-activate" class="btn btn-success">
                        <i class="bi bi-check-circle"></i>
                        ایجاد و فعال‌سازی حراج
                    </button>
                </div>
            </div>

        </form>

        <div class="campaign-toast-container"></div>

    </div>

    {{-- مودال اختصاصی انتخاب دسته‌بندی --}}
    <div id="campaign-category-modal" class="campaign-category-modal" aria-hidden="true">

        <div class="campaign-category-modal-backdrop" data-category-close></div>

        <div class="campaign-category-modal-dialog" role="dialog" aria-modal="true"
            aria-labelledby="campaign-category-modal-title">

            <div class="campaign-category-modal-header">
                <div class="campaign-category-modal-heading">
                    <span class="campaign-category-modal-icon">
                        <i class="bi bi-grid"></i>
                    </span>

                    <div>
                        <h5 id="campaign-category-modal-title">انتخاب دسته‌بندی</h5>
                        <small>دسته‌بندی‌های موردنظر را انتخاب کنید</small>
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

                                <span>{{ $category->name }}</span>
                            </label>

                            @if ($category->children->isNotEmpty())
                                <div class="campaign-category-children">
                                    @foreach ($category->children as $child)
                                        <label class="campaign-category-child">
                                            <input type="checkbox" class="campaign-category-checkbox"
                                                value="{{ $child->id }}" data-category-id="{{ $child->id }}"
                                                data-parent-id="{{ $category->id }}">

                                            <span>{{ $child->name }}</span>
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
    </script>

    <script src="{{ asset('assets/js/admin/pages/discount-campaigns/create.js') }}"></script>
@endpush
