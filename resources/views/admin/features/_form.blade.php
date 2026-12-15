
@php
    $isEdit = isset($feature);
@endphp

<form action="{{ $isEdit ? route('admin.features.update', $feature) : route('admin.features.store') }}"
      method="POST"
      class="feature-form"
      id="{{ $isEdit ? 'feature-edit-form' : 'feature-create-form' }}">

    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="feature-form-group">
        <label for="name">نام ویژگی <span>*</span></label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $feature->name ?? '') }}"
            placeholder="مثلاً رنگ، ارتفاع، جنس پارچه"
            class="@error('name') is-invalid @enderror"
        >

        @error('name')
            <small class="feature-field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="feature-form-footer">
        <button type="submit" class="feature-btn feature-btn-primary">
            {{ $isEdit ? 'ذخیره تغییرات' : 'ثبت ویژگی' }}
        </button>

        <a href="{{ route('admin.features.index') }}" class="feature-btn feature-btn-secondary">
            انصراف
        </a>
    </div>

</form>
