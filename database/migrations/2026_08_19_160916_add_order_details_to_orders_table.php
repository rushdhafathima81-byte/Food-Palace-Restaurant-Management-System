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
        Schema::table('orders', function (Blueprint $table) {

            // Dine-In
            $table->integer('number_of_guests')
                ->nullable()
                ->after('order_type');

            $table->string('table_number')
                ->nullable()
                ->after('number_of_guests');

            // Take Away
            $table->time('pickup_time')
                ->nullable()
                ->after('table_number');

            // Home Delivery
            $table->text('delivery_address')
                ->nullable()
                ->after('pickup_time');

            $table->text('delivery_instructions')
                ->nullable()
                ->after('delivery_address');

            // Table Reservation
            $table->date('reservation_date')
                ->nullable()
                ->after('delivery_instructions');

            $table->time('reservation_time')
                ->nullable()
                ->after('reservation_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->dropColumn([
                'number_of_guests',
                'table_number',
                'pickup_time',
                'delivery_address',
                'delivery_instructions',
                'reservation_date',
                'reservation_time',
            ]);

        });
    }
};