<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
protected $commands = [
    \App\Console\Commands\CheckExpiringRents::class,
    \App\Console\Commands\TestSmsCommand::class,
    // Other commands...
];
    protected function schedule(Schedule $schedule)
    {
        // Schedule the rent expiry check command to run daily
        // Adjust the time as needed
        $schedule->command('rent:check-expiry')
                 ->dailyAt('09:00'); // Runs every day at 9:00 AM

    
        
    }
// Removed duplicate $commands property declaration

}