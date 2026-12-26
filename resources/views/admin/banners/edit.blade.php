
@extends('admin.layouts.app')

@section('title', 'ویرایش بنر')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/banners.css') }}">
@endpush

@section('content')
    <div class="banner-page" dir="rtl">

        <div class="banner-heading">
            <div>
                <h1>ویرایش بنر</h1>
                <p>تصویر، جایگاه و مقصد نمایش بنر را ویرایش کنید.</p>
            </div>

            <a href="{{ route('admin.banners.index') }}" class="banner-btn banner-btn-light">
                <i class="bi bi-arrow-right"></i>
                بازگشت به بنرها
            </a>
        </div>

        @if ($errors->any())
            <div class="banner-alert banner-alert-error">
                <i class="bi bi-exclamation-circle"></i>
                لطفاً خطاهای فرم را بررسی کنید.
            </div>
        @endif

        <div class="banner-section">

            <form action="{{ route('admin.banners.update', $banner) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @php
                    $selectedCategories = old(
                        'categories',
                        $banner->categories->pluck('id')->toArray()
                    );

                    $selectedBrands = old(
                        'brands',
                        $banner->brands->pluck('id')->toArray()
                    );
                @endphp

                {{-- ردیف اول: جایگاه، دسته‌بندی و برند --}}
               {{-- چهار فیلد در یک ردیف --}}
<div class="banner-fields-grid">

    {{-- جایگاه نمایش --}}
    <div class="banner-form-group">
        <label for="position">جایگاه نمایش</label>

       <input type="hidden" name="position" value="{{ $banner->position }}">

<div class="banner-readonly-field">
    @php
        $positionNames = [
            'top' => 'بالای سایت',
            'hero' => 'اسلایدر اصلی',
            'bottom' => 'پایین سایت',
        ];
    @endphp

    <span>{{ $positionNames[$banner->position] ?? 'جایگاه نامشخص' }}</span>
    <i class="bi bi-lock-fill"></i>
</div>

        @error('position')
            <small class="banner-field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- دسته‌بندی مقصد --}}
    <div class="banner-form-group">
        <label>دسته‌بندی مقصد</label>

        <div class="banner-multi" id="categoryMulti">
            <button type="button" class="banner-multi-toggle"
                onclick="toggleBannerDropdown('categoryMulti')">
                <span class="banner-multi-label">انتخاب دسته‌بندی</span>
                <span>⌄</span>
            </button>

            <div class="banner-multi-menu">
                <input type="text" class="banner-multi-search"
                    placeholder="جستجوی دسته‌بندی..."
                    oninput="filterBannerOptions(this)">

                <div class="banner-multi-options">
                    @foreach ($categories as $category)
                        <label class="banner-multi-option">
                            <input type="checkbox"
                                name="categories[]"
                                value="{{ $category->id }}"
                                data-label="{{ ($category->parent ? $category->parent->name . ' / ' : '') . $category->name }}"
                                {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}>

                            <span>
                                {{ $category->parent ? $category->parent->name . ' / ' : '' }}{{ $category->name }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        @error('categories')
            <small class="banner-field-error">{{ $message }}</small>
        @enderror

        @error('categories.*')
            <small class="banner-field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- برند مقصد --}}
    <div class="banner-form-group">
        <label>برند مقصد</label>

        <div class="banner-multi" id="brandMulti">
            <button type="button" class="banner-multi-toggle"
                onclick="toggleBannerDropdown('brandMulti')">
                <span class="banner-multi-label">انتخاب برند</span>
                <span>⌄</span>
            </button>

            <div class="banner-multi-menu">
                <input type="text" class="banner-multi-search"
                    placeholder="جستجوی برند..."
                    oninput="filterBannerOptions(this)">

                <div class="banner-multi-options">
                    @foreach ($brands as $brand)
                        <label class="banner-multi-option">
                            <input type="checkbox"
                                name="brands[]"
                                value="{{ $brand->id }}"
                                data-label="{{ $brand->name }}"
                                {{ in_array($brand->id, $selectedBrands) ? 'checked' : '' }}>

                            <span>{{ $brand->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        @error('brands')
            <small class="banner-field-error">{{ $message }}</small>
        @enderror

        @error('brands.*')
            <small class="banner-field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- وضعیت نمایش --}}
    <div class="banner-form-group">
        <label>وضعیت نمایش</label>

        <div class="banner-status-control">
            <span class="banner-status-text">فعال باشد</span>

            <label class="banner-ios-switch">
                <input type="checkbox"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $banner->is_active) ? 'checked' : '' }}>

                <span class="switch-track"></span>
            </label>
        </div>

        @error('is_active')
            <small class="banner-field-error">{{ $message }}</small>
        @enderror
    </div>

