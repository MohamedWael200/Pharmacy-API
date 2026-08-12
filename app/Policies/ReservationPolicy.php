<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function create(User $user): bool
    {
        return $user->isPatient();
    }

    /** Patient viewing own history, or pharmacy viewing reservations made against it */
    public function view(User $user, Reservation $reservation): bool
    {
        if ($user->isPatient()) {
            return $reservation->patient_id === $user->patient->id;
        }

        if ($user->isPharmacy()) {
            return $reservation->pharmacy_id === $user->pharmacy->id;
        }

        return false;
    }

    /** Only the patient who made it can cancel, and only while pending */
    public function cancel(User $user, Reservation $reservation): bool
    {
        return $user->isPatient()
            && $reservation->patient_id === $user->patient->id
            && $reservation->isPending();
    }

    /** Only the owning pharmacy can accept/reject, and only while pending */
    public function respond(User $user, Reservation $reservation): bool
    {
        return $user->isPharmacy()
            && $reservation->pharmacy_id === $user->pharmacy->id
            && $reservation->isPending();
    }
}
