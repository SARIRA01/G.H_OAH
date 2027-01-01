<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservationRoom extends Model
{
    protected $fillable = [
        'reservation_id',
        'room_id',
        'price_per_night',
    ];

    protected function casts(): array
    {
        return [
            'price_per_night' => 'decimal:2',
        ];
    }

    // ReservationRoom belongs to one Reservation
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    // ReservationRoom belongs to one Room
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}