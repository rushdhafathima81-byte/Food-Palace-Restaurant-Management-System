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
    Schema::create('qr_order_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('qr_order_id')->constrained('qr_orders')->cascadeOnDelete();
        $table->foreignId('product_id')->constrained('products'); // உங்கள் Products Table
        $table->unsignedInteger('quantity');
        $table->decimal('unit_price', 10, 2);
        $table->decimal('total_price', 10, 2);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('qr_order_items');
}
};
