<?php

namespace App\Http\Requests\Pharmacy;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePharmacyProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPharmacy();
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'address' => ['sometimes', 'required', 'string', 'max:255'],
            'latitude' => ['sometimes', 'required', 'numeric', 'between:-90,90'],
            'longitude' => ['sometimes', 'required', 'numeric', 'between:-180,180'],
            'phone' => ['sometimes', 'required', 'string', 'max:20'],
            'opening_hours' => ['nullable', 'array'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
