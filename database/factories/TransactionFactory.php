<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         return [
            'product_id' => fn () => Product::inRandomOrder()->first()->id,
            'quantity' => fake()->numberBetween(1, 10),
            'total_price' => fake()->numberBetween(100000, 5000000),
            'transaction_date' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
