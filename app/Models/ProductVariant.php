<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function sales(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(ProductSale::class, 'product_variant_id');
}
}
