<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterPatientRequest;
use App\Http\Requests\Auth\RegisterPharmacyRequest;
use App\Http\Resources\UserResource;
use App\Models\Patient;
use App\Models\Pharmacy;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponse;

    public function registerPatient(RegisterPatientRequest $request)
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'patient',
            ]);

            Patient::create([
                'user_id' => $user->id,
                'phone' => $request->phone,
                'address' => $request->address,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            return $user;
        });

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->success([
            'user' => new UserResource($user->load('patient')),
            'token' => $token,
        ], 'Patient registered successfully', 201);
    }

    public function registerPharmacy(RegisterPharmacyRequest $request)
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'pharmacy',
            ]);

            $logoPath = null;
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('pharmacy-logos', 'public');
            }

            Pharmacy::create([
                'user_id' => $user->id,
                'name' => $request->pharmacy_name,
                'address' => $request->address,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'phone' => $request->phone,
                'opening_hours' => $request->opening_hours,
                'logo' => $logoPath,
            ]);

            return $user;
        });

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->success([
            'user' => new UserResource($user->load('pharmacy')),
            'token' => $token,
        ], 'Pharmacy registered successfully', 201);
    }

    public function login(LoginRequest $request)
    {
        if (! Auth::attempt($request->only('email', 'password'))) {
            return $this->error('Invalid credentials', 401);
        }

        /** @var User $user */
        $user = User::where('email', $request->email)->firstOrFail();
        $user->load($user->role); // eager load patient or pharmacy profile

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->success([
            'user' => new UserResource($user),
            'token' => $token,
        ], 'Logged in successfully');
    }

    public function logout()
    {
        request()->user()->currentAccessToken()->delete();

        return $this->success(null, 'Logged out successfully');
    }

    public function me()
    {
        $user = request()->user()->load(request()->user()->role);

        return $this->success(new UserResource($user));
    }
}
