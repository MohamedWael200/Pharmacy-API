<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reservation\StoreReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Services\ReservationService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    use ApiResponse;

    public function __construct(private ReservationService $reservationService)
    {
    }

    /** Patient: create a reservation (one or more items at one pharmacy) */
    public function store(StoreReservationRequest $request)
    {
        $this->authorize('create', Reservation::class);

        try {
            $reservation = $this->reservationService->create(
                $request->user()->patient,
                $request->pharmacy_id,
                $request->items
            );
        } catch (ValidationException $e) {
            return $this->error($e->getMessage(), 422, $e->errors());
        }

        return $this->success(new ReservationResource($reservation), 'Reservation created successfully', 201);
    }

    /** Patient: reservation history */
    public function myReservations(Request $request)
    {
        $reservations = Reservation::where('patient_id', $request->user()->patient->id)
            ->with(['pharmacy', 'items.medicine'])
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return $this->success(ReservationResource::collection($reservations)->response()->getData(true));
    }

    /** Pharmacy: reservations made against this pharmacy */
    public function pharmacyReservations(Request $request)
    {
        $reservations = Reservation::where('pharmacy_id', $request->user()->pharmacy->id)
            ->with(['patient.user', 'items.medicine'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return $this->success(ReservationResource::collection($reservations)->response()->getData(true));
    }

    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        return $this->success(new ReservationResource($reservation->load(['pharmacy', 'patient', 'items.medicine'])));
    }

    /** Patient cancels a pending reservation */
    public function cancel(Reservation $reservation)
    {
        $this->authorize('cancel', $reservation);

        $reservation = $this->reservationService->cancel($reservation);

        return $this->success(new ReservationResource($reservation), 'Reservation cancelled successfully');
    }

    /** Pharmacy accepts a pending reservation */
    public function accept(Reservation $reservation)
    {
        $this->authorize('respond', $reservation);

        $reservation = $this->reservationService->accept($reservation);

        return $this->success(new ReservationResource($reservation), 'Reservation accepted');
    }

    /** Pharmacy rejects a pending reservation */
    public function reject(Reservation $reservation)
    {
        $this->authorize('respond', $reservation);

        $reservation = $this->reservationService->reject($reservation);

        return $this->success(new ReservationResource($reservation), 'Reservation rejected');
    }
}
