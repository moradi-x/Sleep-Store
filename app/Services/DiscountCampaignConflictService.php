<?php

namespace App\Services;

use App\Models\Category;
use App\Models\DiscountCampaign;
use App\Models\Product;
use Illuminate\Support\Collection;

class DiscountCampaignConflictService
{
    /**
     * بررسی تداخل بازه زمانی دو کمپین
     */
    public function hasDateOverlap(
        string $startsAt,
        string $endsAt,
        DiscountCampaign $campaign
    ): bool {
        return $campaign->starts_at->lte($endsAt)
            && $campaign->ends_at->gte($startsAt);
    }

    /**
     * دریافت کمپین‌های فعال با بازه زمانی هم‌پوشان
     */
    public function overlappingCampaigns(
        string $startsAt,
        string $endsAt,
        ?int $exceptCampaignId = null
    ): Collection {
        return DiscountCampaign::query()
            ->where('is_active', true)
            ->where('starts_at', '<=', $endsAt)
            ->where('ends_at', '>=', $startsAt)
            ->when(
                $exceptCampaignId,
                fn ($query) => $query->where('id', '!=', $exceptCampaignId)
            )
            ->with([
                'categories',
                'products',
                'variantOverrides',
            ])
            ->get();
    }

    /**
     * دریافت تمام زیر‌دسته‌های یک دسته‌بندی
     */
    public function getCategoryTreeIds(array $categoryIds): array
    {
        $allIds = array_values(array_unique(array_map(
            'intval',
            $categoryIds
        )));

        $pendingIds = $allIds;

        while (!empty($pendingIds)) {
            $children = Category::query()
                ->whereIn('parent_id', $pendingIds)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $newIds = array_values(array_diff($children, $allIds));

            if (empty($newIds)) {
                break;
            }

            $allIds = array_merge($allIds, $newIds);
            $pendingIds = $newIds;
        }

        return array_values(array_unique($allIds));
    }

    /**
     * دریافت شناسه محصولات مشمول یک کمپین
     */
    public function getCampaignProductIds(
        DiscountCampaign $campaign
    ): array {
        $campaign->loadMissing([
            'categories',
            'products',
        ]);

        $categoryIds = $this->getCategoryTreeIds(
            $campaign->categories->pluck('category_id')->all()
        );

        $productIds = [];

        if (!empty($categoryIds)) {
            $productIds = Product::query()
                ->whereIn('category_id', $categoryIds)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        $directProductIds = $campaign->products
            ->pluck('product_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return array_values(array_unique(array_merge(
            $productIds,
            $directProductIds
        )));
    }

    /**
     * بررسی تداخل محصولات دو کمپین
     */
    public function findProductConflicts(
        array $productIds,
        string $startsAt,
        string $endsAt,
        ?int $exceptCampaignId = null
    ): Collection {
        $productIds = array_values(array_unique(array_map(
            'intval',
            $productIds
        )));

        if (empty($productIds)) {
            return collect();
        }

        $conflicts = collect();

        $campaigns = $this->overlappingCampaigns(
            $startsAt,
            $endsAt,
            $exceptCampaignId
        );

        foreach ($campaigns as $campaign) {
            $campaignProductIds = $this->getCampaignProductIds($campaign);

            $overlappingProductIds = array_values(array_intersect(
                $productIds,
                $campaignProductIds
            ));

            if (!empty($overlappingProductIds)) {
                $conflicts->push([
                    'campaign_id' => $campaign->id,
                    'campaign_title' => $campaign->title,
                    'product_ids' => $overlappingProductIds,
                ]);
            }
        }

        return $conflicts;
    }

    /**
     * بررسی امکان قرار دادن محصول در کمپین
     */
    public function checkProduct(
        int $productId,
        string $startsAt,
        string $endsAt,
        ?int $exceptCampaignId = null
    ): Collection {
        return $this->findProductConflicts(
            [$productId],
            $startsAt,
            $endsAt,
            $exceptCampaignId
        );
    }

    /**
     * بررسی امکان قرار دادن دسته‌بندی در کمپین
     */
    public function checkCategory(
        int $categoryId,
        string $startsAt,
        string $endsAt,
        ?int $exceptCampaignId = null
    ): Collection {
        $categoryIds = $this->getCategoryTreeIds([$categoryId]);

        $productIds = Product::query()
            ->whereIn('category_id', $categoryIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return $this->findProductConflicts(
            $productIds,
            $startsAt,
            $endsAt,
            $exceptCampaignId
        );
    }
}
