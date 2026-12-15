@extends('admin.layouts.app')

@section('title', 'ویرایش ویژگی')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/features.css') }}">
@endpush

@section('content')
    <div class="feature-page">

        <div class="feature-heading">
            <div>
                <h1>ویرایش ویژگی</h1>
                <p>ویرایش اطلاعات ویژگی {{ $feature->name }}</p>
            </div>
        </div>

        @if (session('success'))
            <div class="feature-alert feature-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="feature-alert feature-alert-error">
                لطفاً خطاهای فرم را بررسی کنید.
            </div>
        @endif

        <div class="feature-card feature-form-card">
            <div class="feature-card-heading">
                <h2>اطلاعات ویژگی</h2>
            </div>

            @include('admin.features._form', ['feature' => $feature])
        </div>

    </div>

    @push('scripts')
    <script src="{{ asset('assets/js/admin/pages/features.js') }}"></script>
@endpush
@endsection
