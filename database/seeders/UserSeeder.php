<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        //
        DB::table('users')->insert([
            'firstname'=>'Mohammed',
            'middlename'=>'A',
            'lastname'=>'Akthar',
            'email'=>'mohammed.akthar@example.com',
            'password'=>Hash::make('password'),
            'role'=>'super_admin',
            'status'=>'active',
            'phone_number'=>'1234567890',
            'profile_picture' => null,
            'email_verified_at' => now(),
            'two_factor_auth' => false,
            'two_factor_secret' => null,
            'last_login_at' => now(),
        ]);
    }
}
