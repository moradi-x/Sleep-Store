<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhoneOtp extends Model
{
  protected $fillable = [
    'phone',
    'code',
    'purpose',
    'expires_at',
    'attempts',
    'verified_at',
];

protected function casts(): array
{
    return [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
        'attempts' => 'integer',
    ];
}
}
