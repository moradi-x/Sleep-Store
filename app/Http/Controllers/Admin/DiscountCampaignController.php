<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountCampaign;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\DiscountCampaignConflictService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class DiscountCampaignController extends Controller
{
    public function __construct(
        protected DiscountCampaignConflictService $conflictService
    ) {}

    public function index()
    {
        $campaigns = DiscountCampaign::query()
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
        return view('admin.discount-campaigns.create', [
            'categories' => Category::query()
                ->whereNull('parent_id')
                ->with('children')
                ->orderBy('name')
                ->get(),

            'products' => Product::query()
                ->with('variants.color')
                ->orderBy('name')
                ->get(),
        ]);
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
                'is_active' => $data['is_active'] ?? false,
            ]);

            $this->syncTargets($campaign, $data);
        });

        return redirect()
            ->route('admin.discount-campaigns.index')
            ->with('success', 'کمپین تخفیف با موفقیت ایجاد شد.');
    }

    public function edit(DiscountCampaign $discountCampaign)
    {
        $discountCampaign->load([
            'categories',
            'products',
            'variantOverrides',
        ]);

        return view('admin.discount-campaigns.edit', [
            'campaign' => $discountCampaign,

            'categories' => Category::query()
                ->whereNull('parent_id')
                ->with('children')
                ->orderBy('name')
                ->get(),

            'products' => Product::query()
                ->with('variants.color')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(
        Request $request,
        DiscountCampaign $discountCampaign
    ) {
        $data = $this->validateCampaign($request);

        $this->validateTargets($data, $discountCampaign->id);

        DB::transaction(function () use ($data, $discountCampaign) {
            $discountCampaign->update([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'starts_at' => $data['starts_at'],
                'ends_at' => $data['ends_at'],
                'is_active' => $data['is_active'] ?? false,
            ]);

            $this->syncTargets($discountCampaign, $data);
        });

        return redirect()
            ->route('admin.discount-campaigns.index')
            ->with('success', 'کمپین با موفقیت ویرایش شد.');
    }

    public function destroy(DiscountCampaign $discountCampaign)
    {
        $discountCampaign->delete();

        return redirect()
            ->route('admin.discount-campaigns.index')
            ->with('success', 'کمپین با موفقیت حذف شد.');
    }


    public function toggleStatus(DiscountCampaign $discountCampaign)
    {
        if (!$discountCampaign->is_active) {
            $productIds = $this->conflictService->getCampaignProductIds(
                $discountCampaign
            );

            $conflicts = $this->conflictService->findProductConflicts(
                $productIds,
                $discountCampaign->starts_at->toDateTimeString(),
                $discountCampaign->ends_at->toDateTimeString(),
                $discountCampaign->id
            );

            if ($conflicts->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'campaign' => 'این کمپین با کمپین‌های فعال دیگر تداخل دارد و قابل فعال‌سازی نیست.',
                ]);
            }
        }

        $discountCampaign->update([
            'is_active' => !$discountCampaign->is_active,
        ]);

        return back()->with('success', 'وضعیت کمپین تغییر کرد.');
    }


    protected function validateCampaign(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'is_active' => ['nullable', 'boolean'],

            'categories' => ['nullable', 'array'],
            'categories.*.category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
            'categories.*.discount_type' => [
                'required',
                Rule::in(['percent', 'fixed']),
            ],
            'categories.*.discount_value' => [
                'required',
                'integer',
                'min:1',
            ],
            'categories.*.max_discount_amount' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'products' => ['nullable', 'array'],
            'products.*.product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
            'products.*.discount_type' => [
                'required',
                Rule::in(['percent', 'fixed']),
            ],
            'products.*.discount_value' => [
                'required',
                'integer',
                'min:1',
            ],
            'products.*.max_discount_amount' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'variant_overrides' => ['nullable', 'array'],
            'variant_overrides.*.product_variant_id' => [
                'required',
                'integer',
                'exists:product_variants,id',
            ],
            'variant_overrides.*.discount_type' => [
                'required',
                Rule::in(['percent', 'fixed']),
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
        ]);

        foreach (
            [
                'categories',
                'products',
                'variant_overrides',
            ] as $targetType
        ) {
            foreach ($data[$targetType] ?? [] as $index => $target) {
                if (
                    ($target['discount_type'] ?? null) === 'percent'
                    && isset($target['discount_value'])
                    && $target['discount_value'] > 100
                ) {
                    throw ValidationException::withMessages([
                        "{$targetType}.{$index}.discount_value" =>
                        'درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.',
                    ]);
                }

                if (
                    ($target['discount_type'] ?? null) === 'fixed'
                    && !empty($target['max_discount_amount'])
                ) {
                    throw ValidationException::withMessages([
                        "{$targetType}.{$index}.max_discount_amount" =>
                        'سقف مبلغ فقط برای تخفیف درصدی قابل استفاده است.',
                    ]);
                }
            }
        }

        return $data;
    }

    protected function validateTargets(
        array $data,
        ?int $exceptCampaignId = null
    ): void {
        $productIds = [];

        $categoryIds = collect($data['categories'] ?? [])
            ->pluck('category_id')
            ->map(fn($id) => (int) $id)
            ->all();

        $expandedCategoryIds = $this->conflictService
            ->getCategoryTreeIds($categoryIds);

        if (!empty($expandedCategoryIds)) {
            $productIds = Product::query()
                ->whereIn('category_id', $expandedCategoryIds)
                ->pluck('id')
                ->map(fn($id) => (int) $id)
                ->all();
        }

        $directProductIds = collect($data['products'] ?? [])
            ->pluck('product_id')
            ->map(fn($id) => (int) $id)
            ->all();

        $variantIds = collect($data['variant_overrides'] ?? [])
            ->pluck('product_variant_id')
            ->map(fn($id) => (int) $id)
            ->all();

        $variantProductIds = ProductVariant::query()
            ->whereIn('id', $variantIds)
            ->pluck('product_id')
            ->map(fn($id) => (int) $id)
            ->all();

        $productIds = array_values(array_unique(array_merge(
            $productIds,
            $directProductIds,
            $variantProductIds
        )));

        $conflicts = $this->conflictService->findProductConflicts(
            $productIds,
            $data['starts_at'],
            $data['ends_at'],
            $exceptCampaignId
        );

        if ($conflicts->isNotEmpty()) {
            $messages = $conflicts->map(function ($conflict) {
                return 'محصولات انتخاب‌شده با کمپین «'
                    . $conflict['campaign_title']
                    . '» تداخل دارند.';
            })->unique()->values()->all();

            throw ValidationException::withMessages([
                'products' => $messages,
            ]);
        }
    }

    protected function syncTargets(
        DiscountCampaign $campaign,
        array $data
    ): void {
        $campaign->categories()->delete();
        $campaign->products()->delete();
        $campaign->variantOverrides()->delete();

        foreach ($data['categories'] ?? [] as $category) {
            $campaign->categories()->create([
                'category_id' => $category['category_id'],
                'discount_type' => $category['discount_type'],
                'discount_value' => $category['discount_value'],
                'max_discount_amount' => $category['max_discount_amount'] ?? null,
            ]);
        }

        foreach ($data['products'] ?? [] as $product) {
            $campaign->products()->create([
                'product_id' => $product['product_id'],
                'discount_type' => $product['discount_type'],
                'discount_value' => $product['discount_value'],
                'max_discount_amount' => $product['max_discount_amount'] ?? null,
            ]);
        }

        foreach ($data['variant_overrides'] ?? [] as $variant) {
            $campaign->variantOverrides()->create([
                'product_variant_id' => $variant['product_variant_id'],
                'discount_type' => $variant['discount_type'],
                'discount_value' => $variant['discount_value'],
                'max_discount_amount' => $variant['max_discount_amount'] ?? null,
            ]);
        }
    }
}
