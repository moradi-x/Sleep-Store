<header class="home-header">
    <div class="home-header__inner">

        {{-- Desktop Actions --}}
        <div class="home-header__actions">

            <a href="{{ url('/cart') }}" class="home-header__action" aria-label="سبد خرید">
                <i class="bi bi-cart3" aria-hidden="true"></i>
                <span>سبد خرید</span>
                <span class="home-header__cart-count">۰</span>
            </a>

            <a href="{{ url('/login') }}" class="home-header__action" aria-label="حساب کاربری">
                <i class="bi bi-person" aria-hidden="true"></i>
                <span>حساب کاربری</span>
            </a>

        </div>

        {{-- Desktop Search --}}
        <form class="home-header__search"
              action="{{ url('/search') }}"
              method="GET"
              role="search">

            <label class="visually-hidden" for="homeSearch">
                جستجو در محصولات
            </label>

            <input
                id="homeSearch"
                type="search"
                name="q"
                placeholder="جستجو در محصولات..."
                autocomplete="off"
            >

            <button type="submit" aria-label="جستجو">
                <i class="bi bi-search" aria-hidden="true"></i>
            </button>
        </form>

        {{-- Brand --}}
        <a href="{{ url('/') }}" class="home-header__brand" aria-label="صفحه اصلی هرمس">
            <span class="home-header__brand-name">هرمس</span>
            <span class="home-header__brand-mark" aria-hidden="true">✿</span>
        </a>

        {{-- Mobile Right: Hamburger --}}
        <div class="home-header__mobile-menu">

            <button
                type="button"
                class="home-header__menu-toggle"
                aria-label="باز کردن منو"
                aria-controls="homeNavigationMenu"
                aria-expanded="false"
                data-home-menu-toggle
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>

        {{-- Mobile Left: Account + Cart --}}
        <div class="home-header__mobile-tools">

            <a href="{{ url('/login') }}"
               class="home-header__mobile-account"
               aria-label="حساب کاربری">
                <i class="bi bi-person" aria-hidden="true"></i>
            </a>

            <a href="{{ url('/cart') }}"
               class="home-header__mobile-cart"
               aria-label="سبد خرید">

                <i class="bi bi-cart3" aria-hidden="true"></i>
                <span class="home-header__cart-count">۰</span>

            </a>

        </div>

        {{-- Mobile Search --}}
        <form class="home-header__mobile-search"
              action="{{ url('/search') }}"
              method="GET"
              role="search">

            <label class="visually-hidden" for="homeMobileSearch">
                جستجو در محصولات
            </label>

            <input
                id="homeMobileSearch"
                type="search"
                name="q"
                placeholder="جستجو در محصولات..."
                autocomplete="off"
            >

            <button type="submit" aria-label="جستجو">
                <i class="bi bi-search" aria-hidden="true"></i>
            </button>

        </form>

    </div>
</header>
