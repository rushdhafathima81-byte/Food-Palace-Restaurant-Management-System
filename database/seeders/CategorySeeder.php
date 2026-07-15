<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         $categories = [
            ['name' => 'Starters', 'description' => 'Appetizers and small bites'],
            ['name' => 'Main Course', 'description' => 'Full meal dishes'],
            ['name' => 'Biryani', 'description' => 'Rice based specialty dishes'],
            ['name' => 'Desserts', 'description' => 'Sweet dishes'],
            ['name' => 'Beverages', 'description' => 'Drinks and refreshments'],
        ];

         foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
