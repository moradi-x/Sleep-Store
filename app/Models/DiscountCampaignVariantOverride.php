<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscountCampaignVariantOverride extends Model
{
    protected $fillable = [
        'campaign_id',
        'product_variant_id',
        'discount_type',
        'discount_value',
        'max_discount_amount',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'max_discount_amount' => 'integer',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(DiscountCampaign::class, 'campaign_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}
