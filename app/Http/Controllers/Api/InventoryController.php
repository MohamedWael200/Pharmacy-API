<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Medicine\StoreInventoryRequest;
use App\Http\Requests\Medicine\UpdateInventoryRequest;
use App\Http\Resources\InventoryResource;
use App\Models\Inventory;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $pharmacy = $request->user()->pharmacy;

        $inventory = Inventory::where('pharmacy_id', $pharmacy->id)
            ->with('medicine.category')
            ->when($request->filled('availability'), function ($q) use ($request) {
                $request->availability === 'available' ? $q->available() : $q->outOfStock();
            })
            ->paginate($request->integer('per_page', 15));

        return $this->success(InventoryResource::collection($inventory)->response()->getData(true));
    }

    /** Add an already-cataloged medicine to this pharmacy's stock */
    public function store(StoreInventoryRequest $request)
    {
        $pharmacy = $request->user()->pharmacy;

        $inventory = Inventory::create([
            'pharmacy_id' => $pharmacy->id,
            'medicine_id' => $request->medicine_id,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'expiration_date' => $request->expiration_date,
            'batch_number' => $request->batch_number,
        ]);

        return $this->success(new InventoryResource($inventory->load('medicine')), 'Stock added successfully', 201);
    }

    /** Update quantity / price / expiration / batch for a stock row */
    public function update(UpdateInventoryRequest $request, Inventory $inventory)
    {
        $this->authorize('update', $inventory);

        $inventory->update($request->only('quantity', 'price', 'expiration_date', 'batch_number'));

        return $this->success(new InventoryResource($inventory->fresh('medicine')), 'Stock updated successfully');
    }

    public function destroy(Inventory $inventory)
    {
        $this->authorize('delete', $inventory);

        $inventory->delete();

        return $this->success(null, 'Stock row removed successfully');
    }
}
