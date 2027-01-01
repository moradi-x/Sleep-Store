
@extends('home.layouts.app')

@section('title', 'فهرست محصولات | هرمس')

@section('content')

    <main class="products-page">

        {{-- Header --}}
        @include('home.components.home.announcement')
        @include('home.components.home.header')
        @include('home.components.home.navigation')

        {{-- Product Listing --}}
        <div class="products-container">

            {{-- Breadcrumb --}}
            <nav class="products-breadcrumb" aria-label="مسیر راهنما">
                <a href="{{ url('/') }}">خانه</a>
                <span>/</span>
                <a href="#">کالای خواب</a>
                <span>/</span>
                <span class="current">فهرست محصولات</span>
            </nav>

            {{-- Main Content --}}
            <div class="products-layout">

                {{-- Filters --}}
                <aside class="products-sidebar">
                    <div class="products-sidebar__inner">

                        <div class="products-filter-heading">
                            <h2>فیلتر محصولات</h2>
                            <button type="reset" form="productsFilterForm">
                                حذف فیلترها
                            </button>
                        </div>

                        <form id="productsFilterForm"
                              action="{{ route('shop.index') }}"
                              method="GET">

                            <input type="hidden"
                                   name="sort"
                                   id="productsSort"
                                   value="{{ request('sort', 'default') }}">

                            {{-- Category --}}
                            <details class="filter-dropdown">
                                <summary>دسته‌بندی</summary>
                                <div class="filter-dropdown__content">

                                    @foreach ($categories as $category)
                                        <label>
                                            <input
                                                type="checkbox"
                                                name="category[]"
                                                value="{{ $category->id }}"
                                                {{ in_array($category->id, (array) request('category', [])) ? 'checked' : '' }}
                                            >
                                            {{ $category->name }}
                                        </label>
                                    @endforeach

                                </div>
                            </details>

                            {{-- Brand --}}
                            <details class="filter-dropdown">
                                <summary>برند</summary>
                                <div class="filter-dropdown__content">

                                    @foreach ($brands as $brand)
                                        <label>
                                            <input
                                                type="checkbox"
                                                name="brand[]"
                                                value="{{ $brand->id }}"
                                                {{ in_array($brand->id, (array) request('brand', [])) ? 'checked' : '' }}
                                            >
                                            {{ $brand->name }}
                                        </label>
                                    @endforeach

                                </div>
                            </details>

                            {{-- Price --}}
                            <details class="filter-dropdown">
                                <summary>محدوده قیمت</summary>
                                <div class="filter-dropdown__content">
                                    <div class="filter-price">

                                        <label>
                                            حداقل قیمت
                                            <input
                                                type="number"
                                                name="min_price"
                                                placeholder="۰"
                                                value="{{ request('min_price') }}"
                                            >
                                        </label>

                                        <label>
                                            حداکثر قیمت
                                            <input
                                                type="number"
                                                name="max_price"
                                                placeholder="۱۰,۰۰۰,۰۰۰"
                                                value="{{ request('max_price') }}"
                                            >
                                        </label>

                                    </div>
                                </div>
                            </details>

                            {{-- Color --}}
                            <details class="filter-dropdown">
                                <summary>رنگ</summary>
                                <div class="filter-dropdown__content">

                                    @foreach ($colors as $color)
                                        <label>
                                            <input
                                                type="checkbox"
                                                name="color[]"
                                                value="{{ $color->id }}"
                                                {{ in_array($color->id, (array) request('color', [])) ? 'checked' : '' }}
                                            >
                                            {{ $color->name }}
                                        </label>
                                    @endforeach

                                </div>
                            </details>

                            {{-- Size --}}
                            <details class="filter-dropdown">
                                <summary>سایز</summary>
                                <div class="filter-dropdown__content">

                                    @foreach ($sizes as $size)
                                        <label>
                                            <input
                                                type="checkbox"
                                                name="size[]"
                                                value="{{ $size->value }}"
                                                {{ in_array($size->value, (array) request('size', [])) ? 'checked' : '' }}
                                            >
                                            {{ $size->value }}
                                        </label>
                                    @endforeach

                                </div>
                            </details>

                            {{-- Discount --}}
                            <details class="filter-dropdown">
                                <summary>تخفیف</summary>
                                <div class="filter-dropdown__content">
                                    <label>
                                        <input
                                            type="checkbox"
                                            name="discount"
                                            value="1"
                                            {{ request('discount') == '1' ? 'checked' : '' }}
                                        >
                                        فقط محصولات تخفیف‌دار
                                    </label>
                                </div>
                            </details>

                        </form>
                    </div>
                </aside>

                {{-- Products --}}
                <section class="products-content">

                    {{-- Sorting --}}
                    <div class="products-toolbar">

                        <div class="products-toolbar__info">
                            <h1>فهرست محصولات</h1>
                            <span>{{ number_format($totalProducts) }} محصول</span>
                        </div>

                        <div class="products-sort">
                            <span class="products-sort__label">مرتب‌سازی:</span>

                            <div class="products-sort__options">

                                <button
                                    type="button"
                                    class="sort-option {{ request('sort', 'default') === 'default' ? 'active' : '' }}"
                                    data-sort="default">
                                    پیش‌فرض
                                </button>

                                <button
                                    type="button"
                                    class="sort-option {{ request('sort') === 'cheap' ? 'active' : '' }}"
                                    data-sort="cheap">
                                    ارزان‌ترین
                                </button>

                                <button
                                    type="button"
                                    class="sort-option {{ request('sort') === 'expensive' ? 'active' : '' }}"
                                    data-sort="expensive">
                                    گران‌ترین
                                </button>

                                <button
                                    type="button"
                                    class="sort-option {{ request('sort') === 'discount' ? 'active' : '' }}"
                                    data-sort="discount">
                                    بیشترین تخفیف
                                </button>

                            </div>
                        </div>
                    </div>

                    {{-- Product Grid --}}
                    <div class="products-grid">

                        @forelse ($products as $product)

                            <article
                                class="product-card"
                                data-price="{{ $product->price }}"
                                data-discount="{{ $product->discount }}"
                                data-order="{{ $loop->index }}"
                            >

                                <div class="product-card__image">

                                    <span class="product-card__discount">
                                        پیشنهادی
                                    </span>

                                    <img
                                        src="{{ $product->main_image ? \Illuminate\Support\Facades\Storage::url($product->main_image) : asset('assets/images/home/bestsellers/product-1.jpg') }}"
                                        alt="{{ $product->name }}"
                                        class="product-card__photo"
                                    >

                                </div>

                                <div class="product-card__body">

                                    <span class="product-card__brand">
                                        {{ $product->brand_name }}
                                    </span>

                                    <h3 class="product-card__name">
                                        {{ $product->name }}
                                    </h3>

                                    <div class="product-card__price-area">

                                        <div class="product-card__price-details">

                                            <span class="product-card__old-price {{ $product->discount <= 0 ? 'is-empty' : '' }}">
                                                {{ $product->discount > 0 ? number_format($product->old_price) : '۰' }}
                                            </span>

                                            <span class="product-card__price-discount {{ $product->discount <= 0 ? 'is-empty' : '' }}">
                                                {{ $product->discount > 0 ? $product->discount . '٪' : '۰٪' }}
                                            </span>

                                        </div>

                                        <div class="product-card__final-price">
                                            {{ number_format($product->price) }}
                                            <small>تومان</small>
                                        </div>

                                    </div>
                                </div>

                            </article>

                        @empty

                            <p>محصولی با مشخصات انتخاب‌شده پیدا نشد.</p>

                        @endforelse

                    </div>

                    {{-- Pagination --}}
                    <div class="products-pagination">

                        <button
                            class="pagination-arrow"
                            {{ $products->onFirstPage() ? 'disabled' : '' }}
                            onclick="window.location.href='{{ $products->previousPageUrl() }}'"
                            type="button"
                        >
                            <i class="bi bi-chevron-right"></i>
                        </button>

                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)

                            <button
                                type="button"
                                class="pagination-number {{ $products->currentPage() == $page ? 'active' : '' }}"
                                onclick="window.location.href='{{ $url }}'"
                            >
                                {{ $page }}
                            </button>

                        @endforeach

                        <button
                            class="pagination-arrow"
                            {{ $products->hasMorePages() ? '' : 'disabled' }}
                            onclick="window.location.href='{{ $products->nextPageUrl() }}'"
                            type="button"
                        >
                            <i class="bi bi-chevron-left"></i>
                        </button>

                    </div>

                </section>

            </div>

        </div>

        @include('home.components.home.footer')

    </main>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/home/products.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/home/products.js') }}" defer></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sortButtons = document.querySelectorAll('.sort-option');
            const sortInput = document.getElementById('productsSort');
            const filterForm = document.getElementById('productsFilterForm');

            sortButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    sortInput.value = this.dataset.sort;
                    filterForm.submit();
                });
            });
        });
    </script>
@endpush
