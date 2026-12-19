
@extends('admin.layouts.app')

@section('title', 'جزئیات فاکتور ' . $storeSale->invoice_number)

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/store-sales/show.css') }}">
@endpush

@section('content')

<div class="container-fluid store-sale-show-page" dir="rtl">

    {{-- پیام موفقیت --}}
    @if (session()->has('success'))
        <div class="alert alert-success store-sale-show-alert">
            <i class="bi bi-check-circle-fill ms-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- خطاها --}}
    @if ($errors->any())
        <div class="alert alert-danger store-sale-show-alert">
            <i class="bi bi-exclamation-circle-fill ms-2"></i>
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- سربرگ صفحه --}}
    <div class="store-sale-show-header no-print">
        <div>
            <h4>جزئیات فاکتور</h4>
            <p>مشاهده، چاپ یا لغو فاکتور فروش حضوری</p>
        </div>

        <div class="store-sale-show-actions">

            <a href="{{ route('admin.store-sales.index') }}" class="store-sale-show-back">
                <i class="bi bi-arrow-right"></i>
                بازگشت
            </a>

            <button type="button" class="store-sale-print-btn" onclick="window.print()">
                <i class="bi bi-printer"></i>
                چاپ فاکتور
            </button>

            @if (!$storeSale->is_cancelled)
                <form
                    action="{{ route('admin.store-sales.cancel', $storeSale) }}"
                    method="POST"
                    class="store-sale-cancel-form"
                    id="store-sale-cancel-form"
                >
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="store-sale-cancel-btn">
                        <i class="bi bi-x-circle"></i>
                        لغو فروش
                    </button>
                </form>
            @endif

        </div>
    </div>

    {{-- محتوای فاکتور --}}
    <div class="store-sale-invoice-paper">

        {{-- سربرگ چاپ --}}
        <div class="store-sale-invoice-header">

            <div class="store-sale-invoice-brand">
                <div class="store-sale-invoice-logo">
                    <i class="bi bi-shop"></i>
                </div>

                <div>
                    <h3>فاکتور فروش حضوری</h3>
                    <span>رسید فروش محصولات</span>
                </div>
            </div>

            <div class="store-sale-invoice-number-box">
                <span>شماره فاکتور</span>
                <strong dir="ltr">{{ $storeSale->invoice_number }}</strong>
            </div>

        </div>

        {{-- اطلاعات فاکتور --}}
        <div class="store-sale-invoice-meta">

            <div>
                <span>تاریخ فروش</span>
                <strong>
                    {{ \Morilog\Jalali\Jalalian::fromCarbon($storeSale->sold_at)->format('Y/m/d') }}
                </strong>
            </div>

            <div>
                <span>ساعت ثبت</span>
                <strong>
                    {{ \Morilog\Jalali\Jalalian::fromCarbon($storeSale->sold_at)->format('H:i') }}
                </strong>
            </div>

            <div>
                <span>وضعیت فاکتور</span>

                @if ($storeSale->is_cancelled)
                    <strong class="store-sale-invoice-status cancelled">لغوشده</strong>
                @else
                    <strong class="store-sale-invoice-status active">معتبر</strong>
                @endif
            </div>

        </div>

        {{-- هشدار لغو --}}
        @if ($storeSale->is_cancelled)
            <div class="store-sale-cancelled-notice">
                <i class="bi bi-exclamation-triangle-fill"></i>
                این فاکتور لغو شده است و مبلغ آن در فروش معتبر محاسبه نمی‌شود.
            </div>
        @endif

        {{-- جدول اقلام --}}
        <div class="store-sale-invoice-table-wrapper">

            <table class="store-sale-invoice-table">

                <thead>
                    <tr>
                        <th>ردیف</th>
                        <th>نام محصول</th>
                        <th>کد محصول</th>
                        <th>تعداد</th>
                        <th>قیمت واحد</th>
                        <th>مبلغ کل</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($storeSale->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $item->product_name }}</strong>
                            </td>

                            <td dir="ltr">{{ $item->product_code }}</td>

                            <td>{{ number_format($item->quantity) }}</td>

                            <td>{{ number_format((float) $item->selling_price) }}</td>

                            <td>
                                <strong>
                                    {{ number_format((float) $item->total_price) }}
                                </strong>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

        {{-- جمع مبالغ --}}
        <div class="store-sale-invoice-bottom">

            <div class="store-sale-invoice-note">
                <i class="bi bi-info-circle"></i>
                <span>این فاکتور مربوط به فروش حضوری است.</span>
            </div>

            <div class="store-sale-invoice-totals">

                <div class="store-sale-invoice-total-row">
                    <span>جمع کل</span>
                    <strong>
                        {{ number_format((float) $storeSale->total_amount) }}
                        <small>تومان</small>
                    </strong>
                </div>

                <div class="store-sale-invoice-total-row discount">
                    <span>تخفیف</span>
                    <strong>
                        {{ number_format((float) $storeSale->discount_amount) }}
                        <small>تومان</small>
                    </strong>
                </div>

                <div class="store-sale-invoice-total-row final">
                    <span>مبلغ نهایی</span>
                    <strong>
                        {{ number_format((float) $storeSale->final_amount) }}
                        <small>تومان</small>
                    </strong>
                </div>

            </div>

        </div>

        <div class="store-sale-invoice-footer">
            <span>با تشکر از خرید شما</span>
        </div>

    </div>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/store-sales/show.js') }}"></script>
@endpush
