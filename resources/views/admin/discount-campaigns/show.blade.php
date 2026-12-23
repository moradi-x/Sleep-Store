@extends('admin.layouts.app')

@section('title', 'جزئیات حراج')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/discount-campaigns/show.css') }}">
@endpush

@section('content')
    @php
        $statusInfo = match ($discountCampaign->status) {
            'active' => ['فعال', 'status-active'],
            'inactive' => ['غیرفعال', 'status-inactive'],
            'scheduled' => ['در انتظار شروع', 'status-scheduled'],
            'ended' => ['پایان‌یافته', 'status-ended'],
            default => ['نامشخص', 'status-inactive'],
        };

        $jalaliDate = function ($date) {
            if (!$date) {
                return '—';
            }

            return \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($date))->format('d F Y - H:i');
        };

        $discountLabel = function ($item) {
            if ($item->discount_type === 'percent') {
                return number_format($item->discount_value) . '٪';
            }

            if ($item->discount_type === 'fixed') {
                return number_format($item->discount_value) . ' تومان';
            }

            return '—';
        };

        $discountTypeLabel = fn($item) => $item->discount_type === 'percent' ? 'درصدی' : 'مبلغ ثابت';

  
        $formatPrice = fn($price) => $price !== null ? number_format($price) . ' تومان' : '—';

        $calculateFinalPrice = function ($price, $discount) {
            if ($price === null || !$discount) {
                return null;
            }

            $discountAmount =
                $discount->discount_type === 'percent'
                    ? ($price * $discount->discount_value) / 100
                    : $discount->discount_value;

            if ($discount->max_discount_amount !== null && $discount->max_discount_amount > 0) {
                $discountAmount = min($discountAmount, $discount->max_discount_amount);
            }

            return max(0, $price - $discountAmount);
        };

        /*
|--------------------------------------------------------------------------
| Group products and their variant discounts
|--------------------------------------------------------------------------
*/

        $productGroups = [];

        foreach ($discountCampaign->products as $discount) {
            $product = $discount->product;

            if (!$product) {
                continue;
            }

            $productGroups[$product->id] = [
                'product' => $product,
                'productDiscount' => $discount,
                'variantDiscounts' => [],
            ];
        }

        foreach ($discountCampaign->variantOverrides as $discount) {
            $variant = $discount->variant;
            $product = $variant?->product;

            if (!$product) {
                continue;
            }

            if (!isset($productGroups[$product->id])) {
                $productGroups[$product->id] = [
                    'product' => $product,
                    'productDiscount' => null,
                    'variantDiscounts' => [],
                ];
            }

            $productGroups[$product->id]['variantDiscounts'][$variant->id] = $discount;
        }

        $productGroups = array_values($productGroups);

        $discountRowsCount = $discountCampaign->categories->count() + count($productGroups);
    @endphp

    <div class="container-fluid py-4 campaign-show">

        {{-- Header --}}
        <div class="page-heading">
            <div>
                <h4>جزئیات حراج</h4>
                <p>مشاهده اطلاعات و تخفیف‌های این کمپین</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.discount-campaigns.index') }}" class="btn btn-light btn-sm border">
                    <i class="bi bi-arrow-right ms-1"></i>
                    بازگشت
                </a>


            </div>
        </div>

        {{-- Campaign Information --}}
        <div class="detail-card campaign-info-card">

            <div class="card-heading">
                <h6>
                    <i class="bi bi-info-circle ms-1"></i>
                    اطلاعات حراج
                </h6>

                <span class="status-badge {{ $statusInfo[1] }}">
                    {{ $statusInfo[0] }}
                </span>
            </div>

            <div class="card-content">
                <div class="campaign-info-grid">

                    <div class="info-item">
                        <span class="info-label">
                            <i class="bi bi-tag"></i>
                            عنوان حراج
                        </span>
                        <div class="info-value">
                            {{ $discountCampaign->title }}
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">
                            <i class="bi bi-calendar-check"></i>
                            تاریخ شروع
                        </span>
                        <div class="info-value">
                            {{ $jalaliDate($discountCampaign->starts_at) }}
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">
                            <i class="bi bi-calendar-x"></i>
                            تاریخ پایان
                        </span>
                        <div class="info-value">
                            {{ $jalaliDate($discountCampaign->ends_at) }}
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">
                            <i class="bi bi-card-text"></i>
                            توضیحات
                        </span>
                        <div class="info-value">
                            {{ $discountCampaign->description ?: 'توضیحاتی ثبت نشده است.' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
        {{-- All Discounts --}}
        <div class="detail-card discount-list-card">

            <div class="card-heading">
                <h6>
                    <i class="bi bi-tags ms-1"></i>
                    لیست تخفیف‌ها
                </h6>

                <span class="section-count">
                    {{ number_format($discountRowsCount) }} مورد تخفیف
                </span>
            </div>

            @if ($discountRowsCount > 0)

                <div class="table-responsive">
                    <table class="table discount-unified-table">

                        <thead>
                            <tr>
                                <th>نام محصول / دسته‌بندی</th>
                                <th>رنگ محصول</th>
                                <th>کد محصول</th>
                                <th>نوع تخفیف</th>
                                <th>مقدار تخفیف</th>
                                <th>قیمت قبل تخفیف</th>
                                <th>قیمت بعد تخفیف</th>
                            </tr>
                        </thead>

                        <tbody id="discountTableBody">

                        

                            {{-- Product Groups --}}
                            @foreach ($productGroups as $group)
                                @php
                                    $product = $group['product'];
                                    $productDiscount = $group['productDiscount'];
                                    $variantDiscounts = $group['variantDiscounts'];

                                    $displayVariants = $productDiscount
                                        ? $product->variants
                                        : $product->variants->filter(
                                            fn($variant) => isset($variantDiscounts[$variant->id]),
                                        );

                                    $groupId = 'product-' . $product->id;
                                @endphp

                                {{-- Main Product Row --}}
                                <tr class="discount-table-row product-parent-row" data-page-row
                                    data-group="{{ $groupId }}">

                                    <td>
                                        <button type="button" class="product-toggle" aria-expanded="false"
                                            aria-label="نمایش وریشن‌های محصول">

                                            <i class="bi bi-chevron-left"></i>
                                        </button>

                                        <span class="product-parent-name">
                                            {{ $product->name }}
                                        </span>
                                    </td>

                                    <td>—</td>

                                    <td>—</td>

                                    <td>
                                        @if ($productDiscount)
                                            {{ $discountTypeLabel($productDiscount) }}
                                        @else
                                            <span class="text-muted">اختصاصی رنگ </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($productDiscount)
                                            <span class="discount-badge">
                                                {{ $discountLabel($productDiscount) }}
                                            </span>
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td>—</td>
                                    <td>—</td>

                                </tr>


                                {{-- Product Variants --}}
                                @foreach ($displayVariants as $variant)
                                    @php
                                        $variantDiscount = $variantDiscounts[$variant->id] ?? null;

                                        $effectiveDiscount = $variantDiscount ?: $productDiscount;

                                        $finalPrice = $calculateFinalPrice($variant->price, $effectiveDiscount);
                                    @endphp

                                    <tr class="discount-table-row variant-child-row" data-child-row="{{ $groupId }}"
                                        hidden>

                                        <td>
                                            <div class="variant-product-name">
                                                <span class="variant-tree-line"></span>

                                                <span>
                                                    {{ $product->name }}
                                                </span>

                                                <span class="variant-label">
                                                    رنگ 
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="variant-color">
                                                {{ $variant->color?->name ?? 'بدون رنگ' }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="product-sku">
                                                {{ $variant->sku ?: '—' }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($effectiveDiscount)
                                                {{ $discountTypeLabel($effectiveDiscount) }}
                                            @else
                                                —
                                            @endif
                                        </td>

                                        <td>
                                            @if ($effectiveDiscount)
                                                <span class="discount-badge">
                                                    {{ $discountLabel($effectiveDiscount) }}
                                                </span>
                                            @else
                                                —
                                            @endif
                                        </td>

                                        <td>
                                            <span class="price-before">
                                                {{ $formatPrice($variant->price) }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($finalPrice !== null)
                                                <span class="price-after">
                                                    {{ $formatPrice($finalPrice) }}
                                                </span>
                                            @else
                                                —
                                            @endif
                                        </td>

                                    </tr>
                                @endforeach
                            @endforeach

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="discount-pagination">
                    <div class="pagination-info" id="discountPaginationInfo"></div>
                    <div class="pagination-controls" id="discountPaginationControls"></div>
                </div>
            @else
                <div class="empty-message">
                    هنوز هیچ تخفیفی برای این حراج ثبت نشده است.
                </div>

            @endif
        </div>

    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/discount-campaigns/show.js') }}"></script>
@endpush
