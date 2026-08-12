<?php

namespace App\Http\Requests\Medicine;

use App\Models\Medicine;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMedicineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPharmacy();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'scientific_name' => ['nullable', 'string', 'max:255'],
            'barcode' => ['nullable', 'string', 'max:100', 'unique:medicines,barcode'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'manufacturer' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'],
            'dosage' => ['nullable', 'string', 'max:100'],
            'type' => ['required', Rule::in(Medicine::TYPES)],

            // initial inventory row for the creating pharmacy
            'quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'expiration_date' => ['required', 'date', 'after:today'],
            'batch_number' => ['required', 'string', 'max:100'],
        ];
    }
}
