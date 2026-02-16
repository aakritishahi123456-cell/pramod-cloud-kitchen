<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateAnalyticsJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private string $date
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            DB::statement('CALL UpdateDailyAnalytics(?)', [$this->date]);
            DB::statement('CALL UpdateMenuItemAnalytics(?)', [$this->date]);
            
            Log::info("Analytics updated for date: {$this->date}");
        } catch (\Exception $e) {
            Log::error("Failed to update analytics for date {$this->date}: " . $e->getMessage());
        }
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return ['analytics', 'daily-update'];
    }
}
