<?php

namespace App\Providers;

use App\Models\Inventory;
use App\Models\Medicine;
use App\Models\Reservation;
use App\Policies\InventoryPolicy;
use App\Policies\MedicinePolicy;
use App\Policies\ReservationPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Medicine::class => MedicinePolicy::class,
        Inventory::class => InventoryPolicy::class,
        Reservation::class => ReservationPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
