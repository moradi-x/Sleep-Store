
@php
    $isEdit = isset($brand);
@endphp

<form
    action="{{ $isEdit ? route('admin.brands.update', $brand) : route('admin.brands.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="brand-form"
    @if($isEdit) id="brand-edit-form" @endif
>
    @csrf

    @if($isEdit)
        @method('PUT')
    @endif

    {{-- نام برند --}}
    <div class="brand-form-group">
        <label for="name">نام برند <span>*</span></label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $brand->name ?? '') }}"
            placeholder="مثلاً ایران‌خواب"
            maxlength="255"
        >

        @error('name')
            <small class="brand-field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- لوگوی برند --}}
    <div class="brand-form-group">
        <label for="logo">لوگوی برند</label>

        <div class="brand-logo-upload">
            <input
                type="file"
                id="logo"
                name="logo"
                accept=".webp,image/webp"
            >

            <label for="logo" class="brand-upload-box">
                <i class="bi bi-cloud-arrow-up"></i>
                <strong>انتخاب فایل لوگو</strong>
                <span>فرمت مجاز WebP - حداکثر ۲ مگابایت</span>
            </label>

            <div class="brand-file-name" id="brand-file-name">
                فایلی انتخاب نشده است.
            </div>
        </div>

        <div class="brand-logo-preview" id="brand-logo-preview">
            @if($isEdit && $brand->logo)
                <img
                    src="{{ asset('storage/' . $brand->logo) }}"
                    alt="{{ $brand->name }}"
                    id="brand-logo-preview-image"
                >
                <span>لوگوی فعلی برند</span>
            @else
                <div class="brand-logo-placeholder" id="brand-logo-placeholder">
                    <i class="bi bi-image"></i>
                    <span>پیش‌نمایش لوگو</span>
                </div>

                <img
                    src=""
                    alt="پیش‌نمایش لوگو"
                    id="brand-logo-preview-image"
                    style="display: none;"
                >
            @endif
        </div>

        @error('logo')
            <small class="brand-field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- توضیحات --}}
    <div class="brand-form-group">
        <label for="description">توضیحات برند</label>

        <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="توضیحات اختیاری درباره برند..."
        >{{ old('description', $brand->description ?? '') }}</textarea>

        @error('description')
            <small class="brand-field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- ترتیب و وضعیت --}}
    <div class="brand-form-row">

        <div class="brand-form-group">
            <label for="sort_order">ترتیب نمایش</label>

            <input
                type="number"
                id="sort_order"
                name="sort_order"
                min="0"
                value="{{ old('sort_order', $brand->sort_order ?? 0) }}"
            >

            @error('sort_order')
                <small class="brand-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="brand-form-group">
            <label>وضعیت برند</label>

            <input type="hidden" name="is_active" value="0">

            <label class="brand-switch">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked((bool) old('is_active', $brand->is_active ?? true))
                >
                <span class="brand-switch-slider"></span>
                <span class="brand-switch-label">فعال باشد</span>
            </label>

            @error('is_active')
                <small class="brand-field-error">{{ $message }}</small>
            @enderror
        </div>

    </div>

    {{-- دکمه‌ها --}}
    <div class="brand-form-footer">
        <a href="{{ route('admin.brands.index') }}" class="brand-btn brand-btn-light">
            انصراف
        </a>

        <button type="submit" class="brand-btn brand-btn-primary">
            <i class="bi bi-check-lg"></i>
            {{ $isEdit ? 'ذخیره تغییرات' : 'ثبت برند' }}
        </button>
    </div>

</form>
