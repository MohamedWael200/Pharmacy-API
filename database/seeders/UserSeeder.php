<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Sample patients
        $patients = [
            ['name' => 'Ahmed Ali', 'email' => 'patient1@example.com', 'lat' => 30.0444, 'lng' => 31.2357],
            ['name' => 'Sara Youssef', 'email' => 'patient2@example.com', 'lat' => 30.0626, 'lng' => 31.2497],
        ];

        foreach ($patients as $p) {
            $user = User::create([
                'name' => $p['name'],
                'email' => $p['email'],
                'password' => Hash::make('password'),
                'role' => 'patient',
            ]);

            Patient::create([
                'user_id' => $user->id,
                'phone' => '0100000000',
                'address' => 'Cairo, Egypt',
                'latitude' => $p['lat'],
                'longitude' => $p['lng'],
            ]);
        }

        // Sample pharmacies
        $pharmacies = [
            ['name' => 'Al Ezaby Pharmacy', 'email' => 'pharmacy1@example.com', 'lat' => 30.0500, 'lng' => 31.2400],
            ['name' => 'Seif Pharmacy', 'email' => 'pharmacy2@example.com', 'lat' => 30.0700, 'lng' => 31.2600],
        ];

        foreach ($pharmacies as $ph) {
            $user = User::create([
                'name' => $ph['name'] . ' Owner',
                'email' => $ph['email'],
                'password' => Hash::make('password'),
                'role' => 'pharmacy',
            ]);

            Pharmacy::create([
                'user_id' => $user->id,
                'name' => $ph['name'],
                'address' => 'Cairo, Egypt',
                'latitude' => $ph['lat'],
                'longitude' => $ph['lng'],
                'phone' => '0222222222',
                'opening_hours' => ['sat_thu' => '09:00-23:00', 'fri' => '14:00-23:00'],
            ]);
        }
    }
}
