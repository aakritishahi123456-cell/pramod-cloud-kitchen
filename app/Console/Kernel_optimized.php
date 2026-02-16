<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\UpdateAnalyticsJob;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Update analytics daily at 1:00 AM
        $schedule->job(new UpdateAnalyticsJob(now()->toDateString()))
            ->dailyAt('01:00')
            ->description('Update daily analytics and menu item statistics');
        
        // Clean up old analytics data (keep 2 years)
        $schedule->command('db:cleanup-analytics')
            ->monthly()
            ->description('Clean up old analytics data');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        
        // Register cleanup command
        if (file_exists(__DIR__.'/Commands/CleanupAnalyticsCommand.php')) {
            $this->command(\App\Console\Commands\CleanupAnalyticsCommand::class);
        }
    }
}
