<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            // Customer Details
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('full_name');
            $table->string('email');

            // Reservation Details
            $table->foreignId('table_id')->constrained('restaurant_tables')->cascadeOnDelete();
            $table->integer('number_of_guests');
            $table->date('reservation_date');
            $table->time('reservation_time');
            $table->text('special_request')->nullable();

            // Payment
            $table->enum('payment_method', [
                'cash',
                'card',
                'online'
            ]);

            // Reservation Status
            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled',
                'completed'
            ])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
