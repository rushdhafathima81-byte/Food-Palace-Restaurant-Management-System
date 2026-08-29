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
    Schema::create('qr_sessions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('qr_table_id')->constrained('qr_tables')->cascadeOnDelete();
        $table->string('session_token', 64)->unique();
        $table->enum('status', ['active', 'payment_pending', 'completed'])->default('active');
        $table->decimal('total_amount', 10, 2)->default(0.00);
        $table->enum('payment_method', ['cash', 'card'])->nullable();
        $table->enum('payment_status', ['unpaid', 'pending_cash', 'paid'])->default('unpaid');
        $table->timestamp('opened_at')->useCurrent();
        $table->timestamp('closed_at')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('qr_sessions');
}
};
