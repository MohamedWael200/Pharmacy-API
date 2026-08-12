<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicineResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'scientific_name' => $this->scientific_name,
            'barcode' => $this->barcode,
            'description' => $this->description,
            'manufacturer' => $this->manufacturer,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'dosage' => $this->dosage,
            'type' => $this->type,
            'category' => new CategoryResource($this->whenLoaded('category')),
            // pharmacies stocking this medicine, each carrying its own pivot (price/qty/etc)
            'pharmacies' => PharmacyInventoryResource::collection($this->whenLoaded('pharmacies')),
            'created_at' => $this->created_at,
        ];
    }
}
