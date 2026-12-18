
@extends('admin.layouts.app')

@section('title', 'ویرایش محصول')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/product/product-form.css') }}">
@endpush

@section('content')
<div class="container-fluid product-form-page">

    {{-- سربرگ --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">ویرایش محصول</h4>
            <p class="text-muted mb-0">
                ویرایش اطلاعات: {{ $product->name }}
            </p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right"></i>
            بازگشت به محصولات
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product) }}"     enctype="multipart/form-data"
 method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">اطلاعات محصول</h5>
            </div>

            <div class="card-body">
                @include('admin.products._form', ['product' => $product])
            </div>

            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('admin.products.index') }}"
                   class="btn btn-outline-secondary">
                    انصراف
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i>
                    ذخیره تغییرات
                </button>
            </div>
        </div>

    </form>

</div>
@endsection
