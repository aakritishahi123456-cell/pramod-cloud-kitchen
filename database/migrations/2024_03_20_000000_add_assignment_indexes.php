<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * High-Performance Indexes for Hyperlocal Delivery
     */
    public function up(): void
    {
        // Indexing for Order Load Calculation
        Schema::table('orders', function (Blueprint $table) {
            // Composite index for calculating 'deliveries_count' per rider
            $table->index(['rider_id', 'status'], 'idx_rider_load');
            
            // Speed up lookup for pending orders needing assignment
            $table->index('status');
        });

        // Indexing for Rider Availability selection
        Schema::table('rider_profiles', function (Blueprint $table) {
            // Crucial for the where('is_available', true) filter in selection query
            $table->index(['is_available', 'user_id'], 'idx_availability_lookup');
        });
        
        // Speed up role-based user filtering
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_rider_load');
            $table->dropIndex(['status']);
        });

        Schema::table('rider_profiles', function (Blueprint $table) {
            $table->dropIndex('idx_availability_lookup');
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
        });
    }
};
