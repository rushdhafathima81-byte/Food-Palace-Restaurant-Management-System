<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payhere_settings', function (Blueprint $table) {
            $table->id();
            $table->string('merchant_id')->nullable();
            $table->text('merchant_secret')->nullable();
            $table->boolean('sandbox_mode')->default(true);
            $table->boolean('is_enabled')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payhere_settings');
    }
};
