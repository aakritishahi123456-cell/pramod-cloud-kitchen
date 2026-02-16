<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->string('short_description', 120)->after('name')->comment('Max 120 char summary');
            $table->text('full_description')->after('short_description');
            $table->text('ingredients')->nullable()->after('full_description');
            $table->enum('spice_level', ['mild', 'medium', 'hot'])->default('mild')->after('category');
            $table->boolean('is_veg')->default(false)->after('spice_level');
            $table->text('allergens')->nullable()->after('is_veg');

            // Old 'description' column is now redundant
            $table->dropColumn('description');

            // Performance indexes for filtering
            $table->index('is_veg');
            $table->index('spice_level');
            $table->index(['category', 'is_available']);
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->text('description')->nullable();
            $table->dropColumn(['short_description', 'full_description', 'ingredients', 'spice_level', 'is_veg', 'allergens']);
        });
    }
};