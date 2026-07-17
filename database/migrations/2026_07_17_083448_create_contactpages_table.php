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
        Schema::create('contactpages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('contact_image');
            //companydetails
            $table->string('location');
            $table->string('street');
            $table->string('call');
            $table->string('mobilenum');
            $table->string('email');
            $table->string('eadrress');
            $table->string('facebook');
            $table->string('instagram');
            $table->string('whatsapp');
            $table->string('twitter');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contactpages');
    }
};
