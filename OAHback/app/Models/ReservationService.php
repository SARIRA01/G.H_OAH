<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservationService extends Model
{
    protected $fillable = [
        'reservation_id',
        'service_id',
        'quantity',
        'unit_price',
    ];
        //casts mlli ijib xi value mn DB t9der tkoun var or... ms hna li3aj kitgad
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
        ];
    }
        // ReservationService belongs to one Reservation
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }
    // ReservationService belongs to one Service
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}