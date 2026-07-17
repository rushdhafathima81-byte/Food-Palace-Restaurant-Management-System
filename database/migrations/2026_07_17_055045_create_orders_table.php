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
        Schema::create('orders', function (Blueprint $table) {

                $table->id();


                // Customer who placed the order
                $table->foreignId('user_id')
                    ->constrained()
                    ->cascadeOnDelete();


                // For dine-in orders
                $table->foreignId('table_id')
                    ->nullable()
                    ->constrained('restaurant_tables')
                    ->nullOnDelete();


                $table->enum('order_type',[
                    'dine_in',
                    'takeaway',
                    'delivery'
                ]);


                $table->enum('status',[
                    'pending',
                    'confirmed',
                    'preparing',
                    'ready',
                    'completed',
                    'cancelled'
                ])
                ->default('pending');


                $table->decimal('total_amount',10,2);


                $table->timestamps();

            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
