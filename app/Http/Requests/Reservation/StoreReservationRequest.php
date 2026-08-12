<?php

namespace App\Http\Requests\Reservation;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPatient();
    }

    public function rules(): array
    {
        return [
            'pharmacy_id' => ['required', 'exists:pharmacies,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_pharmacy_id' => ['required', 'integer', 'exists:medicine_pharmacy,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.*.medicine_pharmacy_id.exists' => 'One of the selected medicines is not available at this pharmacy.',
        ];
    }
}
