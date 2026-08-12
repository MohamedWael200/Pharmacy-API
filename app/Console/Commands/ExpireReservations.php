<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Console\Command;

class ExpireReservations extends Command
{
    protected $signature = 'reservations:expire';

    protected $description = 'Expire pending reservations older than 24 hours and restore reserved stock';

    public function handle(ReservationService $reservationService): int
    {
        $expired = Reservation::expiredButPending()->get();

        foreach ($expired as $reservation) {
            $reservationService->expire($reservation);
        }

        $this->info("Expired {$expired->count()} reservation(s).");

        return self::SUCCESS;
    }
}
