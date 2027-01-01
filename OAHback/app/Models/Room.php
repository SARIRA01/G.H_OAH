<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'room_type_id',
        'number',
        'floor',
        'status',
    ];

    // Room belongs to one RoomType
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    // Room has many ReservationRoom records
    public function reservationRooms(): HasMany
    {
        return $this->hasMany(ReservationRoom::class);
    }
}
