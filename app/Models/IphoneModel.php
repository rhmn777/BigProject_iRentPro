<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IphoneModel extends Model
{
    protected $fillable = [
        'name',
        'storage',
        'daily_price',
        'deposit',
        'accessories',
    ];

    public function units(): HasMany
    {
        return $this->hasMany(IphoneUnit::class);
    }
}