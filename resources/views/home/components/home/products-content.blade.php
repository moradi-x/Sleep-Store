<section class="products-content">

    {{-- Sorting --}}
    <div class="products-toolbar">

        <div class="products-toolbar__info">
            <h1>فهرست محصولات</h1>
            <span>{{ number_format($totalProducts) }} محصول</span>
        </div>

        <div class="products-sort">
            <span class="products-sort__label">مرتب‌سازی:</span>

            {{-- نسخه دسکتاپ --}}
            <select id="productsSortSelect" class="products-sort__select desktop-sort">
                <option value="cheap" {{ request('sort') === 'cheap' ? 'selected' : '' }}>ارزان‌ترین</option>
                <option value="expensive" {{ request('sort') === 'expensive' ? 'selected' : '' }}>گران‌ترین</option>
                <option value="discount" {{ request('sort') === 'discount' ? 'selected' : '' }}>بیشترین تخفیف‌ </option>
                <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>جدیدترین</option>
            </select>

            {{-- نسخه موبایل --}} 
            <div class="products-sort__options mobile-sort">
                @foreach ([
        'cheap' => 'ارزان‌ترین',
        'expensive' => 'گران‌ترین',
        'discount' => 'بیشترین تخفیف',
        'newest' => 'جدیدترین',
    ] as $key => $label)
                    <button type="button" class="sort-option {{ request('sort', 'newest') === $key ? 'active' : '' }}"
                        data-sort="{{ $key }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

    </div>

    {{-- Product Grid --}}
    <div class="products-grid">

        @forelse ($products as $product)
            <article class="product-card" data-price="{{ $product->price }}" data-discount="{{ $product->discount }}"
                data-order="{{ $loop->index }}">

                <div class="product-card__image">

                    <span class="product-card__discount">
                        پیشنهادی
                    </span>

                    <img src="{{ $product->main_image ? \Illuminate\Support\Facades\Storage::url($product->main_image) : asset('assets/images/home/bestsellers/product-1.jpg') }}"
                        alt="{{ $product->name }}" class="product-card__photo">

                </div>

                <div class="product-card__body">

                    <span class="product-card__brand">
                        {{ $product->category?->name }}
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
            <div class="products-empty">
                <i class="bi bi-bag-x"></i>
                <h3>محصولی پیدا نشد!</h3>
                <p>با فیلترهای انتخاب‌شده محصولی موجود نیست.</p>

            </div>
        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="products-pagination">

        <button class="pagination-arrow" type="button" data-page-url="{{ $products->previousPageUrl() }}"
            {{ $products->onFirstPage() ? 'disabled' : '' }}>
            <i class="bi bi-chevron-right"></i>
        </button>

        @php
            $current = $products->currentPage();
            $last = $products->lastPage();

            $start = max(1, $current - 1);
            $end = min($last, $current + 1);
        @endphp

        @for ($page = $start; $page <= $end; $page++)
            <button type="button" class="pagination-number {{ $current == $page ? 'active' : '' }}"
                data-page-url="{{ $products->url($page) }}">
                {{ $page }}
            </button>
        @endfor

        <button class="pagination-arrow" type="button" data-page-url="{{ $products->nextPageUrl() }}"
            {{ $products->hasMorePages() ? '' : 'disabled' }}>
            <i class="bi bi-chevron-left"></i>
        </button>

    </div>

</section>
