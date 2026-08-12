<?php

namespace App\Http\Requests\Medicine;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPharmacy();
    }

    public function rules(): array
    {
        return [
            'quantity' => ['sometimes', 'required', 'integer', 'min:0'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'expiration_date' => ['sometimes', 'required', 'date', 'after:today'],
            'batch_number' => ['sometimes', 'required', 'string', 'max:100'],
        ];
    }
}
