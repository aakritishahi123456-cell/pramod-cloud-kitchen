<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Add missing user_id index for customer order lookups
            $table->index('user_id');
            
            // Add composite index for common queries
            $table->index(['status', 'created_at']);
            $table->index(['user_id', 'status']);
            $table->index(['rider_id', 'status']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            // Add missing order_id index for order item lookups
            $table->index('order_id');
            
            // Add composite index for analytics queries
            $table->index(['order_id', 'menu_item_id']);
        });

        Schema::table('cart_items', function (Blueprint $table) {
            // Add composite index for cart queries
            $table->index(['cart_id', 'menu_item_id']);
            $table->index('cart_id');
        });

        Schema::table('reviews', function (Blueprint $table) {
            // Add user_id index for user review history
            $table->index('user_id');
            
            // Add composite index for review analytics
            $table->index(['menu_item_id', 'rating']);
        });

        Schema::table('menu_items', function (Blueprint $table) {
            // Add index for availability filtering
            $table->index('is_available');
            $table->index('category');
            $table->index(['is_available', 'category']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['rider_id', 'status']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex(['order_id']);
            $table->dropIndex(['order_id', 'menu_item_id']);
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropIndex(['cart_id', 'menu_item_id']);
            $table->dropIndex('cart_id');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['menu_item_id', 'rating']);
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropIndex(['is_available']);
            $table->dropIndex(['category']);
            $table->dropIndex(['is_available', 'category']);
        });
    }
};
