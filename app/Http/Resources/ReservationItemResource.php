<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationItemResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'medicine' => new MedicineResource($this->whenLoaded('medicine')),
            'quantity' => $this->quantity,
            'price_at_reservation' => (float) $this->price_at_reservation,
            'subtotal' => round($this->quantity * (float) $this->price_at_reservation, 2),
        ];
    }
}
