<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // User has one Client profile
    public function client(): HasOne
    {
        return $this->hasOne(Client::class);
    }

    // User has one Employee profile
    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    // User can create many reservations
    public function createdReservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'created_by_user_id');
    }

    // User can change many reservationStatusHistories
    public function reservationStatusHistories(): HasMany
    {
        return $this->hasMany(ReservationStatusHistory::class, 'changed_by_user_id');
    }
}