<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pharmacy extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'address',
        'latitude',
        'longitude',
        'phone',
        'opening_hours',
        'logo',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'opening_hours' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function medicines()
    {
        return $this->belongsToMany(Medicine::class, 'medicine_pharmacy')
            ->using(Inventory::class)
            ->withPivot(['id', 'quantity', 'price', 'expiration_date', 'batch_number'])
            ->withTimestamps();
    }

    public function inventory()
    {
        return $this->hasMany(Inventory::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function excelImportLogs()
    {
        return $this->hasMany(ExcelImportLog::class);
    }

    /**
     * Haversine distance (in km) scope, used for "nearby pharmacies" search.
     * Adds a `distance` column to the query results.
     */
    public function scopeNearby(Builder $query, float $lat, float $lng, ?float $radiusKm = null): Builder
    {
        $haversine = "(6371 * acos(cos(radians($lat))
            * cos(radians(latitude))
            * cos(radians(longitude) - radians($lng))
            + sin(radians($lat))
            * sin(radians(latitude))))";

        $query->selectRaw("pharmacies.*, {$haversine} AS distance")
            ->orderBy('distance');

        if ($radiusKm) {
            $query->havingRaw("distance <= ?", [$radiusKm]);
        }

        return $query;
    }
}
