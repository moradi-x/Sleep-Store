<header class="home-header">
    <div class="home-header__inner">

        {{-- Desktop Actions --}}
        <div class="home-header__actions">

            <a href="{{ url('/cart') }}" class="home-header__action" aria-label="سبد خرید">
                <i class="bi bi-cart3" aria-hidden="true"></i>
                <span>سبد خرید</span>
                <span class="home-header__cart-count">۰</span>
            </a>

            @auth
                @if (auth()->user()->role === 'user')
                    <div class="home-account-menu">
                        <button type="button" class="home-header__action home-account-menu__toggle">
                            <i class="bi bi-person" aria-hidden="true"></i>
                            <span>حساب کاربری</span>
                            <i class="bi bi-chevron-down home-account-menu__arrow"></i>
                        </button>

                        <div class="home-account-menu__dropdown">
                            <div class="home-account-menu__header">
                                <strong>
                                    {{ auth()->user()->first_name ?: 'کاربر عزیز' }}
                                </strong>
                                <small>{{ auth()->user()->phone }}</small>
                            </div>

                            <a href="{{ url('/account') }}">
                                <i class="bi bi-person"></i>
                                اطلاعات حساب کاربری
                            </a>

                            <a href="{{ url('/account/address') }}">
                                <i class="bi bi-geo-alt"></i>
                                نشانی من
                            </a>

                            <a href="{{ url('/account/orders') }}">
                                <i class="bi bi-bag"></i>
                                سفارش‌های من
                            </a>

                            <form action="{{ route('account.logout') }}" method="POST">
                                @csrf
                                <button type="submit">
                                    <i class="bi bi-box-arrow-right"></i>
                                    خروج از حساب
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="home-header__action">
                        <i class="bi bi-speedometer2"></i>
                        <span>پنل مدیریت</span>
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="home-header__action">
                    <i class="bi bi-person" aria-hidden="true"></i>
                    <span>ورود / ثبت‌نام</span>
                </a>
            @endauth

        </div>

        {{-- Desktop Search --}}
        <form class="home-header__search" action="{{ url('/search') }}" method="GET" role="search">

            <label class="visually-hidden" for="homeSearch">
                جستجو در محصولات
            </label>

            <input id="homeSearch" type="search" name="q" placeholder="جستجو در محصولات..." autocomplete="off">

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
        <div class="home-header__mobile-menu-wrapper">

            <button type="button" class="home-header__mobile-menu" data-home-menu-toggle aria-label="باز کردن منو"
                aria-expanded="false">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>

        </div>

        {{-- Mobile Left: Account + Cart --}}
        <div class="home-header__mobile-tools">

            @auth
                @if (auth()->user()->role === 'user')
                    <a href="{{ url('/account') }}" class="home-header__mobile-account" aria-label="حساب کاربری">
                        <i class="bi bi-person" aria-hidden="true"></i>
                    </a>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="home-header__mobile-account">
                        <i class="bi bi-speedometer2"></i>
                        <span>پنل مدیریت</span>
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="home-header__mobile-account">
                    <i class="bi bi-person"></i>
                    <span>ورود / ثبت‌نام</span>
                </a>
            @endauth

            <a href="{{ url('/cart') }}" class="home-header__mobile-cart" aria-label="سبد خرید">
                <i class="bi bi-cart3" aria-hidden="true"></i>
            </a>


        </div>

        {{-- Mobile Search --}}
        <form class="home-header__mobile-search" action="{{ url('/search') }}" method="GET" role="search">

            <label class="visually-hidden" for="homeMobileSearch">
                جستجو در محصولات
            </label>

            <input id="homeMobileSearch" type="search" name="q" placeholder="جستجو در محصولات..."
                autocomplete="off">

            <button type="submit" aria-label="جستجو">
                <i class="bi bi-search" aria-hidden="true"></i>
            </button>

        </form>

    </div>
</header>
