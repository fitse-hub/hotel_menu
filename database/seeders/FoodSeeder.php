<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Food;
use App\Models\Category;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $foods = [
            // Main Dishes
            ['name' => 'Grilled Chicken', 'description' => 'Tender grilled chicken with herbs', 'price' => 25.99, 'category' => 'Main Dishes'],
            ['name' => 'Beef Steak', 'description' => 'Premium beef steak cooked to perfection', 'price' => 35.99, 'category' => 'Main Dishes'],
            ['name' => 'Fish & Chips', 'description' => 'Fresh fish with crispy chips', 'price' => 22.99, 'category' => 'Main Dishes'],
            
            // Fast Foods
            ['name' => 'Classic Burger', 'description' => 'Juicy beef patty with fresh vegetables', 'price' => 15.99, 'category' => 'Fast Foods'],
            ['name' => 'Chicken Wings', 'description' => 'Spicy chicken wings with sauce', 'price' => 12.99, 'category' => 'Fast Foods'],
            ['name' => 'Pizza Margherita', 'description' => 'Classic pizza with tomato and mozzarella', 'price' => 18.99, 'category' => 'Fast Foods'],
            
            // Vegetarian
            ['name' => 'Caesar Salad', 'description' => 'Fresh lettuce with caesar dressing', 'price' => 14.99, 'category' => 'Vegetarian'],
            ['name' => 'Veggie Pasta', 'description' => 'Pasta with fresh vegetables', 'price' => 16.99, 'category' => 'Vegetarian'],
            
            // Desserts
            ['name' => 'Chocolate Cake', 'description' => 'Rich chocolate cake with cream', 'price' => 8.99, 'category' => 'Desserts'],
            ['name' => 'Ice Cream', 'description' => 'Vanilla ice cream with toppings', 'price' => 6.99, 'category' => 'Desserts'],
            
            // Drinks
            ['name' => 'Coca Cola', 'description' => 'Refreshing cola drink', 'price' => 3.99, 'category' => 'Soft Drinks'],
            ['name' => 'Coffee', 'description' => 'Fresh brewed coffee', 'price' => 4.99, 'category' => 'Hot Drinks'],
            ['name' => 'Fresh Juice', 'description' => 'Freshly squeezed orange juice', 'price' => 5.99, 'category' => 'Cold Drinks'],
        ];

        foreach ($foods as $food) {
            $category = Category::where('name', $food['category'])->first();
            if ($category) {
                Food::create([
                    'name' => $food['name'],
                    'description' => $food['description'],
                    'price' => $food['price'],
                    'category_id' => $category->id,
                ]);
            }
        }
    }
}
