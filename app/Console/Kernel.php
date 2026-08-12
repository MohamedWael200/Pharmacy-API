<?php

namespace App\Console;

use App\Console\Commands\ExpireReservations;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        ExpireReservations::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        // Runs every 5 minutes so reservations expire close to their real 24h mark,
        // without needing a dedicated queue worker just for this.
        $schedule->command('reservations:expire')
            ->everyFiveMinutes()
            ->withoutOverlapping();
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
