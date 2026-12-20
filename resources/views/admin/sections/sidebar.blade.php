<div class="admin-sidebar-overlay" id="sidebarOverlay"></div>

<aside class="admin-sidebar" id="adminSidebar" dir="rtl">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <div class="sidebar-brand-logo">
            <i class="bi bi-moon-stars-fill"></i>
        </div>

        <div class="sidebar-brand-info">
            <div class="sidebar-brand-name">فروشگاه لوازم خواب</div>
            <div class="sidebar-brand-caption">پنل مدیریت فروشگاه</div>
        </div>

        <button type="button" class="sidebar-close d-lg-none" id="sidebarClose" aria-label="بستن منو">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav">

        {{-- Dashboards --}}
        <div class="sidebar-group">
            <button type="button"
                class="sidebar-link sidebar-group-toggle {{ request()->is('admin') || request()->is('admin/store-sales/dashboard*') || request()->is('admin/online-dashboard*') ? 'active' : '' }}"
                aria-expanded="false"
                aria-controls="dashboardsSubmenu"
                data-submenu-toggle>
                <i class="bi bi-grid-1x2"></i>
                <span>داشبوردها</span>
                <i class="bi bi-chevron-down submenu-arrow"></i>
            </button>

            <div class="sidebar-submenu" id="dashboardsSubmenu">

                <a href="{{ url('/admin') }}"
                    class="sidebar-sublink {{ request()->is('admin') ? 'active' : '' }}">
                    داشبورد کلی
                </a>

                <a href="{{ route('admin.store-sales.dashboard') }}"
                    class="sidebar-sublink {{ request()->is('admin/store-sales/dashboard*') ? 'active' : '' }}">
                    داشبورد فروش حضوری
                </a>

                <a href="{{ url('/admin/online-dashboard') }}"
                    class="sidebar-sublink {{ request()->is('admin/online-dashboard*') ? 'active' : '' }}">
                    داشبورد فروش آنلاین
                </a>

            </div>
        </div>

        {{-- Online Products --}}
        <div class="sidebar-group">
            <button type="button"
                class="sidebar-link sidebar-group-toggle {{ request()->is('admin/products*') || request()->is('admin/categories*') || request()->is('admin/brands*') || request()->is('admin/features*') || request()->is('admin/colors*') ? 'active' : '' }}"
                aria-expanded="false"
                aria-controls="onlineProductsSubmenu"
                data-submenu-toggle>
                <i class="bi bi-box-seam"></i>
                <span>مدیریت کاتالوگ سایت</span>
                <i class="bi bi-chevron-down submenu-arrow"></i>
            </button>

            <div class="sidebar-submenu" id="onlineProductsSubmenu">

                <a href="{{ url('/admin/products') }}"
                    class="sidebar-sublink {{ request()->is('admin/products*') ? 'active' : '' }}">
                    محصولات سایت
                </a>

                <a href="{{ url('/admin/categories') }}"
                    class="sidebar-sublink {{ request()->is('admin/categories*') ? 'active' : '' }}">
                    دسته‌بندی‌ها
                </a>

                <a href="{{ url('/admin/brands') }}"
                    class="sidebar-sublink {{ request()->is('admin/brands*') ? 'active' : '' }}">
                    برندها
                </a>

                <a href="{{ url('/admin/features') }}"
                    class="sidebar-sublink {{ request()->is('admin/features*') ? 'active' : '' }}">
                    ویژگی‌ها
                </a>

                <a href="{{ url('/admin/colors') }}"
                    class="sidebar-sublink {{ request()->is('admin/colors*') ? 'active' : '' }}">
                    رنگ‌ها
                </a>

            </div>
        </div>

        {{-- Online Sales and Customers --}}
        <div class="sidebar-group">
            <button type="button"
                class="sidebar-link sidebar-group-toggle {{ request()->is('admin/orders*') || request()->is('admin/product-sales*') || request()->is('admin/customers*') ? 'active' : '' }}"
                aria-expanded="false"
                aria-controls="onlineSalesSubmenu"
                data-submenu-toggle>
                <i class="bi bi-receipt"></i>
                <span>مدیریت فروش و مشتریان سایت</span>
                <i class="bi bi-chevron-down submenu-arrow"></i>
            </button>

            <div class="sidebar-submenu" id="onlineSalesSubmenu">

                <a href="{{ url('/admin/orders') }}"
                    class="sidebar-sublink {{ request()->is('admin/orders*') ? 'active' : '' }}">
                    سفارش‌ها
                </a>

          <a href="{{ route('admin.product-sales.index') }}"
    class="sidebar-sublink {{ request()->is('admin/product-sales*') ? 'active' : '' }}">
    حراج‌ها
