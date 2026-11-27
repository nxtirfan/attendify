<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Otomatis Generate Alpha
        $schedule->call(function () {
            app(\App\Http\Controllers\PresensiController::class)->generateAlpha();
        })->dailyAt('23:45'); // Jalan setiap jam 23:59

        if (config('app.demo_mode')) {
            $schedule->command('demo:reset')->dailyAt('02:00')->withoutOverlapping();
        }
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
