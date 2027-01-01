<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Feature;
use App\Models\DiscountCampaign;
use App\Models\DiscountCampaignProduct;
use App\Models\DiscountCampaignCategory;
use App\Models\DiscountCampaignVariantOverride;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ShopController extends Controller
{
    /**
     * صفحه اصلی فروشگاه
     */
    public function index(Request $request)
    {
        // دریافت محصولات و اطلاعات فیلترها
        $data = $this->getProductsWithFilters($request);

        // محاسبه قیمت و تخفیف محصولات
        $products = $this->calculateProductsPricing(
            $data['products']
        );

        // اعمال فیلترها، مرتب‌سازی و صفحه‌بندی
        $result = $this->processProducts(
            $request,
            $products
        );

        $viewData = [
            'products' => $result['products'],
            'categories' => $data['categories'],
            'brands' => $data['brands'],
            'colors' => $data['colors'],
            'sizes' => $data['sizes'],
            'totalProducts' => $result['totalProducts'],
        ];

        // اگر درخواست AJAX بود، فقط محصولات را برگردان
        if ($request->ajax()) {
            return view('home.components.home.products-content', $viewData);
        }

        return view('home.products.index', $viewData);
    }

    /**
     * دریافت محصولات، اعمال فیلترهای دیتابیسی
     * و دریافت اطلاعات فیلترها
     */
    private function getProductsWithFilters(Request $request): array
    {
        // مقادیر فیلترها
        $categoryIds = $this->filterValues(
            $request->input('category')
        );

        $brandIds = $this->filterValues(
            $request->input('brand')
        );

        $colorIds = $this->filterValues(
            $request->input('color')
        );

        $sizeValues = $this->filterValues(
            $request->input('size')
        );

        // ویژگی سایز
        $sizeFeature = Feature::query()
            ->whereRaw('LOWER(name) = ?', ['سایز'])
            ->first();

        // کوئری محصولات فعال
        $query = Product::query()
            ->where('is_active', true)
            ->whereHas('variants')
            ->with([
                'category',
                'brand',
                'variants.color',
                'images',
                'features',
            ]);

        // فیلتر دسته‌بندی
        if (!empty($categoryIds)) {
            $allCategoryIds = collect($categoryIds);

            foreach ($categoryIds as $categoryId) {
                $category = Category::with('children')->find($categoryId);

                if ($category) {
                    $allCategoryIds = $allCategoryIds->merge(
                        $category->children->pluck('id')
                    );
                }
            }

            $query->whereIn(
                'category_id',
                $allCategoryIds->unique()->values()->all()
            );
        }

        // فیلتر برند
        if (!empty($brandIds)) {
            $query->whereIn('brand_id', $brandIds);
        }

        // فیلتر رنگ
        if (!empty($colorIds)) {
            $query->whereHas('variants', function ($q) use ($colorIds) {
                $q->whereIn('color_id', $colorIds);
            });
        }

        // فیلتر سایز
        if (!empty($sizeValues) && $sizeFeature) {
            $query->whereHas('features', function ($q) use (
                $sizeFeature,
                $sizeValues
            ) {
                $q->where('features.id', $sizeFeature->id)
                    ->whereIn('product_feature.value', $sizeValues);
            });
        }

        // دریافت محصولات
        $products = $query->get();

        // دریافت اطلاعات فیلترها
        $categories = Category::query()
            ->parents()
            ->where('is_active', true)
            ->with(['children' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('name');
            }])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $brands = Brand::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $colors = Color::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $sizes = $sizeFeature
            ? $sizeFeature->values()->orderBy('value')->get()
            : collect();

        return [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'colors' => $colors,
            'sizes' => $sizes,
        ];
    }

    /**
     * دریافت کمپین‌های معتبر و محاسبه قیمت و تخفیف محصولات
     */
    private function calculateProductsPricing(Collection $products): Collection
    {
        // کمپین‌های معتبر
        $now = now();

        $campaignIds = DiscountCampaign::query()
            ->where('is_active', true)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now)
            ->pluck('id');

        // تخفیف تنوع‌ها
        $variantDiscounts = DiscountCampaignVariantOverride::query()
            ->whereIn('campaign_id', $campaignIds)
            ->get()
            ->keyBy('product_variant_id');

        // تخفیف محصولات
        $productDiscounts = DiscountCampaignProduct::query()
            ->whereIn('campaign_id', $campaignIds)
            ->get()
            ->keyBy('product_id');

        // تخفیف دسته‌بندی‌ها
        $categoryDiscounts = DiscountCampaignCategory::query()
            ->whereIn('campaign_id', $campaignIds)
            ->get()
            ->keyBy('category_id');

        // محاسبه قیمت محصولات
        return $products->map(function ($product) use (
            $variantDiscounts,
            $productDiscounts,
            $categoryDiscounts
        ) {
            // اولین تنوع بر اساس شناسه
            $variant = $product->variants->sortBy('id')->first();

            $basePrice = (int) $variant->price;

            // اولویت تخفیف:
            // ۱. تنوع
            // ۲. محصول
            // ۳. دسته‌بندی
            $discount = $variantDiscounts->get($variant->id)
                ?? $productDiscounts->get($product->id)
                ?? $categoryDiscounts->get($product->category_id);

            $discountAmount = 0;

            if ($discount) {
                if ($discount->discount_type === 'percent') {
                    $discountAmount = (int) floor(
                        $basePrice * $discount->discount_value / 100
                    );

                    if ($discount->max_discount_amount !== null) {
                        $discountAmount = min(
                            $discountAmount,
                            (int) $discount->max_discount_amount
                        );
                    }
                } else {
                    $discountAmount = (int) $discount->discount_value;
                }
            }

            // جلوگیری از بیشتر شدن تخفیف از قیمت
            $discountAmount = min(
                $discountAmount,
                $basePrice
            );

            // اطلاعات قیمت محصول
            $product->display_variant = $variant;
            $product->old_price = $basePrice;
            $product->price = $basePrice - $discountAmount;
            $product->discount_amount = $discountAmount;

            $product->discount = $basePrice > 0
                ? (int) round(
                    ($discountAmount / $basePrice) * 100
                )
                : 0;

            $product->image = $product->main_image;
            $product->brand_name = $product->brand?->name ?? '';

            return $product;
        });
    }

    /**
     * تبدیل مقادیر فیلتر، اعمال فیلتر قیمت و تخفیف،
     * مرتب‌سازی و صفحه‌بندی
     */
    private function processProducts(
        Request $request,
        Collection $products
    ): array {

        // مقادیر فیلترها
        $minPrice = $request->filled('min_price')
            ? (int) $request->min_price
            : null;

        $maxPrice = $request->filled('max_price')
            ? (int) $request->max_price
            : null;

        $onlyDiscounted = $request->boolean('discount');

        // فیلتر حداقل قیمت
        if ($minPrice !== null) {
            $products = $products->filter(
                fn($product) => $product->price >= $minPrice
            );
        }

        // فیلتر حداکثر قیمت
        if ($maxPrice !== null) {
            $products = $products->filter(
                fn($product) => $product->price <= $maxPrice
            );
        }

        // فقط محصولات تخفیف‌دار
        if ($onlyDiscounted) {
            $products = $products->filter(
                fn($product) => $product->discount_amount > 0
            );
        }

        // مرتب‌سازی
        switch ($request->input('sort', 'default')) {
            case 'cheap':
                $products = $products->sortBy('price');
                break;

            case 'expensive':
                $products = $products->sortByDesc('price');
                break;

            case 'discount':
                $products = $products->sortByDesc('discount');
                break;

            default:
                $products = $products->sortByDesc('id');
                break;
        }

        $products = $products->values();

        // تعداد کل محصولات پس از فیلترها
        $totalProducts = $products->count();

        // صفحه‌بندی
        $perPage = 50;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $paginatedProducts = new LengthAwarePaginator(
            $products->forPage($currentPage, $perPage)->values(),
            $totalProducts,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return [
            'products' => $paginatedProducts,
            'totalProducts' => $totalProducts,
        ];
    }

    /**
     * تبدیل مقدار فیلتر به آرایه
     */
    private function filterValues($value): array
    {
        if (empty($value)) {
            return [];
        }

        return collect(is_array($value) ? $value : [$value])
            ->filter(fn($item) => $item !== '')
            ->unique()
            ->values()
            ->all();
    }
}
