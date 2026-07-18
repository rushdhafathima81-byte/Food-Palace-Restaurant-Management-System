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
        Schema::create('food_items', function (Blueprint $table) {
            $table->id();
            $table->foreignid('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('kitchen_id')->constrained()->onDelete('cascade');
            $table->string('name',150);
            $table->text('description');
            $table->decimal('price',10,2);
            $table->string('image_url',255)->nullable();
            $table->integer('preparation_time');
            $table->enum('availability', ['available', 'out_of_stock'])->default('available');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_items');
    }
};
