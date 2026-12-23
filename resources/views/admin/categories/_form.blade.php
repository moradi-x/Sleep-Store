
@php
    $isEdit = isset($category);

    $selectedFeatures = old(
        'features',
        $isEdit ? $category->features->pluck('id')->all() : []
    );

    $currentImage = $isEdit ? $category->image : null;
@endphp

<form action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="category-form"
      @if ($isEdit) id="category-edit-form" @endif>

    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    {{-- ردیف اول: اطلاعات اصلی --}}
    <section class="category-form-section">

        <div class="category-section-title">
            <div class="category-section-icon">
                <i class="bi bi-info-circle"></i>
            </div>
            <div>
                <h3>اطلاعات اصلی</h3>
                <p>نام، دسته والد و ترتیب نمایش را مشخص کنید.</p>
            </div>
        </div>

        <div class="category-main-fields">

            {{-- نام دسته --}}
            <div class="category-form-group">
                <label for="name">نام دسته‌بندی <span>*</span></label>

                <div class="category-input-wrapper">
                    <i class="bi bi-tag"></i>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $category->name ?? '') }}"
                           placeholder="مثلاً تشک طبی"
                           maxlength="255">
                </div>

                @error('name')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- دسته والد --}}
            <div class="category-form-group">
                <label for="parent_id">دسته والد</label>

                <div class="category-input-wrapper">
                    <i class="bi bi-diagram-3"></i>
                    <select name="parent_id" id="parent_id">
                        <option value="">دسته اصلی (بدون والد)</option>

                        @foreach ($parents as $parent)
                            <option value="{{ $parent->id }}"
                                @selected((string) old('parent_id', $category->parent_id ?? '') === (string) $parent->id)>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @error('parent_id')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- ترتیب نمایش --}}
            <div class="category-form-group">
                <label for="sort_order">ترتیب نمایش</label>

                <div class="category-input-wrapper">
                    <i class="bi bi-sort-numeric-down"></i>
                    <input type="number"
                           id="sort_order"
                           name="sort_order"
                           min="0"
                           value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                           placeholder="0">
                </div>

                @error('sort_order')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>
    </section>

    {{-- ردیف دوم: ویژگی‌ها و وضعیت --}}
    <section class="category-form-section">

        <div class="category-section-title">
            <div class="category-section-icon">
                <i class="bi bi-sliders"></i>
            </div>
            <div>
                <h3>تنظیمات دسته‌بندی</h3>
                <p>ویژگی‌های مرتبط و وضعیت نمایش دسته را تعیین کنید.</p>
            </div>
        </div>

        <div class="category-settings-grid">

            {{-- ویژگی‌ها --}}
            <div class="category-settings-box">
                <div class="category-settings-heading">
                    <strong><i class="bi bi-ui-checks"></i> ویژگی‌های دسته‌بندی</strong>
                    <span>انتخاب ویژگی‌های مرتبط با محصولات</span>
                </div>

                @if ($features->isEmpty())
                    <div class="category-no-features">
                        <i class="bi bi-info-circle"></i>
                        هنوز ویژگی‌ای ثبت نشده است.
                    </div>
                @else
                    <div class="category-features-list">
                        @foreach ($features as $feature)
                            <label class="category-feature-option">
                                <input type="checkbox"
                                       name="features[]"
                                       value="{{ $feature->id }}"
                                       @checked(in_array($feature->id, $selectedFeatures))>
                                <span>{{ $feature->name }}</span>
                                <i class="bi bi-check2"></i>
                            </label>
                        @endforeach
                    </div>
                @endif

                @error('features')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror

                @error('features.*')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- وضعیت --}}
            <div class="category-settings-box category-status-box">
                <div class="category-settings-heading">
                    <strong><i class="bi bi-toggle-on"></i> وضعیت دسته‌بندی</strong>
                    <span>تعیین وضعیت نمایش در فروشگاه</span>
                </div>

                <input type="hidden" name="is_active" value="0">

                <label class="category-status-control">
                    <span class="category-status-icon">
                        <i class="bi bi-eye"></i>
                    </span>

                    <span class="category-status-text">
                        <strong>فعال بودن دسته‌بندی</strong>
                        <small>این دسته در فروشگاه نمایش داده شود.</small>
                    </span>

                    <span class="category-switch">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               @checked((bool) old('is_active', $category->is_active ?? true))>
                        <span class="category-switch-slider"></span>
                    </span>
                </label>

                @error('is_active')
                    <small class="category-field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>
    </section>

    {{-- ردیف سوم: تصویر --}}
    <section class="category-form-section">

        <div class="category-section-title">
            <div class="category-section-icon">
                <i class="bi bi-image"></i>
            </div>
            <div>
                <h3>تصویر دسته‌بندی</h3>
                <p>تصویری انتخاب کنید که معرف این دسته در فروشگاه باشد.</p>
            </div>
        </div>

        <div class="category-image-upload">

            <input type="file"
                   id="image"
                   name="image"
                   accept="image/jpeg,image/png,image/webp"
                   class="category-image-input">

            <label for="image" class="category-image-dropzone">

                <div class="category-image-preview" id="category-image-preview">

                    @if ($currentImage)
                        <img src="{{ asset('storage/' . $currentImage) }}"
                             alt="تصویر دسته‌بندی"
                             id="category-preview-img">
                    @else
                        <div class="category-image-placeholder" id="category-image-placeholder">
                            <span class="category-upload-icon">
                                <i class="bi bi-cloud-arrow-up"></i>
                            </span>
                            <strong>تصویر دسته‌بندی را انتخاب کنید</strong>
                            <small>برای انتخاب تصویر کلیک کنید</small>
                        </div>
                    @endif

                </div>

                <div class="category-image-details">
                    <strong>بارگذاری تصویر جدید</strong>
                    <p>
                        تصویر مناسب دسته‌بندی خود را از دستگاه انتخاب کنید.
                        این تصویر در بخش‌های مختلف فروشگاه نمایش داده می‌شود.
                    </p>

                    <span class="category-upload-button">
                        <i class="bi bi-folder2-open"></i>
                        انتخاب تصویر
                    </span>

                    <small>فرمت مجاز: JPG، PNG و WebP</small>
                </div>

            </label>

            @error('image')
                <small class="category-field-error">{{ $message }}</small>
            @enderror

            @if ($isEdit && $currentImage)
                <label class="category-image-remove">
                    <input type="checkbox"
                           name="remove_image"
                           value="1"
                           @checked(old('remove_image'))>
                    <i class="bi bi-trash3"></i>
                    حذف تصویر فعلی
                </label>
            @endif

        </div>
    </section>

    {{-- دکمه‌ها --}}
    <div class="category-form-footer">
        <a href="{{ route('admin.categories.index') }}"
           class="category-btn category-btn-light">
            انصراف
        </a>

        <button type="submit" class="category-btn category-btn-primary">
            <i class="bi bi-check-lg"></i>
            {{ $isEdit ? 'ذخیره تغییرات' : 'ثبت دسته‌بندی' }}
        </button>
    </div>

</form>
