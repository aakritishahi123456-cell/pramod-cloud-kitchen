<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Fix total_amount to use decimal(10,2) for consistency
            $table->decimal('total_amount', 10, 2)->change();
            
            // Add delivery_instructions field
            $table->text('delivery_instructions')->nullable()->after('delivery_address');
        });

        Schema::table('order_items', function (Blueprint $table) {
            // Ensure price_snapshot uses decimal(10,2)
            $table->decimal('price_snapshot', 10, 2)->change();
        });

        Schema::table('cart_items', function (Blueprint $table) {
            // Ensure price_snapshot uses decimal(10,2)
            $table->decimal('price_snapshot', 10, 2)->change();
        });

        Schema::table('menu_items', function (Blueprint $table) {
            // Ensure price uses decimal(10,2)
            $table->decimal('price', 10, 2)->change();
        });

        Schema::table('offers', function (Blueprint $table) {
            // Ensure discount_value uses decimal(10,2)
            $table->decimal('discount_value', 10, 2)->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('total_amount', 12, 2)->change();
            $table->dropColumn('delivery_instructions');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('price_snapshot', 10, 2)->change();
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->decimal('price_snapshot', 10, 2)->change();
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->change();
        });

        Schema::table('offers', function (Blueprint $table) {
            $table->decimal('discount_value', 10, 2)->change();
        });
    }
};
