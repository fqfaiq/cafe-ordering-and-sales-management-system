<?php

namespace Database\Seeders;

use App\Models\MenuItem;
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
        User::factory()->create([
            'name' => 'Test Customer',
            'email' => 'test@example.com',
            'phone' => '60122337914',
            'role' => 'customer',
        ]);

        User::factory()->create([
            'name' => 'Cafe Cashier',
            'email' => 'cashier@example.com',
            'phone' => '60100000000',
            'role' => 'cashier',
            'email_verified_at' => now(),
        ]);

        $items = [
            ['name' => 'Americano', 'description' => 'Rich espresso with hot water', 'price' => 8.50, 'category' => 'Coffee'],
            ['name' => 'Cappuccino', 'description' => 'Espresso, steamed milk and foam', 'price' => 10.50, 'category' => 'Coffee'],
            ['name' => 'Iced Latte', 'description' => 'Espresso and milk over ice', 'price' => 11.50, 'category' => 'Cold Drinks'],
            ['name' => 'Chocolate Cake', 'description' => 'Classic chocolate slice', 'price' => 12.00, 'category' => 'Dessert'],
            ['name' => 'Chicken Sandwich', 'description' => 'Chicken, lettuce and house sauce', 'price' => 15.50, 'category' => 'Food'],
        ];

        foreach ($items as $item) {
            MenuItem::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
