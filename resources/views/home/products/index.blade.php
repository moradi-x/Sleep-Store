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

                        <form id="productsFilterForm">

                            {{-- Category --}}
                            <details class="filter-dropdown">
                                <summary>دسته‌بندی</summary>
                                <div class="filter-dropdown__content">
                                    <label><input type="checkbox" name="category" value="bedding"> روتختی</label>
                                    <label><input type="checkbox" name="category" value="quilt"> لحاف و پتو</label>
                                    <label><input type="checkbox" name="category" value="pillow"> بالش</label>
                                    <label><input type="checkbox" name="category" value="mattress"> تشک</label>
                                    <label><input type="checkbox" name="category" value="kids"> کالای خواب کودک</label>
                                </div>
                            </details>

                            {{-- Brand --}}
                            <details class="filter-dropdown">
                                <summary>برند</summary>
                                <div class="filter-dropdown__content">
                                    <label><input type="checkbox" name="brand" value="hermes"> هرمس</label>
                                    <label><input type="checkbox" name="brand" value="roya"> رویا</label>
                                    <label><input type="checkbox" name="brand" value="turksan"> ترک‌سان</label>
                                    <label><input type="checkbox" name="brand" value="irankhab"> ایران‌خواب</label>
                                </div>
                            </details>

                            {{-- Price --}}
                            <details class="filter-dropdown">
                                <summary>محدوده قیمت</summary>
                                <div class="filter-dropdown__content">
                                    <div class="filter-price">
                                        <label>
                                            حداقل قیمت
                                            <input type="number" name="min_price" placeholder="۰">
                                        </label>
                                        <label>
                                            حداکثر قیمت
                                            <input type="number" name="max_price" placeholder="۱۰,۰۰۰,۰۰۰">
                                        </label>
                                    </div>
                                </div>
                            </details>

                            {{-- Color --}}
                            <details class="filter-dropdown">
                                <summary>رنگ</summary>
                                <div class="filter-dropdown__content">
                                    <label><input type="checkbox" name="color" value="white"> سفید</label>
                                    <label><input type="checkbox" name="color" value="cream"> کرم</label>
                                    <label><input type="checkbox" name="color" value="gray"> طوسی</label>
                                    <label><input type="checkbox" name="color" value="brown"> قهوه‌ای</label>
                                    <label><input type="checkbox" name="color" value="blue"> آبی</label>
                                </div>
                            </details>

                            {{-- Size --}}
                            <details class="filter-dropdown">
                                <summary>سایز</summary>
                                <div class="filter-dropdown__content">
                                    <label><input type="checkbox" name="size" value="single"> یک‌نفره</label>
                                    <label><input type="checkbox" name="size" value="double"> دونفره</label>
                                    <label><input type="checkbox" name="size" value="queen"> کوئین</label>
                                    <label><input type="checkbox" name="size" value="king"> کینگ</label>
                                </div>
                            </details>

                            {{-- Discount --}}
                            <details class="filter-dropdown">
                                <summary>تخفیف</summary>
                                <div class="filter-dropdown__content">
                                    <label>
                                        <input type="checkbox" name="discount" value="1">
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
                            <span>۴ محصول</span>
                        </div>

                        <div class="products-sort">
                            <span class="products-sort__label">مرتب‌سازی:</span>

                            <div class="products-sort__options">
                                <button type="button" class="sort-option active" data-sort="default">
                                    پیش‌فرض
                                </button>

                                <button type="button" class="sort-option" data-sort="cheap">
                                    ارزان‌ترین
                                </button>

                                <button type="button" class="sort-option" data-sort="expensive">
                                    گران‌ترین
                                </button>

                                <button type="button" class="sort-option" data-sort="discount">
                                    بیشترین تخفیف
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Product Grid --}}
                    <div class="products-grid">

                        @php
                            $products = [
                                [
                                    'name' => 'ست روتختی دونفره مدل آریا',
                                    'brand' => 'هرمس',
                                    'price' => 2850000,
                                    'old_price' => 3500000,
                                    'discount' => 19,
                                    'rating' => '4.8',
                                    'reviews' => 24,
                                    'image' => 'product-1.jpg',
                                    'category' => 'bedding',
                                ],
                                [
                                    'name' => 'لحاف لایت مدل آرامش',
                                    'brand' => 'رویا',
                                    'price' => 1950000,
                                    'old_price' => 2300000,
                                    'discount' => 15,
                                    'rating' => '4.6',
                                    'reviews' => 18,
                                    'image' => 'product-2.jpg',
                                    'category' => 'quilt',
                                ],
                                [
                                    'name' => 'بالش طبی مموری فوم',
                                    'brand' => 'ترک‌سان',
                                    'price' => 890000,
                                    'old_price' => 1100000,
                                    'discount' => 19,
                                    'rating' => '4.7',
                                    'reviews' => 31,
                                    'image' => 'product-3.jpg',
                                    'category' => 'pillow',
                                ],
                                [
                                    'name' => 'تشک مهمان تاشو',
                                    'brand' => 'هرمس',
                                    'price' => 1250000,
                                    'old_price' => 1500000,
                                    'discount' => 17,
                                    'rating' => '4.5',
                                    'reviews' => 12,
                                    'image' => 'product-4.jpg',
                                    'category' => 'mattress',
                                ],
                                [
                                    'name' => 'ست روتختی دونفره مدل آوین',
                                    'brand' => 'هرمس',
                                    'price' => 3200000,
                                    'old_price' => 3900000,
                                    'discount' => 18,
                                    'rating' => '4.7',
                                    'reviews' => 15,
                                    'image' => 'product-1.jpg',
                                    'category' => 'bedding',
                                ],
                                [
                                    'name' => 'بالش الیاف میکرو مدل نرمینه',
                                    'brand' => 'رویا',
                                    'price' => 750000,
                                    'old_price' => 0,
                                    'discount' => 0,
                                    'rating' => '4.6',
                                    'reviews' => 20,
                                    'image' => 'product-1.jpg',
                                    'category' => 'pillow',
                                ],
                                [
                                    'name' => 'لحاف دونفره مدل کلاسیک',
                                    'brand' => 'هرمس',
                                    'price' => 2100000,
                                    'old_price' => 2600000,
                                    'discount' => 19,
                                    'rating' => '4.9',
                                    'reviews' => 32,
                                    'image' => 'product-1.jpg',
                                    'category' => 'quilt',
                                ],
                                [
                                    'name' => 'تشک مهمان یک‌نفره',
                                    'brand' => 'ایران‌خواب',
                                    'price' => 1450000,
                                    'old_price' => 1750000,
                                    'discount' => 17,
                                    'rating' => '4.5',
                                    'reviews' => 11,
                                    'image' => 'product-1.jpg',
                                    'category' => 'mattress',
                                ],
                                [
                                    'name' => 'روبالشی ساتن دونفره',
                                    'brand' => 'هرمس',
                                    'price' => 450000,
                                    'old_price' => 0,
                                    'discount' => 0,
                                    'rating' => '4.8',
                                    'reviews' => 9,
                                    'image' => 'product-1.jpg',
                                    'category' => 'bedding',
                                ],
                                [
                                    'name' => 'پتو مسافرتی مدل بهار',
                                    'brand' => 'رویا',
                                    'price' => 680000,
                                    'old_price' => 850000,
                                    'discount' => 20,
                                    'rating' => '4.7',
                                    'reviews' => 17,
                                    'image' => 'product-1.jpg',
                                    'category' => 'quilt',
                                ],
                            ];
                        @endphp

                        @foreach ($products as $product)
                            <article class="product-card" data-price="{{ $product['price'] }}"
                                data-discount="{{ $product['discount'] }}" data-order="{{ $loop->index }}">
                                <div class="product-card__image">
                                    <span class="product-card__discount">
                                        پیشنهادی
                                    </span>
                                    <img src="{{ asset('assets/images/home/bestsellers/' . $product['image']) }}"
                                        alt="{{ $product['name'] }}" class="product-card__photo">
                                </div>

                                <div class="product-card__body">
                                    <span class="product-card__brand">{{ $product['brand'] }}</span>

                                    <h3 class="product-card__name">
                                        {{ $product['name'] }}
                                    </h3>

                                    <div class="product-card__price-area">
                                        <div class="product-card__price-details">
                                            <span
                                                class="product-card__old-price {{ $product['discount'] <= 0 ? 'is-empty' : '' }}">
                                                {{ $product['discount'] > 0 ? number_format($product['old_price']) : '۰' }}
                                            </span>

                                            <span
                                                class="product-card__price-discount {{ $product['discount'] <= 0 ? 'is-empty' : '' }}">
                                                {{ $product['discount'] > 0 ? $product['discount'] . '٪' : '۰٪' }}
                                            </span>
                                        </div>

                                        <div class="product-card__final-price">
                                            {{ number_format($product['price']) }}
                                            <small>تومان</small>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach

                    </div>

                    {{-- Pagination --}}
                    <div class="products-pagination">
                        <button class="pagination-arrow" disabled>
                            <i class="bi bi-chevron-right"></i>
                        </button>

                        <button class="pagination-number active">۱</button>
                        <button class="pagination-number">۲</button>
                        <button class="pagination-number">۳</button>

                        <button class="pagination-arrow">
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
@endpush
