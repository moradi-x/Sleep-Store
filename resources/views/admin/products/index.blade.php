@extends('admin.layouts.app')

@section('title', 'مدیریت محصولات')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/products.css') }}">
@endpush

@section('content')
    <div class="container-fluid products-page">

        {{-- سربرگ --}}
        <div class="page-header">
            <div>
                <h4 class="page-title">مدیریت محصولات</h4>
                <p class="text-muted mb-0 mt-2">مدیریت و مشاهده محصولات فروشگاه</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="btn-add-product">
                <i class="bi bi-plus-lg"></i>
                افزودن محصول جدید
            </a>
        </div>

        {{-- پیام موفقیت --}}
        @if (session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif


      {{-- جستجو و فیلتر محصولات --}}
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.products.index') }}" method="GET">
            <div class="product-filters">

                {{-- جستجو --}}
                <div class="product-search-group">
                    <div class="product-search-input">
                        <label for="search" class="form-label">جستجوی محصول</label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="نام محصول یا اسلاگ..."
                        >
                    </div>

                    <button type="submit" class="btn btn-search">
                        <i class="bi bi-search"></i>
                        جستجو
                    </button>

                    @if (request()->filled('search') || request()->filled('status') || request()->filled('category_id'))
                        <a href="{{ route('admin.products.index') }}" class="btn btn-clear">
                            <i class="bi bi-x-lg"></i>
                            پاک کردن
                        </a>
                    @endif
                </div>

                {{-- فیلتر وضعیت --}}
                <div class="product-filter-item">
                    <label for="status" class="form-label">وضعیت محصول</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">همه وضعیت‌ها</option>
                        <option value="1" @selected(request('status') === '1')>فعال</option>
                        <option value="0" @selected(request('status') === '0')>غیرفعال</option>
                    </select>
                </div>

                {{-- فیلتر دسته‌بندی --}}
                <div class="product-filter-item">
                    <label for="category_id" class="form-label">دسته‌بندی</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">همه دسته‌بندی‌ها</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected((string) request('category_id') === (string) $category->id)
                            >
                                {{ $category->parent ? $category->parent->name . ' / ' . $category->name : $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </form>
    </div>
</div>

        {{-- جدول محصولات --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">فهرست محصولات</h5>
                <span class="text-muted small">
                    تعداد نتایج: {{ $products->total() }}
                </span>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>تصویر</th>
                                <th>نام محصول</th>
                                <th>دسته‌بندی</th>
                                <th>برند</th>
                                <th>واریشن‌ها</th>
                                <th>وضعیت</th>
                                <th class="text-center">عملیات</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>
                                        @if ($product->main_image)
                                            <img src="{{ asset('storage/' . $product->main_image) }}"
                                                alt="{{ $product->name }}" class="product-list-image">
                                        @else
                                            <div class="product-list-placeholder">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="product-name">{{ $product->name }}</div>
                                        <small class="product-slug">{{ $product->slug }}</small>
                                    </td>

                                    <td>{{ $product->category?->name ?? '—' }}</td>
                                    <td>{{ $product->brand?->name ?? 'بدون برند' }}</td>

                                    <td>
                                        <span class="badge bg-light text-dark">
                                            {{ $product->variants_count }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($product->is_active)
                                            <span class="badge bg-success">فعال</span>
                                        @else
                                            <span class="badge bg-secondary">غیرفعال</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('admin.products.images.index', $product) }}"
                                                class="btn btn-sm btn-outline-info" title="مدیریت تصاویر">
                                                <i class="bi bi-images"></i>
                                            </a>

                                            <a href="{{ route('admin.products.edit', $product) }}"
                                                class="btn btn-sm btn-outline-primary" title="ویرایش محصول">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                                data-confirm="آیا از حذف محصول «{{ $product->name }}» مطمئن هستید؟">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="حذف محصول">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-inbox fs-2 text-muted d-block mb-2"></i>
                                        <span class="text-muted">
                                            محصولی برای نمایش وجود ندارد.
                                        </span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($products->hasPages())
                <div class="card-footer">
                    <div class="admin-pagination">
                        {{ $products->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>

    </div>
@endsection
