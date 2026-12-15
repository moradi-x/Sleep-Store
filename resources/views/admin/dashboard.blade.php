
@extends('admin.layouts.app')

@section('title', 'داشبورد مدیریت')
@section('page-title', 'داشبورد')
@section('breadcrumb', 'داشبورد')

@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/dashboard.css') }}">
@endpush

<div class="dashboard-page">

   

    {{-- Statistics --}}
    <div class="dashboard-stats">

        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon stat-icon-brown">
                    <i class="bi bi-currency-exchange"></i>
                </div>
                <span class="stat-trend positive">
                    <i class="bi bi-arrow-up-left"></i>
                    ۱۲٪
                </span>
            </div>
            <div class="stat-info">
                <span>فروش کل</span>
                <h3>۱۲۵,۸۰۰,۰۰۰ <small>تومان</small></h3>
                <p>نسبت به ماه گذشته</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon stat-icon-green">
                    <i class="bi bi-bag-check"></i>
                </div>
                <span class="stat-trend positive">
                    <i class="bi bi-arrow-up-left"></i>
                    ۸٪
                </span>
            </div>
            <div class="stat-info">
                <span>سفارش‌های ثبت‌شده</span>
                <h3>۲۴۸ <small>سفارش</small></h3>
                <p>در ماه جاری</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon stat-icon-blue">
                    <i class="bi bi-people"></i>
                </div>
                <span class="stat-trend positive">
                    <i class="bi bi-arrow-up-left"></i>
                    ۱۵٪
                </span>
            </div>
            <div class="stat-info">
                <span>مشتریان</span>
                <h3>۱,۴۸۶ <small>نفر</small></h3>
                <p>مشتریان ثبت‌شده</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon stat-icon-orange">
                    <i class="bi bi-box-seam"></i>
                </div>
                <span class="stat-neutral">موجودی فروشگاه</span>
            </div>
            <div class="stat-info">
                <span>محصولات فعال</span>
                <h3>۳۶۵ <small>محصول</small></h3>
                <p>در تمام دسته‌بندی‌ها</p>
            </div>
        </div>

    </div>

    {{-- Main Dashboard Grid --}}
    <div class="dashboard-main-grid">

        {{-- Sales Chart --}}
        <section class="dashboard-panel sales-panel">

            <div class="panel-heading">
                <div>
                    <h3>گزارش فروش</h3>
                    <p>نمای کلی فروش در هفته جاری</p>
                </div>

                <span class="panel-badge">
                    <i class="bi bi-calendar-week"></i>
                    هفتگی
                </span>
            </div>

            <div class="sales-summary">
                <div>
                    <span>مجموع فروش این هفته</span>
                    <strong>۳۲,۵۰۰,۰۰۰ <small>تومان</small></strong>
                </div>
                <span class="sales-growth">
                    <i class="bi bi-graph-up-arrow"></i>
                    رشد ۱۸٪
                </span>
            </div>

            <div class="sales-chart">
                <div class="chart-y-labels">
                    <span>۴۰ م</span>
                    <span>۳۰ م</span>
                    <span>۲۰ م</span>
                    <span>۱۰ م</span>
                    <span>۰</span>
                </div>

                <div class="chart-content">
                    <div class="chart-grid-lines">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <div class="chart-bars">
                        <div class="chart-column">
                            <div class="chart-bar" style="--bar-height: 42%"></div>
                            <span>شنبه</span>
                        </div>
                        <div class="chart-column">
                            <div class="chart-bar" style="--bar-height: 65%"></div>
                            <span>یکشنبه</span>
                        </div>
                        <div class="chart-column">
                            <div class="chart-bar" style="--bar-height: 50%"></div>
                            <span>دوشنبه</span>
                        </div>
                        <div class="chart-column">
                            <div class="chart-bar" style="--bar-height: 82%"></div>
                            <span>سه‌شنبه</span>
                        </div>
                        <div class="chart-column">
                            <div class="chart-bar" style="--bar-height: 58%"></div>
                            <span>چهارشنبه</span>
                        </div>
                        <div class="chart-column">
                            <div class="chart-bar" style="--bar-height: 94%"></div>
                            <span>پنجشنبه</span>
                        </div>
                        <div class="chart-column">
                            <div class="chart-bar" style="--bar-height: 72%"></div>
                            <span>جمعه</span>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        {{-- Popular Products --}}
        <section class="dashboard-panel popular-panel">

            <div class="panel-heading">
                <div>
                    <h3>محصولات پرفروش</h3>
                    <p>محبوب‌ترین محصولات فروشگاه</p>
                </div>
                <i class="bi bi-stars panel-heading-icon"></i>
            </div>

            <div class="popular-product">
                <div class="product-placeholder product-placeholder-1">
                    <i class="bi bi-moon-stars"></i>
                </div>
                <div class="popular-product-info">
                    <strong>سرویس خواب دونفره</strong>
                    <span>ملحفه و روبالشی</span>
                </div>
                <div class="popular-product-price">
                    <strong>۸۶</strong>
                    <span>فروش</span>
                </div>
            </div>

            <div class="popular-product">
                <div class="product-placeholder product-placeholder-2">
                    <i class="bi bi-cloud"></i>
                </div>
                <div class="popular-product-info">
                    <strong>بالش طبی</strong>
                    <span>گروه کالای خواب</span>
                </div>
                <div class="popular-product-price">
                    <strong>۶۴</strong>
                    <span>فروش</span>
                </div>
            </div>

            <div class="popular-product">
                <div class="product-placeholder product-placeholder-3">
                    <i class="bi bi-layers"></i>
                </div>
                <div class="popular-product-info">
                    <strong>تشک یک‌نفره</strong>
                    <span>گروه تشک</span>
                </div>
                <div class="popular-product-price">
                    <strong>۴۲</strong>
                    <span>فروش</span>
                </div>
            </div>

            <div class="popular-product">
                <div class="product-placeholder product-placeholder-4">
                    <i class="bi bi-stars"></i>
                </div>
                <div class="popular-product-info">
                    <strong>پتو دونفره</strong>
                    <span>گروه کالای خواب</span>
                </div>
                <div class="popular-product-price">
                    <strong>۳۸</strong>
                    <span>فروش</span>
                </div>
            </div>

        </section>

    </div>

    {{-- Recent Orders --}}
    <section class="dashboard-panel orders-panel">

        <div class="panel-heading">
            <div>
                <h3>آخرین سفارش‌ها</h3>
                <p>آخرین سفارش‌های ثبت‌شده در فروشگاه</p>
            </div>

            <a href="#" class="panel-link">
                مشاهده همه
                <i class="bi bi-arrow-left"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>شماره سفارش</th>
                        <th>نام مشتری</th>
                        <th>تاریخ ثبت</th>
                        <th>مبلغ سفارش</th>
                        <th>وضعیت</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="order-number">#۱۲۵۸</td>
                        <td>علی محمدی</td>
                        <td>۱۴۰۵/۰۹/۲۳</td>
                        <td>۳,۸۵۰,۰۰۰ تومان</td>
                        <td><span class="order-status status-success">تکمیل شده</span></td>
                    </tr>

                    <tr>
                        <td class="order-number">#۱۲۵۷</td>
                        <td>سارا احمدی</td>
                        <td>۱۴۰۵/۰۹/۲۳</td>
                        <td>۲,۴۰۰,۰۰۰ تومان</td>
                        <td><span class="order-status status-warning">در انتظار ارسال</span></td>
                    </tr>

                    <tr>
                        <td class="order-number">#۱۲۵۶</td>
                        <td>رضا کریمی</td>
                        <td>۱۴۰۵/۰۹/۲۲</td>
                        <td>۵,۱۰۰,۰۰۰ تومان</td>
                        <td><span class="order-status status-info">در حال پردازش</span></td>
                    </tr>

                    <tr>
                        <td class="order-number">#۱۲۵۵</td>
                        <td>مریم حسینی</td>
                        <td>۱۴۰۵/۰۹/۲۲</td>
                        <td>۱,۷۵۰,۰۰۰ تومان</td>
                        <td><span class="order-status status-danger">لغو شده</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </section>

    {{-- Inventory Alert --}}
    <section class="inventory-alert">

        <div class="inventory-alert-icon">
            <i class="bi bi-exclamation-triangle"></i>
        </div>

        <div class="inventory-alert-content">
            <strong>توجه به موجودی محصولات</strong>
            <p>در حال حاضر ۸ محصول به حداقل موجودی رسیده‌اند و نیاز به بررسی دارند.</p>
        </div>

        <a href="#" class="inventory-alert-link">
            بررسی موجودی
            <i class="bi bi-arrow-left"></i>
        </a>

    </section>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/dashboard.js') }}" defer></script>
@endpush
