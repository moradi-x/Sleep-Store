<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiscountCampaign extends Model
{
    protected $fillable = [
        'title',
        'description',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function categories(): HasMany
    {
        return $this->hasMany(DiscountCampaignCategory::class, 'campaign_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(DiscountCampaignProduct::class, 'campaign_id');
    }

    public function variantOverrides(): HasMany
    {
        return $this->hasMany(DiscountCampaignVariantOverride::class, 'campaign_id');
    }

    public function getStatusAttribute(): string
    {
        if (!$this->is_active) {
            return 'inactive';
        }

        if ($this->starts_at->isFuture()) {
            return 'scheduled';
        }

        if ($this->ends_at->isPast()) {
            return 'ended';
        }

        return 'active';
    }
}
