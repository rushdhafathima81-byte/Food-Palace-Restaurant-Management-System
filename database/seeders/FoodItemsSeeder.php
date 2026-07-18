<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Kitchen;
use App\Models\FoodItem;

class FoodItemsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
          $foodItems = [
            [
                'category' => 'Starters',
                'kitchen' => 'Tandoor Section',
                'name' => 'Chicken 65',
                'description' => 'Spicy fried chicken starter',
                'price' => 180.00,
                'preparation_time' => 15,
            ],
            [
                'category' => 'Main Course',
                'kitchen' => 'Main Kitchen',
                'name' => 'Butter Chicken',
                'description' => 'Creamy tomato based chicken curry',
                'price' => 320.00,
                'preparation_time' => 25,
            ],
            [
                'category' => 'Biryani',
                'kitchen' => 'Main Kitchen',
                'name' => 'Chicken Biryani',
                'description' => 'Aromatic basmati rice with chicken',
                'price' => 250.00,
                'preparation_time' => 30,
            ],
            [
                'category' => 'Desserts',
                'kitchen' => 'Dessert Counter',
                'name' => 'Gulab Jamun',
                'description' => 'Sweet milk dumplings in sugar syrup',
                'price' => 90.00,
                'preparation_time' => 5,
            ],
            [
                'category' => 'Beverages',
                'kitchen' => 'Beverage Station',
                'name' => 'Masala Chai',
                'description' => 'Spiced Indian tea',
                'price' => 40.00,
                'preparation_time' => 5,
            ],
        ];
 
        foreach ($foodItems as $item) {
            $category = Category::where('name', $item['category'])->first();
            $kitchen = Kitchen::where('name', $item['kitchen'])->first();
            FoodItem::create([
                'category_id' => $category->id,
                'kitchen_id' => $kitchen->id,
                'name' => $item['name'],
                'description' => $item['description'],
                'price' => $item['price'],
                'preparation_time' => $item['preparation_time'],
                'availability' => 'available',
                'status' => 'active',
            ]);
        }
    }
}
