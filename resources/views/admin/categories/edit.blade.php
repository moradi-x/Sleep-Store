
@extends('admin.layouts.app')

@section('title', 'ویرایش دسته‌بندی')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/categories.css') }}">
@endpush

@section('content')
<div class="category-page" dir="rtl">

    <div class="category-heading">
        <div>
            <h1>ویرایش دسته‌بندی</h1>
            <p>اطلاعات دسته «{{ $category->name }}» را ویرایش کنید.</p>
        </div>

        <a href="{{ route('admin.categories.index') }}" class="category-btn category-btn-light">
            <i class="bi bi-arrow-right"></i>
            بازگشت
        </a>
    </div>

    @if($errors->any())
        <div class="category-alert category-alert-error">
            لطفاً خطاهای فرم را بررسی کنید.
        </div>
    @endif

    <div class="category-card category-form-card">
        <div class="category-card-heading">
            <div>
                <h2>اطلاعات دسته‌بندی</h2>
                <span>تغییرات موردنظر را اعمال کنید.</span>
            </div>
        </div>

        @include('admin.categories._form')
    </div>

</div>
@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/categories.js') }}"></script>
@endpush
@endsection
