
@php
    $isEdit = isset($color);
@endphp

<form
    action="{{ $isEdit ? route('admin.colors.update', $color) : route('admin.colors.store') }}"
    method="POST"
    class="color-form"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    {{-- نام رنگ --}}
    <div class="color-form-group">
        <label for="name">نام رنگ <span>*</span></label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $color->name ?? '') }}"
            placeholder="مثلاً سفید، کرم، طوسی"
            maxlength="100"
        >

        @error('name')
            <small class="color-field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- کد رنگ --}}
    <div class="color-form-group">
        <label for="hex_code">کد رنگ HEX <span>*</span></label>

        <div class="color-picker-wrapper">
            <input
                type="color"
                id="color-picker"
                value="{{ old('hex_code', $color->hex_code ?? ' rgb(49, 95, 67) ') }}"
                aria-label="انتخاب رنگ"
            >

            <input
                type="text"
                id="hex_code"
                name="hex_code"
                value="{{ old('hex_code', $color->hex_code ?? ' rgb(49, 95, 67) ') }}"
                placeholder="#FFFFFF"
                maxlength="7"
                dir="ltr"
            >
        </div>

        <small class="color-form-hint">
            می‌توانید از انتخابگر رنگ استفاده کنید یا کد HEX را وارد کنید.
            نمونه: #FFFFFF
        </small>

        @error('hex_code')
            <small class="color-field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- وضعیت --}}
    <div class="color-form-group">
        <label>وضعیت رنگ</label>

        <input type="hidden" name="is_active" value="0">

        <label class="color-switch">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked((bool) old('is_active', $color->is_active ?? true))
            >
            <span class="color-switch-slider"></span>
            <span class="color-switch-label">فعال باشد</span>
        </label>

        @error('is_active')
            <small class="color-field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- دکمه‌ها --}}
    <div class="color-form-footer">
        <a href="{{ route('admin.colors.index') }}" class="color-btn color-btn-light">
            انصراف
        </a>

        <button type="submit" class="color-btn color-btn-primary">
            <i class="bi bi-check-lg"></i>
            {{ $isEdit ? 'ذخیره تغییرات' : 'ثبت رنگ' }}
        </button>
    </div>

</form>
