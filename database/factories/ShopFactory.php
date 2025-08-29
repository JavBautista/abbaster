<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shop>
 */
class ShopFactory extends Factory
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
            'name' => fake()->words(2, true),
            'description' => fake()->realText(random_int(10, 25)),
            'image' => fake()->imageUrl(600, 338),
            'logo' => fake()->imageUrl(200, 200),
            'banner_promotional' => fake()->imageUrl(800, 400),
            'banner_promotional_movil' => fake()->imageUrl(400, 600),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->email(),
            'facebook' => fake()->url(),
            'twitter' => fake()->url(),
            'instagram' => fake()->url(),
            'youtube' => fake()->url(),
            'whatsapp' => fake()->boolean(),
        ];
    }
}