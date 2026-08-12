<?php

namespace App\Policies;

use App\Models\Medicine;
use App\Models\User;

class MedicinePolicy
{
    /**
     * Any authenticated pharmacy can add a new catalog medicine.
     */
    public function create(User $user): bool
    {
        return $user->isPharmacy();
    }

    /**
     * A pharmacy may update/delete a medicine's catalog data only if
     * it currently stocks it (has an inventory row for it).
     */
    public function update(User $user, Medicine $medicine): bool
    {
        return $user->isPharmacy()
            && $medicine->inventory()->where('pharmacy_id', $user->pharmacy->id)->exists();
    }

    public function delete(User $user, Medicine $medicine): bool
    {
        return $this->update($user, $medicine);
    }
}
