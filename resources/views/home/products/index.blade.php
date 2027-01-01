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
                            <button type="button" id="clearFilters">
                                حذف فیلترها
                            </button>
                        </div>

                        <form id="productsFilterForm" action="{{ route('shop.index') }}" method="GET">

                            <input type="hidden" name="sort" id="productsSort" value="{{ request('sort', 'newest') }}">

                            {{-- Category --}}
                            <details class="filter-dropdown">
                                <summary>دسته‌بندی</summary>
                                <div class="filter-dropdown__content">

                                    @foreach ($categories as $category)
                                        <div class="category-filter-item">

                                            <div class="category-filter-parent">

                                                <label>
                                                    <input type="checkbox" name="category[]" value="{{ $category->id }}"
                                                        {{ in_array($category->id, (array) request('category', [])) ? 'checked' : '' }}>
                                                    {{ $category->name }}
                                                </label>

                                                @if ($category->children->isNotEmpty())
                                                    <button type="button" class="category-toggle" aria-expanded="false"
                                                        aria-label="نمایش زیر دسته‌ها">
                                                        <span>⌄</span>
                                                    </button>
                                                @endif

                                            </div>

                                            @if ($category->children->isNotEmpty())
                                                <div class="category-children" hidden>
                                                    @foreach ($category->children as $child)
                                                        <label>
                                                            <input type="checkbox" name="category[]"
                                                                value="{{ $child->id }}"
                                                                {{ in_array($child->id, (array) request('category', [])) ? 'checked' : '' }}>
                                                            {{ $child->name }}
                                                        </label>
                                                    @endforeach
                                                </div>
                                            @endif

                                        </div>
                                    @endforeach

                                </div>
                            </details>

                            {{-- Brand --}}
                            <details class="filter-dropdown">
                                <summary>برند</summary>
                                <div class="filter-dropdown__content">

                                    @foreach ($brands as $brand)
                                        <label>
                                            <input type="checkbox" name="brand[]" value="{{ $brand->id }}"
                                                {{ in_array($brand->id, (array) request('brand', [])) ? 'checked' : '' }}>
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
                                            <input type="number" name="min_price" placeholder="۰"
                                                value="{{ request('min_price') }}">
                                        </label>

                                        <label>
                                            حداکثر قیمت
                                            <input type="number" name="max_price" placeholder="۱۰,۰۰۰,۰۰۰"
                                                value="{{ request('max_price') }}">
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
                                            <input type="checkbox" name="color[]" value="{{ $color->id }}"
                                                {{ in_array($color->id, (array) request('color', [])) ? 'checked' : '' }}>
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
                                            <input type="checkbox" name="size[]" value="{{ $size->value }}"
                                                {{ in_array($size->value, (array) request('size', [])) ? 'checked' : '' }}>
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
                                        <input type="checkbox" name="discount" value="1"
                                            {{ request('discount') == '1' ? 'checked' : '' }}>
                                        فقط محصولات تخفیف‌دار
                                    </label>
                                </div>
                            </details>

                        </form>
                    </div>
                </aside>

                {{-- Products --}}
                @include('home.components.home.products-content')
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
    document.addEventListener('change', function(event) {

        if (event.target.id !== 'productsSortSelect') return;

        const sortInput = document.getElementById('productsSort');
        const filterForm = document.getElementById('productsFilterForm');

        if (!sortInput || !filterForm) return;

        sortInput.value = event.target.value;

        filterForm.submit();

    });

    document.addEventListener('click', function(event) {

        const button = event.target.closest('.sort-option');

        if (!button) return;

        const sortInput = document.getElementById('productsSort');
        const filterForm = document.getElementById('productsFilterForm');

        if (!sortInput || !filterForm) return;

        sortInput.value = button.dataset.sort;

        filterForm.submit();

    });
</script>
 
@endpush
