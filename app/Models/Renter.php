<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Renter extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'identity_type',
        'identity_number',
        'address',
    ];

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}