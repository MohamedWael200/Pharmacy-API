<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\UpdatePatientProfileRequest;
use App\Http\Resources\PatientResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PatientProfileController extends Controller
{
    use ApiResponse;

    public function show(Request $request)
    {
        return $this->success(new PatientResource($request->user()->patient));
    }

    public function update(UpdatePatientProfileRequest $request)
    {
        $user = $request->user();

        if ($request->filled('name')) {
            $user->update(['name' => $request->name]);
        }

        $user->patient->update($request->only('phone', 'address', 'latitude', 'longitude'));

        return $this->success(new PatientResource($user->patient->fresh()), 'Profile updated successfully');
    }
}
