@extends('admin.layouts.app')

@section('title', 'فروش حضوری و فاکتورها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/store-sales/index.css') }}">
@endpush

@section('content')

    {{-- پیام موفقیت --}}
    @if (session()->has('success'))
        <div class="alert alert-success products-flash-message" role="alert">
            <i class="bi bi-check-circle-fill ms-2"></i>
            {{ session()->pull('success') }}
        </div>
    @endif

    {{-- پیام خطا --}}
    @if (session('error'))
        <div class="alert alert-danger products-flash-message" role="alert">
            <i class="bi bi-exclamation-circle-fill ms-2"></i>
            {{ session()->pull('error') }}
        </div>
    @endif

    <div class="container-fluid store-sales-page" dir="rtl">

        {{-- سربرگ --}}
        <div class="store-sales-header">
            <div>
                <h4>فروش حضوری</h4>
                <p>مدیریت فاکتورها و سوابق فروش حضوری</p>
            </div>

            <a href="{{ route('admin.store-sales.create') }}" class="store-sales-create-btn">
                <i class="bi bi-plus-lg"></i>
                فاکتور جدید
            </a>
        </div>

        {{-- آمار --}}
        <div class="store-sales-stats">

            <div class="store-sales-stat">
                <div class="store-sales-stat-icon today">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <span>فروش امروز</span>
                    <strong>{{ number_format((float) $todaySales) }}</strong>
                    <small>تومان</small>
                </div>
            </div>

            <div class="store-sales-stat">
                <div class="store-sales-stat-icon invoices">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <span>فاکتورهای امروز</span>
                    <strong>{{ number_format($todayInvoices) }}</strong>
                    <small>فاکتور</small>
                </div>
            </div>

            <div class="store-sales-stat">
                <div class="store-sales-stat-icon month">
                    <i class="bi bi-calendar-month"></i>
                </div>
                <div>
                    <span>فروش این ماه</span>
                    <strong>{{ number_format((float) $monthSales) }}</strong>
                    <small>تومان</small>
                </div>
            </div>

            <div class="store-sales-stat">
                <div class="store-sales-stat-icon total">
                    <i class="bi bi-files"></i>
                </div>
                <div>
                    <span>کل فاکتورهای معتبر</span>
                    <strong>{{ number_format($totalInvoices) }}</strong>
                    <small>فاکتور</small>
                </div>
            </div>

        </div>

        {{-- فیلترها --}}
        <form action="{{ route('admin.store-sales.index') }}" method="GET" class="store-sales-filters">

            <div class="store-sales-search">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="جستجوی شماره فاکتور...">
            </div>

            <div class="store-sales-filter-field">
                <select name="status">
                    <option value="">همه فاکتورها</option>
                    <option value="active" @selected($status === 'active')>فاکتورهای معتبر</option>
                    <option value="cancelled" @selected($status === 'cancelled')>فاکتورهای لغوشده</option>
                </select>
            </div>

            <div class="store-sales-filter-field">
                <label for="date_from">از تاریخ و ساعت</label>
                <input type="text" id="date_from" name="date_from" data-jdp autocomplete="off"
                    placeholder="انتخاب تاریخ و ساعت" value="{{ $dateFrom }}" dir="ltr">
            </div>

            <div class="store-sales-filter-field">
                <label for="date_to">تا تاریخ و ساعت</label>
                <input type="text" id="date_to" name="date_to" data-jdp autocomplete="off"
                    placeholder="انتخاب تاریخ و ساعت" value="{{ $dateTo }}" dir="ltr">
            </div>

            <button type="submit" class="store-sales-filter-btn">
                <i class="bi bi-funnel"></i>
                اعمال فیلتر
            </button>

            <a href="{{ route('admin.store-sales.index') }}" class="store-sales-reset-btn">
                <i class="bi bi-arrow-counterclockwise"></i>
                پاک کردن
            </a>

        </form>

        {{-- جدول فاکتورها --}}
        <div class="store-sales-table-card">

            <div class="store-sales-table-header">
                <div>
                    <h5>فهرست فاکتورهای فروش</h5>
                    <span>{{ number_format($sales->total()) }} فاکتور</span>
                </div>

                {{-- مرتب‌سازی جدول --}}
                <div class="store-sales-sort">
                    <label for="store-sales-sort">مرتب‌سازی:</label>

                    <form action="{{ route('admin.store-sales.index') }}" method="GET">

                        <input type="hidden" name="search" value="{{ $search }}">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <input type="hidden" name="date_from" value="{{ $dateFrom }}">
                        <input type="hidden" name="date_to" value="{{ $dateTo }}">

                        <select name="sort" id="store-sales-sort" onchange="this.form.submit()">
                            <option value="newest" @selected($sort === 'newest')>جدیدترین</option>
                            <option value="oldest" @selected($sort === 'oldest')>قدیمی‌ترین</option>
                            <option value="cheapest" @selected($sort === 'cheapest')>ارزان‌ترین</option>
                            <option value="expensive" @selected($sort === 'expensive')>گران‌ترین</option>
                        </select>

                    </form>
                </div>
            </div>

            <div class="table-responsive store-sales-table-responsive">
                <table class="table store-sales-table">

                    <thead>
                        <tr>
                            <th>شماره فاکتور</th>
                            <th>تاریخ فروش</th>
                            <th>مبلغ کل</th>
                            <th>تخفیف</th>
                            <th>مبلغ نهایی</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($sales as $sale)
                            <tr>

                                <td>
                                    <strong class="store-sale-invoice-number" dir="ltr">
                                        {{ $sale->invoice_number }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="store-sale-date">
                                        {{ \Morilog\Jalali\Jalalian::fromCarbon($sale->sold_at)->format('Y/m/d') }}
                                    </span>
                                    <small class="store-sale-time">
                                        {{ \Morilog\Jalali\Jalalian::fromCarbon($sale->sold_at)->format('H:i') }}
                                    </small>
                                </td>

                                <td>
                                    {{ number_format((float) $sale->total_amount) }}
                                    <small>تومان</small>
                                </td>

                                <td>
                                    @if ((float) $sale->discount_amount > 0)
                                        <span class="store-sale-discount">
                                            {{ number_format((float) $sale->discount_amount) }}
                                        </span>
                                    @else
                                        <span class="store-sale-no-discount">—</span>
                                    @endif
                                </td>

                                <td>
                                    <strong class="store-sale-final-amount">
                                        {{ number_format((float) $sale->final_amount) }}
                                    </strong>
                                    <small>تومان</small>
                                </td>

                                <td>
                                    @if ($sale->is_cancelled)
                                        <span class="store-sale-status cancelled">لغوشده</span>
                                    @else
                                        <span class="store-sale-status active">معتبر</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.store-sales.show', $sale) }}" class="store-sale-view-btn"
                                        title="مشاهده فاکتور">
                                        <i class="bi bi-eye"></i>
                                        مشاهده
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="store-sales-empty">
                                        <i class="bi bi-receipt"></i>
                                        <strong>فاکتوری پیدا نشد</strong>
                                        <span>هنوز فاکتوری ثبت نشده یا نتیجه‌ای مطابق فیلترها وجود ندارد.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

         @if ($sales->hasPages())

    {{-- صفحه‌بندی دسکتاپ --}}
    <div class="admin-pagination store-pagination-desktop">
        {{ $sales->links() }}
    </div>

    {{-- صفحه‌بندی موبایل --}}
    @php
        $currentPage = $sales->currentPage();
        $lastPage = $sales->lastPage();

        $startPage = max(1, min($currentPage - 1, $lastPage - 2));
        $endPage = min($lastPage, $startPage + 2);
    @endphp

    <div class="store-pagination-mobile" dir="rtl">

        {{-- صفحه قبلی --}}
        @if ($sales->onFirstPage())
            <span class="store-pagination-arrow disabled">
                <i class="bi bi-chevron-right"></i>
            </span>
        @else
            <a href="{{ $sales->previousPageUrl() }}" class="store-pagination-arrow">
                <i class="bi bi-chevron-right"></i>
            </a>
        @endif

        {{-- سه شماره صفحه --}}
        <div class="store-pagination-numbers">

            @for ($page = $startPage; $page <= $endPage; $page++)

                @if ($page === $currentPage)
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $sales->url($page) }}">
                        {{ $page }}
                    </a>
                @endif

            @endfor

        </div>

        {{-- صفحه بعدی --}}
        @if ($sales->hasMorePages())
            <a href="{{ $sales->nextPageUrl() }}" class="store-pagination-arrow">
                <i class="bi bi-chevron-left"></i>
            </a>
        @else
            <span class="store-pagination-arrow disabled">
                <i class="bi bi-chevron-left"></i>
            </span>
        @endif

    </div>

@endif

        </div>

    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof jalaliDatepicker !== 'undefined') {
                jalaliDatepicker.startWatch({
                    date: true,
                    time: true,
                    hasSecond: false,
                    minuteIncrement: 1
                });
            }
        });
    </script>
@endpush