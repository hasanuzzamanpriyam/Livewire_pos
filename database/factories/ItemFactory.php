<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'image' => fake()->imageUrl(),
            'sku' => Str::upper(Str::random(10)),
            'price' => fake()->randomFloat(2, 5, 50),
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }
}
