<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menuheroes', function (Blueprint $table) {

            $table->id();

            $table->string('sub_title')->nullable();

            $table->string('title_line_1')->nullable();

            $table->text('description')->nullable();

            $table->string('menuhero_image')->nullable();

            $table->boolean('status')
                  ->default(1);

            $table->timestamps();

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('menuheroes');
    }
};