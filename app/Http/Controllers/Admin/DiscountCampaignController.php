<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DiscountCampaign;
use App\Models\DiscountCampaignCategory;
use App\Models\DiscountCampaignProduct;
use App\Models\DiscountCampaignVariantOverride;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\DiscountCampaignConflictService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DiscountCampaignController extends Controller
{
    public function __construct(
        protected DiscountCampaignConflictService $conflictService
    ) {}

    public function index()
    {
        $campaigns = DiscountCampaign::query()
            ->with([
                'categories.category',
                'products',
                'variantOverrides',
            ])
            ->withCount([
                'categories',
                'products',
                'variantOverrides',
            ])
            ->latest()
            ->paginate(15);

        return view('admin.discount-campaigns.index', compact('campaigns'));
    }
    public function create()
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->with('children')
            ->get();

        $products = Product::query()
            ->with(['variants.color'])
            ->get();

        return view(
            'admin.discount-campaigns.create',
            compact('categories', 'products')
        );
    }

    public function store(Request $request)
    {
        $data = $this->validateCampaign($request);

        $this->validateTargets($data);

        DB::transaction(function () use ($data) {
            $campaign = DiscountCampaign::create([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'starts_at' => $data['starts_at'],
                'ends_at' => $data['ends_at'],
                'is_active' => $data['is_active'] ?? true,
            ]);

            $this->syncTargets($campaign, $data);
        });

        return redirect()
            ->route('admin.discount-campaigns.index')
            ->with('success', "حراج «{$data['title']}» با موفقیت ایجاد شد.");
    }
    public function show(DiscountCampaign $discountCampaign)
    {
        $discountCampaign->load([
            'categories.category',
            'products.product.variants.color',
            'variantOverrides.variant.product.variants.color',
            'variantOverrides.variant.color',
        ]);

        return view('admin.discount-campaigns.show', compact('discountCampaign'));
    }


    public function edit(DiscountCampaign $discountCampaign)
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->with('children')
            ->get();

        $products = Product::query()
            ->with(['variants.color'])
            ->get();

        $discountCampaign->load([
            'categories.category',
            'products',
            'variantOverrides',
        ]);

        return view(
            'admin.discount-campaigns.edit',
            compact('discountCampaign', 'categories', 'products')
        );
    }

    public function update(
        Request $request,
        DiscountCampaign $discountCampaign
    ) {
        $data = $this->validateCampaign($request);

        $this->validateTargets($data, $discountCampaign->id);

        DB::transaction(function () use ($discountCampaign, $data) {
            $discountCampaign->update([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'starts_at' => $data['starts_at'],
                'ends_at' => $data['ends_at'],
                'is_active' => $data['is_active']
                    ?? $discountCampaign->is_active,
            ]);

            $this->syncTargets($discountCampaign, $data);
        });

        return redirect()
            ->route('admin.discount-campaigns.index')
            ->with('success', "حراج «{$data['title']}» با موفقیت ویرایش شد.");
    }

    public function destroy(DiscountCampaign $discountCampaign)
    {
        $title = $discountCampaign->title;

        $discountCampaign->delete();

        return redirect()
            ->route('admin.discount-campaigns.index')
            ->with('success', "حراج «{$title}» با موفقیت حذف شد.");
    }

    public function toggleStatus(DiscountCampaign $discountCampaign)
    {
        if (!$discountCampaign->is_active) {
            $productIds = $this->conflictService
                ->getCampaignProductIds($discountCampaign);

            $conflicts = $this->conflictService->findProductConflicts(
                $productIds,
                $discountCampaign->starts_at->toDateTimeString(),
                $discountCampaign->ends_at->toDateTimeString(),
                $discountCampaign->id
            );

            if ($conflicts->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'products' => 'برخی محصولات این حراج در بازه زمانی انتخاب‌شده در حراج فعال دیگری قرار دارند.',
                ]);
            }
        }

        $discountCampaign->update([
            'is_active' => !$discountCampaign->is_active,
        ]);

        return redirect()
            ->route('admin.discount-campaigns.index')
            ->with('success', 'وضعیت حراج با موفقیت تغییر کرد.');
    }

    /**
     * اعتبارسنجی اطلاعات اصلی کمپین و تخفیف پیش‌فرض
     */
    protected function validateCampaign(Request $request): array
    {
        $data = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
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

            'max_discount_amount' => [
                'nullable',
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

            'categories' => [
                'nullable',
                'array',
            ],

            'categories.*.category_id' => [
                'required',
                'integer',
                'distinct',
                'exists:categories,id',
            ],

            'products' => [
                'nullable',
                'array',
            ],

            'products.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],

            'products.*.discount_type' => [
                'nullable',
                'in:percent,fixed',
            ],

            'products.*.discount_value' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'products.*.max_discount_amount' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'variant_overrides' => [
                'nullable',
                'array',
            ],

            'variant_overrides.*.product_variant_id' => [
                'required',
                'integer',
                'distinct',
                'exists:product_variants,id',
            ],

            'variant_overrides.*.discount_type' => [
                'required',
                'in:percent,fixed',
            ],

            'variant_overrides.*.discount_value' => [
                'required',
                'integer',
                'min:1',
            ],

            'variant_overrides.*.max_discount_amount' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ], [
            'title.required' => 'عنوان حراج الزامی است.',
            'discount_type.required' => 'نوع تخفیف را انتخاب کنید.',
            'discount_type.in' => 'نوع تخفیف انتخاب‌شده معتبر نیست.',
            'discount_value.required' => 'مقدار تخفیف را وارد کنید.',
            'discount_value.min' => 'مقدار تخفیف باید حداقل ۱ باشد.',
            'starts_at.required' => 'تاریخ شروع حراج الزامی است.',
            'starts_at.date' => 'تاریخ شروع معتبر نیست.',
            'ends_at.required' => 'تاریخ پایان حراج الزامی است.',
            'ends_at.date' => 'تاریخ پایان معتبر نیست.',
            'ends_at.after' => 'تاریخ پایان باید بعد از تاریخ شروع باشد.',
            'products.*.product_id.exists' => 'یکی از محصولات انتخاب‌شده معتبر نیست.',
            'variant_overrides.*.product_variant_id.exists' => 'یکی از واریانت‌های انتخاب‌شده معتبر نیست.',
        ]);

        if (
            $data['discount_type'] === 'percent'
            && $data['discount_value'] > 100
        ) {
            throw ValidationException::withMessages([
                'discount_value' => 'درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.',
            ]);
        }

        if (
            $data['discount_type'] === 'fixed'
            && !empty($data['max_discount_amount'])
        ) {
            throw ValidationException::withMessages([
                'max_discount_amount' => 'برای تخفیف مبلغ ثابت، سقف تخفیف قابل تعیین نیست.',
            ]);
        }

        $this->validateDiscountRows($data, 'products');
        $this->validateDiscountRows($data, 'variant_overrides');

        return $data;
    }

    /**
     * اعتبارسنجی تخفیف اختصاصی محصولات و واریانت‌ها
     */
    protected function validateDiscountRows(
        array $data,
        string $key
    ): void {
        foreach ($data[$key] ?? [] as $index => $row) {
            $type = $row['discount_type'] ?? $data['discount_type'];
            $value = $row['discount_value'] ?? $data['discount_value'];
            $max = $row['max_discount_amount'] ?? null;

            if ($type === 'percent' && (int) $value > 100) {
                throw ValidationException::withMessages([
                    "{$key}.{$index}.discount_value" =>
                    'درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.',
                ]);
            }

            if ($type === 'fixed' && !empty($max)) {
                throw ValidationException::withMessages([
                    "{$key}.{$index}.max_discount_amount" =>
                    'برای تخفیف مبلغ ثابت، سقف تخفیف قابل تعیین نیست.',
                ]);
            }
        }
    }

    /**
     * بررسی حداقل یک محصول و کنترل تداخل کمپین‌ها
     */
    protected function validateTargets(
        array $data,
        ?int $exceptCampaignId = null
    ): void {
        $selectedProductIds = collect($data['products'] ?? [])
            ->pluck('product_id')
            ->map(fn($id) => (int) $id)
            ->all();

        $categoryIds = collect($data['categories'] ?? [])
            ->pluck('category_id')
            ->map(fn($id) => (int) $id)
            ->all();

        $categoryTreeIds = $this->conflictService
            ->getCategoryTreeIds($categoryIds);

        $categoryProductIds = empty($categoryTreeIds)
            ? []
            : Product::query()
            ->whereIn('category_id', $categoryTreeIds)
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->all();

        $allProductIds = array_values(array_unique(array_merge(
            $selectedProductIds,
            $categoryProductIds
        )));

        if (empty($allProductIds)) {
            throw ValidationException::withMessages([
                'products' => 'حداقل یک محصول باید برای حراج انتخاب شود.',
            ]);
        }

        $variantIds = collect($data['variant_overrides'] ?? [])
            ->pluck('product_variant_id')
            ->map(fn($id) => (int) $id)
            ->all();

        if (!empty($variantIds)) {
            $validVariantProductIds = ProductVariant::query()
                ->whereIn('id', $variantIds)
                ->pluck('product_id')
                ->map(fn($id) => (int) $id)
                ->all();

            $invalidVariants = array_diff(
                $validVariantProductIds,
                $allProductIds
            );

            if (!empty($invalidVariants)) {
                throw ValidationException::withMessages([
                    'variant_overrides' =>
                    'واریانت انتخاب‌شده متعلق به محصولات این حراج نیست.',
                ]);
            }

            $foundVariantCount = ProductVariant::query()
                ->whereIn('id', $variantIds)
                ->count();

            if ($foundVariantCount !== count(array_unique($variantIds))) {
                throw ValidationException::withMessages([
                    'variant_overrides' =>
                    'یکی از واریانت‌های انتخاب‌شده معتبر نیست.',
                ]);
            }
        }

        $conflicts = $this->conflictService->findProductConflicts(
            $allProductIds,
            $data['starts_at'],
            $data['ends_at'],
            $exceptCampaignId
        );

        if ($conflicts->isNotEmpty()) {
            $titles = $conflicts
                ->pluck('campaign_title')
                ->unique()
                ->implode('، ');

            throw ValidationException::withMessages([
                'products' =>
                "برخی محصولات در بازه زمانی انتخاب‌شده در حراج فعال دیگری قرار دارند: {$titles}",
            ]);
        }
    }

    /**
     * ذخیره دسته‌بندی‌ها، محصولات و تخفیف واریانت‌ها
     */

    protected function syncTargets(
        DiscountCampaign $campaign,
        array $data
    ): void {
        // حذف اطلاعات قبلی کمپین برای ثبت مجدد
        $campaign->categories()->delete();
        $campaign->products()->delete();
        $campaign->variantOverrides()->delete();

        $defaultType = $data['discount_type'];
        $defaultValue = (int) $data['discount_value'];
        $defaultMax = $data['max_discount_amount'] ?? null;

        /*
    |--------------------------------------------------------------------------
    | 1. ذخیره تخفیف دسته‌بندی
    |--------------------------------------------------------------------------
    | تخفیف دسته‌بندی فقط در جدول discount_campaign_categories ذخیره می‌شود.
    | محصولات زیرمجموعه دسته‌بندی در جدول تخفیف محصول کپی نمی‌شوند.
    */

        $categoryIds = collect($data['categories'] ?? [])
            ->pluck('category_id')
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values();

        foreach ($categoryIds as $categoryId) {
            DiscountCampaignCategory::create([
                'campaign_id' => $campaign->id,
                'category_id' => $categoryId,
                'discount_type' => $defaultType,
                'discount_value' => $defaultValue,
                'max_discount_amount' => $defaultType === 'fixed'
                    ? null
                    : $defaultMax,
            ]);
        }

        /*
    |--------------------------------------------------------------------------
    | 2. ذخیره تخفیف محصولات انتخاب‌شده
    |--------------------------------------------------------------------------
    | فقط محصولاتی که مدیر مستقیماً انتخاب کرده در این جدول ذخیره می‌شوند.
    */

        foreach ($data['products'] ?? [] as $row) {
            $type = $row['discount_type'] ?? $defaultType;
            $value = (int) ($row['discount_value'] ?? $defaultValue);

            $max = $row['max_discount_amount']
                ?? ($type === $defaultType ? $defaultMax : null);

            if ($type === 'fixed') {
                $max = null;
            }

            DiscountCampaignProduct::create([
                'campaign_id' => $campaign->id,
                'product_id' => (int) $row['product_id'],
                'discount_type' => $type,
                'discount_value' => $value,
                'max_discount_amount' => $max,
            ]);
        }

        /*
    |--------------------------------------------------------------------------
    | 3. ذخیره تخفیف تنوع‌های خاص
    |--------------------------------------------------------------------------
    | فقط تنوع‌هایی که مستقیماً انتخاب شده‌اند ذخیره می‌شوند.
    */

        foreach ($data['variant_overrides'] ?? [] as $row) {
            $type = $row['discount_type'];

            DiscountCampaignVariantOverride::create([
                'campaign_id' => $campaign->id,
                'product_variant_id' => (int) $row['product_variant_id'],
                'discount_type' => $type,
                'discount_value' => (int) $row['discount_value'],
                'max_discount_amount' => $type === 'fixed'
                    ? null
                    : ($row['max_discount_amount'] ?? null),
            ]);
        }
    }
}
