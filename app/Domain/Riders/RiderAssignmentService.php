<?php

namespace App\Domain\Riders;

use App\Domain\Orders\Order;
use App\Models\User;
use App\Events\RiderAssigned;
use App\Domain\Orders\OrderStateService;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class RiderAssignmentService
{
    public function __construct(
        protected OrderStateService $stateService
    ) {}

    /**
     * Find and assign the best available rider for a specific order.
     * Uses pessimistic locking to prevent race conditions in background queues.
     */
    public function autoAssign(Order $order): ?User
    {
        return DB::transaction(function () use ($order) {
            // 1. Pessimistic lock on the order (select ... for update)
            $lockedOrder = Order::where('id', $order->id)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->first();

            // Safety check: Order might have been cancelled or assigned while job was in queue
            if (!$lockedOrder) {
                return null;
            }

            // 2. Find an available rider using load balancing (least busy first)
            $rider = User::query()
                ->where('role', 'rider')
                ->whereHas('riderProfile', function (Builder $query) {
                    $query->where('is_available', true);
                })
                ->withCount(['deliveries' => function (Builder $query) {
                    $query->whereIn('status', ['assigned', 'accepted', 'delivering']);
                }])
                ->orderBy('deliveries_count', 'asc') 
                ->orderBy('id', 'asc')
                ->lockForUpdate() // Prevent picking the same rider for two simultaneous orders
                ->first();

            if (!$rider) {
                return null;
            }

            // 3. Update the state via the State Machine
            $this->stateService->transition(
                $lockedOrder, 
                'assigned', 
                'System auto-assigned to rider: ' . $rider->name
            );

            // 4. Update the order record with the rider ID
            $lockedOrder->update(['rider_id' => $rider->id]);

            // 5. Update rider availability status
            $rider->riderProfile->update(['is_available' => false]);

            // 6. Fire specific logistics event (e.g., for push notifications)
            event(new RiderAssigned($lockedOrder, $rider));

            return $rider;
        });
    }
}