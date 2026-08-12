<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Represents a row in `medicine_pharmacy`.
 * Extends Pivot (not plain Model) so it still works transparently
 * inside the belongsToMany relations on Pharmacy/Medicine,
 * while also being usable as a standalone model (Inventory::find(), policies, etc).
 */
class Inventory extends Pivot
{
    protected $table = 'medicine_pharmacy';

    public $incrementing = true;

    protected $fillable = [
        'pharmacy_id',
        'medicine_id',
        'quantity',
        'price',
        'expiration_date',
        'batch_number',
    ];

    protected $casts = [
        'expiration_date' => 'date',
        'price' => 'decimal:2',
    ];

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('quantity', '>', 0);
    }

    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('quantity', '<=', 0);
    }

    public function scopeNotExpired(Builder $query): Builder
    {
        return $query->where('expiration_date', '>=', now()->toDateString());
    }
}
