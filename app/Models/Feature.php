<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Feature extends Model
{
    protected $fillable = [
        'name',
    ];

    public function values(): HasMany
    {
        return $this->hasMany(FeatureValue::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)
            ->withTimestamps();
    }
    public function products(): BelongsToMany
{
    return $this->belongsToMany(
        Product::class,
        'product_feature',
        'feature_id',
        'product_id'
    )
    ->withPivot('value')
    ->withTimestamps();
}
}