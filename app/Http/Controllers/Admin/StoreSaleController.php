<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreProduct;
use App\Models\StoreSale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Morilog\Jalali\Jalalian;

class StoreSaleController extends Controller
{


    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $status = $request->input('status', '');

        // دریافت تاریخ‌های شمسی
        $dateFrom = $request->input('date_from', '');
        $dateTo = $request->input('date_to', '');

        $dateFrom = is_string($dateFrom) ? trim($dateFrom) : '';
        $dateTo = is_string($dateTo) ? trim($dateTo) : '';

        // تبدیل اعداد فارسی و عربی به انگلیسی
        $dateFromNormalized = \Morilog\Jalali\CalendarUtils::convertNumbers($dateFrom, true);
        $dateToNormalized = \Morilog\Jalali\CalendarUtils::convertNumbers($dateTo, true);

        // اعتبارسنجی فرمت تاریخ و ساعت
        $datePattern = '/^\d{4}\/\d{2}\/\d{2}(?:\s+\d{2}:\d{2})?$/';

        if ($dateFromNormalized !== '' && !preg_match($datePattern, $dateFromNormalized)) {
            return back()
                ->withErrors(['date_from' => 'فرمت تاریخ شروع صحیح نیست.'])
                ->withInput();
        }

        if ($dateToNormalized !== '' && !preg_match($datePattern, $dateToNormalized)) {
            return back()
                ->withErrors(['date_to' => 'فرمت تاریخ پایان صحیح نیست.'])
                ->withInput();
        }

        // تبدیل تاریخ شمسی به میلادی
        try {
            $fromCarbon = null;
            $toCarbon = null;

            if ($dateFromNormalized !== '') {
                if (strlen($dateFromNormalized) === 10) {
                    $dateFromNormalized .= ' 00:00';
                }

                $fromCarbon = Jalalian::fromFormat(
                    'Y/m/d H:i',
                    $dateFromNormalized
                )->toCarbon();
            }

            if ($dateToNormalized !== '') {
                if (strlen($dateToNormalized) === 10) {
                    $dateToNormalized .= ' 23:59';
                }

                $toCarbon = Jalalian::fromFormat(
                    'Y/m/d H:i',
                    $dateToNormalized
                )->toCarbon()->endOfMinute();
            }
        } catch (\Throwable $e) {
            return back()
                ->withErrors(['date_from' => 'تاریخ یا ساعت واردشده معتبر نیست.'])
                ->withInput();
        }

        // بررسی ترتیب تاریخ‌ها
        if ($fromCarbon && $toCarbon && $fromCarbon->gt($toCarbon)) {
            return back()
                ->withErrors(['date_to' => 'تاریخ پایان نباید قبل از تاریخ شروع باشد.'])
                ->withInput();
        }

        // بررسی وضعیت فاکتور
        if (!in_array($status, ['', 'active', 'cancelled'], true)) {
            $status = '';
        }

        // بررسی مرتب‌سازی
        $sort = $request->input('sort', 'newest');

