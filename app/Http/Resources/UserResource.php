<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'patient' => new PatientResource($this->whenLoaded('patient')),
            'pharmacy' => new PharmacyResource($this->whenLoaded('pharmacy')),
            'created_at' => $this->created_at,
        ];
    }
}
