
<nav class="mobile-bottom-nav" aria-label="منوی موبایل">
    <a href="{{ url('/') }}" class="mobile-bottom-nav__item">
        <i class="bi bi-house-door"></i>
        <span>خانه</span>
    </a>

    <a href="{{ url('/products') }}" class="mobile-bottom-nav__item active">
        <i class="bi bi-shop"></i>
        <span>فروشگاه</span>
    </a>

    <a href="#productFilters" class="mobile-bottom-nav__item" data-category-trigger>
        <i class="bi bi-grid"></i>
        <span>دسته‌بندی</span>
    </a>

    <a href="{{ url('/cart') }}" class="mobile-bottom-nav__item">
        <i class="bi bi-bag"></i>
        <span>سبد خرید</span>
    </a>
</nav>