        $allowedSorts = [
            'newest',
            'oldest',
            'cheapest',
            'expensive',
        ];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'newest';
        }

        $query = StoreSale::query();

        // جستجوی شماره فاکتور
        if ($search !== '') {
            $query->where('invoice_number', 'like', "%{$search}%");
        }

        // فیلتر وضعیت
        if ($status === 'active') {
            $query->where('is_cancelled', false);
        } elseif ($status === 'cancelled') {
            $query->where('is_cancelled', true);
        }

        // فیلتر تاریخ و ساعت شروع
        if ($fromCarbon) {
            $query->where('sold_at', '>=', $fromCarbon);
        }

        // فیلتر تاریخ و ساعت پایان
        if ($toCarbon) {
            $query->where('sold_at', '<=', $toCarbon);
        }

        // مرتب‌سازی
        switch ($sort) {
            case 'oldest':
                $query->orderBy('sold_at')
                    ->orderBy('id');
                break;

            case 'cheapest':
                $query->orderBy('final_amount')
                    ->orderByDesc('sold_at');
                break;

            case 'expensive':
                $query->orderByDesc('final_amount')
                    ->orderByDesc('sold_at');
                break;

            default:
                $query->orderByDesc('sold_at')
                    ->orderByDesc('id');
                break;
        }

        $sales = $query
            ->paginate(15)
            ->withQueryString();

        // آمار فروش امروز
        $todaySales = StoreSale::where('is_cancelled', false)
            ->whereDate('sold_at', today())
            ->sum('final_amount');

        $todayInvoices = StoreSale::where('is_cancelled', false)
            ->whereDate('sold_at', today())
            ->count();

        // آمار فروش ماه جاری
        $jalaliDate = Jalalian::fromCarbon(now())->format('Y-m');

        $monthSales = StoreSale::where('is_cancelled', false)
            ->where('invoice_number', 'like', $jalaliDate . '-%')
            ->sum('final_amount');

        $totalInvoices = StoreSale::where('is_cancelled', false)->count();

        return view('admin.store-sales.index', compact(
            'sales',
            'todaySales',
            'todayInvoices',
            'monthSales',
            'totalInvoices',
            'search',
            'status',
            'dateFrom',
            'dateTo',
            'sort'
        ));
    }


    /**
     * صفحه ثبت فاکتور جدید
     */
    public function create()
    {
        return view('admin.store-sales.create');
    }

    /**
     * جستجوی محصولات برای افزودن به فاکتور
     */
    public function searchProducts(Request $request)
    {
        $search = trim($request->input('q', ''));

        if (mb_strlen($search) < 1) {
            return response()->json([
                'products' => [],
            ]);
        }

        $products = StoreProduct::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->limit(15)
            ->get([
                'id',
                'name',
                'code',
                'selling_price',
                'stock',
            ]);

        return response()->json([
            'products' => $products,
        ]);
    }

    /**
     * ثبت نهایی فاکتور
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.store_product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:store_products,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'items.*.selling_price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'discount_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        $discount = (float) ($validated['discount_amount'] ?? 0);

        $sale = DB::transaction(function () use ($validated, $discount) {

            $soldAt = now();

            // قفل محصولات برای جلوگیری از فروش همزمان بیش از موجودی
            $productIds = collect($validated['items'])
                ->pluck('store_product_id')
                ->map(fn($id) => (int) $id)
                ->sort()
                ->values();

            $products = StoreProduct::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $productIds->count()) {
                throw ValidationException::withMessages([
                    'items' => 'یکی از محصولات انتخاب‌شده وجود ندارد.',
                ]);
            }

            $subtotal = 0;
            $saleItems = [];

            foreach ($validated['items'] as $item) {
                $productId = (int) $item['store_product_id'];
                $product = $products->get($productId);

                if (!$product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => "محصول «{$product->name}» غیرفعال است.",
                    ]);
                }

                $quantity = (int) $item['quantity'];

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "موجودی محصول «{$product->name}» کافی نیست. موجودی فعلی: {$product->stock}",
                    ]);
                }

                $sellingPrice = (float) $item['selling_price'];
                $totalPrice = round($sellingPrice * $quantity, 2);

                $subtotal += $totalPrice;

                $saleItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'selling_price' => $sellingPrice,
                    'total_price' => $totalPrice,
                ];
            }

            $subtotal = round($subtotal, 2);

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount_amount' => 'تخفیف نمی‌تواند بیشتر از مبلغ کل فاکتور باشد.',
                ]);
            }

            $finalAmount = round($subtotal - $discount, 2);

            // استخراج سال و ماه شمسی
            $jalaliDate = Jalalian::fromCarbon($soldAt)->format('Y-m');
            [$year, $month] = array_map('intval', explode('-', $jalaliDate));

            // ایجاد شمارنده ماهانه در صورت نبودن
            DB::table('store_sale_sequences')->insertOrIgnore([
                'year' => $year,
                'month' => $month,
                'last_number' => 0,
                'created_at' => $soldAt,
                'updated_at' => $soldAt,
            ]);

            // قفل شمارنده برای جلوگیری از شماره تکراری
            $sequence = DB::table('store_sale_sequences')
                ->where('year', $year)
                ->where('month', $month)
                ->lockForUpdate()
                ->first();

            if (!$sequence) {
                throw new \RuntimeException('خطا در ایجاد شماره فاکتور.');
            }

            $nextNumber = $sequence->last_number + 1;

            if ($nextNumber > 99999) {
                throw ValidationException::withMessages([
                    'items' => 'ظرفیت شماره‌گذاری فاکتورهای این ماه تکمیل شده است.',
                ]);
            }

            DB::table('store_sale_sequences')
                ->where('id', $sequence->id)
                ->update([
                    'last_number' => $nextNumber,
                    'updated_at' => $soldAt,
                ]);

            $invoiceNumber = sprintf(
                '%04d-%02d-%05d',
                $year,
                $month,
                $nextNumber
            );

            // ایجاد فاکتور
            $sale = StoreSale::create([
                'invoice_number' => $invoiceNumber,
                'total_amount' => $subtotal,
                'discount_amount' => $discount,
                'final_amount' => $finalAmount,
                'sold_at' => $soldAt,
                'is_cancelled' => false,
            ]);

            // ثبت اقلام فاکتور و کاهش موجودی
            foreach ($saleItems as $item) {
                $product = $item['product'];

                $sale->items()->create([
                    'store_product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_code' => $product->code,
                    'quantity' => $item['quantity'],
                    'purchase_price' => $product->purchase_price,
                    'selling_price' => $item['selling_price'],
                    'total_price' => $item['total_price'],
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            return $sale;
        }, 5);

        return redirect()
            ->route('admin.store-sales.show', $sale)
            ->with('success', "فاکتور {$sale->invoice_number} با موفقیت ثبت شد.");
    }

    /**
     * مشاهده جزئیات فاکتور
     */
    public function show(StoreSale $storeSale)
    {
        $storeSale->load('items');

        return view('admin.store-sales.show', compact('storeSale'));
    }

    /**
     * لغو فاکتور و بازگرداندن موجودی
     */
    public function cancel(StoreSale $storeSale)
    {
        DB::transaction(function () use ($storeSale) {

            $sale = StoreSale::query()
                ->whereKey($storeSale->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($sale->is_cancelled) {
                throw ValidationException::withMessages([
                    'sale' => 'این فاکتور قبلاً لغو شده است.',
                ]);
            }

            $items = $sale->items()->get();

            $productIds = $items
                ->pluck('store_product_id')
                ->unique()
                ->sort()
                ->values();

            $products = StoreProduct::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {
                $product = $products->get($item->store_product_id);

                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $sale->update([
                'is_cancelled' => true,
            ]);
        }, 5);

        return redirect()
            ->route('admin.store-sales.show', $storeSale)
            ->with('success', "فاکتور {$storeSale->invoice_number} لغو شد و موجودی محصولات برگشت داده شد.");
    }
}
