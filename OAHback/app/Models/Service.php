<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
     protected $fillable = [
        'name',
        'description',
        'type',
        'price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // service can have many reservation services
    public function reservationServices(): HasMany
    {
        return $this->hasMany(ReservationService::class);
    }
}
