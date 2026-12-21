<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'color_id',
        'price',
        'stock',
    ];

    protected function casts(): array
    {
        return [
            'sku' => 'integer',
            'price' => 'integer',
            'stock' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class);
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->stock > 0;
    }

    public function discountCampaignOverrides(): HasMany
    {
        return $this->hasMany(
            DiscountCampaignVariantOverride::class,
            'product_variant_id'
        );
    }
}
