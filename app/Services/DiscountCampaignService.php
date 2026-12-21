<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\DiscountCampaign;
use App\Models\Category;
use Illuminate\Support\Collection;

class DiscountCampaignService
{
    public function activeCampaigns(): Collection
    {
        return DiscountCampaign::query()
            ->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->with([
                'categories.category',
                'products.product',
                'variantOverrides',
            ])
            ->get();
    }

    public function calculateVariantPrice(
        ProductVariant $variant,
        ?Collection $campaigns = null
    ): array {
        $campaigns ??= $this->activeCampaigns();

        $product = $variant->product;

        $originalPrice = (int) $variant->price;

        $result = [
            'original_price' => $originalPrice,
            'discount_type' => null,
            'discount_value' => 0,
            'max_discount_amount' => null,
            'discount_amount' => 0,
            'sale_price' => $originalPrice,
            'campaign_id' => null,
            'discount_source' => null,
        ];

        foreach ($campaigns as $campaign) {
            $discount = $this->resolveDiscount(
                $campaign,
                $product,
                $variant
            );

            if (!$discount) {
                continue;
            }

            $discountAmount = $this->calculateDiscountAmount(
                $originalPrice,
                $discount['discount_type'],
                $discount['discount_value'],
                $discount['max_discount_amount']
            );

            $result = [
                'original_price' => $originalPrice,
                'discount_type' => $discount['discount_type'],
                'discount_value' => $discount['discount_value'],
                'max_discount_amount' => $discount['max_discount_amount'],
                'discount_amount' => $discountAmount,
                'sale_price' => max(0, $originalPrice - $discountAmount),
                'campaign_id' => $campaign->id,
                'discount_source' => $discount['source'],
            ];

            break;
        }

        return $result;
    }

    protected function resolveDiscount(
        DiscountCampaign $campaign,
        Product $product,
        ProductVariant $variant
    ): ?array {
        $override = $campaign->variantOverrides
            ->firstWhere('product_variant_id', $variant->id);

        if ($override) {
            return [
                'discount_type' => $override->discount_type,
                'discount_value' => (int) $override->discount_value,
                'max_discount_amount' => $override->max_discount_amount !== null
                    ? (int) $override->max_discount_amount
                    : null,
                'source' => 'variant',
            ];
        }

        $productDiscount = $campaign->products
            ->firstWhere('product_id', $product->id);

        if ($productDiscount) {
            return [
                'discount_type' => $productDiscount->discount_type,
                'discount_value' => (int) $productDiscount->discount_value,
                'max_discount_amount' => $productDiscount->max_discount_amount !== null
                    ? (int) $productDiscount->max_discount_amount
                    : null,
                'source' => 'product',
            ];
        }

        $categoryIds = $this->getCategoryTreeIds($product->category_id);

        $categoryDiscount = $campaign->categories
            ->first(fn ($item) => in_array(
                $item->category_id,
                $categoryIds
            ));

        if ($categoryDiscount) {
            return [
                'discount_type' => $categoryDiscount->discount_type,
                'discount_value' => (int) $categoryDiscount->discount_value,
                'max_discount_amount' => $categoryDiscount->max_discount_amount !== null
                    ? (int) $categoryDiscount->max_discount_amount
                    : null,
                'source' => 'category',
            ];
        }

        return null;
    }

    protected function getCategoryTreeIds(?int $categoryId): array
    {
        if (!$categoryId) {
            return [];
        }

        $ids = [];
        $currentId = $categoryId;

        while ($currentId) {
            if (in_array($currentId, $ids)) {
                break;
            }

            $ids[] = $currentId;

            $currentId = Category::query()
                ->whereKey($currentId)
                ->value('parent_id');
        }

        return $ids;
    }

    protected function calculateDiscountAmount(
        int $price,
        string $type,
        int $value,
        ?int $maxDiscountAmount = null
    ): int {
        if ($type === 'percent') {
            $discountAmount = (int) floor(
                $price * min($value, 100) / 100
            );

            if ($maxDiscountAmount !== null) {
                $discountAmount = min(
                    $discountAmount,
                    $maxDiscountAmount
                );
            }

            return min($price, $discountAmount);
        }

        return min($price, $value);
    }

    public function getCampaignProducts(
        DiscountCampaign $campaign
    ): Collection {
        $campaign->loadMissing('categories');

        $selectedCategoryIds = $campaign->categories
            ->pluck('category_id')
            ->all();

        $categoryIds = $this->getDescendantCategoryIds(
            $selectedCategoryIds
        );

        $categoryProducts = Product::query()
            ->whereIn('category_id', $categoryIds)
            ->with(['category', 'variants.color'])
            ->get();

        $directProducts = Product::query()
            ->whereIn(
                'id',
                $campaign->products()->pluck('product_id')
            )
            ->with(['category', 'variants.color'])
            ->get();

        return $categoryProducts
            ->merge($directProducts)
            ->unique('id')
            ->values();
    }

    protected function getDescendantCategoryIds(array $categoryIds): array
    {
        if (empty($categoryIds)) {
            return [];
        }

        $allIds = $categoryIds;
        $pendingIds = $categoryIds;

        while (!empty($pendingIds)) {
            $children = Category::query()
                ->whereIn('parent_id', $pendingIds)
                ->pluck('id')
                ->all();

            $newIds = array_values(
                array_diff($children, $allIds)
            );

            if (empty($newIds)) {
                break;
            }

            $allIds = array_merge($allIds, $newIds);
            $pendingIds = $newIds;
        }

        return array_values(array_unique($allIds));
    }
}
