@php
    $isEdit = isset($category);
@endphp

<form action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
    method="POST" class="category-form" @if ($isEdit) id="category-edit-form" @endif>

    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="category-form-group">
        <label for="name">نام دسته‌بندی <span>*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}"
            placeholder="مثلاً کالای خواب" maxlength="255">
        @error('name')
            <small class="category-field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="category-form-group">
        <label for="parent_id">دسته والد</label>
        <select name="parent_id" id="parent_id">
            <option value="">دسته اصلی (بدون والد)</option>

            @foreach ($parents as $parent)
                <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id ?? '') === (string) $parent->id)>
                    {{ $parent->name }}
                </option>
            @endforeach
        </select>

        <small class="category-field-hint">
            اگر دسته والد انتخاب نکنید، این دسته به‌عنوان دسته اصلی ثبت می‌شود.
        </small>

        @error('parent_id')
            <small class="category-field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="category-form-row">
        <div class="category-form-group">
            <label for="sort_order">ترتیب نمایش</label>
            <input type="number" id="sort_order" name="sort_order" min="0"
                value="{{ old('sort_order', $category->sort_order ?? 0) }}">
            @error('sort_order')
                <small class="category-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="category-form-group">
            <label>وضعیت دسته‌بندی</label>

            <input type="hidden" name="is_active" value="0">

            <label class="category-switch">
                <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $category->is_active ?? true))>
                <span class="category-switch-slider"></span>
                <span class="category-switch-label">فعال باشد</span>
            </label>

            @error('is_active')
                <small class="category-field-error">{{ $message }}</small>
            @enderror
        </div>
    </div>

    {{-- ویژگی‌های دسته‌بندی --}}
    <div class="category-form-group category-features-group">
        <label>ویژگی‌های این دسته‌بندی</label>

        @if ($features->isEmpty())
            <small class="category-field-hint">
                هنوز ویژگی‌ای ثبت نشده است. ابتدا از بخش مدیریت ویژگی‌ها، ویژگی ایجاد کنید.
            </small>
        @else
            @php
                $selectedFeatures = old('features', isset($category) ? $category->features->pluck('id')->all() : []);
            @endphp

            <div class="category-features-list">
                @foreach ($features as $feature)
                    <label class="category-feature-option">
                        <input type="checkbox" name="features[]" value="{{ $feature->id }}"
                            @checked(in_array($feature->id, $selectedFeatures))>

                        <span>{{ $feature->name }}</span>
                    </label>
                @endforeach
            </div>

            <small class="category-field-hint">
                ویژگی‌هایی را انتخاب کنید که برای محصولات این دسته‌بندی کاربرد دارند.
            </small>
        @endif

        @error('features')
            <small class="category-field-error">{{ $message }}</small>
        @enderror

        @error('features.*')
            <small class="category-field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="category-form-footer">
        <a href="{{ route('admin.categories.index') }}" class="category-btn category-btn-light">
            انصراف
        </a>

        <button type="submit" class="category-btn category-btn-primary">
            <i class="bi bi-check-lg"></i>
            {{ $isEdit ? 'ذخیره تغییرات' : 'ثبت دسته‌بندی' }}
        </button>
    </div>
</form>
