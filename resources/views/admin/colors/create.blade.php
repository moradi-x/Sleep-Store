
@extends('admin.layouts.app')

@section('title', 'افزودن رنگ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/colors.css') }}">
@endpush

@section('content')
<div class="color-page" dir="rtl">

    <div class="color-heading">
        <div>
            <h1>افزودن رنگ</h1>
            <p>اطلاعات رنگ جدید را وارد کنید.</p>
        </div>

        <a href="{{ route('admin.colors.index') }}" class="color-btn color-btn-light">
            <i class="bi bi-arrow-right"></i>
            بازگشت
        </a>
    </div>

    <div class="color-card color-form-card">
        <div class="color-card-heading">
            <div>
                <h2>اطلاعات رنگ</h2>
                <span>نام و کد رنگ موردنظر را مشخص کنید.</span>
            </div>
        </div>

        @include('admin.colors._form')
    </div>

</div>

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/colors.js') }}"></script>
@endpush
@endsection
