<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // Add soft deletes to menu items
            $table->softDeletes();
        });

        Schema::table('users', function (Blueprint $table) {
            // Add soft deletes to users (optional but recommended)
            $table->softDeletes();
        });

        Schema::table('rider_profiles', function (Blueprint $table) {
            // Add soft deletes to rider profiles
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('rider_profiles', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
