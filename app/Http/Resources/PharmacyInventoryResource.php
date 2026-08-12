<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PharmacyInventoryResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'inventory_id' => $this->pivot->id,
            'pharmacy_id' => $this->id,
            'pharmacy_name' => $this->name,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'quantity' => $this->pivot->quantity,
            'price' => (float) $this->pivot->price,
            'expiration_date' => $this->pivot->expiration_date,
            'batch_number' => $this->pivot->batch_number,
        ];
    }
}
