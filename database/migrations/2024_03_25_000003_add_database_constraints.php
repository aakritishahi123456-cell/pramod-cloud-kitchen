<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Add database-level constraints
            $table->enum('status', [
                'pending', 'preparing', 'assigned', 'accepted', 
                'delivering', 'completed', 'cancelled'
            ])->change();
            
            // Add check constraints
            $table->check('total_amount >= 0', 'orders_total_amount_check');
            $table->check("payment_method IN ('cod', 'online')", 'orders_payment_method_check');
        });

        Schema::table('order_items', function (Blueprint $table) {
            // Add check constraints
            $table->check('quantity > 0', 'order_items_quantity_check');
            $table->check('price_snapshot >= 0', 'order_items_price_check');
        });

        Schema::table('cart_items', function (Blueprint $table) {
            // Add check constraints
            $table->check('quantity > 0', 'cart_items_quantity_check');
            $table->check('price_snapshot >= 0', 'cart_items_price_check');
        });

        Schema::table('reviews', function (Blueprint $table) {
            // Add check constraints
            $table->check('rating BETWEEN 1 AND 5', 'reviews_rating_check');
        });

        Schema::table('menu_items', function (Blueprint $table) {
            // Add check constraints
            $table->check('price >= 0', 'menu_items_price_check');
        });

        Schema::table('offers', function (Blueprint $table) {
            // Add check constraints
            $table->check('discount_value >= 0', 'offers_discount_check');
            $table->check('start_date <= end_date', 'offers_date_check');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropCheck('orders_total_amount_check');
            $table->dropCheck('orders_payment_method_check');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropCheck('order_items_quantity_check');
            $table->dropCheck('order_items_price_check');
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropCheck('cart_items_quantity_check');
            $table->dropCheck('cart_items_price_check');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropCheck('reviews_rating_check');
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropCheck('menu_items_price_check');
        });

        Schema::table('offers', function (Blueprint $table) {
            $table->dropCheck('offers_discount_check');
            $table->dropCheck('offers_date_check');
        });
    }
};
