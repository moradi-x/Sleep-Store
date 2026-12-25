<nav class="home-navigation" id="homeNavigationMenu" aria-label="منوی اصلی">
    <div class="home-navigation__inner">
        <button type="button" class="home-navigation__close" data-home-menu-close aria-label="بستن منو">
            <i class="bi bi-x-lg"></i>
        </button>

        <ul class="home-navigation__list">

            <li class="home-navigation__item home-navigation__item--mega">
                <button type="button" class="home-navigation__link" aria-expanded="false">
                    <i class="bi bi-grid-fill home-navigation__category-icon"></i>
                    <span>دسته‌بندی</span>
                    <i class="bi bi-chevron-down home-navigation__arrow"></i>
                </button>

                <div class="home-mega-menu">
                    <div class="home-mega-menu__inner">

                        <div class="home-mega-menu__category">
                            <h3>روتختی</h3>
                            <a href="#">روتختی دونفره</a>
                            <a href="#">روتختی یک‌نفره</a>
                            <a href="#">روتختی سه‌بعدی</a>
                            <a href="#">روتختی ساده</a>
                        </div>

                        <div class="home-mega-menu__category">
                            <h3>بالش</h3>
                            <a href="#">بالش طبی</a>
                            <a href="#">بالش الیاف</a>
                            <a href="#">بالش پر</a>
                            <a href="#">بالش کودک</a>
                        </div>

                        <div class="home-mega-menu__category">
                            <h3>لحاف</h3>
                            <a href="#">لحاف دونفره</a>
                            <a href="#">لحاف یک‌نفره</a>
                            <a href="#">لحاف لایت</a>
                            <a href="#">لحاف چهار فصل</a>
                        </div>

                        <div class="home-mega-menu__category">
                            <h3>تشک</h3>
                            <a href="#">تشک طبی</a>
                            <a href="#">تشک فنری</a>
                            <a href="#">تشک کودک</a>
                            <a href="#">محافظ تشک</a>
                        </div>

                        <div class="home-mega-menu__category">
                            <h3>کالای خواب کودک</h3>
                            <a href="#">سرویس خواب کودک</a>
                            <a href="#">پتو کودک</a>
                            <a href="#">بالش کودک</a>
                            <a href="#">ملحفه کودک</a>
                        </div>

                    </div>
                </div>
            </li>

            <li class="home-navigation__item">
                <a href="{{ url('/') }}" class="home-navigation__link">
                    صفحه اصلی
                </a>
            </li>

            <li class="home-navigation__item">
                <a href="{{ url('/products') }}" class="home-navigation__link">
                    فروشگاه
                </a>
            </li>

            <li class="home-navigation__item">
                <a href="{{ url('/discounts') }}" class="home-navigation__link home-navigation__link--discount">
                    تخفیف‌ها
                </a>
            </li>

            <li class="home-navigation__item">
                <a href="{{ url('/installment') }}" class="home-navigation__link">
                    پرداخت قسطی
                </a>
            </li>

            <li class="home-navigation__item">
                <a href="{{ url('/about') }}" class="home-navigation__link">
                    درباره ما
                </a>
            </li>

            <li class="home-navigation__item">
                <a href="{{ url('/contact') }}" class="home-navigation__link">
                    تماس با ما
                </a>
            </li>

        </ul>

    </div>
</nav>
