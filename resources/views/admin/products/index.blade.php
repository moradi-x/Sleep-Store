@extends('admin.layouts.app')

@section('title', 'مدیریت محصولات')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/product/products-index.css') }}">
@endpush

@section('content')

    {{-- پیام موفقیت --}}
    @if (session()->has('success'))
        <div class="alert alert-success products-flash-message" role="alert">
            <i class="bi bi-check-circle-fill ms-2"></i>
            {{ session()->pull('success') }}
        </div>
    @endif

    {{-- پیام حذف --}}
    @if (session('danger'))
        <div class="alert alert-danger products-flash-message" role="alert">
            <i class="bi bi-trash-fill ms-2"></i>
            {{ session('danger') }}
        </div>
    @endif

    {{-- خطاها --}}
    @if ($errors->any())
        <div class="alert alert-danger products-flash-message" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="container-fluid products-index-page">

        {{-- سربرگ --}}
        <div class="products-page-header">
            <div>
                <h4>مدیریت محصولات</h4>
                <p>مشاهده و مدیریت محصولات فروشگاه</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="products-add-btn">
                <i class="bi bi-plus-lg"></i>
                افزودن محصول جدید
            </a>
        </div>

        {{-- آمار محصولات --}}
        <div class="products-stats-grid">

            <div class="products-stat-card">
                <div class="products-stat-icon total">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <span>کل محصولات</span>
                    <strong>{{ number_format($totalProducts) }}</strong>
                </div>
            </div>

            <div class="products-stat-card">
                <div class="products-stat-icon active">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <span>محصولات فعال</span>
                    <strong id="active-products-count">{{ number_format($activeProducts) }}</strong>
                </div>
            </div>

            <div class="products-stat-card">
                <div class="products-stat-icon inactive">
                    <i class="bi bi-eye-slash"></i>
                </div>
                <div>
                    <span>محصولات غیرفعال</span>
                    <strong id="inactive-products-count">{{ number_format($inactiveProducts) }}</strong>
                </div>
            </div>

            <a href="{{ route(
                'admin.products.index',
                array_merge(request()->query(), [
                    'inventory' => 'needs_review',
                    'page' => 1,
                ]),
            ) }}"
                class="products-stat-card inventory-review-stat">

                <div class="products-stat-icon review">
                    <i class="bi bi-clipboard2-pulse"></i>
                </div>

                <div class="inventory-review-content">
                    <span>نیازمند بررسی موجودی</span>

                    <strong>{{ number_format($needsReviewProducts) }}</strong>

                    <span class="inventory-review-action">
                        کلیک کن <i class="bi bi-arrow-left-circle"></i>
                    </span>
                </div>

            </a>
        </div>

        {{-- جستجو و فیلتر محصولات --}}
        <form action="{{ route('admin.products.index') }}" method="GET" class="products-filters-card">

            {{-- جستجوی نام محصول و SKU --}}
            <div class="products-filter-search">
                <i class="bi bi-search"></i>
                <input type="text" name="search" id="product-search" value="{{ $search }}"
                    placeholder="جستجوی نام محصول یا کد اختصاصی..." autocomplete="off">
            </div>

            {{-- فیلتر دسته‌بندی --}}
            <div class="products-filter-select">
                <select name="category_id" id="product-category-filter">
                    <option value="">همه دسته‌بندی‌ها</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>

                            {{ $category->parent ? ' ' . $category->parent->name . ' / ' . $category->name : $category->name }}

                        </option>
                    @endforeach
                </select>

                <i class="bi bi-chevron-down"></i>
            </div>

            {{-- فیلتر وضعیت --}}
            <div class="products-filter-select">
                <select name="status" id="product-status-filter">
                    <option value="" {{ $status === '' ? 'selected' : '' }}>همه وضعیت‌ها</option>
                    <option value="1" {{ $status === '1' ? 'selected' : '' }}>فعال</option>
                    <option value="0" {{ $status === '0' ? 'selected' : '' }}>غیرفعال</option>
                </select>

                <i class="bi bi-chevron-down"></i>
            </div>

            <input type="hidden" name="sort" value="{{ $sort }}">
            <input type="hidden" name="inventory" value="{{ $inventory }}">
            {{-- دکمه اعمال فیلترها --}}
            <button type="submit" class="products-filter-submit">
                <i class="bi bi-funnel"></i>
                اعمال فیلترها
            </button>

            {{-- پاک کردن فیلترها --}}
            <a href="{{ route('admin.products.index') }}" class="products-filter-reset">
                <i class="bi bi-arrow-counterclockwise"></i>
                پاک کردن
            </a>

        </form>

        {{-- جدول محصولات --}}
        <div class="products-table-card">

            <div class="products-table-header">

                <div>
                    <h5>فهرست محصولات</h5>
                    <span>
                        {{ number_format($products->total()) }} محصول ثبت شده
                    </span>
                </div>
                <div class="products-sort-wrapper">

                    <label for="product-sort-filter">
                        <i class="bi bi-sort-down"></i>
                        مرتب‌سازی:
                    </label>

                    <form action="{{ route('admin.products.index') }}" method="GET">

                        <input type="hidden" name="search" value="{{ $search }}">
                        <input type="hidden" name="category_id" value="{{ $categoryId }}">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <input type="hidden" name="inventory" value="{{ $inventory }}">

                        <select name="sort" id="product-sort-filter" onchange="this.form.submit()">

                            <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>
                                جدیدترین محصولات
                            </option>

                            <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>
                                قدیمی‌ترین محصولات
                            </option>

                        </select>

                    </form>

                </div>

            </div>
            <div class="table-responsive products-table-responsive">

                <table class="table products-table">

                    <colgroup>
                        <col style="width: 17%">
                        <col style="width: 15%">
                        <col style="width: 12%">
                        <col style="width: 30%">
                        <col style="width: 14%">
                        <col style="width: 12%">
                    </colgroup>

                    <thead>
                        <tr>
                            <th class="product-name-column">نام محصول</th>
                            <th>دسته‌بندی</th>
                            <th>برند</th>
                            <th class="product-variants-column">رنگ‌ها، قیمت و موجودی</th>
                            <th>وضعیت</th>
                            <th class="product-actions-column">عملیات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($products as $product)
                            <tr>

                                {{-- نام محصول --}}
                                <td data-label="نام محصول">
                                    <div class="product-name-cell">
                                        <strong>{{ $product->name }}</strong>


                                    </div>
                                </td>

                                {{-- دسته‌بندی اصلی و زیردسته --}}
                                {{-- دسته‌بندی اصلی و زیردسته --}}
                                <td data-label="دسته‌بندی">
                                    <span class="product-category-text">
                                        @if ($product->category)
                                            @if ($product->category->parent)
                                                {{ $product->category->parent->name }} / {{ $product->category->name }}
                                            @else
                                                {{ $product->category->name }}
                                            @endif
                                        @else
                                            بدون دسته‌بندی
                                        @endif
                                    </span>
                                </td>

                                {{-- برند --}}
                                <td data-label="برند">
                                    <span class="product-brand-text">
                                        {{ $product->brand?->name ?? 'بدون برند' }}
                                    </span>
                                </td>

                                <td data-label="رنگ‌ها، قیمت و موجودی">
                                    @if ($product->variants->isNotEmpty())
                                        <button type="button" class="product-variants-view-btn"
                                            data-variants="{{ $product->variants->map(
                                                    fn($variant) => [
                                                        'color' => $variant->color?->name ?? 'بدون رنگ',
                                                        'sku' => $variant->sku ?? '—',
                                                        'price' => number_format((int) $variant->price),
                                                        'stock' => (int) $variant->stock,
                                                    ],
                                                )->toJson() }}"
                                            data-product-name="{{ $product->name }}">
                                            <i class="bi bi-palette"></i>
                                            مشاهده رنگ‌ها
                                            <span>{{ $product->variants_count }}</span>
                                        </button>
                                    @else
                                        <span class="product-no-variants">
                                            هنوز رنگی ثبت نشده
                                        </span>
                                    @endif
                                </td>

                                <td data-label="وضعیت">
                                    <label class="category-switch product-status-switch">
                                        <input type="checkbox" class="product-status-toggle"
                                            data-url="{{ route('admin.products.toggle-status', $product) }}"
                                            data-csrf="{{ csrf_token() }}"
                                            data-status="{{ $product->is_active ? '1' : '0' }}"
                                            data-product-name="{{ $product->name }}" @checked($product->is_active)>

                                        <span class="category-switch-slider"></span>
                                        <span class="category-switch-label">فعال باشد</span>
                                    </label>
                                </td>

                                <td data-label="عملیات">
                                    <div class="product-actions-dropdown">

                                        <button type="button" class="product-actions-toggle" aria-expanded="false"
                                            aria-label="عملیات محصول">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                        <div class="product-actions-menu" hidden>

                                            <a href="{{ route('admin.products.show', $product) }}">
                                                <i class="bi bi-eye"></i>
                                                مشاهده محصول
                                            </a>

                                            <a href="{{ route('admin.products.edit', $product) }}">
                                                <i class="bi bi-pencil"></i>
                                                ویرایش محصول
                                            </a>

                                            <div class="product-actions-divider"></div>

                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                                class="product-delete-form">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="delete-item">
                                                    <i class="bi bi-trash"></i>
                                                    حذف محصول
                                                </button>
                                            </form>

                                        </div>
                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">
                                    <div class="products-empty-state">
                                        <i class="bi bi-box-seam"></i>
                                        <strong>هنوز محصولی ثبت نشده است</strong>
                                        <span>برای شروع، اولین محصول فروشگاه را اضافه کن.</span>

                                        <a href="{{ route('admin.products.create') }}">
                                            افزودن محصول جدید
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- پنجره مشاهده رنگ‌های محصول --}}
            <div class="product-variants-modal" id="productVariantsModal" hidden>
                <div class="product-variants-modal-backdrop" data-close-variants></div>

                <div class="product-variants-modal-content" role="dialog" aria-modal="true"
                    aria-labelledby="productVariantsModalTitle">

                    <div class="product-variants-modal-header">
                        <div class="product-variants-modal-title-group">
                            <h5 id="productVariantsModalTitle">رنگ‌های محصول:</h5>
                            <span id="productVariantsModalProductName"></span>
                        </div>

                        <button type="button" class="product-variants-modal-close" data-close-variants
                            aria-label="بستن">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="product-variants-modal-body" id="productVariantsModalBody"></div>

                </div>
            </div>

            {{-- صفحه‌بندی --}}
            @if ($products->hasPages())
                <div class="admin-pagination">
                    {{ $products->links() }}
                </div>
            @endif

        </div>

    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/product/products-index.js') }}"></script>
@endpush
