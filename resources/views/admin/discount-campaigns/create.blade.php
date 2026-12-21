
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

        <div class="campaign-layout">

            <main class="campaign-main">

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

                            {{-- اعمال حراج روی تمام محصولات --}}
                            <div class="campaign-all-products-row">
                                <div>
                                    <strong>اعمال حراج روی تمام محصولات</strong>
                                    <p>با فعال‌کردن این گزینه، تمام محصولات مشمول حراج می‌شوند.</p>
                                </div>

                                <label class="campaign-switch">
                                    <input type="checkbox" id="campaign-all-products">
                                    <span class="campaign-switch-slider"></span>
                                </label>
                            </div>

                            {{-- جستجوی محصول یا دسته‌بندی --}}
                            <div class="campaign-search-wrapper">
                                <label for="campaign-search">جستجوی محصول یا دسته‌بندی</label>

                                <div class="campaign-search-box">
                                    <i class="bi bi-search"></i>

                                    <input type="text" id="campaign-search"
                                        placeholder="نام محصول یا دسته‌بندی را وارد کنید..."
                                        autocomplete="off">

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

                            {{-- انتخاب از دسته‌بندی‌ها --}}
                            <div class="campaign-category-browser">

                                <button type="button" id="campaign-category-toggle"
                                    class="campaign-section-subtitle campaign-category-toggle"
                                    aria-expanded="false"
                                    aria-controls="campaign-category-list">

                                    <span>
                                        <i class="bi bi-grid"></i>
                                        انتخاب از دسته‌بندی‌ها
                                    </span>

                                    <i class="bi bi-chevron-down campaign-category-arrow"></i>
                                </button>

                            </div>

                        </div>

                        {{-- محدوده انتخاب و نمایش محصولات --}}
                        <div id="campaign-product-selection-area">

                            <div class="campaign-selected-toolbar">
                                <div>
                                    <strong>محصولات انتخاب‌شده</strong>
                                    <span id="campaign-selected-count">۰ محصول</span>
                                </div>

                                <div class="campaign-selected-actions">

                                    <select id="campaign-warning-filter">
                                        <option value="all">همه محصولات</option>
                                        <option value="warning">فقط دارای هشدار</option>
                                    </select>

                                    <button type="button" id="campaign-clear-selection"
                                        class="btn btn-sm btn-outline-danger">
                                        پاک‌کردن انتخاب‌ها
                                    </button>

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

                        </div>

                    </div>

                </section>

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
                        <div class="campaign-form-grid">

                            <div class="campaign-field campaign-field-full">
                                <label for="campaign-title">عنوان حراج</label>
                                <input type="text" id="campaign-title" name="title"
                                    placeholder="مثلاً حراج ویژه شب یلدا">
                            </div>

                            <div class="campaign-field">
                                <label for="campaign-discount-type">نوع تخفیف</label>
                                <select id="campaign-discount-type">
                                    <option value="percent">درصدی</option>
                                    <option value="fixed">مبلغ ثابت</option>
                                </select>
                            </div>

                            <div class="campaign-field">
                                <label for="campaign-discount-value">مقدار تخفیف</label>
                                <div class="campaign-input-with-suffix">
                                    <input type="number" id="campaign-discount-value" min="0"
                                        placeholder="مثلاً ۲۰">
                                    <span id="campaign-discount-suffix">٪</span>
                                </div>
                            </div>

                            <div class="campaign-field campaign-max-discount-field">
                                <label for="campaign-max-discount">سقف مبلغ تخفیف</label>
                                <input type="number" id="campaign-max-discount" min="0"
                                    placeholder="مبلغ به تومان">
                                <small>این گزینه فقط برای تخفیف درصدی کاربرد دارد.</small>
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

                        <div class="campaign-form-grid">

                            <div class="campaign-field">
                                <label for="campaign-start-date">تاریخ شروع</label>
                                <input type="text" id="campaign-start-date"
                                    data-jdp placeholder="انتخاب تاریخ شروع"
                                    autocomplete="off">
                            </div>

                            <div class="campaign-field">
                                <label for="campaign-start-time">ساعت شروع</label>
                                <input type="time" id="campaign-start-time" value="00:00">
                            </div>

                            <div class="campaign-field">
                                <label for="campaign-end-date">تاریخ پایان</label>
                                <input type="text" id="campaign-end-date"
                                    data-jdp placeholder="انتخاب تاریخ پایان"
                                    autocomplete="off">
                            </div>

                            <div class="campaign-field">
                                <label for="campaign-end-time">ساعت پایان</label>
                                <input type="time" id="campaign-end-time" value="23:59">
                            </div>

                        </div>

                        <div id="campaign-date-error" class="campaign-date-error"></div>

                        <div class="campaign-duration">
                            <i class="bi bi-clock"></i>
                            <span>مدت حراج:</span>
                            <strong id="campaign-duration-value">محاسبه نشده</strong>
                        </div>

                        <div class="campaign-shortcuts">
                            <span>انتخاب سریع:</span>

                            <button type="button" data-shortcut="tonight">تا امشب</button>
                            <button type="button" data-shortcut="weekend">آخر هفته</button>
                            <button type="button" data-shortcut="7days">۷ روز</button>
                            <button type="button" data-shortcut="30days">۳۰ روز</button>
                        </div>

                    </div>
                </section>

                {{-- تنظیمات بیشتر --}}
                <section class="campaign-card campaign-settings-card">

                    <div class="campaign-card-header">
                        <div class="campaign-card-heading">
                            <span class="campaign-card-icon">
                                <i class="bi bi-sliders"></i>
                            </span>
                            <div>
                                <h2>تنظیمات بیشتر</h2>
                                <p>توضیحات و تصویر حراج را وارد کنید.</p>
                            </div>
                        </div>
                    </div>

                    <div class="campaign-card-body">

                        <div class="campaign-field">
                            <label for="campaign-description">توضیحات حراج</label>
                            <textarea id="campaign-description" rows="4"
                                placeholder="توضیحات مربوط به این حراج..."></textarea>
                        </div>

                        <div class="campaign-field">
                            <label for="campaign-banner">تصویر بنر حراج</label>
                            <input type="file" id="campaign-banner" accept="image/*">
                        </div>

                    </div>
                </section>

            </main>

        </div>

        {{-- مودال انتخاب دسته‌بندی‌ها؛ خارج از ردیف انتخاب محصولات --}}
        <div class="modal fade" id="campaign-category-modal" tabindex="-1"
            aria-labelledby="campaign-category-modal-title" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="campaign-category-modal-title">
                            انتخاب دسته‌بندی‌ها
                        </h5>

                        <button type="button" class="btn-close ms-0"
                            data-bs-dismiss="modal" aria-label="بستن"></button>
                    </div>

                    <div class="modal-body">

                        <div id="campaign-category-list" class="campaign-category-list">

                            @foreach ($categories as $category)
                                <div class="campaign-category-item">

                                    <label>
                                        <input type="checkbox"
                                            class="campaign-category-checkbox"
                                            value="{{ $category->id }}"
                                            data-category-id="{{ $category->id }}">

                                        <span>{{ $category->name }}</span>
                                    </label>

                                    @if ($category->children->isNotEmpty())
                                        <div class="campaign-category-children">

                                            @foreach ($category->children as $child)
                                                <label>
                                                    <input type="checkbox"
                                                        class="campaign-category-checkbox"
                                                        value="{{ $child->id }}"
                                                        data-category-id="{{ $child->id }}">

                                                    <span>{{ $child->name }}</span>
                                                </label>
                                            @endforeach

                                        </div>
                                    @endif

                                </div>
                            @endforeach

                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-success"
                            data-bs-dismiss="modal">
                            تأیید انتخاب
                        </button>
                    </div>

                </div>
            </div>
        </div>

        {{-- نوار پایینی --}}
        <div class="campaign-bottom-bar">

            <div id="campaign-validation-message"></div>

            <div class="campaign-bottom-actions">

                <button type="button" id="campaign-save-draft"
                    class="btn btn-outline-secondary">
                    <i class="bi bi-save"></i>
                    ذخیره پیش‌نویس
                </button>

                <button type="button" id="campaign-activate"
                    class="btn btn-success">
                    <i class="bi bi-check-circle"></i>
                    ایجاد و فعال‌سازی حراج
                </button>

            </div>

        </div>

        {{-- مودال تأیید فعال‌سازی --}}
        <div class="modal fade" id="campaign-activate-modal" tabindex="-1"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">تأیید فعال‌سازی حراج</h5>
                        <button type="button" class="btn-close ms-0"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        آیا از ایجاد و فعال‌سازی این حراج اطمینان دارید؟
                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">
                            انصراف
                        </button>

                        <button type="button" id="campaign-confirm-activate"
                            class="btn btn-success">
                            تأیید و فعال‌سازی
                        </button>

                    </div>

                </div>
            </div>
        </div>

        {{-- مودال حذف --}}
        <div class="modal fade" id="campaign-delete-modal" tabindex="-1"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">حذف انتخاب</h5>
                        <button type="button" class="btn-close ms-0"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        آیا از حذف این مورد اطمینان دارید؟
                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">
                            انصراف
                        </button>

                        <button type="button" id="campaign-confirm-delete"
                            class="btn btn-danger">
                            حذف
                        </button>

                    </div>

                </div>
            </div>
        </div>

        <div class="campaign-toast-container"></div>

    </div>
@endsection

@push('scripts')

    <script>
        window.campaignProducts = @json($products->values());
        window.campaignCategories = @json($categories->values());
    </script>

    <script src="{{ asset('assets/js/admin/pages/discount-campaigns/create.js') }}"></script>

@endpush
