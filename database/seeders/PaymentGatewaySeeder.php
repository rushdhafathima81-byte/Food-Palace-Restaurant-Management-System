<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentGateway;

class PaymentGatewaySeeder extends Seeder
{
    public function run(): void
    {
        $gateways = [
            ['name' => 'Stripe', 'slug' => 'stripe', 'is_enabled' => true],
            ['name' => 'PayHere', 'slug' => 'payhere', 'is_enabled' => true],
            ['name' => 'PayPal', 'slug' => 'paypal', 'is_enabled' => true],
            ['name' => 'CyberSource', 'slug' => 'cybersource', 'is_enabled' => true],
        ];

        foreach ($gateways as $gateway) {
            PaymentGateway::updateOrCreate(['slug' => $gateway['slug']], $gateway);
        }
    }
}