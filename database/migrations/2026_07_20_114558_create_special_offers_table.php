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
        Schema::create('special_offers', function (Blueprint $table) {
            $table->id();
            $table->string('title');

        $table->string('image')
            ->nullable();

        $table->text('description')
            ->nullable();

        $table->enum('discount_type',[
            'percentage',
            'fixed_amount'
        ]);

        $table->decimal('discount_value',10,2);

        $table->date('start_date');

        $table->date('end_date');

        $table->enum('status',[
            'active',
            'inactive'
        ])
        ->default('active');

            $table->timestamps();
        });
    }
   

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('special_offers');
    }
};
