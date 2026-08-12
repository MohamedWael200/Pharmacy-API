<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Medicine\StoreMedicineRequest;
use App\Http\Requests\Medicine\UpdateMedicineRequest;
use App\Http\Resources\MedicineResource;
use App\Models\Inventory;
use App\Models\Medicine;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicineController extends Controller
{
    use ApiResponse;

    /** Pharmacy: list medicines it currently stocks */
    public function myMedicines(Request $request)
    {
        $pharmacy = $request->user()->pharmacy;

        $medicines = Medicine::whereHas('inventory', fn ($q) => $q->where('pharmacy_id', $pharmacy->id))
            ->with(['category', 'inventory' => fn ($q) => $q->where('pharmacy_id', $pharmacy->id)])
            ->paginate($request->integer('per_page', 15));

        return $this->success(MedicineResource::collection($medicines)->response()->getData(true));
    }

    /** Public: medicine details with all pharmacies that stock it */
    public function show(Medicine $medicine)
    {
        $medicine->load(['category', 'pharmacies' => function ($q) {
            $q->wherePivot('quantity', '>', 0);
        }]);

        return $this->success(new MedicineResource($medicine));
    }

    /** Pharmacy: add a brand new catalog medicine + its own initial stock */
    public function store(StoreMedicineRequest $request)
    {
        $this->authorize('create', Medicine::class);

        $pharmacy = $request->user()->pharmacy;

        $medicine = DB::transaction(function () use ($request, $pharmacy) {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('medicine-images', 'public');
            }

            $medicine = Medicine::create([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'scientific_name' => $request->scientific_name,
                'barcode' => $request->barcode,
                'description' => $request->description,
                'manufacturer' => $request->manufacturer,
                'image' => $imagePath,
                'dosage' => $request->dosage,
                'type' => $request->type,
            ]);

            Inventory::create([
                'pharmacy_id' => $pharmacy->id,
                'medicine_id' => $medicine->id,
                'quantity' => $request->quantity,
                'price' => $request->price,
                'expiration_date' => $request->expiration_date,
                'batch_number' => $request->batch_number,
            ]);

            return $medicine;
        });

        return $this->success(
            new MedicineResource($medicine->load('category')),
            'Medicine added successfully',
            201
        );
    }

    /** Pharmacy: edit catalog data of a medicine it stocks */
    public function update(UpdateMedicineRequest $request, Medicine $medicine)
    {
        $this->authorize('update', $medicine);

        $data = $request->only([
            'name', 'scientific_name', 'barcode', 'description',
            'category_id', 'manufacturer', 'dosage', 'type',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('medicine-images', 'public');
        }

        $medicine->update($data);

        return $this->success(new MedicineResource($medicine->fresh('category')), 'Medicine updated successfully');
    }

    public function destroy(Medicine $medicine)
    {
        $this->authorize('delete', $medicine);

        $medicine->delete();

        return $this->success(null, 'Medicine deleted successfully');
    }
}
