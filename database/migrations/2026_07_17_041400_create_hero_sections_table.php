<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_sections', function (Blueprint $table) {
            $table->id();

            $table->string('sub_title');
            $table->string('title_line_1');
            $table->string('title_line_2');
            $table->string('title_line_3')->nullable();

            $table->text('description');

            $table->string('button_text')->default('Order Now');
            $table->string('button_link')->nullable();

            $table->string('hero_image');

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_sections');
    }
};