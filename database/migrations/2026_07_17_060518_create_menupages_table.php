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
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description');
            $table->string('menu_image');
            $table->string('category_name');

            //cart
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->string('image');
            $table->text('description')->nullable();

            $table->enum('category', [
                'Burger',
                'Pizza',
                'Fast Food',
                'Dessert',
                'Drinks'
            ]);

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menupages');
    }
};
