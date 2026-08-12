<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'medicine' => new MedicineResource($this->whenLoaded('medicine')),
            'quantity' => $this->quantity,
            'price' => (float) $this->price,
            'expiration_date' => $this->expiration_date?->toDateString(),
            'batch_number' => $this->batch_number,
            'created_at' => $this->created_at,
        ];
    }
}
