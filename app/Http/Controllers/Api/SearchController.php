<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MedicineResource;
use App\Http\Resources\PharmacyResource;
use App\Models\Inventory;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    use ApiResponse;

    /**
     * Search medicines by name / scientific_name / barcode / category / type,
     * optionally filtered to only medicines currently available (in stock) somewhere.
     */
    public function medicines(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'type' => ['nullable', 'string'],
            'availability' => ['nullable', 'in:available,out_of_stock'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $medicines = Medicine::search($request->q)
            ->ofCategory($request->category_id)
            ->ofType($request->type)
            ->with('category')
            ->when($request->availability, function ($query) use ($request) {
                $query->whereHas('inventory', function ($q) use ($request) {
                    $request->availability === 'available'
                        ? $q->available()
                        : $q->outOfStock();
                });
            })
            ->paginate($request->integer('per_page', 15));

        return $this->success(MedicineResource::collection($medicines)->response()->getData(true));
    }

    /**
     * Which pharmacies stock a given medicine, with optional distance filter
     * from the patient's current lat/lng.
     */
    public function pharmaciesForMedicine(Request $request, Medicine $medicine)
    {
        $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'radius_km' => ['nullable', 'numeric', 'min:0'],
        ]);

        $query = $medicine->pharmacies()->wherePivot('quantity', '>', 0);

        if ($request->filled('latitude') && $request->filled('longitude')) {
            // re-query through Pharmacy model to reuse the nearby() scope while
            // keeping the medicine pivot filter
            $pharmacyIds = $query->pluck('pharmacies.id');

            $pharmacies = Pharmacy::whereIn('id', $pharmacyIds)
                ->nearby($request->float('latitude'), $request->float('longitude'), $request->float('radius_km'))
                ->get();

            return $this->success(PharmacyResource::collection($pharmacies));
        }

        return $this->success(PharmacyResource::collection($query->get()));
    }

    /** Nearby pharmacies search (general, not tied to a specific medicine) */
    public function nearbyPharmacies(Request $request)
    {
        $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_km' => ['nullable', 'numeric', 'min:0'],
        ]);

        $pharmacies = Pharmacy::nearby(
            $request->float('latitude'),
            $request->float('longitude'),
            $request->float('radius_km')
        )->paginate($request->integer('per_page', 15));

        return $this->success(PharmacyResource::collection($pharmacies)->response()->getData(true));
    }
}
