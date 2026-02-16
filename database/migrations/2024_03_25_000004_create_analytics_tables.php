<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_analytics', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->unsignedInteger('total_orders')->default(0);
            $table->decimal('total_revenue', 12, 2)->default(0);
            $table->unsignedInteger('new_customers')->default(0);
            $table->unsignedInteger('active_users')->default(0);
            $table->decimal('average_order_value', 10, 2)->default(0);
            $table->unsignedInteger('completed_orders')->default(0);
            $table->unsignedInteger('cancelled_orders')->default(0);
            $table->timestamps();

            // Indexes for performance
            $table->index('date');
            $table->index('created_at');
        });

        Schema::create('menu_item_analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_item_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->unsignedInteger('times_ordered')->default(0);
            $table->unsignedInteger('quantity_sold')->default(0);
            $table->decimal('revenue', 12, 2)->default(0);
            $table->decimal('average_rating', 3, 2)->nullable();
            $table->unsignedInteger('review_count')->default(0);
            $table->timestamps();

            // Composite unique index
            $table->unique(['menu_item_id', 'date']);
            
            // Indexes for performance
            $table->index(['date', 'times_ordered']);
            $table->index(['date', 'revenue']);
        });

        // Create procedure to update daily analytics
        DB::unprepared('
            CREATE PROCEDURE UpdateDailyAnalytics(IN target_date DATE)
            BEGIN
                INSERT INTO daily_analytics (
                    date, total_orders, total_revenue, new_customers, 
                    average_order_value, completed_orders, cancelled_orders
                )
                SELECT 
                    target_date,
                    COUNT(CASE WHEN o.created_at::date = target_date THEN 1 END),
                    COALESCE(SUM(CASE WHEN o.created_at::date = target_date THEN o.total_amount END), 0),
                    COUNT(DISTINCT CASE WHEN o.created_at::date = target_date THEN o.user_id END),
                    COALESCE(AVG(CASE WHEN o.created_at::date = target_date THEN o.total_amount END), 0),
                    COUNT(CASE WHEN o.created_at::date = target_date AND o.status = \'completed\' THEN 1 END),
                    COUNT(CASE WHEN o.created_at::date = target_date AND o.status = \'cancelled\' THEN 1 END)
                FROM orders o
                WHERE o.created_at::date = target_date
                ON DUPLICATE KEY UPDATE
                    total_orders = VALUES(total_orders),
                    total_revenue = VALUES(total_revenue),
                    new_customers = VALUES(new_customers),
                    average_order_value = VALUES(average_order_value),
                    completed_orders = VALUES(completed_orders),
                    cancelled_orders = VALUES(cancelled_orders);
            END
        ');

        // Create procedure to update menu item analytics
        DB::unprepared('
            CREATE PROCEDURE UpdateMenuItemAnalytics(IN target_date DATE)
            BEGIN
                INSERT INTO menu_item_analytics (
                    menu_item_id, date, times_ordered, quantity_sold, revenue, average_rating, review_count
                )
                SELECT 
                    oi.menu_item_id,
                    target_date,
                    COUNT(*) as times_ordered,
                    SUM(oi.quantity) as quantity_sold,
                    SUM(oi.quantity * oi.price) as revenue,
                    COALESCE(AVG(r.rating), 0) as average_rating,
                    COUNT(r.id) as review_count
                FROM order_items oi
                INNER JOIN orders o ON oi.order_id = o.id
                LEFT JOIN reviews r ON r.menu_item_id = oi.menu_item_id
                WHERE o.created_at::date = target_date
                GROUP BY oi.menu_item_id
                ON DUPLICATE KEY UPDATE
                    times_ordered = VALUES(times_ordered),
                    quantity_sold = VALUES(quantity_sold),
                    revenue = VALUES(revenue),
                    average_rating = VALUES(average_rating),
                    review_count = VALUES(review_count);
            END
        ');
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_item_analytics');
        Schema::dropIfExists('daily_analytics');
        
        DB::unprepared('DROP PROCEDURE IF EXISTS UpdateDailyAnalytics');
        DB::unprepared('DROP PROCEDURE IF EXISTS UpdateMenuItemAnalytics');
    }
};
