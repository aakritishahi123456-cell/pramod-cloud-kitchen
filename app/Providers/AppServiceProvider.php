<?php

namespace App\Providers;

use App\Models\Order;
use App\Policies\OrderPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Explicitly register the OrderPolicy (Optional if following naming conventions)
        Gate::policy(Order::class, OrderPolicy::class);

        /**
         * Define a global 'admin' gate for simple checks
         */
        Gate::define('access-admin-panel', function ($user) {
            return $user->isAdmin();
        });
    }
}
