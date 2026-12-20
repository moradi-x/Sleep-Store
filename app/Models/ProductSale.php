<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSale extends Model
{
    protected $fillable = [
        'product_id',
        'product_variant_id',
        'discount_type',
        'discount_value',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    // محصولی که حراج برای آن تعریف شده
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // تنوعی که حراج برای آن تعریف شده
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

  

    public function getIsCurrentlyActiveAttribute(): bool
{
    return $this->is_active
        && now()->greaterThanOrEqualTo($this->starts_at)
        && now()->lessThan($this->ends_at);
}
}
