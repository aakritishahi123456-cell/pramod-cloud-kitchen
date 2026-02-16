<?php

namespace App\Domain\Orders;

use App\Domain\Orders\Order;
use App\Domain\Orders\OrderStatusLog;
use App\Events\OrderStatusUpdated;
use App\Events\OrderCompleted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class OrderStateService
{
    /**
     * Formal State Machine Transition Rules
     * Updated to include professional 'preparing' phase.
     */
    protected array $transitions = [
        'pending'    => ['preparing', 'assigned', 'cancelled'],
        'preparing'  => ['assigned', 'cancelled'],
        'assigned'   => ['accepted', 'cancelled'],
        'accepted'   => ['delivering', 'cancelled'],
        'delivering' => ['completed', 'cancelled'],
        'completed'  => [],
        'cancelled'  => [],
    ];

    /**
     * Perform a status transition with audit logging and event dispatching.
     */
    public function transition(Order $order, string $toStatus, ?string $reason = null, ?int $actorId = null): Order
    {
        $fromStatus = $order->status;

        if (!$this->canTransition($fromStatus, $toStatus)) {
            throw new Exception("Illegal transition: Cannot move order #{$order->id} from '{$fromStatus}' to '{$toStatus}'.");
        }

        return DB::transaction(function () use ($order, $fromStatus, $toStatus, $reason, $actorId) {
            $order->update(['status' => $toStatus]);

            OrderStatusLog::create([
                'order_id'   => $order->id,
                'old_status' => $fromStatus,
                'new_status' => $toStatus,
                'changed_by' => $actorId ?? Auth::id(),
                'reason'     => $reason,
            ]);

            event(new OrderStatusUpdated($order, $fromStatus, $toStatus));

            if ($toStatus === 'completed') {
                event(new OrderCompleted($order));
            }

            return $order;
        });
    }

    public function canTransition(string $from, string $to): bool
    {
        if ($to === 'cancelled' && !in_array($from, ['completed', 'cancelled'])) {
            return true;
        }

        if (!isset($this->transitions[$from])) {
            return false;
        }

        return in_array($to, $this->transitions[$from]);
    }
}