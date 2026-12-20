<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductSale;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ProductSaleController extends Controller
{
    // فهرست حراج‌ها
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
        $status = $request->input('status', '');

        if (!in_array($status, ['', 'active', 'scheduled', 'ended', 'inactive'], true)) {
            $status = '';
        }

        $query = ProductSale::with([
            'product',
            'variant.product',
            'variant.color',
        ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->whereHas('product', function ($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%");
                })->orWhereHas('variant.product', function ($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        if ($status === 'inactive') {
            $query->where('is_active', false);
       } elseif ($status === 'active') {
    $query->where('is_active', true)
        ->where('starts_at', '<=', now())
        ->where('ends_at', '>', now());
        } elseif ($status === 'scheduled') {
            $query->where('is_active', true)
                ->where('starts_at', '>', now());
        } elseif ($status === 'ended') {
            $query->where('is_active', true)
                ->where('ends_at', '<', now());
        }

        $sales = $query->latest()->paginate(15)->withQueryString();

        $totalSales = ProductSale::count();

      $activeSales = ProductSale::where('is_active', true)
    ->where('starts_at', '<=', now())
    ->where('ends_at', '>', now())
    ->count();
        $scheduledSales = ProductSale::where('is_active', true)
            ->where('starts_at', '>', now())
            ->count();

        $endedSales = ProductSale::where('is_active', true)
            ->where('ends_at', '<', now())
            ->count();

        return view('admin.product-sales.index', compact(
            'sales',
            'totalSales',
            'activeSales',
            'scheduledSales',
            'endedSales',
            'search',
            'status'
        ));
    }

    // فرم ایجاد حراج
    public function create()
    {
        $products = Product::with([
            'variants.color',
        ])
            ->orderBy('name')
            ->get();

        return view('admin.product-sales.create', compact('products'));
    }

    // ثبت حراج جدید

    public function store(Request $request)
    {
        $validated = $this->validateSale($request);

        $isActive = $request->boolean('is_active');

        if ($isActive) {
            $this->validateNoOverlap($validated, null);
        }

        $this->validateDiscountPrice($validated);

        ProductSale::create([
            'product_id' => $validated['product_id'] ?? null,
            'product_variant_id' => $validated['product_variant_id'] ?? null,
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_active' => $isActive,
        ]);

        return redirect()
            ->route('admin.product-sales.index')
            ->with('success', 'حراج با موفقیت ایجاد شد.');
    }


    // فرم ویرایش حراج
    public function edit(ProductSale $productSale)
    {
        $productSale->load([
            'product',
            'variant.product',
            'variant.color',
        ]);

        $products = Product::with('variants.color')
            ->orderBy('name')
            ->get();

        return view('admin.product-sales.edit', compact(
            'productSale',
            'products'
        ));
    }

    // ویرایش حراج

    public function update(Request $request, ProductSale $productSale)
    {
        $validated = $this->validateSale($request);

        $isActive = $request->boolean('is_active');

        if ($isActive) {
            $this->validateNoOverlap(
                $validated,
                $productSale->id
            );
        }

        $this->validateDiscountPrice($validated);

        $productSale->update([
            'product_id' => $validated['product_id'] ?? null,
            'product_variant_id' => $validated['product_variant_id'] ?? null,
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_active' => $isActive,
        ]);

        return redirect()
            ->route('admin.product-sales.index')
            ->with('success', 'حراج با موفقیت ویرایش شد.');
    }


    // فعال و غیرفعال کردن حراج
    public function toggleStatus(ProductSale $productSale)
    {
        if (!$productSale->is_active) {
            $validated = [
                'product_id' => $productSale->product_id,
                'product_variant_id' => $productSale->product_variant_id,
                'starts_at' => $productSale->starts_at,
                'ends_at' => $productSale->ends_at,
            ];

            $this->validateNoOverlap(
                $validated,
                $productSale->id
            );

            $this->validateDiscountPrice([
                ...$validated,
                'discount_type' => $productSale->discount_type,
                'discount_value' => $productSale->discount_value,
            ]);
        }

        $productSale->update([
            'is_active' => !$productSale->is_active,
        ]);

        return redirect()
            ->route('admin.product-sales.index')
            ->with(
                'success',
                $productSale->is_active
                    ? 'حراج با موفقیت فعال شد.'
                    : 'حراج با موفقیت غیرفعال شد.'
            );
    }

    // حذف حراج
    public function destroy(ProductSale $productSale)
    {
        $productSale->delete();

        return redirect()
            ->route('admin.product-sales.index')
            ->with('success', 'حراج با موفقیت حذف شد.');
    }

    // اعتبارسنجی اطلاعات حراج
    private function validateSale(Request $request): array
    {
        $validated = $request->validate([
            'product_id' => [
                'nullable',
                'required_without:product_variant_id',
                'prohibited_with:product_variant_id',
                'exists:products,id',
            ],

            'product_variant_id' => [
                'nullable',
                'required_without:product_id',
                'prohibited_with:product_id',
                'exists:product_variants,id',
            ],

            'discount_type' => [
                'required',
                'in:percent,fixed',
            ],

            'discount_value' => [
                'required',
                'integer',
                'min:1',
            ],

            'starts_at' => [
                'required',
                'date',
            ],

            'ends_at' => [
                'required',
                'date',
                'after:starts_at',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ], [
            'product_id.required_without' => 'یک محصول یا تنوع محصول انتخاب کنید.',
            'product_variant_id.required_without' => 'یک محصول یا تنوع محصول انتخاب کنید.',
            'product_id.prohibited_with' => 'حراج باید کلی باشد یا مخصوص یک تنوع.',
            'product_variant_id.prohibited_with' => 'حراج باید کلی باشد یا مخصوص یک تنوع.',
            'discount_type.required' => 'نوع تخفیف را انتخاب کنید.',
            'discount_value.required' => 'مقدار تخفیف را وارد کنید.',
            'discount_value.min' => 'مقدار تخفیف باید بیشتر از صفر باشد.',
            'starts_at.required' => 'زمان شروع حراج را وارد کنید.',
            'ends_at.required' => 'زمان پایان حراج را وارد کنید.',
            'ends_at.after' => 'زمان پایان باید بعد از زمان شروع باشد.',
        ]);

        $validated['starts_at'] = Carbon::parse($validated['starts_at']);
        $validated['ends_at'] = Carbon::parse($validated['ends_at']);

        return $validated;
    }

    // جلوگیری از تداخل زمانی حراج‌ها
    private function validateNoOverlap(
        array $data,
        ?int $exceptId
    ): void {
        $variantId = !empty($data['product_variant_id'])
            ? (int) $data['product_variant_id']
            : null;

        if ($variantId) {
            $variant = ProductVariant::findOrFail($variantId);
            $productId = $variant->product_id;
        } else {
            $productId = (int) $data['product_id'];
        }

        $query = ProductSale::query()
            ->where('is_active', true)
            ->where('starts_at', '<', $data['ends_at'])
            ->where('ends_at', '>', $data['starts_at'])
            ->where(function ($q) use ($productId, $variantId) {

                // حراج کلی محصول
                $q->where('product_id', $productId);

                if ($variantId) {

                    // حراج همان تنوع
                    $q->orWhere('product_variant_id', $variantId);
                } else {

                    // تمام حراج‌های تنوع‌های محصول
                    $q->orWhereHas('variant', function ($variantQuery) use ($productId) {
                        $variantQuery->where('product_id', $productId);
                    });
                }
            });

        if ($exceptId) {
            $query->where('id', '!=', $exceptId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'product_id' => 'برای این محصول یا یکی از تنوع‌های آن، در این بازه زمانی حراج دیگری ثبت شده است.',
                'product_variant_id' => 'حراج‌های یک محصول یا تنوع‌های آن نباید در بازه زمانی هم‌پوشانی داشته باشند.',
            ]);
        }
    }

    // جلوگیری از تخفیف بیشتر یا مساوی قیمت اصلی
    private function validateDiscountPrice(array $data): void
    {
        $discountType = $data['discount_type'];
        $discountValue = (int) $data['discount_value'];

        if ($discountType === 'percent' && $discountValue > 100) {
            throw ValidationException::withMessages([
                'discount_value' => 'درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.',
            ]);
        }

        if ($discountType === 'fixed') {

            if (!empty($data['product_variant_id'])) {

                $variant = ProductVariant::findOrFail(
                    $data['product_variant_id']
                );

                $minimumPrice = $variant->price;
            } else {

                $product = Product::with('variants')->findOrFail(
                    $data['product_id']
                );

                $minimumPrice = $product->variants->min('price');

                if ($minimumPrice === null) {
                    throw ValidationException::withMessages([
                        'product_id' => 'این محصول تنوعی ندارد و امکان محاسبه قیمت حراج وجود ندارد.',
                    ]);
                }
            }

            if ($discountValue >= $minimumPrice) {
                throw ValidationException::withMessages([
                    'discount_value' => 'مبلغ تخفیف باید کمتر از قیمت اصلی محصول باشد.',
                ]);
            }
        }
    }
}
