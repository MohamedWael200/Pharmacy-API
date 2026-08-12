<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterPharmacyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // public registration endpoint
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'], // owner / account name (users.name)
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            'pharmacy_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'phone' => ['required', 'string', 'max:20'],
            'opening_hours' => ['nullable', 'array'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
