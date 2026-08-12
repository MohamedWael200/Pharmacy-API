<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PharmacyResource extends JsonResource
{
    public function toArray($request): array
    {
        if (! $this->resource) {
            return [];
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'phone' => $this->phone,
            'opening_hours' => $this->opening_hours,
            'logo' => $this->logo ? asset('storage/' . $this->logo) : null,
            'distance' => $this->when(isset($this->distance), fn () => round((float) $this->distance, 2)),
        ];
    }
}
