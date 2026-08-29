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
    Schema::create('qr_orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('qr_session_id')->constrained('qr_sessions')->cascadeOnDelete();
        $table->string('order_number')->unique();
        $table->decimal('subtotal', 10, 2);
        $table->enum('status', ['placed', 'preparing', 'served', 'cancelled'])->default('placed');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('qr_orders');
}
};
