<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreProduct;
use App\Models\StoreSale;
use App\Models\StoreSaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class StoreSaleDashboardController extends Controller
{

    public function index(Request $request)
    {
        /*
    |--------------------------------------------------------------------------
    | دریافت بازه زمانی
    |--------------------------------------------------------------------------
    */

        $now = now();

        $currentJalali = Jalalian::fromCarbon($now);
        $currentMonth = $currentJalali->format('Y/m');
        $currentJalaliYear = (int) $currentJalali->format('Y');

        $period = $request->input('period', 'this_month');

        $allowedPeriods = [
            'today',
            'last_3_days',
            'this_month',
            'selected_month',
        ];

        if (!in_array($period, $allowedPeriods, true)) {
            $period = 'this_month';
        }

        /*
    |--------------------------------------------------------------------------
    | نام ماه‌های شمسی
    |--------------------------------------------------------------------------
    */

        $monthNames = [
            '01' => 'فروردین',
            '02' => 'اردیبهشت',
            '03' => 'خرداد',
            '04' => 'تیر',
            '05' => 'مرداد',
            '06' => 'شهریور',
            '07' => 'مهر',
            '08' => 'آبان',
            '09' => 'آذر',
            '10' => 'دی',
            '11' => 'بهمن',
            '12' => 'اسفند',
        ];

        /*
    |--------------------------------------------------------------------------
    | دریافت ماه انتخاب‌شده
    |--------------------------------------------------------------------------
    */

        $month = trim((string) $request->input('month', $currentMonth));

        $month = \Morilog\Jalali\CalendarUtils::convertNumbers($month, true);

        if (!preg_match('/^\d{4}\/\d{2}$/', $month)) {
            $month = $currentMonth;
        }

        $selectedYear = (int) substr($month, 0, 4);
        $selectedMonthNumber = substr($month, 5, 2);

        /*
    |--------------------------------------------------------------------------
    | تعیین بازه زمانی
    |--------------------------------------------------------------------------
    */

        switch ($period) {

            case 'today':

                $startDate = $now->copy()->startOfDay();
                $endDate = $now->copy()->endOfDay();

                $month = $currentMonth;

                break;

            case 'last_3_days':

                $startDate = $now->copy()->subDays(2)->startOfDay();
                $endDate = $now->copy()->endOfDay();

                $month = $currentMonth;

                break;

            case 'this_month':

                $month = $currentMonth;

                $jalaliMonth = Jalalian::fromFormat(
                    'Y/m/d',
                    $month . '/01'
                );

                $startDate = $jalaliMonth->toCarbon()->startOfDay();
                $endDate = $now->copy()->endOfDay();

                break;

            case 'selected_month':

                try {

                    if (
                        !array_key_exists($selectedMonthNumber, $monthNames) ||
                        $selectedYear < 1300 ||
                        $selectedYear > 1600
                    ) {
                        throw new \Exception('Invalid month');
                    }

                    $jalaliMonth = Jalalian::fromFormat(
                        'Y/m/d',
                        $month . '/01'
                    );

                    if ($jalaliMonth->format('Y/m') !== $month) {
                        throw new \Exception('Invalid month');
                    }

                    // ابتدای ماه انتخاب‌شده
                    $startDate = $jalaliMonth->toCarbon()->startOfDay();

                    // محاسبه ابتدای ماه بعد
                    $nextMonthYear = $selectedYear;
                    $nextMonthNumber = (int) $selectedMonthNumber + 1;

                    if ($nextMonthNumber > 12) {
                        $nextMonthNumber = 1;
                        $nextMonthYear++;
                    }

                    $nextMonth = Jalalian::fromFormat(
                        'Y/m/d',
                        sprintf(
                            '%04d/%02d/01',
                            $nextMonthYear,
                            $nextMonthNumber
                        )
                    );

                    // پایان دقیق ماه انتخاب‌شده
                    $endDate = $nextMonth->toCarbon()
                        ->startOfDay()
                        ->subSecond();
                } catch (\Throwable $e) {

                    // در صورت ماه نامعتبر، بازگشت به ماه جاری
                    $period = 'this_month';
                    $month = $currentMonth;

                    $jalaliMonth = Jalalian::fromFormat(
                        'Y/m/d',
                        $currentMonth . '/01'
                    );

                    $startDate = $jalaliMonth->toCarbon()->startOfDay();
                    $endDate = $now->copy()->endOfDay();

                    $selectedYear = $currentJalaliYear;
                    $selectedMonthNumber = substr($currentMonth, 5, 2);
                }

                break;
        }

        /*
    |--------------------------------------------------------------------------
    | عنوان ماه انتخاب‌شده
    |--------------------------------------------------------------------------
    */

        $selectedMonthTitle = $monthNames[substr($month, 5, 2)]
            . ' '
            . substr($month, 0, 4);

        /*
    |--------------------------------------------------------------------------
    | محاسبه آمار بازه انتخاب‌شده
    |--------------------------------------------------------------------------
    */

        $sales = StoreSale::query()
            ->where('is_cancelled', false)
            ->whereBetween('sold_at', [$startDate, $endDate])
            ->with('items')
            ->orderBy('sold_at')
            ->get();

        $totalSales = (float) $sales->sum('final_amount');
        $totalInvoices = $sales->count();
        $totalDiscount = (float) $sales->sum('discount_amount');

        $saleIds = $sales->pluck('id');

        $items = $saleIds->isEmpty()
            ? collect()
            : StoreSaleItem::query()
            ->whereIn('store_sale_id', $saleIds)
            ->with('sale')
            ->get();

        $soldQuantity = (int) $items->sum('quantity');

        $totalCost = (float) $items->sum(function ($item) {
            return $item->quantity * (float) $item->purchase_price;
        });

        $grossProfit = $totalSales - $totalCost;

        $averageInvoice = $totalInvoices > 0
            ? $totalSales / $totalInvoices
            : 0;

        $profitMargin = $totalSales > 0
            ? ($grossProfit / $totalSales) * 100
            : 0;

        /*
    |--------------------------------------------------------------------------
    | مقایسه با بازه زمانی قبل
    |--------------------------------------------------------------------------
    */

        $duration = (float) $startDate->diffInSeconds($endDate);

        $previousEnd = $startDate->copy()->subSecond();
        $previousStart = $previousEnd->copy()->subSeconds($duration);

        $previousSales = StoreSale::query()
            ->where('is_cancelled', false)
            ->whereBetween('sold_at', [$previousStart, $previousEnd]);

        $previousTotalSales = (float) (clone $previousSales)->sum('final_amount');
        $previousInvoices = (clone $previousSales)->count();

        $previousSaleIds = (clone $previousSales)->pluck('id');

        $previousCost = $previousSaleIds->isEmpty()
            ? 0
            : (float) StoreSaleItem::query()
                ->whereIn('store_sale_id', $previousSaleIds)
                ->selectRaw('SUM(quantity * purchase_price) as total_cost')
                ->value('total_cost');

        $previousProfit = $previousTotalSales - $previousCost;

        $salesChange = $this->calculateChange(
            $totalSales,
            $previousTotalSales
        );

        $invoiceChange = $this->calculateChange(
            $totalInvoices,
            $previousInvoices
        );

        $profitChange = $this->calculateChange(
            $grossProfit,
            $previousProfit
        );

        /*
    |--------------------------------------------------------------------------
    | آمار موجودی محصولات
    |--------------------------------------------------------------------------
    */

        $activeProductsQuery = StoreProduct::query()
            ->where('is_active', true);

        $activeProductsCount = (clone $activeProductsQuery)->count();

        $outOfStockCount = (clone $activeProductsQuery)
            ->where('stock', '<=', 0)
            ->count();

        $lowStockCount = (clone $activeProductsQuery)
            ->where('stock', '>', 0)
            ->where('stock', '<', 5)
            ->count();

        $outOfStockProducts = StoreProduct::query()
            ->where('is_active', true)
            ->where('stock', '<=', 0)
            ->orderBy('name')
            ->limit(5)
            ->get();

        $lowStockProducts = StoreProduct::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->where('stock', '<', 5)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        /*
    |--------------------------------------------------------------------------
    | محصولات پرفروش و پرسود
    |--------------------------------------------------------------------------
    */

        $productStats = [];
        $categoryStats = [];

        $storeProducts = StoreProduct::with('category')
            ->whereIn('id', $items->pluck('store_product_id')->unique())
            ->get()
            ->keyBy('id');

        $productStats = [];

        foreach ($items as $item) {

            $sale = $item->sale;

            if (!$sale) {
                continue;
            }

            $productId = $item->store_product_id;

            if (!isset($productStats[$productId])) {
                $productStats[$productId] = [
                    'id' => $productId,
                    'name' => $item->product_name,
                    'code' => $item->product_code,
                    'quantity' => 0,
                    'sales' => 0,
                    'cost' => 0,
                    'profit' => 0,
                ];
            }

            $lineTotal = (float) $item->total_price;
            $invoiceTotal = (float) $sale->total_amount;
            $invoiceDiscount = (float) $sale->discount_amount;

            $allocatedDiscount = $invoiceTotal > 0
                ? ($lineTotal / $invoiceTotal) * $invoiceDiscount
                : 0;

            $netRevenue = $lineTotal - $allocatedDiscount;

            $itemCost = $item->quantity * (float) $item->purchase_price;

            $productStats[$productId]['quantity'] += $item->quantity;
            $productStats[$productId]['sales'] += $netRevenue;
            $productStats[$productId]['cost'] += $itemCost;
            $productStats[$productId]['profit'] += $netRevenue - $itemCost;

            // محاسبه سهم دسته‌بندی از فروش
            $storeProduct = $storeProducts->get($productId);

            $categoryName = $storeProduct?->category?->name
                ?? 'بدون دسته‌بندی';

            if (!isset($categoryStats[$categoryName])) {
                $categoryStats[$categoryName] = 0;
            }

            $categoryStats[$categoryName] += $netRevenue;
        }

        $productStats = collect(array_values($productStats));

        $topProductsByQuantity = $productStats
            ->sortByDesc('quantity')
            ->take(5)
            ->values();

        $topProductsBySales = $productStats
            ->sortByDesc('sales')
            ->take(5)
            ->values();

        $topProductsByProfit = $productStats
            ->sortByDesc('profit')
            ->take(5)
            ->values();


        /*
|--------------------------------------------------------------------------
| اطلاعات نمودار محصولات پرفروش
|--------------------------------------------------------------------------
*/

        $chartTopProducts = $productStats
            ->sortByDesc('quantity')
            ->take(10)
            ->values()
            ->map(function ($product) {
                return [
                    'name' => $product['name'],
                    'quantity' => (int) $product['quantity'],
                ];
            })
            ->values()
            ->all();

        /*
|--------------------------------------------------------------------------
| اطلاعات نمودار سهم دسته‌بندی‌ها
|--------------------------------------------------------------------------
*/

        $sortedCategories = collect($categoryStats)
            ->sortDesc()
            ->values();

        $topCategories = collect($categoryStats)
            ->sortDesc()
            ->take(5);

        $otherCategories = collect($categoryStats)
            ->sortDesc()
            ->skip(5)
            ->sum();

        $chartCategories = $topCategories
            ->map(function ($amount, $name) {
                return [
                    'name' => $name,
                    'amount' => round($amount, 2),
                ];
            })
            ->values();

        if ($otherCategories > 0) {
            $chartCategories->push([
                'name' => 'سایر',
                'amount' => round($otherCategories, 2),
            ]);
        }

        $chartCategories = $chartCategories->all();

        /*
    |--------------------------------------------------------------------------
    | نمودار فروش و سود
    |--------------------------------------------------------------------------
    */

        $chartLabels = [];
        $chartSales = [];
        $chartProfits = [];

        $days = max(
            1,
            (int) $startDate->copy()->startOfDay()
                ->diffInDays($endDate->copy()->startOfDay()) + 1
        );

        if ($days <= 1) {

            $cursor = $startDate->copy()->startOfHour();

            while ($cursor->lte($endDate)) {

                $key = $cursor->format('Y-m-d H');

                $chartLabels[] = $cursor->format('H:00');

                $chartSales[$key] = 0;
                $chartProfits[$key] = 0;

                $cursor->addHour();
            }

            foreach ($sales as $sale) {

                $key = Carbon::parse($sale->sold_at)->format('Y-m-d H');

                if (isset($chartSales[$key])) {

                    $chartSales[$key] += (float) $sale->final_amount;

                    $saleCost = (float) $sale->items->sum(function ($item) {
                        return $item->quantity * (float) $item->purchase_price;
                    });

                    $chartProfits[$key] += (float) $sale->final_amount - $saleCost;
                }
            }
        } else {

            $cursor = $startDate->copy()->startOfDay();

            while ($cursor->lte($endDate)) {

                $key = $cursor->format('Y-m-d');

                $chartLabels[] = Jalalian::fromCarbon($cursor)->format('m/d');

                $chartSales[$key] = 0;
                $chartProfits[$key] = 0;

                $cursor->addDay();
            }

            foreach ($sales as $sale) {

                $key = Carbon::parse($sale->sold_at)->format('Y-m-d');

                if (isset($chartSales[$key])) {

                    $chartSales[$key] += (float) $sale->final_amount;

                    $saleCost = (float) $sale->items->sum(function ($item) {
                        return $item->quantity * (float) $item->purchase_price;
                    });

                    $chartProfits[$key] += (float) $sale->final_amount - $saleCost;
                }
            }
        }

        $chartSales = array_values($chartSales);
        $chartProfits = array_values($chartProfits);

        /*
|--------------------------------------------------------------------------
| گزارش فروش ۱۲ ماه اخیر بر اساس تقویم شمسی
|--------------------------------------------------------------------------
*/

$monthlyReport = [];

$reportNow = now();
$reportCurrentJalali = Jalalian::fromCarbon($reportNow);

$currentReportYear = (int) $reportCurrentJalali->format('Y');
$currentReportMonth = (int) $reportCurrentJalali->format('m');

// محاسبه ماه شروع گزارش؛ ۱۱ ماه قبل از ماه جاری
$reportStartYear = $currentReportYear;
$reportStartMonth = $currentReportMonth - 11;

while ($reportStartMonth <= 0) {
    $reportStartMonth += 12;
    $reportStartYear--;
}

// ساخت گزارش ۱۲ ماهه
for ($i = 0; $i < 12; $i++) {

    $jalaliMonth = Jalalian::fromFormat(
        'Y/m/d',
        sprintf('%04d/%02d/01', $reportStartYear, $reportStartMonth)
    );

    $monthStart = $jalaliMonth->toCarbon()->startOfDay();

    // محاسبه ابتدای ماه شمسی بعدی
    $nextYear = $reportStartYear;
    $nextMonth = $reportStartMonth + 1;

    if ($nextMonth > 12) {
        $nextMonth = 1;
        $nextYear++;
    }

    $nextJalaliMonth = Jalalian::fromFormat(
        'Y/m/d',
        sprintf('%04d/%02d/01', $nextYear, $nextMonth)
    );

    $monthEnd = $nextJalaliMonth->toCarbon()
        ->startOfDay()
        ->subSecond();

    // ماه جاری نباید شامل روزهای آینده باشد
    if (
        $reportStartYear === $currentReportYear &&
        $reportStartMonth === $currentReportMonth
    ) {
        $monthEnd = $reportNow->copy()->endOfDay();
    }

    $monthAmount = StoreSale::query()
        ->where('is_cancelled', false)
        ->whereBetween('sold_at', [$monthStart, $monthEnd])
        ->sum('final_amount');

    $monthlyReport[] = [
        'label' => $jalaliMonth->format('Y/m'),
        'amount' => (float) $monthAmount,
    ];

    // رفتن به ماه شمسی بعدی
    $reportStartMonth++;

    if ($reportStartMonth > 12) {
        $reportStartMonth = 1;
        $reportStartYear++;
    }
}

        /*
    |--------------------------------------------------------------------------
    | آخرین فاکتورها
    |--------------------------------------------------------------------------
    */

        $latestSales = StoreSale::query()
            ->withCount('items')
            ->latest('sold_at')
            ->latest('id')
            ->limit(8)
            ->get();

        /*
    |--------------------------------------------------------------------------
    | عنوان بازه انتخاب‌شده
    |--------------------------------------------------------------------------
    */

        $periodTitles = [
            'today' => 'امروز',
            'last_3_days' => '۳ روز گذشته',
            'this_month' => 'این ماه',
            'selected_month' => $selectedMonthTitle,
        ];

        $periodTitle = $periodTitles[$period];

        /*
    |--------------------------------------------------------------------------
    | ارسال اطلاعات به صفحه
    |--------------------------------------------------------------------------
    */

        return view('admin.dashboard.store-sales-index', compact(
            'period',
            'periodTitle',

            'startDate',
            'endDate',
            'chartTopProducts',
            'chartCategories',

            'selectedYear',
            'month',
            'currentMonth',
            'currentJalaliYear',
            'selectedMonthTitle',

            'totalSales',
            'totalInvoices',
            'totalDiscount',
            'soldQuantity',
            'totalCost',
            'grossProfit',
            'averageInvoice',
            'profitMargin',

            'salesChange',
            'invoiceChange',
            'profitChange',

            'activeProductsCount',
            'outOfStockCount',
            'lowStockCount',
            'outOfStockProducts',
            'lowStockProducts',

            'topProductsByQuantity',
            'topProductsBySales',
            'topProductsByProfit',

            'chartLabels',
            'chartSales',
            'chartProfits',

            'monthlyReport',
            'latestSales'
        ));
    }


    /**
     * محاسبه درصد تغییر نسبت به بازه قبلی
     */
    private function calculateChange($current, $previous): float
    {
        if ((float) $previous == 0) {
            return (float) $current > 0 ? 100 : 0;
        }

        return round(
            (($current - $previous) / abs($previous)) * 100,
            1
        );
    }
}
