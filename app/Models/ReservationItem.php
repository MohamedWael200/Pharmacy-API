<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'medicine_id',
        'medicine_pharmacy_id',
        'quantity',
        'price_at_reservation',
    ];

    protected $casts = [
        'price_at_reservation' => 'decimal:2',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'medicine_pharmacy_id');
    }
}
