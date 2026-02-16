<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('kitchen_id')->constrained();
            $table->foreignId('rider_id')->nullable()->constrained('users');
            $table->decimal('total_amount', 12, 2);
            $table->text('delivery_address');
            $table->string('payment_method')->default('cod');
            $table->string('status')->default('pending');
            $table->timestamps();

            // Requested Indexes
            $table->index('status');
            $table->index('created_at');
            $table->index('rider_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};