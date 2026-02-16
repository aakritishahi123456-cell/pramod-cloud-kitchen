<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Speed up date-based revenue and count filters
            $table->index(['created_at', 'status'], 'idx_analytics_date_status');
        });

        Schema::table('order_items', function (Blueprint $table) {
            // Speed up top-selling product aggregation
            $table->index('menu_item_id', 'idx_product_sales');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_analytics_date_status');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex('idx_product_sales');
        });
    }
};
