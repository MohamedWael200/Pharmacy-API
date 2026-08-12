<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pharmacy\UpdatePharmacyProfileRequest;
use App\Http\Resources\PharmacyResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PharmacyProfileController extends Controller
{
    use ApiResponse;

    public function show(Request $request)
    {
        return $this->success(new PharmacyResource($request->user()->pharmacy));
    }

    public function update(UpdatePharmacyProfileRequest $request)
    {
        $pharmacy = $request->user()->pharmacy;

        $data = $request->only('name', 'address', 'latitude', 'longitude', 'phone', 'opening_hours');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('pharmacy-logos', 'public');
        }

        $pharmacy->update($data);

        return $this->success(new PharmacyResource($pharmacy->fresh()), 'Profile updated successfully');
    }
}
