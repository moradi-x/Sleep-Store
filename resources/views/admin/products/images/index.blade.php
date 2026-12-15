
@extends('admin.layouts.app')

@section('title', 'مدیریت تصاویر محصول')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/product-images.css') }}">
@endpush

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">مدیریت تصاویر محصول</h4>
            <p class="text-muted mb-0">{{ $product->name }}</p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right"></i>
            بازگشت به محصولات
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- تصویر اصلی --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">تصویر اصلی محصول</h5>
        </div>

        <div class="card-body">
            @if ($product->main_image)
                <div class="main-image-preview mb-3">
                    <img
                        src="{{ asset('storage/' . $product->main_image) }}"
                        alt="{{ $product->name }}"
                    >
                </div>

                <form
                    action="{{ route('admin.products.images.main.destroy', $product) }}"
                    method="POST"
                    class="mb-3"
                    data-confirm="آیا از حذف تصویر اصلی محصول مطمئن هستید؟"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i>
                        حذف تصویر اصلی
                    </button>
                </form>
            @else
                <p class="text-muted">هنوز تصویر اصلی برای این محصول ثبت نشده است.</p>
            @endif

            <form
                action="{{ route('admin.products.images.main', $product) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="mb-3">
                    <label for="main_image" class="form-label">
                        {{ $product->main_image ? 'جایگزینی تصویر اصلی' : 'انتخاب تصویر اصلی' }}
                    </label>

                    <input
                        type="file"
                        name="main_image"
                        id="main_image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                    >

                    <small class="text-muted">
                        فرمت‌های مجاز: JPG، JPEG، PNG و WebP ـ حداکثر ۵ مگابایت
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-upload"></i>
                    ذخیره تصویر اصلی
                </button>
            </form>
        </div>
    </div>

    {{-- گالری تصاویر --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">گالری تصاویر</h5>
        </div>

        <div class="card-body">

            <form
                action="{{ route('admin.products.images.gallery', $product) }}"
                method="POST"
                enctype="multipart/form-data"
                class="mb-4"
            >
                @csrf

                <div class="mb-3">
                    <label for="images" class="form-label">
                        انتخاب تصاویر گالری
                    </label>

                    <input
                        type="file"
                        name="images[]"
                        id="images"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                        multiple
                        required
                    >

                    <small class="text-muted">
                        حداکثر ۲۰ تصویر در هر بار آپلود؛ هر تصویر حداکثر ۵ مگابایت
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-images"></i>
                    آپلود تصاویر
                </button>
            </form>

            <hr>

            @if ($product->images->isNotEmpty())
                <div class="row g-3">
                    @foreach ($product->images as $image)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="gallery-image-card">
                                <img
                                    src="{{ asset('storage/' . $image->image) }}"
                                    alt="{{ $product->name }}"
                                >

                                <form
                                    action="{{ route('admin.products.images.gallery.destroy', [$product, $image]) }}"
                                    method="POST"
                                    data-confirm="آیا از حذف این تصویر مطمئن هستید؟"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm w-100">
                                        <i class="bi bi-trash"></i>
                                        حذف تصویر
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-0">هنوز تصویری در گالری ثبت نشده است.</p>
            @endif

        </div>
    </div>

</div>

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/product-images.js') }}"></script>
@endpush
@endsection
