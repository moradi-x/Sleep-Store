<header class="admin-header">

    <div class="header-right">

        <button class="sidebar-toggle"
                id="sidebarToggle"
                type="button"
                aria-controls="adminSidebar"
                aria-expanded="false"
                aria-label="باز کردن منو">
            <i class="bi bi-list"></i>
        </button>

        <div class="header-page-title">
            <h1>@yield('page-title', 'داشبورد')</h1>
            <span>خوش آمدید، به پنل مدیریت فروشگاه</span>
        </div>

    </div>

    <div class="header-left">

        <form class="header-search" action="#" method="GET">
            <i class="bi bi-search search-icon"></i>
            <input type="search"
                   name="search"
                   placeholder="جستجو در پنل مدیریت..."
                   aria-label="جستجو">
        </form>

        

        <button type="button"
                class="header-action notification-button"
                aria-label="اعلان‌ها">
            <i class="bi bi-bell"></i>
            <span class="notification-dot"></span>
        </button>

        <div class="profile-dropdown">

            <button class="profile-button"
                    id="profileToggle"
                    type="button"
                    aria-expanded="false"
                    aria-controls="profileMenu">

                <span class="profile-avatar">A</span>

                <span class="profile-name">مدیر فروشگاه</span>

                <i class="bi bi-chevron-down profile-arrow"></i>
            </button>

            <ul class="profile-menu" id="profileMenu" hidden>

                <li class="profile-menu-header">
                    <div class="profile-menu-avatar">A</div>

                    <div>
                        <strong>مدیر فروشگاه</strong>
                        <small>مدیر سیستم</small>
                    </div>
                </li>

                <li class="profile-menu-divider"></li>

                <li>
                    <a class="dropdown-item" href="#">
                        <i class="bi bi-person"></i>
                        <span>پروفایل من</span>
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        <i class="bi bi-gear"></i>
                        <span>تنظیمات حساب</span>
                    </a>
                </li>

                <li class="profile-menu-divider"></li>

                <li>
                    <form method="POST" action="#">
                        @csrf
                        <button type="submit"
                                class="dropdown-item logout-item">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>خروج از حساب</span>
                        </button>
                    </form>
                </li>

            </ul>

        </div>

    </div>

</header>
<nav class="admin-breadcrumb" aria-label="مسیر صفحه">

    <div class="breadcrumb-path">

        <a href="{{ url('/admin') }}">
            <i class="bi bi-house-door"></i>
            خانه
        </a>

        <i class="bi bi-chevron-left breadcrumb-separator"></i>

        <span>پنل مدیریت</span>

        <i class="bi bi-chevron-left breadcrumb-separator"></i>

        <strong>@yield('breadcrumb', 'داشبورد')</strong>

    </div>

    <div class="header-date">
        <i class="bi bi-calendar3"></i>
        <span>{{ \Carbon\Carbon::now()->locale('fa')->translatedFormat('l، d F Y') }}</span>
    </div>

</nav>