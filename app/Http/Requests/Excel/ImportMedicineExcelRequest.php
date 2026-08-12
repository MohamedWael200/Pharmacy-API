<?php

namespace App\Http\Requests\Excel;

use Illuminate\Foundation\Http\FormRequest;

class ImportMedicineExcelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPharmacy();
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ];
    }
}
