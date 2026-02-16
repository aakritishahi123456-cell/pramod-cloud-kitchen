<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateDailyAnalyticsJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private string $date,
        private int $tries = 3,
        private int $backoff = [30, 60, 120] // seconds
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Use the stored procedures for efficient analytics updates
            DB::statement('CALL UpdateDailyAnalytics(?)', [$this->date]);
            DB::statement('CALL UpdateMenuItemAnalytics(?)', [$this->date]);

            Log::info('Daily analytics updated successfully', [
                'date' => $this->date,
                'timestamp' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update daily analytics', [
                'date' => $this->date,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw $e; // Re-throw to trigger failed job mechanism
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Daily analytics update job failed permanently', [
            'date' => $this->date,
            'attempts' => $this->attempts(),
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);

        // Notify admin about analytics failure
        $this->notifyAdminAboutFailure($exception);
    }

    /**
     * Notify admin about analytics failure
     */
    private function notifyAdminAboutFailure(\Throwable $exception): void
    {
        try {
            $emailContent = "🚨 *ANALYTICS UPDATE FAILURE*\n\n"
                . "Date: {$this->date}\n"
                . "Error: {$exception->getMessage()}\n"
                . "Attempts: {$this->attempts()}\n\n"
                . "Please check the analytics system and database procedures.";

            app('mailer')->raw($emailContent, function ($message) {
                $message->to('admin@pramodkitchen.com')
                       ->subject("🚨 Analytics Update Failed: {$this->date}");
            });
        } catch (\Exception $e) {
            Log::error('Failed to notify admin about analytics failure', [
                'date' => $this->date,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Calculate the number of seconds to wait before retrying.
     */
    public function retryUntil(): \DateTime
    {
        return now()->addMinutes(15);
    }
}
