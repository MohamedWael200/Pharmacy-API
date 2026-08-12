<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'reserved_at' => $this->reserved_at,
            'expires_at' => $this->expires_at,
            'cancelled_at' => $this->cancelled_at,
            'pharmacy' => new PharmacyResource($this->whenLoaded('pharmacy')),
            'patient' => new PatientResource($this->whenLoaded('patient')),
            'items' => ReservationItemResource::collection($this->whenLoaded('items')),
            'total' => $this->whenLoaded('items', fn () => round(
                $this->items->sum(fn ($item) => $item->quantity * (float) $item->price_at_reservation),
                2
            )),
            'created_at' => $this->created_at,
        ];
    }
}
