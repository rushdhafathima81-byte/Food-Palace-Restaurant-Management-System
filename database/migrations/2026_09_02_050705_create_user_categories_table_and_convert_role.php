<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        $existing = [
            ['name' => 'Super Admin',    'slug' => 'super_admin'],
            ['name' => 'Admin',          'slug' => 'admin'],
            ['name' => 'Waiter',         'slug' => 'waiter'],
            ['name' => 'Kitchen Staff',  'slug' => 'kitchen_staff'],
            ['name' => 'Delivery Boy',   'slug' => 'delivery_person'],
            ['name' => 'Customer',       'slug' => 'customer'],
        ];

        foreach ($existing as $row) {
            DB::table('user_categories')->insert([
                'name'       => $row['name'],
                'slug'       => $row['slug'],
                'status'     => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 100)->default('customer')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'super_admin', 'admin', 'customer',
                'waiter', 'kitchen_staff', 'delivery_person',
            ])->default('customer')->change();
        });

        Schema::dropIfExists('user_categories');
    }
};