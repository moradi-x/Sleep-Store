@extends('admin.layouts.app')

@section('title', 'افزودن بنر')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/banners.css') }}">
@endpush

@section('content')
    <div class="banner-page" dir="rtl">

        <div class="banner-heading">
            <div>
                <h1>افزودن بنر جدید</h1>
                <p>تصویر، جایگاه و مقصد نمایش بنر را مشخص کنید.</p>
            </div>

            <a href="{{ route('admin.banners.index') }}" class="banner-btn banner-btn-light">
                <i class="bi bi-arrow-right"></i>
                بازگشت به بنرها
            </a>
        </div>

        <div class="banner-section">
            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- چهار فیلد در یک ردیف --}}
                <div class="banner-fields-grid">

                    {{-- جایگاه نمایش --}}
                    <div class="banner-form-group">
                        <label for="position">جایگاه نمایش</label>

                        <input type="hidden" name="position" id="position"
                            value="{{ old('position', request('position')) }}">

                        <div class="banner-readonly-field">
                            @php
                                $positionNames = [
                                    'top' => 'بالای سایت',
                                    'hero' => 'اسلایدر اصلی',
                                    'bottom' => 'پایین سایت',
                                ];

                                $currentPosition = old('position', request('position'));
                            @endphp

                            <span>{{ $positionNames[$currentPosition] ?? 'جایگاه نامشخص' }}</span>
                            <i class="bi bi-lock-fill"></i>
                        </div>

                        @error('position')
                            <small class="banner-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- نوع مقصد --}}
                    <div class="banner-form-group">
                        <label for="destination_type">نوع مقصد</label>

                        <select name="destination_type" id="destination_type" required>
                            <option value="all_products"
                                {{ old('destination_type', 'all_products') == 'all_products' ? 'selected' : '' }}>
                                همه محصولات
                            </option>

                            <option value="discounted" {{ old('destination_type') == 'discounted' ? 'selected' : '' }}>
                                محصولات تخفیف‌دار
                            </option>

                            <option value="latest" {{ old('destination_type') == 'latest' ? 'selected' : '' }}>
                                جدیدترین محصولات
                            </option>
                        </select>

                        @error('destination_type')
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
                                <input type="text" class="banner-multi-search" placeholder="جستجوی دسته‌بندی..."
                                    oninput="filterBannerOptions(this)">

                                <div class="banner-multi-options">
                                    @foreach ($categories as $category)
                                        <label class="banner-multi-option">
                                            <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                                                data-label="{{ ($category->parent ? $category->parent->name . ' / ' : '') . $category->name }}"
                                                {{ in_array($category->id, old('categories', [])) ? 'checked' : '' }}>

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
                            <button type="button" class="banner-multi-toggle" onclick="toggleBannerDropdown('brandMulti')">
                                <span class="banner-multi-label">انتخاب برند</span>
                                <span>⌄</span>
                            </button>

                            <div class="banner-multi-menu">
                                <input type="text" class="banner-multi-search" placeholder="جستجوی برند..."
                                    oninput="filterBannerOptions(this)">

                                <div class="banner-multi-options">
                                    @foreach ($brands as $brand)
                                        <label class="banner-multi-option">
                                            <input type="checkbox" name="brands[]" value="{{ $brand->id }}"
                                                data-label="{{ $brand->name }}"
                                                {{ in_array($brand->id, old('brands', [])) ? 'checked' : '' }}>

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
                                <input type="checkbox" name="is_active" value="1"
                                    {{ old('is_active', '1') ? 'checked' : '' }}>

                                <span class="switch-track"></span>
                            </label>
                        </div>

                        @error('is_active')
                            <small class="banner-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>


                {{-- ردیف اول: انتخاب تصویر --}}
                <div class="banner-form-group banner-image-upload-row">
                    <label for="image">انتخاب تصویر بنر</label>

                    <div class="banner-image-upload">
                        <input type="file" name="image" id="image"
                            accept="image/jpeg,image/png,image/webp,image/gif" onchange="previewBannerImage(event)">
                    </div>

                    <small>JPG، PNG یا WEBP ـ حداکثر ۵ مگابایت</small>

                    @error('image')
                        <small class="banner-field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- پیش‌نمایش و راهنمای ابعاد --}}
                <div class="banner-image-layout">

                    {{-- سمت راست: پیش‌نمایش تصویر --}}
                    <div class="banner-live-preview">
                        <strong class="banner-preview-title">پیش‌نمایش بنر</strong>

                        <div class="banner-image-preview-large" id="bannerPreviewContainer">

                            <img id="bannerImagePreview" src="" alt="پیش‌نمایش بنر" style="display: none;">

                            <span id="bannerPreviewEmpty">
                                <i class="bi bi-image"></i>
                                تصویر انتخاب‌شده اینجا نمایش داده می‌شود
                            </span>

                        </div>
                    </div>

                    {{-- سمت چپ: راهنمای ابعاد --}}
                    <div class="banner-size-guide">
                        <strong>راهنمای ابعاد تصویر</strong>

                        <div class="banner-size-preview">

                            <div id="bannerSizeShape" class="banner-size-shape banner-shape-top">
                                <span></span>
                            </div>

                            <div>
                                <strong id="bannerSizeText">
                                    جایگاه را انتخاب کنید.
                                </strong>

                                <small id="bannerSizeDescription">
                                    ابعاد پیشنهادی طراحی بنر
                                </small>
                            </div>

                        </div>

                        <div class="banner-size-note">
                            <i class="bi bi-info-circle"></i>
                            <span>
                                بهتر است تصویر را با ابعاد پیشنهادی طراحی کنید.
                                در صورت متفاوت بودن نسبت تصویر، ممکن است بخشی از تصویر برش بخورد.
                            </span>
                        </div>

                    </div>

                </div>




                {{-- دکمه‌ها --}}
                <div class="banner-form-actions">

                    <button type="submit" class="banner-btn banner-btn-primary">
                        <i class="bi bi-check-lg"></i>
                        ثبت بنر
                    </button>

                    <a href="{{ route('admin.banners.index') }}" class="banner-btn banner-btn-light">
                        انصراف
                    </a>

                </div>

            </form>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        // پیش‌نمایش تصویر
        function previewBannerImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('bannerImagePreview');
            const empty = document.getElementById('bannerPreviewEmpty');

            if (!file) return;

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
            empty.style.display = 'none';
        }

        // راهنمای ابعاد تصویر بر اساس جایگاه بنر
        const positionInput = document.getElementById('position');
        const sizeText = document.getElementById('bannerSizeText');
        const sizeDescription = document.getElementById('bannerSizeDescription');
        const sizeShape = document.getElementById('bannerSizeShape');

        function updateBannerSize() {
            const sizes = {
                top: {
                    text: '۱۹۲۰ × ۵۰ پیکسل',
                    shape: 'banner-shape-top'
                },
                hero: {
                    text: '۱۹۲۰ × ۳۷۰ پیکسل',
                    shape: 'banner-shape-hero'
                },
                bottom: {
                    text: '۱۱۲۰ × ۲۲۰ پیکسل',
                    description: 'هر بنر پایین سایت؛ موبایل: ارتفاع ۱۴۰ و موبایل کوچک: ۱۲۰ پیکسل',
                    shape: 'banner-shape-bottom'
                }
            };

            const selected = sizes[positionInput.value];

            if (!selected) {
                sizeText.textContent = 'جایگاه نامشخص';
                sizeDescription.textContent = 'ابعاد پیشنهادی طراحی بنر';
                sizeShape.className = 'banner-size-shape';
                return;
            }

            sizeText.textContent = selected.text;
            sizeDescription.textContent = selected.description;
            sizeShape.className = 'banner-size-shape ' + selected.shape;
        }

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
                option.style.display = option.textContent.toLowerCase().includes(search) ?
                    'flex' :
                    'none';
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
                    label.textContent = container.id === 'categoryMulti' ?
                        'انتخاب دسته‌بندی' :
                        'انتخاب برند';
                }
            });
        }

        document.querySelectorAll('.banner-multi input[type="checkbox"]').forEach(input => {
            input.addEventListener('change', updateBannerMultiLabels);
        });

        // بستن منو با کلیک بیرون از آن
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
