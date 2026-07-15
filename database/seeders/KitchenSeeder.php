<?php

namespace Database\Seeders;

use App\Models\Kitchen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KitchenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kitchens = [
            [
                'name' => 'Main Kitchen',
                'description' => 'Handles main course and biryani preparations',
                'status' => 'active',
            ],
            [
                'name' => 'Tandoor Section',
                'description' => 'Handles tandoor and grilled starters',
                'status' => 'active',
            ],
            [
                'name' => 'Dessert Counter',
                'description' => 'Handles sweets and desserts',
                'status' => 'active',
            ],
            [
                'name' => 'Beverage Station',
                'description' => 'Handles drinks and beverages',
                'status' => 'active',
            ],
        ];

        foreach ($kitchens as $kitchen) {
            Kitchen::create($kitchen);
        }
    }
}