</div>

                {{-- تصویر فعلی --}}
                <div class="banner-current-image">
                    <span>تصویر فعلی بنر</span>
                    <img src="{{ asset('storage/' . $banner->image) }}"
                        alt="تصویر فعلی بنر">
                </div>

                {{-- انتخاب تصویر جدید --}}
                <div class="banner-form-group banner-image-upload-row">
                    <label for="image">انتخاب تصویر جدید</label>

                    <div class="banner-image-upload">
                        <input type="file"
                            name="image"
                            id="image"
                            accept="image/jpeg,image/png,image/webp,image/gif"
                            onchange="previewBannerImage(event)">
                    </div>

                    <small>JPG، PNG، WEBP یا GIF ـ حداکثر ۵ مگابایت</small>

                    @error('image')
                        <small class="banner-field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- پیش‌نمایش و راهنمای ابعاد --}}
                <div class="banner-image-layout">

                    {{-- سمت راست: پیش‌نمایش --}}
                    <div class="banner-live-preview">
                        <strong class="banner-preview-title">پیش‌نمایش تصویر جدید</strong>

                        <div class="banner-image-preview-large"
                            id="bannerPreviewContainer">

                            <img id="bannerImagePreview"
                                src="{{ asset('storage/' . $banner->image) }}"
                                alt="پیش‌نمایش بنر">

                            <span id="bannerPreviewEmpty" style="display:none;">
                                <i class="bi bi-image"></i>
                                تصویر انتخاب‌شده اینجا نمایش داده می‌شود
                            </span>
                        </div>
                    </div>

                    {{-- سمت چپ: راهنمای ابعاد --}}
                    <div class="banner-size-guide">
                        <strong>راهنمای ابعاد تصویر</strong>

                        <div class="banner-size-preview">
                            <div id="bannerSizeShape"
                                class="banner-size-shape banner-shape-top">
                                <span></span>
                            </div>

                            <div>
                                <strong id="bannerSizeText">
                                    جایگاه را انتخاب کنید.
                                </strong>

                                <small>ابعاد پیشنهادی طراحی بنر</small>
                            </div>
                        </div>
                    </div>

                </div>

            

                {{-- دکمه‌ها --}}
                <div class="banner-form-actions">

                    <button type="submit" class="banner-btn banner-btn-primary">
                        <i class="bi bi-check-lg"></i>
                        ذخیره تغییرات
                    </button>

                    <a href="{{ route('admin.banners.index') }}"
                        class="banner-btn banner-btn-light">
                        انصراف
                    </a>

                </div>

            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // پیش‌نمایش تصویر جدید
        function previewBannerImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('bannerImagePreview');
            const empty = document.getElementById('bannerPreviewEmpty');

            if (!file) return;

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
            empty.style.display = 'none';
        }

        // راهنمای ابعاد تصویر
        const positionSelect = document.getElementById('position');
        const sizeText = document.getElementById('bannerSizeText');

        function updateBannerSize() {
            const sizes = {
                top: {
                    text: 'بالای سایت: ۱۹۲۰ × ۱۲۰ پیکسل',
                    shape: 'banner-shape-top'
                },
                hero: {
                    text: 'اسلایدر اصلی: ۱۹۲۰ × ۶۰۰ پیکسل',
                    shape: 'banner-shape-hero'
                },
                bottom: {
                    text: 'پایین سایت: ۹۰۰ × ۳۰۰ پیکسل',
                    shape: 'banner-shape-bottom'
                }
            };

            const selected = sizes[positionSelect.value];
            const shape = document.getElementById('bannerSizeShape');

            sizeText.textContent = selected
                ? selected.text
                : 'جایگاه را انتخاب کنید.';

            shape.className = 'banner-size-shape ' +
                (selected ? selected.shape : 'banner-shape-top');
        }

        positionSelect.addEventListener('change', updateBannerSize);
        updateBannerSize();

        // باز و بسته کردن منوی انتخاب چندگانه
        function toggleBannerDropdown(id) {
            document.querySelectorAll('.banner-multi').forEach(item => {
                if (item.id !== id) {
                    item.classList.remove('open');
                }
            });

            document.getElementById(id).classList.toggle('open');
        }

        // جستجو در گزینه‌ها
        function filterBannerOptions(input) {
            const search = input.value.trim().toLowerCase();
            const options = input.parentElement.querySelectorAll('.banner-multi-option');

            options.forEach(option => {
                option.style.display = option.textContent.toLowerCase().includes(search)
                    ? 'flex'
                    : 'none';
            });
        }

        // به‌روزرسانی عنوان انتخاب‌ها
        function updateBannerMultiLabels() {
            document.querySelectorAll('.banner-multi').forEach(container => {
                const selected = container.querySelectorAll('input[type="checkbox"]:checked');
                const label = container.querySelector('.banner-multi-label');

                if (selected.length) {
                    label.textContent = selected.length + ' مورد انتخاب شده';
                } else {
                    label.textContent = container.id === 'categoryMulti'
                        ? 'انتخاب دسته‌بندی'
                        : 'انتخاب برند';
                }
            });
        }

        document.querySelectorAll('.banner-multi input[type="checkbox"]').forEach(input => {
            input.addEventListener('change', updateBannerMultiLabels);
        });

        // بستن منو با کلیک بیرون
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.banner-multi')) {
                document.querySelectorAll('.banner-multi').forEach(item => {
                    item.classList.remove('open');
                });
            }
        });

        updateBannerMultiLabels();
    </script>
@endpush
