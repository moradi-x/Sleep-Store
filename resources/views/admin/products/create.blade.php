@extends('admin.layouts.app')

@section('title', 'افزودن محصول جدید')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/product/product-form.css') }}">
@endpush
@section('content')
    <div class="container-fluid product-form-page">
        {{-- سربرگ --}}
        <div class="product-form-header">
            <div class="product-form-heading">
                <h4>افزودن محصول جدید</h4>
                <p>ثبت اطلاعات اولیه محصول در فروشگاه</p>
            </div>

            <a href="{{ route('admin.products.index') }}" class="product-back-btn">
                <i class="bi bi-arrow-right"></i>
                <span>بازگشت به محصولات</span>
            </a>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0" style="color: #fff !important;">اطلاعات محصول</h5>
                </div>

                <div class="card-body">
                    @include('admin.products._form')
                </div>

                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                        انصراف
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i>
                        ثبت محصول
                    </button>
                </div>
            </div>

        </form>

    </div>
@endsection
