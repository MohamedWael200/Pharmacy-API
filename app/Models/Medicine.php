<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    public const TYPES = [
        'tablet', 'capsule', 'syrup', 'injection',
        'cream', 'drops', 'medical_device', 'other',
    ];

    protected $fillable = [
        'category_id',
        'name',
        'scientific_name',
        'barcode',
        'description',
        'manufacturer',
        'image',
        'dosage',
        'type',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function pharmacies()
    {
        return $this->belongsToMany(Pharmacy::class, 'medicine_pharmacy')
            ->using(Inventory::class)
            ->withPivot(['id', 'quantity', 'price', 'expiration_date', 'batch_number'])
            ->withTimestamps();
    }

    public function inventory()
    {
        return $this->hasMany(Inventory::class);
    }

    public function reservationItems()
    {
        return $this->hasMany(ReservationItem::class);
    }

    /** Search by name, scientific name, or barcode */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('scientific_name', 'like', "%{$term}%")
                ->orWhere('barcode', $term);
        });
    }

    public function scopeOfCategory(Builder $query, ?int $categoryId): Builder
    {
        return $categoryId ? $query->where('category_id', $categoryId) : $query;
    }

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $type ? $query->where('type', $type) : $query;
    }
}
