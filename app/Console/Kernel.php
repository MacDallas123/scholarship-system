<?php

namespace App\Console;

use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(): void
    {
        // Hourly: Clean expired sessions
        $this->command('session:clean')->hourly();

        // Daily at midnight: Clean expired applications
        $this->command('app:cleanup-expired-applications --days=30')->dailyAt('00:00');

        // Daily at 8 AM: Send application reminders
        $this->command('app:send-application-reminders --days=3')->dailyAt('08:00');

        // Daily at midnight: Process pending applications
        $this->command('app:process-pending-applications --days=14')->dailyAt('01:00');

        // Daily at 2 AM: Sync university data
        $this->command('app:sync-university-data')->dailyAt('02:00');

        // Monthly on 1st at 6 AM: Generate monthly report
        $this->command('app:generate-monthly-report')->monthlyOn(1, '06:00');

        // Weekly on Monday at 3 AM: Cleanup activity logs
        $this->command('model:prune')->weeklyOn(1, '03:00');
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

