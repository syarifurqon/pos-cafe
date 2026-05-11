<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        \App\Models\User::factory()->create([
            'name' => 'Admin Cafe',
            'email' => 'admin@cafe.com',
            'password' => bcrypt('password'),
        ]);

        // Categories
        $categories = [
            ['name' => 'Coffee', 'description' => 'Various types of coffee'],
            ['name' => 'Non-Coffee', 'description' => 'Milk, tea, and other drinks'],
            ['name' => 'Snacks', 'description' => 'Light bites and pastries'],
        ];

        foreach ($categories as $category) {
            $cat = \App\Models\Category::create($category);

            // Products for each category
            if ($cat->name === 'Coffee') {
                \App\Models\Product::create([
                    'category_id' => $cat->id,
                    'name' => 'Espresso',
                    'description' => 'Strong black coffee',
                    'price' => 15000,
                    'stock' => 100
                ]);
                \App\Models\Product::create([
                    'category_id' => $cat->id,
                    'name' => 'Cappuccino',
                    'description' => 'Espresso with steamed milk foam',
                    'price' => 25000,
                    'stock' => 100
                ]);
                \App\Models\Product::create([
                    'category_id' => $cat->id,
                    'name' => 'Latte',
                    'description' => 'Espresso with steamed milk',
                    'price' => 28000,
                    'stock' => 100
                ]);
            } elseif ($cat->name === 'Non-Coffee') {
                \App\Models\Product::create([
                    'category_id' => $cat->id,
                    'name' => 'Matcha Latte',
                    'description' => 'Pure matcha with milk',
                    'price' => 30000,
                    'stock' => 50
                ]);
            }
        }
    }
}
