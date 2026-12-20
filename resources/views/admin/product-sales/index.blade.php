
@extends('admin.layouts.app')

@section('title', 'مدیریت حراج‌ها')

@section('content')
<div class="product-sales-page">

    <div class="product-sales-header">
        <div>
            <h1>مدیریت حراج‌ها</h1>
            <p>مدیریت تخفیف‌ها و حراج‌های زمان‌دار محصولات</p>
        </div>

        <a href="{{ route('admin.product-sales.create') }}" class="product-sales-add-btn">
            <i class="bi bi-plus-lg"></i>
            ایجاد حراج جدید
        </a>
    </div>

    {{-- آمار --}}
    <div class="product-sales-stats">
        <div class="product-sales-stat">
            <div class="product-sales-stat-icon">
                <i class="bi bi-tags"></i>
            </div>
            <div>
                <span>کل حراج‌ها</span>
                <strong>{{ number_format($totalSales) }}</strong>
            </div>
        </div>

        <div class="product-sales-stat">
            <div class="product-sales-stat-icon active">
                <i class="bi bi-lightning-charge"></i>
            </div>
            <div>
                <span>حراج‌های فعال</span>
                <strong>{{ number_format($activeSales) }}</strong>
            </div>
        </div>

        <div class="product-sales-stat">
            <div class="product-sales-stat-icon scheduled">
                <i class="bi bi-calendar-event"></i>
            </div>
            <div>
                <span>حراج‌های زمان‌بندی‌شده</span>
                <strong>{{ number_format($scheduledSales) }}</strong>
            </div>
        </div>

        <div class="product-sales-stat">
            <div class="product-sales-stat-icon ended">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <span>حراج‌های پایان‌یافته</span>
                <strong>{{ number_format($endedSales) }}</strong>
            </div>
        </div>
    </div>

    {{-- فیلترها --}}
    <div class="product-sales-filter">
        <form action="{{ route('admin.product-sales.index') }}" method="GET">

            <div class="product-sales-search">
                <i class="bi bi-search"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="جستجوی نام محصول..."
                >
            </div>

            <select name="status">
                <option value="">همه وضعیت‌ها</option>
                <option value="active" @selected($status === 'active')>فعال</option>
                <option value="scheduled" @selected($status === 'scheduled')>در انتظار شروع</option>
                <option value="ended" @selected($status === 'ended')>پایان‌یافته</option>
                <option value="inactive" @selected($status === 'inactive')>غیرفعال</option>
            </select>

            <button type="submit" class="product-sales-filter-btn">
                <i class="bi bi-funnel"></i>
                اعمال فیلتر
            </button>

            @if($search !== '' || $status !== '')
                <a href="{{ route('admin.product-sales.index') }}" class="product-sales-reset-btn">
                    پاک کردن
                </a>
            @endif

        </form>
    </div>

    {{-- جدول --}}
    <div class="product-sales-table-card">

        <div class="product-sales-table-header">
            <h3>فهرست حراج‌ها</h3>
            <span>{{ number_format($sales->total()) }} مورد</span>
        </div>

        @if($sales->count())

            <div class="product-sales-table-wrapper">
                <table class="product-sales-table">
                    <thead>
                        <tr>
                            <th>محصول</th>
                            <th>محدوده حراج</th>
                            <th>میزان تخفیف</th>
                            <th>شروع حراج</th>
                            <th>پایان حراج</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($sales as $sale)
                            @php
                                if (!$sale->is_active) {
                                    $saleStatus = 'inactive';
                                    $saleStatusText = 'غیرفعال';
                                } elseif ($sale->starts_at->isFuture()) {
                                    $saleStatus = 'scheduled';
                                    $saleStatusText = 'در انتظار شروع';
                                } elseif ($sale->ends_at->isPast()) {
                                    $saleStatus = 'ended';
                                    $saleStatusText = 'پایان‌یافته';
                                } else {
                                    $saleStatus = 'active';
                                    $saleStatusText = 'فعال';
                                }

                                $productName = $sale->variant
                                    ? $sale->variant->product->name
                                    : optional($sale->product)->name;

                                $variantName = $sale->variant
                                    ? ($sale->variant->color->name ?? 'تنوع محصول')
                                    : null;
                            @endphp

                            <tr>
                                <td>
                                    <div class="product-sales-product">
                                        <strong>{{ $productName ?? 'محصول حذف‌شده' }}</strong>
                                        @if($variantName)
                                            <small>{{ $variantName }}</small>
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <span class="product-sales-scope {{ $sale->product_id ? 'general' : 'variant' }}">
                                        {{ $sale->product_id ? 'کل محصول' : 'تنوع مشخص' }}
                                    </span>
                                </td>

                                <td>
                                    <strong class="product-sales-discount">
                                        {{ number_format($sale->discount_value) }}
                                        {{ $sale->discount_type === 'percent' ? '٪' : 'تومان' }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="product-sales-date">
                                        {{ jdate($sale->starts_at)->format('Y/m/d H:i') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="product-sales-date">
                                        {{ jdate($sale->ends_at)->format('Y/m/d H:i') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="product-sales-status {{ $saleStatus }}">
                                        {{ $saleStatusText }}
                                    </span>
                                </td>

                                <td>
                                    <div class="product-sales-actions">

                                        <a
                                            href="{{ route('admin.product-sales.edit', $sale) }}"
                                            class="product-sales-action edit"
                                            title="ویرایش"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form
                                            action="{{ route('admin.product-sales.toggle-status', $sale) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="product-sales-action toggle"
                                                title="{{ $sale->is_active ? 'غیرفعال کردن' : 'فعال کردن' }}"
                                            >
                                                <i class="bi {{ $sale->is_active ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                            </button>
                                        </form>

                                        <form
                                            action="{{ route('admin.product-sales.destroy', $sale) }}"
                                            method="POST"
                                            onsubmit="return confirm('از حذف این حراج مطمئن هستید؟')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="product-sales-action delete" title="حذف">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="product-sales-pagination">
                {{ $sales->links() }}
            </div>

        @else
            <div class="product-sales-empty">
                <i class="bi bi-tags"></i>
                <strong>حراجی ثبت نشده است</strong>
                <span>برای شروع، اولین حراج خود را ایجاد کنید.</span>
                <a href="{{ route('admin.product-sales.create') }}">ایجاد حراج جدید</a>
            </div>
        @endif

    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/product-sales/index.css') }}">
@endpush
