<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IphoneUnit extends Model
{
    protected $fillable = [
        'iphone_model_id',
        'unit_code',
        'color',
        'imei',
        'battery_health',
        'status',
    ];

    public function model(): BelongsTo
    {
        return $this->belongsTo(IphoneModel::class, 'iphone_model_id');
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}