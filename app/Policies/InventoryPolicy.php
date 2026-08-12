<?php

namespace App\Policies;

use App\Models\Inventory;
use App\Models\User;

class InventoryPolicy
{
    public function create(User $user): bool
    {
        return $user->isPharmacy();
    }

    public function update(User $user, Inventory $inventory): bool
    {
        return $user->isPharmacy() && $inventory->pharmacy_id === $user->pharmacy->id;
    }

    public function delete(User $user, Inventory $inventory): bool
    {
        return $this->update($user, $inventory);
    }

    public function view(User $user, Inventory $inventory): bool
    {
        return $this->update($user, $inventory);
    }
}
