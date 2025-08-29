<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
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
            'name' => fake()->sentence(4),
            'description' => fake()->realText(random_int(10, 25)),
            'image' => fake()->imageUrl(600, 338),
            'root' => fake()->numberBetween(0, 8),
            'slug' => fake()->slug(),
            'order_by' => fake()->numberBetween(1, 100),
            'shop_id' => fake()->numberBetween(1, 2),
        ];
    }
}