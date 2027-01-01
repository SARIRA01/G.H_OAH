<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservation extends Model
{
    protected $fillable = [
        'client_id',
        'created_by_user_id',
        'code',
        'check_in',
        'check_out',
        'status',
        'total_amount',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'total_amount' => 'decimal:2'
        ];
    }

    // Reservation belongs to one client
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    // Reservation belongs to one user
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    // Reservation has many ReservationRooms
    public function reservationRooms(): HasMany
    {
        return $this->hasMany(ReservationRoom::class);
    }

    // Reservation has one Invoice
    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    // Reservation has many Payments
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // Reservation has many ReservationStatusHistories
    public function statusHistories(): HasMany
    {
        return $this->hasMany(ReservationStatusHistory::class);
    }

    // Reservation has many ReservationServices
    public function reservationServices(): HasMany
{
    return $this->hasMany(ReservationService::class);
}
}
