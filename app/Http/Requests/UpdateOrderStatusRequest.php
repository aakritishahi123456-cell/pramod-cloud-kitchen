<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isAdmin() || $this->user()->isRider());
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'status' => 'required|in:pending,preparing,assigned,accepted,delivering,completed,cancelled',
            'reason' => 'nullable|string|max:500',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Order status is required.',
            'status.in' => 'Invalid order status provided.',
            'reason.max' => 'Reason should be under 500 characters.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $order = $this->route('order');
            
            if (!$order) {
                $validator->errors()->add('order', 'Order not found.');
                return;
            }

            // Additional validation based on user role
            if ($this->user()->isRider()) {
                // Riders can only update orders assigned to them
                if ($order->rider_id !== $this->user()->id) {
                    $validator->errors()->add('status', 'You can only update orders assigned to you.');
                }

                // Riders cannot set order to pending
                if ($this->status === 'pending') {
                    $validator->errors()->add('status', 'Invalid status transition for rider.');
                }
            }

            // Validate status transitions
            $validTransitions = $this->getValidTransitions($order->status);
            if (!in_array($this->status, $validTransitions)) {
                $validator->errors()->add('status', "Cannot transition from {$order->status} to {$this->status}.");
            }
        });
    }

    /**
     * Get valid status transitions for current order status.
     */
    private function getValidTransitions(string $currentStatus): array
    {
        $transitions = [
            'pending' => ['preparing', 'assigned', 'cancelled'],
            'preparing' => ['assigned', 'cancelled'],
            'assigned' => ['accepted', 'cancelled'],
            'accepted' => ['delivering', 'cancelled'],
            'delivering' => ['completed', 'cancelled'],
            'completed' => [],
            'cancelled' => [],
        ];

        return $transitions[$currentStatus] ?? [];
    }
}
