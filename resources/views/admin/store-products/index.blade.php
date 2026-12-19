@extends('admin.layouts.app')

@section('title', 'مدیریت محصولات حضوری')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/store-products/index.css') }}">
@endpush

@section('content')

    <div class="container-fluid store-products-page">

        {{-- پیام‌ها --}}
        @if (session()->has('success'))
            <div class="alert alert-success store-products-alert">
                <i class="bi bi-check-circle-fill ms-2"></i>
                {{ session()->pull('success') }}
            </div>
        @endif

        @if (session()->has('danger'))
            <div class="alert alert-danger store-products-alert">
                <i class="bi bi-exclamation-circle-fill ms-2"></i>
                {{ session('danger') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger store-products-alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- سربرگ --}}
        <div class="store-products-header">
            <div>
                <h4>مدیریت محصولات حضوری</h4>
                <p>مدیریت کالاها و موجودی فروش حضوری</p>
            </div>

            <a href="{{ route('admin.store-products.create') }}" class="store-products-add-btn">
                <i class="bi bi-plus-lg"></i>
                افزودن محصول جدید
            </a>
        </div>

        {{-- کارت‌های آماری --}}
        <div class="store-products-stats">

            <div class="store-products-stat">
                <div class="store-products-stat-icon total">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <span>کل محصولات</span>
                    <strong>{{ number_format($totalProducts) }}</strong>
                </div>
            </div>

            <div class="store-products-stat">
                <div class="store-products-stat-icon active">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <span>محصولات فعال</span>
                    <strong id="active-products-count">{{ number_format($activeProducts) }}</strong>
                </div>
            </div>

            <div class="store-products-stat">
                <div class="store-products-stat-icon inactive">
                    <i class="bi bi-eye-slash"></i>
                </div>
                <div>
                    <span>محصولات غیرفعال</span>
                    <strong id="inactive-products-count">{{ number_format($inactiveProducts) }}</strong>
                </div>
            </div>

            <a href="{{ route('admin.store-products.index', ['inventory' => 'empty']) }}"
                class="store-products-stat store-products-review">
                <div class="store-products-stat-icon review">
                    <i class="bi bi-clipboard2-pulse"></i>
                </div>
                <div>
                    <span>نیازمند بررسی موجودی</span>
                    <strong>{{ number_format($emptyProducts) }}</strong>
                    <small>کلیک کن</small>
                </div>
            </a>

        </div>

        {{-- فیلترها --}}
        <form action="{{ route('admin.store-products.index') }}" method="GET" class="store-products-filters">

            <div class="store-products-search">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="جستجوی نام یا کد محصول..."
                    autocomplete="off">
            </div>

            <div class="store-products-select">
                <select name="category_id">
                    <option value="">همه دسته‌بندی‌ها</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($categoryId == $category->id)>

                            {{ $category->parent ? $category->parent->name . ' / ' : '' }}{{ $category->name }}

                        </option>
                    @endforeach
                </select>
                <i class="bi bi-chevron-down"></i>
            </div>

            <div class="store-products-select">
                <select name="status">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="1" @selected($status === '1')>فعال</option>
                    <option value="0" @selected($status === '0')>غیرفعال</option>
                </select>
                <i class="bi bi-chevron-down"></i>
            </div>

            <input type="hidden" name="sort" value="{{ $sort }}">
            <input type="hidden" name="inventory" value="{{ $inventory }}">
            <button type="submit" class="store-products-filter-btn">
                <i class="bi bi-funnel"></i>
                اعمال فیلتر
            </button>

            <a href="{{ route('admin.store-products.index') }}" class="store-products-reset-btn">
                <i class="bi bi-arrow-counterclockwise"></i>
                پاک کردن
            </a>

        </form>

        {{-- جدول محصولات --}}
        <div class="store-products-table-card">

            <div class="store-products-table-header">
                <div>
                    <h5>فهرست محصولات</h5>
                    <span>{{ number_format($products->total()) }} محصول ثبت شده</span>
                </div>

                <form action="{{ route('admin.store-products.index') }}" method="GET" class="store-products-sort">

                    <input type="hidden" name="search" value="{{ $search }}">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <input type="hidden" name="category_id" value="{{ $categoryId }}">

                    <label for="store-product-sort">مرتب‌سازی:</label>

                    <select name="sort" id="store-product-sort" onchange="this.form.submit()">
                        <option value="newest" @selected($sort === 'newest')>جدیدترین</option>
                        <option value="oldest" @selected($sort === 'oldest')>قدیمی‌ترین</option>
                        <option value="name" @selected($sort === 'name')>نام محصول</option>
                    </select>
                    <input type="hidden" name="inventory" value="{{ $inventory }}">

                </form>
            </div>

            <div class="table-responsive store-products-table-responsive">
                <table class="table store-products-table text-center">
                    <thead>
                        <tr>
                            <th>نام محصول</th>
                            <th>دسته‌بندی</th>
                            <th>کد محصول</th>
                            <th>قیمت خرید</th>
                            <th>قیمت فروش</th>
                            <th>موجودی</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>
                                    <strong class="store-product-name">{{ $product->name }}</strong>
                                </td>
                                <td>
                                    @if ($product->category)
                                        <span class="store-product-category">
                                            {{ $product->category->parent
                                                ? $product->category->parent->name . ' / ' . $product->category->name
                                                : $product->category->name }}
                                        </span>
                                    @else
                                        <span class="text-muted">بدون دسته‌بندی</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="store-product-code">{{ $product->code }}</span>
                                </td>

                                <td>{{ number_format((float) $product->purchase_price) }} تومان</td>

                                <td>
                                    <strong class="store-product-selling-price">
                                        {{ number_format((float) $product->selling_price) }} تومان
                                    </strong>
                                </td>

                                <td>
                                    <span class="store-product-stock {{ $product->stock <= 0 ? 'empty' : '' }}">
                                        {{ number_format($product->stock) }}
                                        <small>عدد</small>
                                    </span>
                                </td>

                                <td data-label="وضعیت">
                                    <label class="category-switch product-status-switch">
                                        <input type="checkbox" class="product-status-toggle"
                                            data-url="{{ route('admin.store-products.toggle-status', $product) }}"
                                            data-csrf="{{ csrf_token() }}"
                                            data-status="{{ $product->is_active ? 1 : 0 }}"
                                            data-product-name="{{ $product->name }}"
                                            {{ $product->is_active ? 'checked' : '' }}>

                                        <span class="category-switch-slider"></span>
                                        <span class="category-switch-label">فعال باشد</span>
                                    </label>
                                </td>

                                <td>
                                    <div class="dropdown store-product-actions-dropdown">

                                        <button type="button" class="store-product-more-btn" data-bs-toggle="dropdown"
                                            aria-expanded="false" title="عملیات">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end store-product-actions-menu">

                                            <li>
                                                <a href="{{ route('admin.store-products.edit', $product) }}"
                                                    class="dropdown-item">
                                                    <i class="bi bi-pencil"></i>
                                                    ویرایش محصول
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route('admin.store-products.show', $product) }}"
                                                    class="dropdown-item store-product-show-action-btn">
                                                    <i class="bi bi-eye"></i>
                                                    نمایش
                                                </a>
                                            </li>

                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>

                                            <li>
                                                <form action="{{ route('admin.store-products.destroy', $product) }}"
                                                    method="POST" class="store-product-delete-form">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="bi bi-trash"></i>
                                                        حذف محصول
                                                    </button>
                                                </form>
                                            </li>

                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="store-products-empty">
                                        <i class="bi bi-box-seam"></i>
                                        <strong>محصولی پیدا نشد</strong>
                                        <span>محصولی با این مشخصات ثبت نشده است.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="admin-pagination">
                    {{ $products->links() }}
                </div>
            @endif

        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/store-products/index.js') }}"></script>
@endpush
