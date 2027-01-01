<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'reservation_id',
        'invoice_number',
        'total_amount',
        'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'issued_at' => 'datetime',
        ];
    }

    // Invoice belongs to one Reservation
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }
}