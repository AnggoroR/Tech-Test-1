<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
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
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        //     'password' => bcrypt('testuser')
        // ]);

        Product::factory()->count(10)->create([
            'product_code' => fake()->unique()->bothify('???####'),
            'product_name' => fake()->randomElement([
                'Keyboard',
                'Mouse',
                'Monitor',
                'Laptop',
                'Printer',
                'Speaker',
                'SSD',
                'Flashdisk'
            ]),
            'price' => fake()->numberBetween(100000, 5000000),
            'stock' => fake()->numberBetween(1, 100),
        ]);

        // Transaction::factory()->count(25)->create([
        //     'product_id' => fn () => Product::inRandomOrder()->first()->id,
        //     'quantity' => fake()->numberBetween(1, 10),
        //     'total_price' => fake()->numberBetween(100000, 5000000),
        //     'transaction_date' => fake()->dateTimeBetween('-1 month', 'now'),
        // ]);
    }
}
