
@extends('admin.layouts.app')

@section('title', 'افزودن برند')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/brands.css') }}">
@endpush

@section('content')
<div class="brand-page" dir="rtl">

    <div class="brand-heading">
        <div>
            <h1>افزودن برند</h1>
            <p>اطلاعات برند جدید را وارد کنید.</p>
        </div>

        <a href="{{ route('admin.brands.index') }}" class="brand-btn brand-btn-light">
            <i class="bi bi-arrow-right"></i>
            بازگشت
        </a>
    </div>

    <div class="brand-card brand-form-card">
        <div class="brand-card-heading">
            <div>
                <h2>اطلاعات برند</h2>
                <span>مشخصات برند جدید را وارد کنید.</span>
            </div>
        </div>

        @include('admin.brands._form')
    </div>

</div>

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/brands.js') }}"></script>
@endpush
@endsection
