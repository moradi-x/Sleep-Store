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

        {{-- Dashboard --}}
        <a href="{{ url('/admin') }}" class="sidebar-link {{ request()->is('admin') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>
            <span>داشبورد</span>
        </a>

        {{-- Catalog --}}
        <div class="sidebar-group">
            <button type="button" class="sidebar-link sidebar-group-toggle" aria-expanded="false"
                aria-controls="catalogSubmenu" data-submenu-toggle>
                <i class="bi bi-box-seam"></i>
                <span>مدیریت فروش سایت </span>
                <i class="bi bi-chevron-down submenu-arrow"></i>
            </button>

            <div class="sidebar-submenu" id="catalogSubmenu">
                <a href="{{ url('/admin/products') }}"
                    class="sidebar-sublink {{ request()->is('admin/products*') ? 'active' : '' }}">
                    محصولات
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


{{-- In-Person Sales --}}
<div class="sidebar-group">
    <button type="button" class="sidebar-link sidebar-group-toggle" aria-expanded="false"
        aria-controls="inPersonSalesSubmenu" data-submenu-toggle>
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
            class="sidebar-sublink {{ request()->is('admin/store-sales*') ? 'active' : '' }}">
            ثبت سفارش و فاکتور
        </a>
    </div>
</div>


        {{-- Sales --}}
        <div class="sidebar-group">
            <button type="button" class="sidebar-link sidebar-group-toggle" aria-expanded="false"
                aria-controls="salesSubmenu" data-submenu-toggle>
                <i class="bi bi-receipt"></i>
                <span>فروش و سفارش‌ها</span>
                <i class="bi bi-chevron-down submenu-arrow"></i>
            </button>

            <div class="sidebar-submenu" id="salesSubmenu">
                <a href="{{ url('/admin/orders') }}"
                    class="sidebar-sublink {{ request()->is('admin/orders*') ? 'active' : '' }}">
                    سفارش‌ها
                </a>

                <a href="{{ url('/admin/discount-sales') }}"
                    class="sidebar-sublink {{ request()->is('admin/discount-sales*') ? 'active' : '' }}">
                    حراج‌ها
                </a>

                <a href="{{ url('/admin/customers') }}"
                    class="sidebar-sublink {{ request()->is('admin/customers*') ? 'active' : '' }}">
                    مشتریان
                </a>
            </div>
        </div>

        {{-- Inventory and Shipping --}}
        <div class="sidebar-group">
            <button type="button" class="sidebar-link sidebar-group-toggle" aria-expanded="false"
                aria-controls="inventorySubmenu" data-submenu-toggle>
                <i class="bi bi-boxes"></i>
                <span>انبار و ارسال</span>
                <i class="bi bi-chevron-down submenu-arrow"></i>
            </button>

            <div class="sidebar-submenu" id="inventorySubmenu">
                <a href="{{ url('/admin/inventory') }}"
                    class="sidebar-sublink {{ request()->is('admin/inventory*') ? 'active' : '' }}">
                    مدیریت موجودی
                </a>

                <a href="{{ url('/admin/shipping') }}"
                    class="sidebar-sublink {{ request()->is('admin/shipping*') ? 'active' : '' }}">
                    روش‌های ارسال
                </a>
            </div>
        </div>

        {{-- Content --}}
        <div class="sidebar-group">
            <button type="button" class="sidebar-link sidebar-group-toggle" aria-expanded="false"
                aria-controls="contentSubmenu" data-submenu-toggle>
                <i class="bi bi-file-earmark-text"></i>
                <span>مدیریت محتوا</span>
                <i class="bi bi-chevron-down submenu-arrow"></i>
            </button>

            <div class="sidebar-submenu" id="contentSubmenu">
                <a href="{{ url('/admin/banners') }}"
                    class="sidebar-sublink {{ request()->is('admin/banners*') ? 'active' : '' }}">
                    بنرها
                </a>

                <a href="{{ url('/admin/pages') }}"
                    class="sidebar-sublink {{ request()->is('admin/pages*') ? 'active' : '' }}">
                    صفحات
                </a>
            </div>
        </div>

        {{-- Settings --}}
        <div class="sidebar-group">
            <button type="button" class="sidebar-link sidebar-group-toggle" aria-expanded="false"
                aria-controls="settingsSubmenu" data-submenu-toggle>
                <i class="bi bi-gear"></i>
                <span>تنظیمات</span>
                <i class="bi bi-chevron-down submenu-arrow"></i>
            </button>

            <div class="sidebar-submenu" id="settingsSubmenu">
                <a href="{{ url('/admin/settings/payment') }}"
                    class="sidebar-sublink {{ request()->is('admin/settings/payment*') ? 'active' : '' }}">
                    تنظیمات پرداخت
                </a>

                <a href="{{ url('/admin/settings/sms') }}"
                    class="sidebar-sublink {{ request()->is('admin/settings/sms*') ? 'active' : '' }}">
                    تنظیمات پیامک
                </a>

                <a href="{{ url('/admin/settings/general') }}"
                    class="sidebar-sublink {{ request()->is('admin/settings/general*') ? 'active' : '' }}">
                    تنظیمات عمومی
                </a>
            </div>
        </div>

        {{-- Account --}}
        <a href="{{ url('/admin/profile') }}"
            class="sidebar-link {{ request()->is('admin/profile*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span>حساب کاربری</span>
        </a>

        <a href="{{ url('/logout') }}" class="sidebar-link sidebar-logout"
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
