
@extends('admin.layouts.app')

@section('title', 'افزودن ویژگی')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/features.css') }}">
@endpush

@section('content')
<div class="feature-page">

    <div class="feature-heading">
        <div>
            <h1>افزودن ویژگی</h1>
            <p>ثبت ویژگی جدید برای محصولات</p>
        </div>
    </div>

    <div class="feature-card feature-form-card">
        <div class="feature-card-heading">
            <h2>اطلاعات ویژگی</h2>
        </div>

        @include('admin.features._form')
    </div>

</div>
@endsection
