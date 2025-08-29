<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Proveedor>
 */
class ProveedorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'shop_id' => fake()->numberBetween(1, 2),
            'status' => fake()->numberBetween(0, 1),
            'description' => fake()->realText(random_int(10, 25)),
            'name' => fake()->name(),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->email(),
            'commentary' => fake()->sentence(5),
            'image' => fake()->imageUrl(600, 338),
        ];
    }
}