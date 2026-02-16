<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\Kitchen;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class GenerateDailyAnalyticsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $kitchens = Kitchen::all();

        foreach ($kitchens as $kitchen) {
            $stats = Order::where('kitchen_id', $kitchen->id)
                ->whereDate('created_at', now()->subDay())
                ->selectRaw('COUNT(*) as total_orders, SUM(total_amount) as total_revenue')
                ->first();

            // Store in a reporting table or high-performance cache for the Admin Dashboard
            Cache::put("kitchen_stats_{$kitchen->id}_" . now()->subDay()->toDateString(), [
                'revenue' => $stats->total_revenue ?? 0,
                'count' => $stats->total_orders ?? 0,
            ], now()->addWeek());
        }
    }
}
