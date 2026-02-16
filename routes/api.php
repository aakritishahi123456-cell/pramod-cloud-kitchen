<?php

use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    
    Route::middleware('auth:sanctum')->group(function () {
        
        // Customer Orders API
        Route::get('/orders', function () {
            return OrderResource::collection(
                auth()->user()->orders()->with('items')->latest()->paginate()
            );
        });

        Route::get('/orders/{order}', function (Order $order) {
            return new OrderResource($order->load('items', 'rider'));
        });
    });

});
