<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StoreSale extends Model
{
    protected $fillable = [
        'invoice_number',
        'total_amount',
        'discount_amount',
        'final_amount',
        'sold_at',
        'is_cancelled',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'final_amount' => 'decimal:2',
            'sold_at' => 'datetime',
            'is_cancelled' => 'boolean',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(StoreSaleItem::class);
    }
}
