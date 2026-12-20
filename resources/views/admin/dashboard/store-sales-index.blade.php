@extends('admin.layouts.app')

@section('title', 'داشبورد فروش حضوری')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/dashboard/store-sales-dashboard.css') }}">
@endpush

@section('content')
    <div class="store-dashboard" dir="rtl">

        {{-- سربرگ --}}
        <div class="store-dashboard-header">
            <div>
                <h1>داشبورد فروش حضوری</h1>
                <p>گزارش عملکرد و وضعیت فروشگاه</p>
            </div>

            <a href="{{ route('admin.store-sales.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i>
                ثبت فاکتور جدید
            </a>
        </div>

        {{-- فیلتر تاریخ --}}
        <div class="store-dashboard-filter">
            <form method="GET" action="{{ route('admin.store-sales.dashboard') }}" id="storeDashboardFilter">

                <input type="hidden" name="period" id="dashboardPeriodInput" value="{{ $period }}">
                <input type="hidden" name="month" id="dashboardMonthInput" value="{{ $month }}">

                <div class="store-period-buttons">

                    <button type="button" class="store-period-btn {{ $period === 'today' ? 'active' : '' }}"
                        data-period="today">
                        امروز
                    </button>

                    <button type="button" class="store-period-btn {{ $period === 'last_3_days' ? 'active' : '' }}"
                        data-period="last_3_days">
                        ۳ روز گذشته
                    </button>

                    <button type="button" class="store-period-btn {{ $period === 'this_month' ? 'active' : '' }}"
                        data-period="this_month">
                        این ماه
                    </button>

                    <button type="button" id="customPeriodToggle"
                        class="store-period-btn {{ $period === 'selected_month' ? 'active' : '' }}">
                        <i class="bi bi-calendar-month"></i>
                        انتخاب ماه
                    </button>

                </div>

                {{-- پنجره انتخاب ماه شمسی --}}
                <div class="store-month-picker" id="storeMonthPicker">

                    <div class="store-month-picker-dialog">

                        <div class="store-month-picker-header">
                            <div>
                                <span class="store-month-picker-icon">
                                    <i class="bi bi-calendar-month"></i>
                                </span>

                                <div>
                                    <strong>انتخاب ماه گزارش</strong>
                                    <small>سال و ماه موردنظر را انتخاب کنید</small>
                                </div>
                            </div>

                            <button type="button" id="closeMonthPicker" aria-label="بستن">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <div class="store-month-picker-body">

                            <div class="store-year-field">
                                <label for="jalaliYearSelect">سال شمسی</label>

                                <select id="jalaliYearSelect" class="form-select">
                                    @for ($year = $currentJalaliYear; $year >= $currentJalaliYear - 10; $year--)
                                        <option value="{{ $year }}"
                                            {{ $selectedYear === $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div class="store-month-picker-title">
                                ماه موردنظر را انتخاب کنید
                            </div>

                            <div class="store-month-grid">

                                @php
                                    $monthNames = [
                                        1 => 'فروردین',
                                        2 => 'اردیبهشت',
                                        3 => 'خرداد',
                                        4 => 'تیر',
                                        5 => 'مرداد',
                                        6 => 'شهریور',
                                        7 => 'مهر',
                                        8 => 'آبان',
                                        9 => 'آذر',
                                        10 => 'دی',
                                        11 => 'بهمن',
                                        12 => 'اسفند',
                                    ];
                                @endphp

                                @foreach ($monthNames as $number => $name)
                                    <button type="button"
                                        class="store-month-option {{ $period === 'selected_month' && (int) substr($month, 5, 2) === $number ? 'active' : '' }}"
                                        data-month="{{ sprintf('%02d', $number) }}">
                                        {{ $name }}
                                    </button>
                                @endforeach

                            </div>

                        </div>

                        <div class="store-month-picker-footer">
                            <span>
                                <i class="bi bi-info-circle"></i>
                                با انتخاب ماه، گزارش همان ماه نمایش داده می‌شود.
                            </span>
                        </div>

                    </div>

                </div>
            </form>

            <div class="store-period-info">
                <span>گزارش:</span>
                <strong>{{ $periodTitle }}</strong>

                <span class="store-period-separator">|</span>

                <span>
                    {{ \Morilog\Jalali\Jalalian::fromCarbon($startDate)->format('Y/m/d') }}
                    تا
                    {{ \Morilog\Jalali\Jalalian::fromCarbon($endDate)->format('Y/m/d') }}
                </span>
            </div>
        </div>

        {{-- کارت‌های آماری --}}
        <div class="store-stats-grid">

            <div class="store-stat-card sales">
                <span class="store-stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </span>
                <div class="store-stat-content">
                    <div class="store-stat-top">مبلغ فروش</div>
                    <strong>{{ number_format($totalSales) }}</strong>
                    <small>تومان</small>
                </div>
            </div>

            <div class="store-stat-card invoices">
                <span class="store-stat-icon">
                    <i class="bi bi-receipt"></i>
                </span>
                <div class="store-stat-content">
                    <div class="store-stat-top">تعداد فاکتورها</div>
                    <strong>{{ number_format($totalInvoices) }}</strong>
                    <small>فاکتور</small>
                </div>
            </div>

            <div class="store-stat-card profit">
                <span class="store-stat-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </span>
                <div class="store-stat-content">
                    <div class="store-stat-top">سود ناخالص</div>
                    <strong>{{ number_format($grossProfit) }}</strong>
                    <small>تومان</small>
                </div>
            </div>

            <div class="store-stat-card average">
                <span class="store-stat-icon">
                    <i class="bi bi-calculator"></i>
                </span>
                <div class="store-stat-content">
                    <div class="store-stat-top">میانگین هر فاکتور</div>
                    <strong>{{ number_format($averageInvoice) }}</strong>
                    <small>تومان</small>
                </div>
            </div>

            <div class="store-stat-card quantity">
                <span class="store-stat-icon">
                    <i class="bi bi-box-seam"></i>
                </span>
                <div class="store-stat-content">
                    <div class="store-stat-top">کالای فروخته‌شده</div>
                    <strong>{{ number_format($soldQuantity) }}</strong>
                    <small>عدد</small>
                </div>
            </div>

            <div class="store-stat-card discount">
                <span class="store-stat-icon">
                    <i class="bi bi-percent"></i>
                </span>
                <div class="store-stat-content">
                    <div class="store-stat-top">مجموع تخفیف‌ها</div>
                    <strong>{{ number_format($totalDiscount) }}</strong>
                    <small>تومان</small>
                </div>
            </div>

            <div class="store-stat-card products">
                <span class="store-stat-icon">
                    <i class="bi bi-boxes"></i>
                </span>
                <div class="store-stat-content">
                    <div class="store-stat-top">محصولات فعال</div>
                    <strong>{{ number_format($activeProductsCount) }}</strong>
                    <small>محصول</small>
                </div>
            </div>

            <div class="store-stat-card outstock">
                <span class="store-stat-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </span>
                <div class="store-stat-content">
                    <div class="store-stat-top">محصولات ناموجود</div>
                    <strong>{{ number_format($outOfStockCount) }}</strong>
                    <small>محصول</small>
                </div>
            </div>

        </div>

        {{-- نمودارهای فروش و محصولات --}}
        <div class="store-charts-grid">

            {{-- نمودار روند فروش و سود --}}
            <div class="store-dashboard-panel">

                <div class="store-panel-header">
                    <div>
                        <h3>روند فروش و سود</h3>
                        <p>مقایسه فروش و سود ناخالص</p>
                    </div>

                    <span class="store-panel-badge">{{ $periodTitle }}</span>
                </div>

                <div class="store-chart-legend">
                    <span>
                        <i class="legend-sales"></i>
                        فروش
                    </span>

                    <span>
                        <i class="legend-profit"></i>
                        سود ناخالص
                    </span>
                </div>

                <div class="store-chart-container">
                    <canvas id="storeSalesChart" data-labels="{{ json_encode($chartLabels, JSON_UNESCAPED_UNICODE) }}"
                        data-sales="{{ json_encode($chartSales) }}" data-profits="{{ json_encode($chartProfits) }}">
                    </canvas>
                </div>

            </div>

            {{-- نمودار ۱۰ محصول پرفروش --}}
            <div class="store-dashboard-panel store-analytics-panel">

                <div class="store-panel-header">
                    <div>
                        <h3>۵ محصول پرفروش</h3>
                        <p>رتبه‌بندی بر اساس تعداد فروش</p>
                    </div>

                    <span class="store-panel-badge">{{ $periodTitle }}</span>
                </div>

                <div class="store-analytics-chart store-products-chart">
                    <canvas id="storeTopProductsChart" data-products='@json($chartTopProducts, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)'>
                    </canvas>
                </div>

            </div>

        </div>

        {{-- سهم دسته‌بندی‌ها و گزارش فروش ۱۲ ماه اخیر --}}
        <div class="store-bottom-charts-grid">

            {{-- سهم دسته‌بندی‌ها از فروش --}}
            <div class="store-dashboard-panel store-analytics-panel">

                <div class="store-panel-header">
                    <div>
                        <h3>سهم دسته‌بندی‌ها از فروش</h3>
                        <p>درصد مشارکت هر دسته‌بندی در مبلغ فروش</p>
                    </div>

                    <span class="store-panel-badge">{{ $periodTitle }}</span>
                </div>

                <div class="store-analytics-chart store-categories-chart">
                    <canvas id="storeCategoriesChart" data-categories='@json($chartCategories, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)'>
                    </canvas>
                </div>

            </div>

            {{-- گزارش فروش ۱۲ ماه اخیر --}}
            <div class="store-dashboard-panel">

                <div class="store-panel-header">
                    <div>
                        <h3>گزارش فروش ۱۲ ماه اخیر</h3>
                        <p>مجموع فروش ثبت‌شده در هر ماه</p>
                    </div>
                </div>

                <div class="store-monthly-report">

                    @php
                        $maxMonthlySales = max(1, collect($monthlyReport)->max('amount'));
                    @endphp

                    @foreach (array_reverse($monthlyReport) as $month)
                        @php
                            $height = ($month['amount'] / $maxMonthlySales) * 100;
                        @endphp

                        <div class="store-month-item">

                            <div class="store-month-bar-wrapper">
                                <div class="store-month-bar" style="height: {{ max(2, $height * 0.75) }}%">
                                    <span class="store-month-amount" title="{{ number_format($month['amount']) }} تومان">
                                        {{ number_format($month['amount'] / 1000000, 3, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <small>{{ $month['label'] }}</small>

                        </div>
                    @endforeach

                </div>

            </div>

        </div>

        {{-- آخرین فاکتورهای فروش --}}
        <div class="store-dashboard-panel">

            <div class="store-panel-header">
                <div>
                    <h3>آخرین فاکتورهای فروش</h3>
                    <p>آخرین فاکتورهای ثبت‌شده، شامل فاکتورهای لغوشده</p>
                </div>

                <a href="{{ route('admin.store-sales.index') }}" class="store-view-all">
                    مشاهده همه
                    <i class="bi bi-arrow-left"></i>
                </a>
            </div>

            <div class="store-table-wrapper">

                <table class="table store-sales-table">

                    <thead>
                        <tr>
                            <th>شماره فاکتور</th>
                            <th>تاریخ فروش</th>
                            <th>تعداد کالا</th>
                            <th>مبلغ نهایی</th>
                            <th>وضعیت</th>
                            <th>جزئیات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($latestSales as $sale)
                            <tr>

                                <td>
                                    <strong>{{ $sale->invoice_number }}</strong>
                                </td>

                                <td>
                                    {{ \Morilog\Jalali\Jalalian::fromCarbon($sale->sold_at)->format('Y/m/d H:i') }}
                                </td>

                                <td>
                                    {{ number_format($sale->items_count) }} عدد
                                </td>

                                <td>
                                    {{ number_format($sale->final_amount) }} تومان
                                </td>

                                <td>
                                    @if ($sale->is_cancelled)
                                        <span class="store-status cancelled">لغوشده</span>
                                    @else
                                        <span class="store-status completed">ثبت‌شده</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.store-sales.show', $sale->id) }}" class="store-detail-link">
                                        مشاهده
                                    </a>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    هنوز فاکتوری ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/dashboard/store-sales-dashboard.js') }}"></script>
@endpush
