<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         return [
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
        ];
    }
}
