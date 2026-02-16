<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'total' => (float) $this->total_amount,
            'address' => $this->delivery_address,
            'placed_at' => $this->created_at->toIso8601String(),
            'items' => $this->items->map(fn($item) => [
                'name' => $item->name,
                'qty' => $item->quantity,
                'price' => (float) $item->price,
            ]),
            'rider' => $this->whenLoaded('rider', fn() => [
                'name' => $this->rider->name,
                'phone' => $this->rider->phone,
            ]),
        ];
    }
}
