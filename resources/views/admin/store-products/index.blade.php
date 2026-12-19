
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
                    <strong>{{ number_format($activeProducts) }}</strong>
                </div>
            </div>

            <div class="store-products-stat">
                <div class="store-products-stat-icon inactive">
                    <i class="bi bi-eye-slash"></i>
                </div>
                <div>
                    <span>محصولات غیرفعال</span>
                    <strong>{{ number_format($inactiveProducts) }}</strong>
                </div>
            </div>

            <a href="{{ route('admin.store-products.index', array_merge(request()->query(), ['inventory' => 'empty', 'page' => 1])) }}"
                class="store-products-stat store-products-review">
                <div class="store-products-stat-icon review">
                    <i class="bi bi-clipboard2-pulse"></i>
                </div>
                <div>
                    <span>نیازمند بررسی موجودی</span>
                    <strong>{{ number_format($emptyProducts) }}</strong>
                    <small>مشاهده محصولات با موجودی صفر ←</small>
                </div>
            </a>

        </div>

        {{-- فیلترها --}}
        <form action="{{ route('admin.store-products.index') }}" method="GET" class="store-products-filters">

            <div class="store-products-search">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="جستجوی نام یا کد محصول..." autocomplete="off">
            </div>

            <div class="store-products-select">
                <select name="status">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="1" @selected($status === '1')>فعال</option>
                    <option value="0" @selected($status === '0')>غیرفعال</option>
                </select>
                <i class="bi bi-chevron-down"></i>
            </div>

            <div class="store-products-select">
                <select name="inventory">
                    <option value="">همه موجودی‌ها</option>
                    <option value="available" @selected($inventory === 'available')>دارای موجودی</option>
                    <option value="empty" @selected($inventory === 'empty')>موجودی صفر</option>
                </select>
                <i class="bi bi-chevron-down"></i>
            </div>

            <input type="hidden" name="sort" value="{{ $sort }}">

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

                <form action="{{ route('admin.store-products.index') }}" method="GET"
                    class="store-products-sort">

                    <input type="hidden" name="search" value="{{ $search }}">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <input type="hidden" name="inventory" value="{{ $inventory }}">

                    <label for="store-product-sort">مرتب‌سازی:</label>

                    <select name="sort" id="store-product-sort" onchange="this.form.submit()">
                        <option value="newest" @selected($sort === 'newest')>جدیدترین</option>
                        <option value="oldest" @selected($sort === 'oldest')>قدیمی‌ترین</option>
                        <option value="name" @selected($sort === 'name')>نام محصول</option>
                    </select>
                </form>
            </div>

            <div class="table-responsive store-products-table-responsive">
                <table class="table store-products-table">
                    <thead>
                        <tr>
                            <th>نام محصول</th>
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

                                <td>
                                    <span class="store-product-status {{ $product->is_active ? 'active' : 'inactive' }}">
                                        {{ $product->is_active ? 'فعال' : 'غیرفعال' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="store-product-actions">

                                        <a href="{{ route('admin.store-products.edit', $product) }}"
                                            class="store-product-action edit" title="ویرایش">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <button type="button" class="store-product-action stock"
                                            title="افزایش موجودی"
                                            data-stock-url="{{ route('admin.store-products.add-stock', $product) }}"
                                            data-product-name="{{ $product->name }}"
                                            data-current-stock="{{ $product->stock }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#addStockModal">
                                            <i class="bi bi-plus-circle"></i>
                                        </button>

                                        <form action="{{ route('admin.store-products.toggle-status', $product) }}"
                                            method="POST" class="store-product-status-form">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="store-product-action {{ $product->is_active ? 'deactivate' : 'activate' }}"
                                                title="{{ $product->is_active ? 'غیرفعال کردن' : 'فعال کردن' }}">
                                                <i class="bi {{ $product->is_active ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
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

    {{-- پنجره افزایش موجودی --}}
    <div class="modal fade" id="addStockModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content store-stock-modal" dir="rtl">

                <form id="addStockForm" method="POST">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">افزایش موجودی محصول</h5>
                        <button type="button" class="btn-close ms-0" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="store-stock-product-name" id="stockProductName"></div>

                        <div class="mb-3">
                            <label for="stockQuantity" class="form-label">تعداد ورودی جدید</label>
                            <input type="number" name="quantity" id="stockQuantity"
                                class="form-control" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label for="stockPurchasePrice" class="form-label">
                                قیمت خرید جدید هر عدد (اختیاری)
                            </label>
                            <input type="number" name="purchase_price" id="stockPurchasePrice"
                                class="form-control" min="0" step="0.01"
                                placeholder="در صورت تغییر قیمت خرید وارد کن">
                        </div>

                        <small class="text-muted">
                            موجودی فعلی: <strong id="stockCurrentValue">۰</strong>
                        </small>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">انصراف</button>
                        <button type="submit" class="btn btn-success">ثبت موجودی</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/store-products/index.js') }}"></script>
@endpush