</a>

                <a href="{{ url('/admin/customers') }}"
                    class="sidebar-sublink {{ request()->is('admin/customers*') ? 'active' : '' }}">
                    مشتریان
                </a>

            </div>
        </div>

        {{-- In-Person Sales --}}
        <div class="sidebar-group">
            <button type="button"
                class="sidebar-link sidebar-group-toggle {{ request()->is('admin/store-products*') || (request()->is('admin/store-sales*') && !request()->is('admin/store-sales/dashboard*')) ? 'active' : '' }}"
                aria-expanded="false"
                aria-controls="inPersonSalesSubmenu"
                data-submenu-toggle>
                <i class="bi bi-shop"></i>
                <span>مدیریت فروش حضوری</span>
                <i class="bi bi-chevron-down submenu-arrow"></i>
            </button>

            <div class="sidebar-submenu" id="inPersonSalesSubmenu">

                <a href="{{ route('admin.store-products.index') }}"
                    class="sidebar-sublink {{ request()->is('admin/store-products*') ? 'active' : '' }}">
                    محصولات حضوری
                </a>

                <a href="{{ route('admin.store-sales.index') }}"
                    class="sidebar-sublink {{ request()->is('admin/store-sales*') && !request()->is('admin/store-sales/dashboard*') ? 'active' : '' }}">
                    فاکتورها و ثبت فروش
                </a>

            </div>
        </div>

        {{-- Shipping Settings --}}
        <div class="sidebar-group">
            <button type="button"
                class="sidebar-link sidebar-group-toggle {{ request()->is('admin/shipping*') ? 'active' : '' }}"
                aria-expanded="false"
                aria-controls="shippingSubmenu"
                data-submenu-toggle>
                <i class="bi bi-truck"></i>
                <span>تنظیمات ارسال</span>
                <i class="bi bi-chevron-down submenu-arrow"></i>
            </button>

            <div class="sidebar-submenu" id="shippingSubmenu">

                <a href="{{ url('/admin/shipping') }}"
                    class="sidebar-sublink {{ request()->is('admin/shipping*') ? 'active' : '' }}">
                    روش‌های ارسال
                </a>

            </div>
        </div>

        {{-- Store Settings --}}
        <div class="sidebar-group">
            <button type="button"
                class="sidebar-link sidebar-group-toggle {{ request()->is('admin/settings*') || request()->is('admin/pages*') || request()->is('admin/banners*') ? 'active' : '' }}"
                aria-expanded="false"
                aria-controls="storeSettingsSubmenu"
                data-submenu-toggle>
                <i class="bi bi-gear"></i>
                <span>تنظیمات فروشگاه</span>
                <i class="bi bi-chevron-down submenu-arrow"></i>
            </button>

            <div class="sidebar-submenu" id="storeSettingsSubmenu">

                <a href="{{ url('/admin/settings/general') }}"
                    class="sidebar-sublink {{ request()->is('admin/settings/general*') ? 'active' : '' }}">
                    تنظیمات عمومی
                </a>

                <a href="{{ url('/admin/settings/payment') }}"
                    class="sidebar-sublink {{ request()->is('admin/settings/payment*') ? 'active' : '' }}">
                    تنظیمات پرداخت
                </a>

                <a href="{{ url('/admin/settings/sms') }}"
                    class="sidebar-sublink {{ request()->is('admin/settings/sms*') ? 'active' : '' }}">
                    تنظیمات پیامک
                </a>

                <a href="{{ url('/admin/pages') }}"
                    class="sidebar-sublink {{ request()->is('admin/pages*') ? 'active' : '' }}">
                    صفحات سایت
                </a>

                <a href="{{ url('/admin/banners') }}"
                    class="sidebar-sublink {{ request()->is('admin/banners*') ? 'active' : '' }}">
                    بنرها
                </a>

            </div>
        </div>

        {{-- Account --}}
        <a href="{{ url('/admin/profile') }}"
            class="sidebar-link {{ request()->is('admin/profile*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span>حساب کاربری</span>
        </a>

        {{-- Logout --}}
        <a href="{{ url('/logout') }}"
            class="sidebar-link sidebar-logout"
            onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
            <i class="bi bi-box-arrow-right"></i>
            <span>خروج از حساب</span>
        </a>

        <form id="sidebar-logout-form" action="{{ url('/logout') }}" method="POST" class="d-none">
            @csrf
        </form>

    </nav>

    {{-- Footer --}}
    <div class="sidebar-footer">
        <span>نسخه 1.0.0</span>
        <span>پنل مدیریت فروشگاه</span>
    </div>

</aside>
