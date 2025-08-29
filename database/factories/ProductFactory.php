<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
            'status' => fake()->numberBetween(0, 1),
            'key' => fake()->randomNumber(),
            'barcode' => fake()->ean13(),
            'name' => fake()->words(3, true),
            'description' => fake()->realText(random_int(50, 200)),
            'cost' => fake()->randomFloat(2, 10, 999),
            'retail' => fake()->randomFloat(2, 10, 999),
            'wholesale' => fake()->randomFloat(2, 10, 999),
            'image' => fake()->imageUrl(600, 338),
            'keywords' => fake()->words(5, true),
            'slug' => fake()->slug(),
            'sales_limit_web' => fake()->numberBetween(0, 1000),
            'order_by' => fake()->numberBetween(1, 100),
            'proveedor_id' => fake()->numberBetween(1, 20),
            'category_id' => fake()->numberBetween(1, 10),
        ];
    }
}