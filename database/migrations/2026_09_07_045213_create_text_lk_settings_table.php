<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('text_lk_settings', function (Blueprint $table) {
            $table->id();
            $table->string('sender_id');
            $table->text('api_token'); // encrypted-ஆ store ஆகும்
            $table->boolean('enabled')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('text_lk_settings');
    }
};