<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    /*
    |--------------------------------------------------------------------------
    | Update Orders Table
    |--------------------------------------------------------------------------
    */

    Schema::table('orders', function (Blueprint $table) {
        // These payment columns were already removed by previous migrations.
        if (Schema::hasColumn('orders', 'payment_method')) {
            $table->dropColumn('payment_method');
        }

        if (Schema::hasColumn('orders', 'payment_status')) {
            $table->dropColumn('payment_status');
        }

        // Add only columns that do not already exist.
        if (!Schema::hasColumn('orders', 'customer_name')) {
            $table->string('customer_name')->nullable()->after('user_id');
        }

        if (!Schema::hasColumn('orders', 'phone_number')) {
            $table->string('phone_number', 20)->nullable()->after('customer_name');
        }

        if (!Schema::hasColumn('orders', 'address')) {
            $table->text('address')->nullable()->after('phone_number');
        }

        if (!Schema::hasColumn('orders', 'city')) {
            $table->string('city')->nullable()->after('address');
        }

        if (!Schema::hasColumn('orders', 'table_number')) {
            $table->string('table_number')->nullable()->after('city');
        }

        if (!Schema::hasColumn('orders', 'reservation_date')) {
            $table->date('reservation_date')->nullable()->after('table_number');
        }

        if (!Schema::hasColumn('orders', 'reservation_time')) {
            $table->time('reservation_time')->nullable()->after('reservation_date');
        }

        if (!Schema::hasColumn('orders', 'number_of_guests')) {
            $table->unsignedInteger('number_of_guests')->nullable()->after('reservation_time');
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Update Payments Table
    |--------------------------------------------------------------------------
    */

    Schema::table('payments', function (Blueprint $table) {
        if (!Schema::hasColumn('payments', 'payment_gateway')) {
            $table->string('payment_gateway')->nullable()->after('payment_method');
        }

        if (!Schema::hasColumn('payments', 'receipt')) {
            $table->string('receipt')->nullable()->after('transaction_id');
        }
    });
}

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Restore Orders Table
        |--------------------------------------------------------------------------
        */

        Schema::table('orders', function (Blueprint $table) {
            $table->enum('payment_method', [
                'cash_on_delivery',
                'card',
                'online',
            ])->nullable()->after('order_type');

            $table->enum('payment_status', [
                'pending',
                'paid',
                'failed',
            ])->default('pending')->after('payment_method');

            $table->dropColumn([
                'customer_name',
                'phone_number',
                'address',
                'city',
                'table_number',
                'reservation_date',
                'reservation_time',
                'number_of_guests',
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Restore Payments Table
        |--------------------------------------------------------------------------
        */

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'payment_gateway',
                'receipt',
            ]);
        });
    }
};