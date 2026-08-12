<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ExcelImportController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\MedicineController;
use App\Http\Controllers\Api\PatientProfileController;
use App\Http\Controllers\Api\PharmacyProfileController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\SearchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/

Route::post('/auth/register/patient', [AuthController::class, 'registerPatient']);
Route::post('/auth/register/pharmacy', [AuthController::class, 'registerPharmacy']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Public catalog browsing (a patient can browse without logging in first)
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/medicines/search', [SearchController::class, 'medicines']);
Route::get('/medicines/{medicine}', [MedicineController::class, 'show']);
Route::get('/medicines/{medicine}/pharmacies', [SearchController::class, 'pharmaciesForMedicine']);
Route::get('/pharmacies/nearby', [SearchController::class, 'nearbyPharmacies']);

/*
|--------------------------------------------------------------------------
| Authenticated routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    Route::post('/categories', [CategoryController::class, 'store']);

    /*
    |----------------------------------------------------------------
    | Patient-only
    |----------------------------------------------------------------
    */
    Route::middleware('role:patient')->group(function () {
        Route::get('/patient/profile', [PatientProfileController::class, 'show']);
        Route::put('/patient/profile', [PatientProfileController::class, 'update']);

        Route::post('/reservations', [ReservationController::class, 'store']);
        Route::get('/reservations/my', [ReservationController::class, 'myReservations']);
        Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel']);
    });

    /*
    |----------------------------------------------------------------
    | Pharmacy-only
    |----------------------------------------------------------------
    */
    Route::middleware('role:pharmacy')->group(function () {
        Route::get('/pharmacy/profile', [PharmacyProfileController::class, 'show']);
        Route::put('/pharmacy/profile', [PharmacyProfileController::class, 'update']);

        Route::get('/pharmacy/medicines', [MedicineController::class, 'myMedicines']);
        Route::post('/medicines', [MedicineController::class, 'store']);
        Route::put('/medicines/{medicine}', [MedicineController::class, 'update']);
        Route::delete('/medicines/{medicine}', [MedicineController::class, 'destroy']);

        Route::get('/inventory', [InventoryController::class, 'index']);
        Route::post('/inventory', [InventoryController::class, 'store']);
        Route::put('/inventory/{inventory}', [InventoryController::class, 'update']);
        Route::delete('/inventory/{inventory}', [InventoryController::class, 'destroy']);

        Route::post('/inventory/import', [ExcelImportController::class, 'store']);
        Route::get('/inventory/import/logs', [ExcelImportController::class, 'index']);

        Route::get('/pharmacy/reservations', [ReservationController::class, 'pharmacyReservations']);
        Route::post('/reservations/{reservation}/accept', [ReservationController::class, 'accept']);
        Route::post('/reservations/{reservation}/reject', [ReservationController::class, 'reject']);
    });

    // shared: either role can view a single reservation it's a party to (policy enforces ownership)
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show']);
});
