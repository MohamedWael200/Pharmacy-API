<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\Patient;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    /**
     * Create a reservation with one or more items, decrementing stock atomically.
     * Wrapped in a transaction: if any item fails (e.g. insufficient stock),
     * nothing is persisted and no stock is touched.
     */
    public function create(Patient $patient, int $pharmacyId, array $items): Reservation
    {
        return DB::transaction(function () use ($patient, $pharmacyId, $items) {
            $reservation = Reservation::create([
                'patient_id' => $patient->id,
                'pharmacy_id' => $pharmacyId,
                'status' => Reservation::STATUS_PENDING,
                'reserved_at' => now(),
                'expires_at' => now()->addHours(24),
            ]);

            foreach ($items as $item) {
                // lock the inventory row to avoid race conditions on concurrent reservations
                $inventory = Inventory::where('id', $item['medicine_pharmacy_id'])
                    ->where('pharmacy_id', $pharmacyId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($inventory->quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for medicine ID {$inventory->medicine_id} (available: {$inventory->quantity}).",
                    ]);
                }

                $inventory->decrement('quantity', $item['quantity']);

                $reservation->items()->create([
                    'medicine_id' => $inventory->medicine_id,
                    'medicine_pharmacy_id' => $inventory->id,
                    'quantity' => $item['quantity'],
                    'price_at_reservation' => $inventory->price,
                ]);
            }

            return $reservation->load('items.medicine', 'pharmacy');
        });
    }

    /** Patient cancels: restore stock, mark cancelled */
    public function cancel(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            $this->restoreStock($reservation);

            $reservation->update([
                'status' => Reservation::STATUS_CANCELLED,
                'cancelled_at' => now(),
            ]);

            return $reservation;
        });
    }

    /** Pharmacy accepts a pending reservation */
    public function accept(Reservation $reservation): Reservation
    {
        $reservation->update(['status' => Reservation::STATUS_ACCEPTED]);

        return $reservation;
    }

    /** Pharmacy rejects a pending reservation: stock returns */
    public function reject(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            $this->restoreStock($reservation);
            $reservation->update(['status' => Reservation::STATUS_REJECTED]);

            return $reservation;
        });
    }

    /** Used by the scheduled command to auto-expire unclaimed reservations */
    public function expire(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            $this->restoreStock($reservation);
            $reservation->update(['status' => Reservation::STATUS_EXPIRED]);

            return $reservation;
        });
    }

    private function restoreStock(Reservation $reservation): void
    {
        foreach ($reservation->items as $item) {
            Inventory::where('id', $item->medicine_pharmacy_id)
                ->lockForUpdate()
                ->increment('quantity', $item->quantity);
        }
    }
}
