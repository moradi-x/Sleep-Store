
<nav class="home-navigation" aria-label="منوی اصلی فروشگاه">
    <div class="home-navigation__inner">

        <div class="home-navigation__mobile-head">
            <span>دسته‌بندی محصولات</span>
            <button type="button" data-home-menu-close aria-label="بستن منو">×</button>
        </div>

        <ul class="home-navigation__list" id="homeNavigationMenu">
            <li class="home-navigation__item">
                <a href="{{ url('/') }}" class="home-navigation__link" aria-current="page">خانه</a>
            </li>
            <li class="home-navigation__item">
                <a href="{{ url('/category/bedding') }}" class="home-navigation__link">روتختی و سرویس خواب</a>
            </li>
            <li class="home-navigation__item">
                <a href="{{ url('/category/sheets') }}" class="home-navigation__link">ملحفه و روبالشی</a>
            </li>
            <li class="home-navigation__item">
                <a href="{{ url('/category/blankets') }}" class="home-navigation__link">لحاف و پتو</a>
            </li>
            <li class="home-navigation__item">
                <a href="{{ url('/category/pillows') }}" class="home-navigation__link">بالش و تشک</a>
            </li>
            <li class="home-navigation__item">
                <a href="{{ url('/category/kids') }}" class="home-navigation__link">کالای خواب نوزاد و کودک</a>
            </li>
            <li class="home-navigation__item">
                <a href="{{ url('/category/bath') }}" class="home-navigation__link">حوله و محصولات حمام</a>
            </li>
            <li class="home-navigation__item">
                <a href="{{ url('/about') }}" class="home-navigation__link">درباره ما</a>
            </li>
        </ul>
    </div>
</nav>

<div class="home-navigation__overlay" data-home-menu-overlay></div>
